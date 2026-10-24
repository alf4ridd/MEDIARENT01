<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanKontak;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Pembaruan real-time panel admin (polling ringan setiap 5 detik dari layout).
 *
 *  - snapshot() dipakai layout saat halaman dimuat (badge awal) dan oleh endpoint JSON di bawah.
 *  - "sig" adalah sidik jari data. Bila berubah, halaman admin tahu ada data baru:
 *      dashboard dimuat ulang, halaman daftar diganti isinya, halaman lain diberi tahu lewat toast.
 *  - Pesan kontak sengaja TIDAK masuk "sig" (dihitung terpisah lewat "pesan"), supaya halaman lain
 *    tidak menampilkan "Data diperbarui" setiap ada pesan masuk. Notifikasinya ditangani sendiri.
 */
class RealtimeController extends Controller
{
    /**
     * Model yang dipantau perubahannya (dilewati otomatis bila kelasnya tidak ada).
     * Tambahkan model lain di sini bila halaman terkait ingin ikut ter-update otomatis.
     */
    private const MODEL = [
        'App\\Models\\Peminjaman',
        'App\\Models\\Pengembalian',
        'App\\Models\\Alat',
        'App\\Models\\Kategori',
        'App\\Models\\User',
        'App\\Models\\Keuangan',
        'App\\Models\\LogAktivitas',
        'App\\Models\\LogPetugas',
    ];

    /** Tabel tanpa model yang juga dipantau (dilewati otomatis bila tabelnya belum ada). */
    private const TABEL = [
        'kendala_petugas',
    ];

    /** Endpoint JSON: GET /admin/realtime */
    public function __invoke(): JsonResponse
    {
        return response()
            ->json(self::snapshot())
            ->header('Cache-Control', 'no-store');
    }

    /** Ringkasan data terkini untuk badge, notifikasi, dan deteksi perubahan. */
    public static function snapshot(): array
    {
        [$menunggu, $terbaru] = self::pengajuanMenunggu();
        [$pesan, $pesanTerbaru] = self::pesanBelumDibaca();

        return [
            'menunggu'     => $menunggu,
            'terbaru'      => $terbaru,       // pengajuan menunggu paling baru: ['peminjam' => ..., 'alat' => ...]
            'pesan'        => $pesan,         // jumlah pesan kontak belum dibaca
            'pesanTerbaru' => $pesanTerbaru,  // pesan belum dibaca paling baru: ['nama' => ..., 'subjek' => ...]
            'sig'          => self::sidikJari(),
        ];
    }

    /** Jumlah pengajuan berstatus "menunggu" dan data pengajuan terbarunya. */
    private static function pengajuanMenunggu(): array
    {
        $kelas = 'App\\Models\\Peminjaman';

        if (! class_exists($kelas)) {
            return [0, null];
        }

        try {
            $jumlah = (int) $kelas::where('status', 'menunggu')->count();
            $terbaru = null;

            if ($jumlah > 0) {
                $p = $kelas::with(['user', 'alat'])
                    ->where('status', 'menunggu')
                    ->latest('id')
                    ->first();

                if ($p) {
                    $terbaru = [
                        'peminjam' => $p->user->name ?? '-',
                        'alat'     => $p->alat->nama ?? '-',
                    ];
                }
            }

            return [$jumlah, $terbaru];
        } catch (Throwable $e) {
            return [0, null];
        }
    }

    /** Jumlah pesan kontak belum dibaca dan pesan terbarunya. */
    private static function pesanBelumDibaca(): array
    {
        try {
            $jumlah = (int) PesanKontak::where('dibaca', false)->count();
            $terbaru = null;

            if ($jumlah > 0) {
                $p = PesanKontak::where('dibaca', false)->latest('id')->first();

                if ($p) {
                    $terbaru = [
                        'nama'   => $p->nama,
                        'subjek' => $p->subjek,
                    ];
                }
            }

            return [$jumlah, $terbaru];
        } catch (Throwable $e) {
            // Tabel pesan_kontak belum dimigrasi: anggap belum ada pesan
            return [0, null];
        }
    }

    /**
     * Sidik jari semua data yang dipantau: jumlah baris + waktu perubahan terakhir per tabel.
     * Berubah bila ada data yang ditambah, diubah, atau dihapus.
     */
    private static function sidikJari(): string
    {
        $tabel = self::TABEL;

        foreach (self::MODEL as $kelas) {
            if (class_exists($kelas)) {
                try {
                    $tabel[] = (new $kelas)->getTable();
                } catch (Throwable $e) {
                    // abaikan model yang tidak bisa dibuat
                }
            }
        }

        $hasil = [];

        foreach (array_unique($tabel) as $nama) {
            try {
                $kolom = self::kolomWaktu($nama);
                if ($kolom === null) {
                    continue; // tabel belum ada
                }

                $q = DB::table($nama);
                $baris = $q->selectRaw('count(*) as n, max(' . $q->getGrammar()->wrap($kolom) . ') as t')->first();

                $hasil[$nama] = [(int) ($baris->n ?? 0), (string) ($baris->t ?? '')];
            } catch (Throwable $e) {
                // satu tabel bermasalah tidak boleh merusak seluruh pembaruan
            }
        }

        return md5(json_encode($hasil));
    }

    /** Kolom waktu terbaik untuk mendeteksi perubahan (disimpan di cache setelah ketemu). */
    private static function kolomWaktu(string $tabel): ?string
    {
        $kunci = 'realtime.kolom.' . $tabel;

        $kolom = Cache::get($kunci);
        if ($kolom !== null) {
            return $kolom;
        }

        $daftar = Schema::getColumnListing($tabel);
        if (! $daftar) {
            return null; // tabel belum ada: jangan di-cache agar dicek lagi nanti
        }

        $kolom = in_array('updated_at', $daftar, true) ? 'updated_at'
            : (in_array('created_at', $daftar, true) ? 'created_at'
            : (in_array('id', $daftar, true) ? 'id' : $daftar[0]));

        Cache::forever($kunci, $kolom);

        return $kolom;
    }
}