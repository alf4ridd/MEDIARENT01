<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Foto verifikasi yang ditampilkan dari halaman pengajuan.
 * Pengajuan lama punya foto sendiri; pengajuan baru memakai foto akun
 * (users.verifikasi_ktp / verifikasi_selfie).
 */
class VerifikasiFotoController extends Controller
{
    /** GET /peminjam/peminjaman/{peminjaman}/foto/{jenis}: hanya pemilik pengajuan. */
    public function peminjam(Request $request, Peminjaman $peminjaman, string $jenis)
    {
        abort_unless($peminjaman->user_id === $request->user()->id, 403);

        return $this->kirim($peminjaman, $jenis);
    }

    /** GET /admin/peminjaman/{peminjaman}/foto/{jenis}: rute sudah dibatasi role admin. */
    public function admin(Peminjaman $peminjaman, string $jenis)
    {
        return $this->kirim($peminjaman, $jenis);
    }

    private function kirim(Peminjaman $peminjaman, string $jenis)
    {
        $disk = Storage::disk('local');

        // 1) Foto lama yang menempel di pengajuan
        $path = $jenis === 'ktp' ? $peminjaman->foto_ktp : $peminjaman->foto_selfie;

        // 2) Bila tidak ada, pakai foto verifikasi akun pemiliknya
        if (! $path || ! $disk->exists($path)) {
            $pemilik = User::find($peminjaman->user_id);
            $path = $pemilik?->fotoVerifikasi($jenis);
        }

        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}