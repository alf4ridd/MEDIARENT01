<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $guarded = [];

    /** aksi => [label, kelas badge] */
    public const AKSI = [
        'ajukan'  => ['Mengajukan', 'b-blue'],
        'catat'   => ['Dicatat admin', 'b-blue'],
        'setujui' => ['Disetujui', 'b-green'],
        'tolak'   => ['Ditolak', 'b-red'],
        'kembali' => ['Dikembalikan', 'b-amber'],
        'batal'   => ['Dibatalkan', 'b-grey'],
        'hapus'   => ['Dihapus', 'b-red'],
    ];

    public function pelaku(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** [label, css class] */
    public function getBadgeAttribute(): array
    {
        return self::AKSI[$this->aksi] ?? [ucfirst($this->aksi), 'b-grey'];
    }

    public static function catat(string $aksi, string $deskripsi, ?int $peminjamanId = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'peminjaman_id' => $peminjamanId,
            'aksi' => $aksi,
            'deskripsi' => mb_substr($deskripsi, 0, 255),
            'ip' => request()->ip(),
        ]);
    }
}