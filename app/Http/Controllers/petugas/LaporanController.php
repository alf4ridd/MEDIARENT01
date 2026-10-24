<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Support\PetugasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        $pinjam = DB::table('peminjaman')->whereBetween('tanggal_pinjam', [$dari, $sampai]);

        $ringkasan = [
            'peminjaman' => (clone $pinjam)->whereIn('status', ['disetujui', 'dikembalikan'])->count(),
            'ditolak' => (clone $pinjam)->where('status', 'ditolak')->count(),
            'pengembalian' => DB::table('pengembalian')
                ->whereBetween('tanggal_kembali', [$dari.' 00:00:00', $sampai.' 23:59:59'])->count(),
            'terlambat' => DB::table('pengembalian')
                ->whereBetween('tanggal_kembali', [$dari.' 00:00:00', $sampai.' 23:59:59'])
                ->where('hari_terlambat', '>', 0)->count(),
            'denda' => (int) DB::table('pengembalian')
                ->whereBetween('tanggal_kembali', [$dari.' 00:00:00', $sampai.' 23:59:59'])
                ->sum('total_denda'),
        ];

        $baris = $this->baris($dari, $sampai)->paginate(15)->withQueryString();

        return view('petugas.laporan.index', compact('ringkasan', 'baris', 'dari', 'sampai'));
    }

    public function ekspor(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);
        $data = $this->baris($dari, $sampai)->get();

        $nama = "laporan-peminjaman_{$dari}_{$sampai}.csv";

        PetugasLog::catat(
            'ekspor',
            "Mengekspor laporan {$dari} s/d {$sampai} ({$data->count()} baris)",
            'laporan',
            null
        );

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Tanggal Pinjam', 'Peminjam', 'Alat', 'Jumlah', 'Jatuh Tempo',
                'Tanggal Kembali', 'Status', 'Hari Terlambat', 'Total Denda']);
            foreach ($data as $r) {
                fputcsv($out, [$r->tanggal_pinjam, $r->peminjam_nama, $r->alat_nama, $r->jumlah,
                    $r->jatuh_tempo, $r->tanggal_kembali, $r->status,
                    $r->hari_terlambat ?? 0, $r->total_denda ?? 0]);
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function periode(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        return [
            $request->query('dari', now()->startOfMonth()->toDateString()),
            $request->query('sampai', now()->toDateString()),
        ];
    }

    private function baris(string $dari, string $sampai)
    {
        return DB::table('peminjaman as p')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('alat as a', 'a.id', '=', 'p.alat_id')
            ->leftJoin('pengembalian as r', 'r.peminjaman_id', '=', 'p.id')
            ->whereBetween('p.tanggal_pinjam', [$dari, $sampai])
            ->select('p.tanggal_pinjam', 'p.jumlah', 'p.jatuh_tempo', 'p.status',
                'u.name as peminjam_nama', 'a.nama as alat_nama',
                'r.tanggal_kembali', 'r.hari_terlambat', 'r.total_denda')
            ->orderByDesc('p.tanggal_pinjam')
            ->orderByDesc('p.id');
    }
}