<?php

namespace App\Support;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Carbon;

class Denda
{
    /** Tarif denda keterlambatan per hari (rupiah). Satu-satunya tempat untuk mengubah tarif. */
    public const PER_HARI = 5000;

    /** Hari terlambat sampai tanggal tertentu (default hari ini); 0 jika tidak telat. */
    public static function hariTerlambat($jatuhTempo, ?Carbon $sampai = null): int
    {
        if (! $jatuhTempo) {
            return 0;
        }

        $tempo  = Carbon::parse($jatuhTempo)->startOfDay();
        $sampai = ($sampai ?? now())->copy()->startOfDay();

        return max(0, (int) $tempo->diffInDays($sampai, false));
    }

    /**
     * Tunggakan seorang peminjam:
     *  - telat   : alat yang sedang dipinjam dan sudah lewat jatuh tempo (denda masih berjalan)
     *  - tagihan : pengembalian yang dendanya belum dilunasi
     * Hasil disimpan per request, jadi aman dipanggil dari tiap kartu alat.
     */
    public static function tunggakan(int $userId): array
    {
        $req = request();
        $key = "denda.tunggakan.$userId";

        if ($req->attributes->has($key)) {
            return $req->attributes->get($key);
        }

        $telat = Peminjaman::with('alat:id,nama')
            ->where('user_id', $userId)
            ->where('status', 'disetujui')
            ->where('jatuh_tempo', '<', now())
            ->orderBy('jatuh_tempo')
            ->get()
            ->map(function (Peminjaman $p) {
                $hari = self::hariTerlambat($p->jatuh_tempo);

                return [
                    'kode'   => $p->kode,
                    'alat'   => $p->alat->nama ?? 'Alat dihapus',
                    'jumlah' => (int) $p->jumlah,
                    'hari'   => $hari,
                    'denda'  => $hari * self::PER_HARI,
                ];
            })
            ->filter(fn ($r) => $r['hari'] > 0)
            ->values();

        $tagihan = Pengembalian::with('peminjaman.alat:id,nama')
            ->belumLunas()
            ->whereHas('peminjaman', fn ($q) => $q->where('user_id', $userId))
            ->orderBy('tanggal_kembali')
            ->get()
            ->map(fn (Pengembalian $r) => [
                'kode'   => $r->peminjaman->kode,
                'alat'   => $r->peminjaman->alat->nama ?? 'Alat dihapus',
                'hari'   => (int) $r->hari_terlambat,
                'telat'  => (int) $r->denda_keterlambatan,
                'rusak'  => (int) $r->denda_kerusakan,
                'denda'  => (int) $r->total_denda,
            ])
            ->values();

        $totalTelat   = (int) $telat->sum('denda');
        $totalTagihan = (int) $tagihan->sum('denda');

        $hasil = [
            'ada'           => $telat->isNotEmpty() || $tagihan->isNotEmpty(),
            'telat'         => $telat,
            'tagihan'       => $tagihan,
            'total_telat'   => $totalTelat,
            'total_tagihan' => $totalTagihan,
            'total'         => $totalTelat + $totalTagihan,
        ];

        $req->attributes->set($key, $hasil);

        return $hasil;
    }

    public static function rupiah(int $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}