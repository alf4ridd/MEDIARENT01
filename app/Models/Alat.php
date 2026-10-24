<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';

    protected $guarded = [];

    public const KONDISI = ['baik' => 'Baik', 'perawatan' => 'Perawatan', 'rusak' => 'Rusak'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    /** Unit yang sedang dipinjam (pakai hasil withSum 'jml_dipinjam' bila ada). */
    public function getDipinjamAttribute(): int
    {
        if (array_key_exists('jml_dipinjam', $this->attributes)) {
            return (int) $this->attributes['jml_dipinjam'];
        }

        return (int) $this->peminjaman()->where('status', 'disetujui')->sum('jumlah');
    }

    /** Unit yang siap dipinjam. Alat non-baik dianggap 0. */
    public function getTersediaAttribute(): int
    {
        return $this->kondisi === 'baik' ? max(0, $this->stok - $this->dipinjam) : 0;
    }

    public function getJumlahTersediaAttribute(): int
    {
        return $this->tersedia;
    }

    public function getJumlahTotalAttribute(): int
    {
        return (int) $this->stok;
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }
}