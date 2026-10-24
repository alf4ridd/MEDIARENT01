<?php

namespace App\Observers;

use App\Models\LogAktivitas;
use App\Models\Peminjaman;

/**
 * Mencatat log aktivitas otomatis setiap peminjaman dibuat, berubah status, atau dihapus,
 * tanpa perlu mengubah controller yang sudah ada.
 */
class PeminjamanObserver
{
    public function created(Peminjaman $p): void
    {
        $mandiri = auth()->id() === null || auth()->id() === $p->user_id;

        $this->catat(
            $mandiri ? 'ajukan' : 'catat',
            $mandiri
                ? 'Mengajukan peminjaman ' . $this->ringkas($p)
                : 'Admin mencatat peminjaman untuk ' . $this->nama($p) . ': ' . $this->ringkas($p),
            $p
        );
    }

    public function updated(Peminjaman $p): void
    {
        if (! $p->wasChanged('status')) {
            return;
        }

        $nama = $this->nama($p);
        $teks = match ($p->status) {
            'disetujui' => ['setujui', 'Menyetujui peminjaman ' . $nama . ': ' . $this->ringkas($p)],
            'ditolak' => ['tolak', 'Menolak peminjaman ' . $nama . ': ' . $this->ringkas($p)],
            'dikembalikan' => ['kembali', 'Memproses pengembalian dari ' . $nama . ': ' . $this->ringkas($p)],
            default => null,
        };

        if ($teks) {
            $this->catat($teks[0], $teks[1], $p);
        }
    }

    public function deleted(Peminjaman $p): void
    {
        $milikSendiri = auth()->id() !== null && auth()->id() === $p->user_id;

        if ($milikSendiri && $p->status === 'menunggu') {
            $this->catat('batal', 'Membatalkan pengajuan ' . $this->ringkas($p), $p);
        } else {
            $this->catat('hapus', 'Menghapus data peminjaman ' . $this->nama($p) . ': ' . $this->ringkas($p), $p);
        }
    }

    private function nama(Peminjaman $p): string
    {
        $p->loadMissing('user');

        return $p->user->name ?? 'pengguna';
    }

    private function ringkas(Peminjaman $p): string
    {
        $p->loadMissing('alat');

        return sprintf('%s · %s × %d unit', $p->kode, $p->alat->nama ?? 'Alat dihapus', $p->jumlah);
    }

    private function catat(string $aksi, string $teks, Peminjaman $p): void
    {
        if (app()->runningInConsole()) { // abaikan seeder dan perintah artisan
            return;
        }

        try {
            LogAktivitas::catat($aksi, $teks, $p->id);
        } catch (\Throwable $e) {
            report($e); // kegagalan mencatat log tidak boleh menggagalkan peminjaman
        }
    }
}