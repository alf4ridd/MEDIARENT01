<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Petugas\Concerns\QueryPeminjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    use QueryPeminjaman;

    public function index()
    {
        $aktifBase = fn () => DB::table('peminjaman')
            ->where('status', 'disetujui')
            ->whereNull('dikembalikan_pada');

        $stat = [
            'menunggu' => DB::table('peminjaman')->where('status', 'menunggu')->count(),
            'aktif' => $aktifBase()->count(),
            'jatuh_tempo_hari_ini' => $aktifBase()->whereDate('jatuh_tempo', today())->count(),
            'terlambat' => $aktifBase()->where('jatuh_tempo', '<', now())->count(),
        ];

        $terbaru = $this->peminjamanQuery()
            ->orderByDesc('p.created_at')
            ->limit(6)
            ->get();

        $segera = $this->aktifQuery()
            ->orderBy('p.jatuh_tempo')
            ->limit(6)
            ->get();

        // Grafik: jumlah pengajuan masuk per hari selama 7 hari terakhir
        $perHari = DB::table('peminjaman')
            ->selectRaw('DATE(created_at) as tgl, COUNT(*) as total')
            ->where('created_at', '>=', today()->subDays(6)->startOfDay())
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $grafik = collect(range(6, 0))->map(function ($mundur) use ($perHari) {
            $hari = today()->subDays($mundur);

            return [
                'label' => $hari->translatedFormat('D'),
                'tanggal' => $hari->translatedFormat('d M'),
                'total' => (int) ($perHari[$hari->toDateString()] ?? 0),
                'hari_ini' => $hari->isToday(),
            ];
        });

        $grafikMaks = max(1, (int) $grafik->max('total'));
        $grafikTotal = (int) $grafik->sum('total');

        // Aktivitas terbaru petugas yang sedang login
        $aktivitas = collect();
        if (Schema::hasTable('petugas_log')) {
            $q = DB::table('petugas_log')->orderByDesc('id')->limit(6);

            foreach (['user_id', 'petugas_id'] as $kolom) {
                if (Schema::hasColumn('petugas_log', $kolom)) {
                    $q->where($kolom, auth()->id());
                    break;
                }
            }

            $aktivitas = $q->get();
        }

        return view('petugas.dashboard', compact(
            'stat', 'terbaru', 'segera', 'grafik', 'grafikMaks', 'grafikTotal', 'aktivitas'
        ));
    }
}