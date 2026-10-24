<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Support\Denda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PengembalianPeminjamController extends Controller
{
    public function index(Request $request)
    {
        // no-store: halaman ini diambil ulang otomatis oleh JavaScript (real time),
        // jadi browser tidak boleh menyimpan salinan lamanya.
        return response()
            ->view('peminjam.pengembalian', $this->data($request->user()->id))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    private function data(int $userId): array
    {
        $hari = Carbon::today();

        // Alat yang sedang dipinjam, diurutkan dari batas waktu terdekat
        $dipinjam = Peminjaman::with('alat')
            ->where('user_id', $userId)
            ->where('status', 'disetujui')
            ->orderBy('jatuh_tempo')
            ->get()
            ->each(fn (Peminjaman $p) => $this->hitung($p, $hari));

        $jumlahTelat = $dipinjam->where('fase', 'telat')->count();
        $dendaBerjalan = (int) $dipinjam->sum('denda');
        $terdekat = $dipinjam->first(fn ($p) => $p->sisa_hari >= 0);

        // Tagihan: pengembalian yang dendanya belum dilunasi (diatur admin)
        $tunggakan = Denda::tunggakan($userId);
        $tagihan = $tunggakan['tagihan'];
        $totalTagihan = (int) $tunggakan['total_tagihan'];

        // Data kalender untuk JavaScript
        $kalender = $dipinjam->map(fn ($p) => [
            'tgl'    => $p->tempo_tgl->toDateString(),
            'fase'   => $p->fase,
            'telat'  => $p->telat_hari,
            'denda'  => $p->denda,
            'alat'   => $p->alat->nama ?? 'Alat dihapus',
            'kode'   => $p->kode,
            'jumlah' => $p->jumlah,
            'sisa'   => $p->sisa_hari,
        ])->sortBy('tgl')->values()->all();

        // Riwayat pengembalian yang sudah selesai
        $selesai = Peminjaman::with(['alat', 'pengembalian'])
            ->where('user_id', $userId)
            ->where('status', 'dikembalikan')
            ->orderByDesc('dikembalikan_pada')
            ->limit(20)
            ->get();

        $totalDendaSelesai = (int) $selesai->sum(fn ($p) => $p->pengembalian->total_denda ?? 0);

        return [
            'dipinjam'          => $dipinjam,
            'jumlahTelat'       => $jumlahTelat,
            'dendaBerjalan'     => $dendaBerjalan,
            'tagihan'           => $tagihan,
            'totalTagihan'      => $totalTagihan,
            'totalDenda'        => $dendaBerjalan + $totalTagihan,
            'terdekat'          => $terdekat,
            'kalender'          => $kalender,
            'hariIni'           => $hari->toDateString(),
            'tarif'             => Denda::PER_HARI,
            'selesai'           => $selesai,
            'totalDendaSelesai' => $totalDendaSelesai,
        ];
    }

    /** Tambahkan atribut turunan (tidak disimpan ke database) ke model peminjaman. */
    private function hitung(Peminjaman $p, Carbon $hari): void
    {
        $tempo = $p->jatuh_tempo->copy()->startOfDay();
        $mulai = $p->tanggal_pinjam->copy()->startOfDay();

        $sisa = (int) $hari->diffInDays($tempo, false);   // negatif jika sudah lewat
        $telat = max(0, -$sisa);

        $fase = match (true) {
            $sisa < 0   => 'telat',
            $sisa === 0 => 'hari-ini',
            $sisa <= 2  => 'segera',
            default     => 'aman',
        };

        $total = max(1, (int) $mulai->diffInDays($tempo));
        $lewat = (int) $mulai->diffInDays($hari, false);
        $persen = (int) round(min(100, max(0, $lewat / $total * 100)));

        $p->tempo_tgl  = $tempo;
        $p->sisa_hari  = $sisa;
        $p->telat_hari = $telat;
        $p->fase       = $fase;
        $p->persen     = $telat > 0 ? 100 : $persen;
        $p->denda      = $telat * Denda::PER_HARI;
        $p->gcal       = $this->linkKalender($p, $tempo);
    }

    private function linkKalender(Peminjaman $p, Carbon $tempo): string
    {
        $nama = $p->alat->nama ?? 'Alat';

        return 'https://calendar.google.com/calendar/render?' . http_build_query([
            'action'  => 'TEMPLATE',
            'text'    => 'Kembalikan ' . $nama,
            'dates'   => $tempo->format('Ymd') . '/' . $tempo->copy()->addDay()->format('Ymd'),
            'details' => 'Peminjaman ' . $p->kode . '. Terlambat dikenai denda ' . Denda::rupiah(Denda::PER_HARI) . ' per hari.',
        ]);
    }
}