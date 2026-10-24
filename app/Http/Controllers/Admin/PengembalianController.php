<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Support\Denda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengembalianController extends Controller
{
    /** Denda keterlambatan per hari (rupiah). Ubah tarif di App\Support\Denda::PER_HARI. */
    public const DENDA_PER_HARI = Denda::PER_HARI;

    /**
     * Daftar peminjaman: sedang dipinjam, sudah dikembalikan, denda belum lunas, atau semuanya.
     * Halaman ini diambil ulang otomatis oleh JavaScript (real time).
     */
    public function index(Request $request)
    {
        $status = in_array($request->status, ['disetujui', 'dikembalikan', 'denda', 'semua'], true)
            ? $request->status
            : 'disetujui';

        $query = Peminjaman::with(['user', 'alat', 'pengembalian'])
            ->when($status === 'denda',
                fn ($q) => $q->where('status', 'dikembalikan')
                    ->whereHas('pengembalian', fn ($r) => $r->where('status_denda', Pengembalian::BELUM_LUNAS)),
                fn ($q) => $q->whereIn('status', $status === 'semua' ? ['disetujui', 'dikembalikan'] : [$status]))
            ->when($request->q, fn ($q, $s) => $q->whereHas('user', fn ($u) => $u->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('username', 'like', "%{$s}%"))))
            ->when($status === 'disetujui' && $request->filter === 'terlambat', fn ($q) => $q
                ->where('jatuh_tempo', '<', now()));

        $query = match ($status) {
            'disetujui'    => $query->orderBy('jatuh_tempo'),
            'dikembalikan',
            'denda'        => $query->orderByDesc('dikembalikan_pada')->orderByDesc('id'),
            default        => $query->orderByDesc('id'),
        };

        $peminjaman = $query->paginate(10)->withQueryString()
            ->through(fn ($p) => $p->status === 'disetujui' ? $this->hitung($p) : $p);

        return response()->view('admin.pengembalian.index', [
            'peminjaman'      => $peminjaman,
            'status'          => $status,
            'totalDipinjam'   => Peminjaman::where('status', 'disetujui')->count(),
            'totalTerlambat'  => Peminjaman::where('status', 'disetujui')->where('jatuh_tempo', '<', now())->count(),
            'totalSelesai'    => Peminjaman::where('status', 'dikembalikan')->count(),
            'totalDendaBelum' => Pengembalian::where('status_denda', Pengembalian::BELUM_LUNAS)->count(),
            'nilaiDendaBelum' => (int) Pengembalian::where('status_denda', Pengembalian::BELUM_LUNAS)->sum('total_denda'),
            'tarif'           => self::DENDA_PER_HARI,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /** Halaman ubah status: catat pengembalian, atau ubah data pengembalian yang sudah ada. */
    public function show(Peminjaman $peminjaman)
    {
        if (! in_array($peminjaman->status, ['disetujui', 'dikembalikan'], true)) {
            return redirect()->route('admin.pengembalian.index')
                ->with('error', 'Peminjaman ini belum berstatus dipinjam, jadi belum bisa diproses.');
        }

        $peminjaman->load(['user', 'alat', 'pengembalian']);
        $this->hitung($peminjaman);

        $pg      = $peminjaman->pengembalian;
        $selesai = $peminjaman->status === 'dikembalikan';

        if ($selesai) {
            $hariTelat  = (int) ($pg->hari_terlambat ?? $this->hariTerlambat($peminjaman, $this->tglKembali($peminjaman)));
            $dendaTelat = (int) ($pg->denda_keterlambatan ?? $hariTelat * self::DENDA_PER_HARI);
        } else {
            $hariTelat  = $peminjaman->telat_hari;
            $dendaTelat = $peminjaman->telat_denda;
        }

        return view('admin.pengembalian.show', [
            'peminjaman'   => $peminjaman,
            'pengembalian' => $pg,
            'selesai'      => $selesai,
            'hariTelat'    => $hariTelat,
            'dendaTelat'   => $dendaTelat,
            'kondisi'      => Pengembalian::KONDISI,
            'tarif'        => self::DENDA_PER_HARI,
        ]);
    }

    /**
     * Simpan perubahan dari halaman ubah status:
     *   Dipinjam     -> Dikembalikan : catat pengembalian baru
     *   Dikembalikan -> Dikembalikan : ubah kondisi / denda kerusakan / catatan
     *   Dikembalikan -> Dipinjam     : batalkan pengembalian
     */
    public function proses(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'status'               => ['nullable', Rule::in(['disetujui', 'dikembalikan'])],
            'kondisi_kembali'      => ['required_unless:status,disetujui', 'nullable', Rule::in(array_keys(Pengembalian::KONDISI))],
            'denda_kerusakan'      => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'catatan_pengembalian' => ['nullable', 'string', 'max:1000'],
            'bayar_langsung'       => ['nullable', 'boolean'],
        ], [
            'kondisi_kembali.required_unless' => 'Kondisi alat saat dikembalikan wajib dipilih.',
            'denda_kerusakan.integer'         => 'Denda kerusakan harus berupa angka.',
            'denda_kerusakan.min'             => 'Denda kerusakan tidak boleh negatif.',
        ]);

        $target = $data['status'] ?? 'dikembalikan';

        $hasil = DB::transaction(function () use ($peminjaman, $data, $target) {
            // Kunci baris agar tidak diproses dua kali
            $p = Peminjaman::lockForUpdate()->find($peminjaman->id);

            if (! $p || ! in_array($p->status, ['disetujui', 'dikembalikan'], true)) {
                return ['jenis' => 'gagal'];
            }

            if ($p->status === 'disetujui') {
                if ($target === 'disetujui') {
                    return ['jenis' => 'sama'];
                }
                if ($p->pengembalian()->exists()) {
                    return ['jenis' => 'gagal'];
                }

                return ['jenis' => 'catat'] + $this->catat($p, $data);
            }

            if ($target === 'disetujui') {
                return ['jenis' => 'buka', 'hasil' => $this->bukaKembali($p)];
            }

            return ['jenis' => 'ubah'] + $this->ubahCatatan($p, $data);
        });

        $rupiah = fn (int $n) => 'Rp ' . number_format($n, 0, ',', '.');

        switch ($hasil['jenis']) {
            case 'catat':
                $pesan = 'Pengembalian berhasil dicatat.';
                if ($hasil['total'] > 0) {
                    $pesan .= ' Total denda: ' . $rupiah($hasil['total'])
                        . ($hasil['hari'] > 0 ? " (terlambat {$hasil['hari']} hari)." : '.');
                    $pesan .= $hasil['lunas']
                        ? ' Denda sudah dibayar langsung.'
                        : ' Denda belum dibayar. Klik "Tandai lunas" setelah peminjam membayar; sebelum itu peminjam belum bisa mengajukan peminjaman baru.';
                }

                return redirect()->route('admin.pengembalian.index', [
                    'status' => ($hasil['total'] > 0 && ! $hasil['lunas']) ? 'denda' : 'dikembalikan',
                ])->with('success', $pesan);

            case 'ubah':
                return redirect()->route('admin.pengembalian.index', ['status' => 'dikembalikan'])
                    ->with('success', 'Data pengembalian diperbarui. Total denda: ' . $rupiah($hasil['total']) . '.');

            case 'buka':
                if ($hasil['hasil'] === 'stok') {
                    return back()->with('error', 'Status tidak bisa diubah karena stok alat ini sudah dipakai peminjaman lain.');
                }

                return redirect()->route('admin.pengembalian.index')
                    ->with('success', 'Status diubah kembali menjadi Dipinjam. Catatan pengembalian dihapus.');

            case 'sama':
                return redirect()->route('admin.pengembalian.index')
                    ->with('success', 'Status tidak berubah, peminjaman masih berstatus Dipinjam.');

            default:
                return redirect()->route('admin.pengembalian.index')
                    ->with('error', 'Peminjaman ini tidak berstatus dipinjam atau dikembalikan.');
        }
    }

    /** Dikembalikan -> Dipinjam (tombol cepat, tanpa membuka halaman ubah). */
    public function batal(Peminjaman $peminjaman)
    {
        $hasil = DB::transaction(function () use ($peminjaman) {
            $p = Peminjaman::lockForUpdate()->find($peminjaman->id);

            return ($p && $p->status === 'dikembalikan') ? $this->bukaKembali($p) : 'status';
        });

        return match ($hasil) {
            'ok'    => redirect()->route('admin.pengembalian.index', ['status' => 'dikembalikan'])
                ->with('success', 'Status diubah kembali menjadi Dipinjam. Catatan pengembalian dihapus.'),
            'stok'  => back()->with('error', 'Status tidak bisa diubah karena stok alat ini sudah dipakai peminjaman lain.'),
            default => back()->with('error', 'Peminjaman ini tidak berstatus dikembalikan.'),
        };
    }

    /**
     * Tandai denda sudah dibayar. Setelah lunas, peminjam tidak lagi diblokir
     * dan bisa mengajukan peminjaman baru.
     */
    public function lunas(Peminjaman $peminjaman)
    {
        $pg = $peminjaman->pengembalian;

        if (! $pg || ! $pg->belumLunas()) {
            return back()->with('error', 'Denda ini sudah lunas atau tidak ditemukan.');
        }

        $pg->update([
            'status_denda'  => Pengembalian::LUNAS,
            'dilunasi_pada' => now(),
            'dilunasi_oleh' => auth()->id(),
        ]);

        $nama = $peminjaman->user->name ?? 'peminjam';

        return back()->with('success', 'Denda ' . Denda::rupiah((int) $pg->total_denda) . " atas nama {$nama} ditandai lunas. Peminjam sudah bisa mengajukan peminjaman lagi.");
    }

    /** Batalkan status lunas (misalnya salah klik): denda kembali menjadi belum lunas. */
    public function batalLunas(Peminjaman $peminjaman)
    {
        $pg = $peminjaman->pengembalian;

        if (! $pg || $pg->status_denda !== Pengembalian::LUNAS || (int) $pg->total_denda <= 0) {
            return back()->with('error', 'Denda ini tidak berstatus lunas.');
        }

        $pg->update([
            'status_denda'  => Pengembalian::BELUM_LUNAS,
            'dilunasi_pada' => null,
            'dilunasi_oleh' => null,
        ]);

        return back()->with('success', 'Status lunas dibatalkan. Denda kembali berstatus belum lunas dan peminjam diblokir dari pengajuan baru.');
    }

    /* ------------------------------------------------------------------ */

    /** Catat pengembalian baru (di dalam transaksi). */
    private function catat(Peminjaman $p, array $data): array
    {
        $hari       = $this->hariTerlambat($p);
        $dendaTelat = $hari * self::DENDA_PER_HARI;
        $dendaRusak = (int) ($data['denda_kerusakan'] ?? 0);
        $total      = $dendaTelat + $dendaRusak;
        $lunas      = $total > 0 && ! empty($data['bayar_langsung']);
        $sekarang   = now();

        Pengembalian::create([
            'peminjaman_id'       => $p->id,
            'petugas_id'          => auth()->id(),
            'tanggal_kembali'     => $sekarang,
            'kondisi_kembali'     => $data['kondisi_kembali'],
            'catatan'             => $data['catatan_pengembalian'] ?? null,
            'hari_terlambat'      => $hari,
            'denda_keterlambatan' => $dendaTelat,
            'denda_kerusakan'     => $dendaRusak,
            'total_denda'         => $total,
            'status_denda'        => $total <= 0
                ? Pengembalian::TANPA_DENDA
                : ($lunas ? Pengembalian::LUNAS : Pengembalian::BELUM_LUNAS),
            'dilunasi_pada'       => $lunas ? $sekarang : null,
            'dilunasi_oleh'       => $lunas ? auth()->id() : null,
        ]);

        // Stok tersedia dihitung dari peminjaman berstatus "disetujui",
        // jadi mengubah status ke "dikembalikan" sudah otomatis mengembalikan stok.
        $p->forceFill([
            'status'            => 'dikembalikan',
            'dikembalikan_pada' => $sekarang,
        ])->save();

        // Rusak berat: unit tidak bisa dipinjam lagi, jadi total stok dikurangi.
        if ($data['kondisi_kembali'] === 'rusak_berat') {
            $this->ubahStok($p, -max(1, (int) $p->jumlah));
        }

        return ['hari' => $hari, 'total' => $total, 'lunas' => $lunas];
    }

    /** Ubah data pengembalian yang sudah tercatat (atau buat bila belum ada catatannya). */
    private function ubahCatatan(Peminjaman $p, array $data): array
    {
        $pg         = $p->pengembalian;
        $tgl        = $this->tglKembali($p);
        $hari       = $pg ? (int) $pg->hari_terlambat : $this->hariTerlambat($p, $tgl);
        $dendaTelat = $pg ? (int) $pg->denda_keterlambatan : $hari * self::DENDA_PER_HARI;
        $dendaRusak = (int) ($data['denda_kerusakan'] ?? 0);

        // Stok menyesuaikan bila kondisi berubah dari/ke "rusak berat"
        $lama = $pg && $pg->kondisi_kembali === 'rusak_berat';
        $baru = $data['kondisi_kembali'] === 'rusak_berat';
        if ($lama !== $baru) {
            $this->ubahStok($p, ($baru ? -1 : 1) * max(1, (int) $p->jumlah));
        }

        $total = $dendaTelat + $dendaRusak;

        $nilai = [
            'kondisi_kembali' => $data['kondisi_kembali'],
            'catatan'         => $data['catatan_pengembalian'] ?? null,
            'denda_kerusakan' => $dendaRusak,
            'total_denda'     => $total,
        ];

        // Denda yang sudah lunas tetap lunas selama totalnya tidak bertambah.
        $status = Pengembalian::tentukanStatus($total, $pg);
        $nilai['status_denda'] = $status;
        if ($status !== Pengembalian::LUNAS) {
            $nilai['dilunasi_pada'] = null;
            $nilai['dilunasi_oleh'] = null;
        }

        if ($pg) {
            $pg->update($nilai);
        } else {
            Pengembalian::create($nilai + [
                'peminjaman_id'       => $p->id,
                'petugas_id'          => auth()->id(),
                'tanggal_kembali'     => $tgl,
                'hari_terlambat'      => $hari,
                'denda_keterlambatan' => $dendaTelat,
            ]);
        }

        return ['total' => $total];
    }

    /**
     * Dikembalikan -> Dipinjam. Catatan pengembalian dihapus, stok dipulihkan
     * bila sebelumnya rusak berat. Mengembalikan 'ok' atau 'stok' (unit sudah tidak ada).
     */
    private function bukaKembali(Peminjaman $p): string
    {
        $pg         = $p->pengembalian;
        $rusakBerat = $pg && $pg->kondisi_kembali === 'rusak_berat';
        $jumlah     = max(1, (int) $p->jumlah);

        $alat = Alat::lockForUpdate()->find($p->alat_id);
        if ($alat) {
            $stok     = $alat->stok + ($rusakBerat ? $jumlah : 0);
            $dipinjam = (int) Peminjaman::where('alat_id', $p->alat_id)
                ->where('status', 'disetujui')->sum('jumlah');

            // Pastikan unitnya memang masih ada untuk dipinjam lagi
            if ($stok - $dipinjam < $jumlah) {
                return 'stok';
            }
            if ($rusakBerat) {
                $alat->update(['stok' => $stok]);
            }
        }

        $pg?->delete();
        $p->forceFill(['status' => 'disetujui', 'dikembalikan_pada' => null])->save();

        return 'ok';
    }

    /** Tambah/kurangi total stok alat. */
    private function ubahStok(Peminjaman $p, int $selisih): void
    {
        $alat = Alat::lockForUpdate()->find($p->alat_id);
        if ($alat) {
            $alat->update(['stok' => max(0, $alat->stok + $selisih)]);
        }
    }

    private function tglKembali(Peminjaman $p): Carbon
    {
        return $p->dikembalikan_pada ? Carbon::parse($p->dikembalikan_pada) : now();
    }

    /** Jumlah hari terlambat sampai tanggal tertentu (default hari ini); 0 jika tidak telat. */
    private function hariTerlambat(Peminjaman $p, ?Carbon $sampai = null): int
    {
        if (! $p->jatuh_tempo) {
            return 0;
        }

        $jatuhTempo = Carbon::parse($p->jatuh_tempo)->startOfDay();
        $sampai     = ($sampai ?? now())->copy()->startOfDay();

        return max(0, (int) $jatuhTempo->diffInDays($sampai, false));
    }

    /** Tambahkan atribut tampilan (tidak disimpan ke database). */
    private function hitung(Peminjaman $p): Peminjaman
    {
        $hari = $this->hariTerlambat($p);

        $p->telat_hari  = $hari;
        $p->telat_denda = $hari * self::DENDA_PER_HARI;

        return $p;
    }
}