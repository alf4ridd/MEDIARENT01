<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * Reset kata sandi lewat kode 6 digit (tanpa tautan), jadi bisa dipakai
 * di localhost tanpa hosting.
 */
class LupaSandiController extends Controller
{
    private const MENIT = 10;
    private const MAKS_COBA = 5;
    private const JEDA_DETIK = 60;

    // GET /lupa-sandi  (password.request)
    public function form()
    {
        return view('auth.lupa-sandi');
    }

    // POST /lupa-sandi  (password.email)
    public function kirim(Request $request)
    {
        $request->validate(['login' => 'required|string|max:255'], [
            'login.required' => 'Masukkan email atau nama pengguna.',
        ]);

        // GANTI 'username' jika kolom nama penggunamu berbeda (mis. 'name')
        $user = User::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->first();

        if (! $user) {
            return back()->withInput()->withErrors(['login' => 'Akun dengan email atau nama pengguna itu tidak ditemukan.']);
        }

        $this->kirimKode($user);
        session(['reset_user_id' => $user->id]);

        return redirect()->route('password.code')->with('status', 'Kode reset sudah dikirim ke Gmail pemulihan.');
    }

    // GET /lupa-sandi/kode  (password.code)
    public function kodeForm()
    {
        $user = User::find(session('reset_user_id'));
        if (! $user) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-sandi', ['emailSamar' => $this->samarkan($user->email)]);
    }

    // POST /lupa-sandi/kode  (password.update)
    public function reset(Request $request)
    {
        $request->validate([
            'kode' => 'required|digits:6',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'kode.required' => 'Masukkan 6 digit kode dari email.',
            'kode.digits' => 'Kode harus 6 digit angka.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $user = User::find(session('reset_user_id'));
        if (! $user) {
            return redirect()->route('password.request');
        }

        $key = 'reset-sandi:' . $user->id;
        $data = Cache::get($key);

        if (! $data) {
            return back()->withErrors(['kode' => 'Kode sudah kedaluwarsa. Kirim ulang kode baru.']);
        }

        if ($data['coba'] >= self::MAKS_COBA) {
            Cache::forget($key);
            return back()->withErrors(['kode' => 'Terlalu banyak percobaan salah. Kirim ulang kode baru.']);
        }

        if (! Hash::check($request->kode, $data['hash'])) {
            $data['coba']++;
            Cache::put($key, $data, Carbon::createFromTimestamp($data['exp']));
            return back()->withErrors(['kode' => 'Kode salah. Sisa percobaan: ' . (self::MAKS_COBA - $data['coba']) . '.']);
        }

        $user->forceFill(['password' => Hash::make($request->password)])->save();

        Cache::forget($key);
        session()->forget('reset_user_id');

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diganti. Silakan masuk dengan kata sandi baru.');
    }

    // POST /lupa-sandi/kirim-ulang  (password.resend)
    public function kirimUlang()
    {
        $user = User::find(session('reset_user_id'));
        if (! $user) {
            return redirect()->route('password.request');
        }

        if (! Cache::add('reset-jeda:' . $user->id, 1, self::JEDA_DETIK)) {
            return back()->withErrors(['kode' => 'Tunggu sebentar sebelum meminta kode lagi.']);
        }

        $this->kirimKode($user);

        return back()->with('status', 'Kode verifikasi baru sudah dikirim.');
    }

    private function kirimKode(User $user): void
    {
        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $exp = now()->addMinutes(self::MENIT);

        Cache::put('reset-sandi:' . $user->id, [
            'hash' => Hash::make($kode),
            'coba' => 0,
            'exp' => $exp->timestamp,
        ], $exp);
        Cache::put('reset-jeda:' . $user->id, 1, self::JEDA_DETIK);

        Mail::send('emails.kode-reset-sandi', ['kode' => $kode, 'user' => $user, 'menit' => self::MENIT],
            fn ($m) => $m->to($user->email)->subject('Kode reset kata sandi'));
    }

    private function samarkan(string $email): string
    {
        [$nama, $domain] = explode('@', $email);
        return substr($nama, 0, 2) . str_repeat('*', max(strlen($nama) - 2, 2)) . '@' . $domain;
    }
}