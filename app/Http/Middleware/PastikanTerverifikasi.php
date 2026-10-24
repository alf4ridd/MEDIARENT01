<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hanya peminjam yang akunnya sudah disetujui admin yang boleh lewat.
 * Selain itu dialihkan ke halaman verifikasi dengan pesan sesuai statusnya.
 */
class PastikanTerverifikasi
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->sudahTerverifikasi()) {
            return $next($request);
        }

        $pesan = match ($user?->verifikasi_status) {
            'menunggu' => 'Verifikasi Anda masih diperiksa admin. Pengajuan peminjaman bisa dibuat setelah disetujui.',
            'ditolak' => 'Verifikasi Anda ditolak. Kirim ulang verifikasi untuk melanjutkan.',
            default => 'Verifikasi akun diperlukan sebelum mengajukan peminjaman.',
        };

        return redirect()->route('peminjam.verifikasi')->with('error', $pesan);
    }
}