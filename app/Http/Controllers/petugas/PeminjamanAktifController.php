<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Petugas\Concerns\QueryPeminjaman;
use Illuminate\Http\Request;

class PeminjamanAktifController extends Controller
{
    use QueryPeminjaman;

    public function index(Request $request)
    {
        $filter = $request->query('filter'); // terlambat | hari-ini
        $cari = trim((string) $request->query('q'));

        $daftar = $this->aktifQuery()
            ->when($filter === 'terlambat', fn ($q) => $q->where('p.jatuh_tempo', '<', now()))
            ->when($filter === 'hari-ini', fn ($q) => $q->whereDate('p.jatuh_tempo', today()))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($w) use ($cari) {
                    $w->where('u.name', 'like', "%{$cari}%")
                      ->orWhere('a.nama', 'like', "%{$cari}%");
                });
            })
            ->orderBy('p.jatuh_tempo')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.aktif.index', compact('daftar', 'filter', 'cari'));
    }
}