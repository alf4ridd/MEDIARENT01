<?php

namespace App\Http\Middleware;

use App\Support\Denda;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Peminjam yang masih punya denda (alat terlambat atau denda belum lunas)
 * tidak boleh mengajukan peminjaman baru sampai dendanya dilunasi.
 */
class PastikanTanpaTunggakan
{
    public function handle(Request $request, Closure $next): Response
    {
        $t = Denda::tunggakan($request->user()->id);

        if ($t['ada']) {
            return redirect()->route('peminjam.pengembalian')->with(
                'error',
                'Lunasi denda ' . Denda::rupiah($t['total']) . ' dulu sebelum mengajukan peminjaman baru. '
                . 'Bayar langsung di tempat peminjaman alat.'
            );
        }

        return $next($request);
    }
}