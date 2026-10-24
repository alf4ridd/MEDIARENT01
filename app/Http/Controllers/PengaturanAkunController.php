<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PengaturanAkunController extends Controller
{
    /**
     * Menampilkan halaman pengaturan akun.
     */
    public function show(Request $request)
    {
        $user = $request->user();

        return view('peminjam.pengaturan', [
            'user' => $user,
            'punyaSandi' => filled($user->password),
        ]);
    }

    /**
     * Membuat atau mengganti kata sandi.
     */
    public function password(Request $request)
    {
        $user = $request->user();

        $aturan = [
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
        ];

        if (filled($user->password)) {
            $aturan['current_password'] = [
                'required',
                'current_password',
            ];
        }

        $request->validate($aturan, [
            'current_password.required' =>
                'Isi kata sandi saat ini.',
            'current_password.current_password' =>
                'Kata sandi saat ini tidak cocok.',
            'password.required' =>
                'Isi kata sandi baru.',
            'password.confirmed' =>
                'Konfirmasi kata sandi tidak sama.',
            'password.min' =>
                'Kata sandi baru minimal 8 karakter.',
            'password.letters' =>
                'Kata sandi baru harus memuat huruf.',
            'password.numbers' =>
                'Kata sandi baru harus memuat angka.',
        ]);

        $user->forceFill([
            'password' => Hash::make($request->input('password')),
        ])->save();

        return redirect()
            ->route('peminjam.pengaturan')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}