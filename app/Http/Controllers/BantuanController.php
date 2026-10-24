<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BantuanController extends Controller
{
    /**
     * Menampilkan FAQ dan informasi kontak petugas.
     */
    public function index(Request $request)
    {
        $wa = preg_replace(
            '/\D+/',
            '',
            (string) config('bantuan.whatsapp')
        );

        // Ubah format nomor lokal 08... menjadi 628...
        if ($wa !== '' && str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        return view('peminjam.bantuan', [
            'user' => $request->user(),
            'wa' => $wa !== '' ? $wa : null,
            'email' => config('bantuan.email') ?: null,
            'jam' => config('bantuan.jam'),
        ]);
    }
}