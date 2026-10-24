<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class VerifikasiEmailController extends Controller
{
    /** Halaman "Cek email kamu" dengan kolom input kode. */
    public function notice(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect(AuthController::homeFor($request->user()));
        }

        return view('auth.verify-email', [
            'sisaJeda' => $user->sisaJedaKirimUlang(),
        ]);
    }

    /** Cek kode yang ditempel user. */
    public function verify(Request $request): RedirectResponse
    {
        $request->merge(['kode' => preg_replace('/\D/', '', (string) $request->input('kode'))]);

        $request->validate([
            'kode' => ['required', 'digits:6'],
        ], [
            'kode.required' => 'Kode verifikasi wajib diisi.',
            'kode.digits' => 'Kode harus berupa 6 digit angka.',
        ]);

        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect(AuthController::homeFor($request->user()));
        }

        if (! $user->kode_verifikasi || ! $user->kode_verifikasi_expires_at) {
            return back()->withErrors(['kode' => 'Belum ada kode aktif. Klik "Kirim ulang kode".']);
        }

        if ($user->kode_verifikasi_expires_at->isPast()) {
            return back()->withErrors(['kode' => 'Kode sudah kedaluwarsa. Klik "Kirim ulang kode" untuk mendapat yang baru.']);
        }

        if ($user->kode_verifikasi_percobaan >= User::KODE_MAKS_PERCOBAAN) {
            return back()->withErrors(['kode' => 'Terlalu banyak percobaan salah. Klik "Kirim ulang kode" untuk mendapat kode baru.']);
        }

        if (! Hash::check($request->input('kode'), $user->kode_verifikasi)) {
            $user->increment('kode_verifikasi_percobaan');

            $sisa = max(0, User::KODE_MAKS_PERCOBAAN - $user->kode_verifikasi_percobaan);

            return back()->withErrors(['kode' => "Kode salah. Sisa percobaan: {$sisa}."]);
        }

        $user->markEmailAsVerified();
        $user->hapusKodeVerifikasi();

        event(new Verified($user));

        return redirect(AuthController::homeFor($request->user()))->with('status', 'Email berhasil diverifikasi.');
    }

    /** Kirim ulang kode baru. */
    public function send(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect(AuthController::homeFor($request->user()));
        }

        $sisa = $user->sisaJedaKirimUlang();

        if ($sisa > 0) {
            return back()->withErrors(['kode' => "Tunggu {$sisa} detik sebelum meminta kode baru."]);
        }

        if (! $user->sendEmailVerificationNotification()) {
            return back()->withErrors(['kode' => User::PESAN_EMAIL_GAGAL]);
        }

        return back()->with('status', 'kode-dikirim');
    }
}