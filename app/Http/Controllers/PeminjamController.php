<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PeminjamController extends Controller
{
    private const MAKS_HARI = 14;
    private const MAKS_MENUNGGU = 3;

    /** Batas jumlah pengajuan per user untuk satu tanggal pinjam. Ubah angka ini bila batasnya berganti. */
    private const MAKS_PER_HARI = 3;

    /** Status yang menghabiskan kuota harian (ditolak tidak dihitung; pengajuan yang dibatalkan sudah dihapus). */
    private const STATUS_KUOTA = ['menunggu', 'disetujui', 'dikembalikan'];

    /** Query alat yang masih punya stok siap pinjam. */
    private function alatTersedia()
    {
        return Alat::with('kategori')
            ->withSum(['peminjaman as jml_dipinjam' => fn ($q) => $q->where('status', 'disetujui')], 'jumlah')
            ->where('kondisi', 'baik')
            ->whereRaw("alat.stok > coalesce((select sum(p.jumlah) from peminjaman p where p.alat_id = alat.id and p.status = 'disetujui'), 0)");
    }

    /** Jumlah pengajuan user yang memakai kuota pada satu tanggal pinjam. */
    private function kuotaTerpakai(int $userId, string $tanggal): int
    {
        return Peminjaman::where('user_id', $userId)
            ->whereIn('status', self::STATUS_KUOTA)
            ->whereDate('tanggal_pinjam', $tanggal)
            ->count();
    }

    /** Pemakaian kuota per tanggal (hari ini dan seterusnya): ['2026-10-25' => 2, ...]. */
    private function kuotaPerTanggal(int $userId): array
    {
        return Peminjaman::where('user_id', $userId)
            ->whereIn('status', self::STATUS_KUOTA)
            ->whereDate('tanggal_pinjam', '>=', today())
            ->selectRaw('date(tanggal_pinjam) as tgl, count(*) as n')
            ->groupBy('tgl')
            ->pluck('n', 'tgl')
            ->all();
    }

    /** Terbuka untuk semua peminjam, apa pun status verifikasinya. */
    public function dashboard()
    {
        $semua = Peminjaman::with('alat.kategori')->where('user_id', auth()->id())->latest()->get();

        // 6 bulan terakhir (bulan ini di paling kanan)
        $bulan = collect(range(5, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonths($i)->format('Y-m'));
        $buat = function ($items, callable $tgl) use ($bulan) {
            $seri = $bulan->map(fn ($b) => $items->filter(fn ($p) => ($t = $tgl($p)) && $t->format('Y-m') === $b)->count())->all();
            $lalu = $seri[4];
            $kini = $seri[5];

            return ['seri' => $seri, 'bulanIni' => $kini, 'persen' => $lalu > 0 ? (int) round(($kini - $lalu) / $lalu * 100) : null];
        };

        $dipinjamList = $semua->where('status', 'disetujui');
        $menungguList = $semua->where('status', 'menunggu');
        $kembaliList = $semua->where('status', 'dikembalikan');

        $stat = [
            ['label' => 'Total Peminjaman', 'nilai' => $semua->count(), 'ikon' => 'cal', 'warna' => '#2f5fd0', 'lembut' => '#e8eefc']
                + $buat($semua, fn ($p) => $p->created_at),
            ['label' => 'Sedang Dipinjam', 'nilai' => $dipinjamList->count(), 'ikon' => 'clock', 'warna' => '#7c3aed', 'lembut' => '#efe6ff']
                + $buat($dipinjamList, fn ($p) => $p->tanggal_pinjam),
            ['label' => 'Menunggu Persetujuan', 'nilai' => $menungguList->count(), 'ikon' => 'hour', 'warna' => '#f59e0b', 'lembut' => '#fff1d6']
                + $buat($menungguList, fn ($p) => $p->created_at),
            ['label' => 'Riwayat Pengembalian', 'nilai' => $kembaliList->count(), 'ikon' => 'ok', 'warna' => '#16a34a', 'lembut' => '#dcf5e6']
                + $buat($kembaliList, fn ($p) => $p->dikembalikan_pada ?? $p->updated_at),
        ];

        $terlambat = $dipinjamList->filter(fn ($p) => $p->jatuh_tempo->isPast())->count();

        $aktif = $semua->whereIn('status', ['menunggu', 'disetujui'])
            ->sortBy(fn ($p) => [$p->status === 'disetujui' ? 0 : 1, $p->jatuh_tempo->timestamp])
            ->values()->take(5);

        $terbaruPinjam = $semua->take(5);
        $terbaru = $this->alatTersedia()->latest('alat.id')->take(6)->get();
        $kategori = Kategori::orderBy('nama')->get();

        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

        return view('peminjam.dashboard', compact('stat', 'terlambat', 'aktif', 'terbaruPinjam', 'terbaru', 'kategori', 'sapaan'));
    }

    /** Terbuka untuk semua peminjam. */
    public function alat(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategoriId = $request->query('kategori');

        $alat = $this->alatTersedia()
            ->when($q !== '', fn ($w) => $w->where('alat.nama', 'like', "%{$q}%"))
            ->when($kategoriId, fn ($w) => $w->where('alat.kategori_id', $kategoriId))
            ->orderBy('alat.nama')
            ->paginate(12)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama')->get();

        return view('peminjam.alat', compact('alat', 'kategori', 'q', 'kategoriId'));
    }

    /** Rute ini hanya bisa dibuka peminjam terverifikasi (middleware PastikanTerverifikasi). */
    public function ajukan(Request $request)
    {
        $pilihan = $this->alatTersedia()->orderBy('alat.nama')->get();
        $terpilih = $request->query('alat');

        return view('peminjam.ajukan', [
            'pilihan' => $pilihan,
            'terpilih' => $terpilih,
            'maksHari' => self::MAKS_HARI,
            'maksMenunggu' => self::MAKS_MENUNGGU,
            'maksPerHari' => self::MAKS_PER_HARI,
            'kuotaTerpakai' => $this->kuotaPerTanggal(auth()->id()),
        ]);
    }

    /** Rute ini hanya bisa dibuka peminjam terverifikasi (middleware PastikanTerverifikasi). */
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'alat_id' => ['required', 'exists:alat,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:50'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'alat_id.required' => 'Pilih alat yang ingin dipinjam.',
            'jumlah.required' => 'Isi jumlah unit.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'jatuh_tempo.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
            'keperluan.required' => 'Jelaskan keperluan peminjaman.',
            'keperluan.min' => 'Keperluan terlalu singkat.',
        ]);

        $mulai = Carbon::parse($data['tanggal_pinjam'])->startOfDay();
        $selesai = Carbon::parse($data['jatuh_tempo'])->endOfDay();

        if ($mulai->diffInDays($selesai->copy()->startOfDay()) + 1 > self::MAKS_HARI) {
            return back()->withInput()->withErrors(['jatuh_tempo' => 'Lama peminjaman maksimal ' . self::MAKS_HARI . ' hari.']);
        }

        $menunggu = Peminjaman::where('user_id', auth()->id())->where('status', 'menunggu')->count();
        if ($menunggu >= self::MAKS_MENUNGGU) {
            return back()->withInput()->with('error', 'Anda sudah punya ' . self::MAKS_MENUNGGU . ' pengajuan yang menunggu persetujuan. Tunggu diproses atau batalkan salah satunya.');
        }

        $alat = Alat::findOrFail($data['alat_id']);
        if ($alat->kondisi !== 'baik' || $data['jumlah'] > $alat->tersedia) {
            return back()->withInput()->withErrors(['jumlah' => 'Unit yang tersedia saat ini hanya ' . $alat->tersedia . '.']);
        }

        // Cek kuota harian dan simpan dalam satu transaksi. Baris user dikunci supaya dua permintaan
        // yang masuk bersamaan (misalnya klik ganda atau dua tab) tidak bisa sama-sama lolos.
        $pinjam = DB::transaction(function () use ($data, $mulai, $selesai, $alat) {
            User::whereKey(auth()->id())->lockForUpdate()->first();

            if ($this->kuotaTerpakai(auth()->id(), $mulai->toDateString()) >= self::MAKS_PER_HARI) {
                return null;
            }

            return Peminjaman::create([
                'user_id' => auth()->id(),
                'alat_id' => $alat->id,
                'jumlah' => $data['jumlah'],
                'tanggal_pinjam' => $mulai->toDateString(),
                'jatuh_tempo' => $selesai,
                'keperluan' => $data['keperluan'],
                'status' => 'menunggu',
            ]);
        });

        if (! $pinjam) {
            return back()->withInput()->withErrors([
                'tanggal_pinjam' => 'Anda sudah mengajukan ' . self::MAKS_PER_HARI . ' peminjaman untuk tanggal ' . $mulai->translatedFormat('j M Y') . '. Pilih tanggal pinjam lain.',
            ]);
        }

        // Kembali ke halaman ajukan: menampilkan layar "Pengajuan Terkirim"
        return redirect()->route('peminjam.ajukan')->with('berhasil', [
            'no' => $pinjam->id,
            'alat' => $alat->nama,
            'jumlah' => $data['jumlah'],
            'pinjam' => $mulai->translatedFormat('j M Y'),
            'tempo' => $selesai->translatedFormat('j M Y'),
        ]);
    }

    public function batal(Peminjaman $peminjaman)
    {
        abort_unless($peminjaman->user_id === auth()->id(), 403);

        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan yang masih menunggu yang bisa dibatalkan.');
        }

        // Pengajuan lama mungkin masih punya foto sendiri; pengajuan baru tidak (foto ada di akun).
        Storage::disk('local')->delete(array_filter([$peminjaman->foto_ktp, $peminjaman->foto_selfie]));

        $peminjaman->delete();

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }

    /** Terbuka untuk semua peminjam. */
    public function riwayat(Request $request)
    {
        $status = $request->query('status');

        $riwayat = Peminjaman::with('alat.kategori')
            ->where('user_id', auth()->id())
            ->when(in_array($status, ['menunggu', 'disetujui', 'ditolak', 'dikembalikan'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $hitung = Peminjaman::where('user_id', auth()->id())
            ->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('peminjam.riwayat', compact('riwayat', 'status', 'hitung'));
    }
}