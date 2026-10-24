<?php

namespace App\Http\Controllers\Petugas\Concerns;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

trait QueryPeminjaman
{
    /**
     * Query dasar peminjaman + nama peminjam + data alat.
     * Memakai query builder agar tidak bergantung pada relasi model.
     */
    protected function peminjamanQuery(): Builder
    {
        return DB::table('peminjaman as p')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('alat as a', 'a.id', '=', 'p.alat_id')
            ->select(
                'p.*',
                'u.name as peminjam_nama',
                'u.email as peminjam_email',
                'a.nama as alat_nama',
                'a.stok as alat_stok'
            );
    }

    /** Peminjaman yang sedang berjalan (disetujui, belum kembali). */
    protected function aktifQuery(): Builder
    {
        return $this->peminjamanQuery()
            ->where('p.status', 'disetujui')
            ->whereNull('p.dikembalikan_pada');
    }
}