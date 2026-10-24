<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Petugas\Concerns\QueryPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    use QueryPeminjaman;

    public function index(Request $request)
    {
        $status = $request->query('status');
        $cari = trim((string) $request->query('q'));

        $daftar = $this->peminjamanQuery()
            ->when(in_array($status, ['menunggu', 'disetujui', 'ditolak', 'dikembalikan'], true),
                fn ($q) => $q->where('p.status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($w) use ($cari) {
                    $w->where('u.name', 'like', "%{$cari}%")
                      ->orWhere('a.nama', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('p.created_at')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.pengajuan.index', compact('daftar', 'status', 'cari'));
    }

    public function show(int $id)
    {
        $p = $this->peminjamanQuery()->where('p.id', $id)->first();
        abort_if(! $p, 404);

        $pengembalian = DB::table('pengembalian')->where('peminjaman_id', $id)->first();

        return view('petugas.pengajuan.show', compact('p', 'pengembalian'));
    }
}