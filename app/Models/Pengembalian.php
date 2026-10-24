<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'peminjaman_id',
        'petugas_id',
        'tanggal_kembali',
        'kondisi_kembali',
        'catatan',
        'hari_terlambat',
        'denda_keterlambatan',
        'denda_kerusakan',
        'total_denda',
        'status_denda',
        'dilunasi_pada',
        'dilunasi_oleh',
    ];

    protected $casts = [
        'tanggal_kembali'     => 'datetime',
        'dilunasi_pada'       => 'datetime',
        'hari_terlambat'      => 'integer',
        'denda_keterlambatan' => 'integer',
        'denda_kerusakan'     => 'integer',
        'total_denda'         => 'integer',
    ];

    public const KONDISI = [
        'baik'         => 'Baik',
        'rusak_ringan' => 'Rusak ringan',
        'rusak_berat'  => 'Rusak berat',
    ];

    public const TANPA_DENDA  = 'tidak_ada';
    public const BELUM_LUNAS  = 'belum_lunas';
    public const LUNAS        = 'lunas';

    /* ------------------------------------------------------------------
     | Relasi
     * ------------------------------------------------------------------ */

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    /** Petugas atau admin yang memproses pengembalian. */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /** Petugas atau admin yang menandai denda lunas. */
    public function pelunas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dilunasi_oleh');
    }

    /* ------------------------------------------------------------------
     | Accessor
     * ------------------------------------------------------------------ */

    public function getKondisiLabelAttribute(): string
    {
        return self::KONDISI[$this->kondisi_kembali] ?? ucfirst(str_replace('_', ' ', (string) $this->kondisi_kembali));
    }

    public function getTotalDendaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->total_denda, 0, ',', '.');
    }

    /** [label, css class] untuk status pembayaran denda; null jika tidak ada denda. */
    public function getBadgeDendaAttribute(): ?array
    {
        return match ($this->status_denda) {
            self::BELUM_LUNAS => ['Denda belum lunas', 'b-red'],
            self::LUNAS       => ['Denda lunas', 'b-green'],
            default           => null,
        };
    }

    /* ------------------------------------------------------------------
     | Helper
     * ------------------------------------------------------------------ */

    public function terlambat(): bool
    {
        return $this->hari_terlambat > 0;
    }

    public function adaDenda(): bool
    {
        return $this->total_denda > 0;
    }

    public function belumLunas(): bool
    {
        return $this->status_denda === self::BELUM_LUNAS;
    }

    /**
     * Status pembayaran yang tepat untuk total denda tertentu.
     * Denda yang sudah lunas tetap lunas selama totalnya tidak bertambah.
     */
    public static function tentukanStatus(int $total, ?self $lama = null): string
    {
        if ($total <= 0) {
            return self::TANPA_DENDA;
        }

        if ($lama && $lama->status_denda === self::LUNAS && $total <= (int) $lama->total_denda) {
            return self::LUNAS;
        }

        return self::BELUM_LUNAS;
    }

    /* ------------------------------------------------------------------
     | Scope
     * ------------------------------------------------------------------ */

    public function scopeTerlambat(Builder $query): Builder
    {
        return $query->where('hari_terlambat', '>', 0);
    }

    public function scopeBerdenda(Builder $query): Builder
    {
        return $query->where('total_denda', '>', 0);
    }

    public function scopeBelumLunas(Builder $query): Builder
    {
        return $query->where('status_denda', self::BELUM_LUNAS);
    }

    public function scopeBulan(Builder $query, int $tahun, int $bulan): Builder
    {
        return $query->whereYear('tanggal_kembali', $tahun)->whereMonth('tanggal_kembali', $bulan);
    }
}