<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /** Batas percobaan login gagal per akun + IP, dalam 60 detik. */
    private const MAKS_PERCOBAAN = 5;
    private const JEDA_DETIK = 60;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required'    => 'Email atau nama pengguna wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Pembatasan percobaan: kunci per kombinasi input login + IP
        $kunci = Str::transliterate(Str::lower($request->login) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            $detik = RateLimiter::availableIn($kunci);

            return back()
                ->withErrors(['credentials' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$detik} detik."])
                ->onlyInput('login');
        }

        // Satu kolom input dipakai untuk email atau username
        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $request->login, 'password' => $request->password], $request->boolean('remember'))) {
            RateLimiter::clear($kunci);
            $request->session()->regenerate();

            return redirect()->intended(self::homeFor($request->user()))
                ->with('success', 'Selamat datang kembali, ' . $request->user()->name . '.');
        }

        RateLimiter::hit($kunci, self::JEDA_DETIK);

        // Pesan sengaja umum: tidak membocorkan apakah akunnya ada atau tidak
        return back()
            ->withErrors(['credentials' => 'Email, nama pengguna, atau kata sandi salah.'])
            ->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Kamu telah keluar dari akun dengan aman.');
    }

    /** Tujuan setelah login, sesuai peran. */
    public static function homeFor(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            default => route('dashboard'),
        };
    }
}