<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $total = (int) Alat::sum('stok');
        $stokBaik = (int) Alat::where('kondisi', 'baik')->sum('stok');
        $perawatan = (int) Alat::where('kondisi', '!=', 'baik')->sum('stok');

        $dipinjam = (int) Peminjaman::where('status', 'disetujui')
            ->whereHas('alat', fn ($q) => $q->where('kondisi', 'baik'))
            ->sum('jumlah');
        $tersedia = max(0, $stokBaik - $dipinjam);

        $aktif = Peminjaman::where('status', 'disetujui');
        $pinjamanAktif = (clone $aktif)->count();
        $terlambat = (clone $aktif)->where('jatuh_tempo', '<', now())->count();
        $jatuhTempoHariIni = (clone $aktif)->whereBetween('jatuh_tempo', [now(), now()->endOfDay()])->count();

        // Tren 7 hari terakhir
        $tren = [];
        foreach (range(6, 0) as $i) {
            $d = Carbon::today()->subDays($i);
            $tren[] = [
                'label' => $d->translatedFormat('j M'),
                'today' => $i === 0,
                'pinjam' => Peminjaman::whereDate('tanggal_pinjam', $d)->count(),
                'kembali' => Peminjaman::whereDate('dikembalikan_pada', $d)->count(),
            ];
        }
        $totalMinggu = array_sum(array_column($tren, 'pinjam'));
        $totalLalu = Peminjaman::whereBetween('tanggal_pinjam', [Carbon::today()->subDays(13), Carbon::today()->subDays(7)])->count();
        $persen = $totalLalu > 0 ? round(($totalMinggu - $totalLalu) / $totalLalu * 100, 1) : null;
        $maxTren = max(5, (int) (ceil(max(array_map(fn ($t) => max($t['pinjam'], $t['kembali']), $tren)) / 5) * 5));

        // Ketersediaan per kategori (hanya alat berkondisi baik)
        $pinjamPerKategori = Peminjaman::where('peminjaman.status', 'disetujui')
            ->join('alat', 'alat.id', '=', 'peminjaman.alat_id')
            ->where('alat.kondisi', 'baik')
            ->selectRaw('alat.kategori_id as kid, SUM(peminjaman.jumlah) as n')
            ->groupBy('alat.kategori_id')->pluck('n', 'kid');

        $kategori = Alat::where('alat.kondisi', 'baik')
            ->join('kategori', 'kategori.id', '=', 'alat.kategori_id')
            ->selectRaw('kategori.id as kid, kategori.nama as kategori, SUM(alat.stok) as total')
            ->groupBy('kategori.id', 'kategori.nama')
            ->orderBy('kategori.nama')
            ->toBase()
            ->get()
            ->map(function ($k) use ($pinjamPerKategori) {
                $k->tersedia = max(0, (int) $k->total - (int) ($pinjamPerKategori[$k->kid] ?? 0));

                return $k;
            });

        $menunggu = Peminjaman::with(['user', 'alat.kategori'])->where('status', 'menunggu')->latest()->take(5)->get();
        $jumlahMenunggu = Peminjaman::where('status', 'menunggu')->count();

        $pengingat = Peminjaman::with(['user', 'alat'])->where('status', 'disetujui')
            ->where('jatuh_tempo', '<=', now()->endOfDay())->orderBy('jatuh_tempo')->take(3)->get();

        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

        return view('admin.dashboard', compact(
            'total', 'tersedia', 'dipinjam', 'perawatan', 'pinjamanAktif', 'terlambat', 'jatuhTempoHariIni',
            'tren', 'totalMinggu', 'persen', 'maxTren', 'kategori', 'menunggu', 'jumlahMenunggu', 'pengingat', 'sapaan'
        ));
    }
}