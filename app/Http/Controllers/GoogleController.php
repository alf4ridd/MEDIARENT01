<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            // Catat penyebab aslinya di storage/logs/laravel.log
            Log::error('Login Google gagal: ' . get_class($e) . ' - ' . $e->getMessage());

            $pesan = 'Login dengan Google gagal. Silakan coba lagi.';

            // Saat APP_DEBUG=true (lokal), tampilkan penyebabnya di halaman login
            if (config('app.debug')) {
                $pesan .= ' [' . class_basename($e) . ': ' . Str::limit($e->getMessage(), 200) . ']';
            }

            return $this->gagal($pesan);
        }

        $email = Str::lower((string) $google->getEmail());

        // Hanya terima akun Google yang emailnya sudah diverifikasi oleh Google
        $emailTerverifikasi = filter_var(
            data_get($google->user, 'email_verified', true),
            FILTER_VALIDATE_BOOLEAN
        );

        if ($email === '' || ! $emailTerverifikasi) {
            return $this->gagal('Email akun Google ini belum terverifikasi, jadi tidak bisa dipakai untuk masuk.');
        }

        // 1. Cari berdasarkan google_id, lalu berdasarkan email
        $user = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $email)->first();

        $baru = false;

        if ($user) {
            // Email ini sudah ditautkan ke akun Google yang lain: tolak
            if ($user->google_id && $user->google_id !== $google->getId()) {
                return $this->gagal('Email ini sudah tertaut dengan akun Google yang berbeda.');
            }

            // Akun lama (daftar manual): tautkan ke Google.
            // email_verified_at TIDAK diisi di sini: akun yang belum terverifikasi
            // harus memasukkan kode verifikasi dari email.
            $user->forceFill([
                'google_id' => $google->getId(),
                'avatar'    => $google->getAvatar(),
            ])->save();
        } else {
            // 2. Akun baru. Email belum terverifikasi: wajib memasukkan kode dari email.
            $baru = true;
            $user = new User();
            $user->forceFill([
                'name'              => $google->getName() ?: Str::before($email, '@'),
                'email'             => $email,
                'username'          => $this->buatUsername($email),
                'google_id'         => $google->getId(),
                'avatar'            => $google->getAvatar(),
                'password'          => Hash::make(Str::random(32)),
                'role'              => 'peminjam',
                'verifikasi_status' => 'belum',
                'email_verified_at' => null,
            ])->save();
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        // Email belum diverifikasi: kirim kode 6 digit lalu arahkan ke halaman input kode.
        if (! $user->hasVerifiedEmail()) {
            $terkirim = true;

            // Akun baru selalu dikirimi kode. Akun lama hanya bila jeda kirim ulang sudah lewat,
            // supaya login Google berulang tidak membanjiri inbox.
            if ($baru || $user->sisaJedaKirimUlang() === 0) {
                $terkirim = $user->sendEmailVerificationNotification();
            }

            $arah = redirect()->route('verification.notice');

            // Bila email gagal terkirim, user tetap masuk ke halaman kode dengan pesan ramah.
            return $terkirim
                ? $arah->with('status', 'kode-dikirim')
                : $arah->withErrors(['kode' => User::PESAN_EMAIL_GAGAL]);
        }

        // Peminjam yang belum terverifikasi identitasnya diarahkan ke tahap verifikasi akun.
        if (($user->role ?? 'peminjam') === 'peminjam' && ! $user->sudahTerverifikasi()) {
            return redirect()->route('peminjam.verifikasi')->with('error', $this->pesanVerifikasi($user, $baru));
        }

        return redirect()->intended(AuthController::homeFor($user));
    }

    private function pesanVerifikasi(User $user, bool $baru): string
    {
        return match (true) {
            $user->verifikasi_status === 'menunggu' => 'Verifikasi Anda masih diperiksa admin. Pengajuan peminjaman bisa dibuat setelah disetujui.',
            $user->verifikasi_status === 'ditolak'  => 'Verifikasi Anda ditolak. Kirim ulang verifikasi untuk melanjutkan.',
            $baru => 'Selamat datang! Lengkapi verifikasi akun (foto KTP dan selfie) agar kami yakin Anda bukan bot. Setelah disetujui admin, Anda bisa mengajukan peminjaman.',
            default => 'Lengkapi verifikasi akun (foto KTP dan selfie) agar bisa mengajukan peminjaman.',
        };
    }

    private function gagal(string $pesan): RedirectResponse
    {
        // Kunci "credentials" dipakai halaman login untuk menampilkan kotak error merah
        return redirect()->route('login')->withErrors(['credentials' => $pesan]);
    }

    /** Username unik dari bagian depan email, mis. "2jayakasda". */
    private function buatUsername(string $email): string
    {
        $dasar = Str::of(Str::before($email, '@'))
            ->lower()
            ->replaceMatches('/[^a-z0-9]/', '')
            ->limit(20, '')
            ->toString() ?: 'user';

        $username = $dasar;
        $i = 1;
        while (User::where('username', $username)->exists()) {
            $username = $dasar . $i++;
        }

        return $username;
    }
}