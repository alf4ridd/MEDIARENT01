<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class KeuanganController extends Controller
{
    private const KATEGORI_BAWAAN = [
        'Denda keterlambatan', 'Donasi', 'Anggaran', 'Pembelian alat', 'Perawatan alat', 'Operasional', 'Lainnya',
    ];

    private function tgl(?string $v): ?Carbon
    {
        try {
            return $v ? Carbon::parse($v)->startOfDay() : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public function index(Request $request)
    {
        $dari = $this->tgl($request->query('dari')) ?? now()->startOfMonth()->startOfDay();
        $sampai = $this->tgl($request->query('sampai')) ?? now()->endOfMonth()->startOfDay();
        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai, $dari];
        }
        if ($dari->copy()->addYears(5)->lt($sampai)) { // batasi rentang maksimal 5 tahun
            $dari = $sampai->copy()->subYears(5);
        }

        $tipe = in_array($request->query('tipe'), ['masuk', 'keluar'], true) ? $request->query('tipe') : null;
        $q = trim((string) $request->query('q'));

        $periode = Keuangan::whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()]);

        $totalMasuk = (int) (clone $periode)->where('tipe', 'masuk')->sum('nominal');
        $totalKeluar = (int) (clone $periode)->where('tipe', 'keluar')->sum('nominal');
        $saldo = (int) Keuangan::where('tipe', 'masuk')->sum('nominal') - (int) Keuangan::where('tipe', 'keluar')->sum('nominal');

        $transaksi = (clone $periode)->with('pencatat')
            ->when($tipe, fn ($w) => $w->where('tipe', $tipe))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('kategori', 'like', "%{$q}%")
                ->orWhere('keterangan', 'like', "%{$q}%")))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        // Data grafik garis: per hari bila rentang <= 62 hari, selain itu per bulan
        $harian = $dari->diffInDays($sampai) <= 62;
        $baris = (clone $periode)->selectRaw('tanggal, tipe, SUM(nominal) as total')
            ->groupBy('tanggal', 'tipe')->toBase()->get();

        $titik = [];
        if ($harian) {
            for ($d = $dari->copy(); $d->lte($sampai); $d->addDay()) {
                $titik[$d->toDateString()] = ['label' => $d->translatedFormat('j M'), 'masuk' => 0, 'keluar' => 0];
            }
        } else {
            for ($d = $dari->copy()->startOfMonth(); $d->lte($sampai); $d->addMonth()) {
                $titik[$d->format('Y-m')] = ['label' => $d->translatedFormat('M Y'), 'masuk' => 0, 'keluar' => 0];
            }
        }
        foreach ($baris as $r) {
            $kunci = $harian ? substr((string) $r->tanggal, 0, 10) : substr((string) $r->tanggal, 0, 7);
            if (isset($titik[$kunci])) {
                $titik[$kunci][$r->tipe] += (int) $r->total;
            }
        }
        $titik = array_values($titik);

        $maxNilai = max(0, ...array_map(fn ($t) => max($t['masuk'], $t['keluar']), $titik));
        if ($maxNilai === 0) {
            $maks = 100000; // grafik kosong: skala tetap Rp 100 rb agar label sumbu rapi
        } else {
            $mag = 10 ** (strlen((string) $maxNilai) - 1);
            $maks = (int) (ceil($maxNilai / $mag) * $mag);
        }

        $kategori = collect(self::KATEGORI_BAWAAN)
            ->merge(Keuangan::query()->distinct()->orderBy('kategori')->pluck('kategori'))
            ->unique()->values();

        return view('admin.keuangan.index', compact(
            'dari', 'sampai', 'tipe', 'q', 'totalMasuk', 'totalKeluar', 'saldo',
            'transaksi', 'titik', 'maks', 'harian', 'kategori'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $data['user_id'] = auth()->id();

        Keuangan::create($data);

        return back()->with('success', 'Transaksi berhasil dicatat.');
    }

    public function update(Request $request, Keuangan $keuangan)
    {
        $keuangan->update($request->validate($this->aturan(), $this->pesan()));

        return back()->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Keuangan $keuangan)
    {
        $keuangan->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    private function aturan(): array
    {
        return [
            'tipe' => ['required', 'in:masuk,keluar'],
            'tanggal' => ['required', 'date'],
            'nominal' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'kategori' => ['required', 'string', 'max:60'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function pesan(): array
    {
        return [
            'tipe.required' => 'Pilih jenis transaksi.',
            'tanggal.required' => 'Isi tanggal transaksi.',
            'nominal.required' => 'Isi nominal.',
            'nominal.integer' => 'Nominal harus berupa angka bulat (rupiah).',
            'nominal.min' => 'Nominal minimal Rp 1.',
            'kategori.required' => 'Isi kategori transaksi.',
        ];
    }
}