<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class KodeVerifikasiEmail extends Notification
{
    public function __construct(
        public string $kode,
        public int $menit = 10,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode verifikasi email: ' . $this->kode)
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Gunakan kode berikut untuk memverifikasi email kamu:')
            ->line('# ' . $this->kode)
            ->line("Kode berlaku selama {$this->menit} menit.")
            ->line('Jangan bagikan kode ini kepada siapa pun. Abaikan email ini jika kamu tidak merasa mendaftar.');
    }
}