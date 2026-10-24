<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Throwable;

class PetugasLog
{
    /** aksi => [label, ikon, warna] */
    public const AKSI = [
        'setujui'      => ['Persetujuan',    'check',    '#059669'],
        'tolak'        => ['Penolakan',      'x',        '#dc2626'],
        'pengembalian' => ['Pengembalian',   'undo',     '#0891b2'],
        'ekspor'       => ['Ekspor laporan', 'download', '#c026d3'],
        'profil'       => ['Profil',         'user',     '#6d28d9'],
        'password'     => ['Kata sandi',     'lock',     '#475569'],
        'kendala'      => ['Kendala',        'life',     '#e11d48'],
    ];

    /** Catat aktivitas. Gagal mencatat tidak boleh merusak proses utama. */
    public static function catat(string $aksi, string $deskripsi, ?string $subjekTipe = null, ?int $subjekId = null): void
    {
        try {
            DB::table('petugas_log')->insert([
                'user_id'     => auth()->id(),
                'aksi'        => $aksi,
                'deskripsi'   => mb_substr($deskripsi, 0, 500),
                'subjek_tipe' => $subjekTipe,
                'subjek_id'   => $subjekId,
                'ip'          => request()->ip(),
                'user_agent'  => mb_substr((string) request()->userAgent(), 0, 255),
                'created_at'  => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}