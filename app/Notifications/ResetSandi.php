<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

/** Email tautan reset kata sandi (bahasa Indonesia). */
class ResetSandi extends ResetPassword
{
    protected function buildMailMessage($url): MailMessage
    {
        $menit = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject('Atur ulang kata sandi akun Anda')
            ->greeting('Halo!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Sistem Peminjaman Alat Multimedia.')
            ->action('Buat kata sandi baru', $url)
            ->line("Tautan ini berlaku {$menit} menit dan hanya bisa dipakai satu kali.")
            ->line('Jika Anda tidak merasa meminta ini, abaikan email ini. Kata sandi Anda tidak akan berubah.')
            ->salutation('Sistem Peminjaman Alat Multimedia');
    }
}