<?php

namespace App\Models;

use App\Notifications\KodeVerifikasiEmail;
use App\Notifications\ResetSandi;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

#[Fillable(['name', 'username', 'email', 'password', 'email_pemulihan', 'role'])]
#[Hidden(['password', 'remember_token', 'kode_verifikasi'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Jenis foto verifikasi => kolom di tabel users. */
    public const FOTO_VERIFIKASI = [
        'ktp' => 'verifikasi_ktp',
        'selfie' => 'verifikasi_selfie',
    ];

    /** Masa berlaku kode verifikasi email (menit). */
    public const KODE_BERLAKU_MENIT = 10;

    /** Jeda minimal kirim ulang kode (detik). */
    public const KODE_JEDA_DETIK = 60;

    /** Batas salah input sebelum kode dibatalkan. */
    public const KODE_MAKS_PERCOBAAN = 5;

    /** Pesan untuk user bila email kode gagal terkirim. */
    public const PESAN_EMAIL_GAGAL = 'Email belum bisa terkirim. Silakan klik "Kirim ulang kode" beberapa saat lagi.';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'verifikasi_dikirim_at' => 'datetime',
            'verifikasi_diproses_at' => 'datetime',
            'kode_verifikasi_expires_at' => 'datetime',
            'kode_verifikasi_dikirim_at' => 'datetime',
        ];
    }

    /** Akun sudah disetujui admin dan boleh mengajukan peminjaman. */
    public function sudahTerverifikasi(): bool
    {
        return ($this->verifikasi_status ?? 'belum') === 'disetujui';
    }

    /** Path foto verifikasi (disk "local") atau null bila belum ada. */
    public function fotoVerifikasi(string $jenis): ?string
    {
        $kolom = self::FOTO_VERIFIKASI[$jenis] ?? null;

        return $kolom ? ($this->{$kolom} ?: null) : null;
    }

    /**
     * Dipanggil otomatis oleh event Registered dan tombol "kirim ulang".
     * Membuat kode 6 digit baru, menyimpannya (hash), lalu mengirim ke email.
     *
     * @return bool true bila email berhasil dikirim, false bila gagal
     *              (penyebabnya dicatat di storage/logs/laravel.log).
     */
    public function sendEmailVerificationNotification(): bool
    {
        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->forceFill([
            'kode_verifikasi' => Hash::make($kode),
            'kode_verifikasi_expires_at' => now()->addMinutes(self::KODE_BERLAKU_MENIT),
            'kode_verifikasi_dikirim_at' => now(),
            'kode_verifikasi_percobaan' => 0,
        ])->save();

        try {
            $this->notify(new KodeVerifikasiEmail($kode, self::KODE_BERLAKU_MENIT));
        } catch (Throwable $e) {
            Log::error('Gagal mengirim kode verifikasi ke ' . $this->email . ': '
                . get_class($e) . ' - ' . $e->getMessage());

            // Batalkan kode yang tidak pernah sampai dan buka jeda,
            // supaya user bisa langsung klik "Kirim ulang kode".
            $this->forceFill([
                'kode_verifikasi' => null,
                'kode_verifikasi_expires_at' => null,
                'kode_verifikasi_dikirim_at' => null,
                'kode_verifikasi_percobaan' => 0,
            ])->save();

            return false;
        }

        return true;
    }

    /** Sisa detik sebelum kode boleh dikirim ulang (0 = boleh). */
    public function sisaJedaKirimUlang(): int
    {
        if (! $this->kode_verifikasi_dikirim_at) {
            return 0;
        }

        $boleh = $this->kode_verifikasi_dikirim_at->copy()->addSeconds(self::KODE_JEDA_DETIK);

        return max(0, (int) now()->diffInSeconds($boleh, false));
    }

    /** Hapus kode setelah berhasil diverifikasi. */
    public function hapusKodeVerifikasi(): void
    {
        $this->forceFill([
            'kode_verifikasi' => null,
            'kode_verifikasi_expires_at' => null,
            'kode_verifikasi_percobaan' => 0,
        ])->save();
    }

    /** Email reset kata sandi memakai tampilan bahasa Indonesia. */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetSandi($token));
    }

    /**
     * Tujuan email. Tautan reset kata sandi dikirim ke email pemulihan (Gmail)
     * bila sudah diisi; bila belum, ke email akun.
     * Kode verifikasi selalu dikirim ke email akun.
     */
    public function routeNotificationForMail($notification = null): string
    {
        if ($notification instanceof ResetSandi && ! empty($this->email_pemulihan)) {
            return $this->email_pemulihan;
        }

        return $this->email;
    }
}