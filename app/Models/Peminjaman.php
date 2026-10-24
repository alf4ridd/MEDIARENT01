<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $guarded = [];

    /** Path foto verifikasi (data lama per pengajuan) tidak ikut tampil saat model diubah ke JSON/array. */
    protected $hidden = ['foto_ktp', 'foto_selfie'];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'jatuh_tempo' => 'datetime',
        'dikembalikan_pada' => 'datetime',
    ];

    /**
     * Hapus file foto milik pengajuan lama ikut data peminjaman yang dihapus.
     * Pengajuan baru tidak menyimpan foto sendiri (foto ada di akun pengguna),
     * jadi foto verifikasi akun tidak pernah ikut terhapus di sini.
     */
    protected static function booted(): void
    {
        static::deleting(function (Peminjaman $p) {
            $berkas = array_filter([$p->foto_ktp, $p->foto_selfie]);

            if ($berkas) {
                Storage::disk('local')->delete($berkas);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class);
    }

    /** Catatan pengembalian untuk peminjaman ini (kosong jika belum dikembalikan). */
    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'peminjaman_id');
    }

    public function getKodeAttribute(): string
    {
        return 'PJM-' . (1000 + $this->id);
    }

    /**
     * Identitas peminjam terverifikasi?
     * Ya jika akunnya sudah disetujui admin, atau (data lama) pengajuan ini punya kedua foto sendiri.
     */
    public function getTerverifikasiAttribute(): bool
    {
        if (filled($this->foto_ktp) && filled($this->foto_selfie)) {
            return true;
        }

        return ($this->user?->verifikasi_status ?? null) === 'disetujui';
    }

    public function getTerlambatAttribute(): bool
    {
        return $this->status === 'disetujui' && $this->jatuh_tempo->isPast();
    }

    public function getLamaHariAttribute(): int
    {
        return max(1, (int) $this->tanggal_pinjam->diffInDays($this->jatuh_tempo->copy()->startOfDay()) + 1);
    }

    /** [label, css class] */
    public function getBadgeAttribute(): array
    {
        if ($this->terlambat) {
            return ['Terlambat', 'b-red'];
        }

        return match ($this->status) {
            'menunggu' => ['Menunggu', 'b-blue'],
            'disetujui' => ['Dipinjam', 'b-green'],
            'ditolak' => ['Ditolak', 'b-grey'],
            'dikembalikan' => ['Dikembalikan', 'b-grey'],
            default => [ucfirst($this->status), 'b-grey'],
        };
    }
    
    public function periodeLabel(): string
    {
        $a = $this->tanggal_pinjam;
        $b = $this->jatuh_tempo;

        return $a->isSameDay($b)
            ? $a->translatedFormat('j M Y')
            : $a->translatedFormat('j') . '–' . $b->translatedFormat('j M Y');
    }
}