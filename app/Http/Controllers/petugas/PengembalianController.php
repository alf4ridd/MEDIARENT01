<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Petugas\Concerns\QueryPeminjaman;
use App\Support\Denda;
use App\Support\PetugasLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Petugas hanya mencatat tanggal & kondisi pengembalian.
 * Denda (keterlambatan, kerusakan, status lunas) dikelola admin.
 */
class PengembalianController extends Controller
{
    use QueryPeminjaman;

    public function index()
    {
        $riwayat = DB::table('pengembalian as r')
            ->join('peminjaman as p', 'p.id', '=', 'r.peminjaman_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('alat as a', 'a.id', '=', 'p.alat_id')
            ->leftJoin('users as pt', 'pt.id', '=', 'r.petugas_id')
            ->select('r.*', 'p.jumlah', 'p.jatuh_tempo', 'u.name as peminjam_nama',
                'a.nama as alat_nama', 'pt.name as petugas_nama')
            ->orderByDesc('r.tanggal_kembali')
            ->paginate(10);

        $menunggu = $this->aktifQuery()->orderBy('p.jatuh_tempo')->limit(8)->get();

        return view('petugas.pengembalian.index', compact('riwayat', 'menunggu'));
    }

    public function create(int $id)
    {
        $p = $this->aktifQuery()->where('p.id', $id)->first();

        if (! $p) {
            return redirect()->route('petugas.aktif.index')
                ->with('error', 'Peminjaman tidak ditemukan atau sudah dikembalikan.');
        }

        return view('petugas.pengembalian.create', compact('p'));
    }

    public function store(Request $request, int $id)
    {
        $data = $request->validate([
            'tanggal_kembali' => ['required', 'date'],
            'kondisi_kembali' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $hasil = DB::transaction(function () use ($id, $data) {
            $p = DB::table('peminjaman')->where('id', $id)->lockForUpdate()->first();

            if (! $p || $p->status !== 'disetujui' || $p->dikembalikan_pada) {
                return 'Peminjaman tidak ditemukan atau sudah dikembalikan.';
            }

            $kembali = Carbon::parse($data['tanggal_kembali']);
            $tempo = Carbon::parse($p->jatuh_tempo);

            // Terlambat per hari penuh (dibulatkan ke atas), tarif dari Denda::PER_HARI (Rp 5.000).
            $hari = $kembali->gt($tempo) ? (int) ceil($tempo->floatDiffInDays($kembali)) : 0;
            $dendaTelat = $hari * Denda::PER_HARI;

            DB::table('pengembalian')->insert([
                'peminjaman_id' => $id,
                'petugas_id' => auth()->id(),
                'tanggal_kembali' => $kembali,
                'kondisi_kembali' => $data['kondisi_kembali'],
                'catatan' => $data['catatan'] ?? null,
                'hari_terlambat' => $hari,
                'denda_keterlambatan' => $dendaTelat,
                'denda_kerusakan' => 0, // diisi admin bila ada kerusakan
                'total_denda' => $dendaTelat,
                'status_denda' => $dendaTelat > 0 ? 'belum_lunas' : 'tidak_ada',
                'dilunasi_pada' => null,
                'dilunasi_oleh' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('peminjaman')->where('id', $id)->update([
                'status' => 'dikembalikan',
                'dikembalikan_pada' => $kembali,
                'updated_at' => now(),
            ]);

            // Bug lama (stok total bertambah tiap pengembalian) sengaja belum disentuh.
            DB::table('alat')->where('id', $p->alat_id)->increment('stok', $p->jumlah);

            return [
                'alat' => DB::table('alat')->where('id', $p->alat_id)->value('nama') ?? 'alat',
                'jumlah' => $p->jumlah,
                'hari' => $hari,
                'kondisi' => $data['kondisi_kembali'],
            ];
        });

        if (is_array($hasil)) {
            $ket = "Memproses pengembalian #{$id}: {$hasil['alat']} ({$hasil['jumlah']} unit), "
                .'kondisi '.str_replace('_', ' ', $hasil['kondisi']);

            if ($hasil['hari'] > 0) {
                $ket .= ", terlambat {$hasil['hari']} hari";
            }

            PetugasLog::catat('pengembalian', Str::limit($ket, 480), 'peminjaman', $id);

            $pesan = 'Pengembalian dicatat.';
            if ($hasil['hari'] > 0) {
                $pesan .= " Terlambat {$hasil['hari']} hari, denda akan dikelola admin.";
            }

            return redirect()->route('petugas.pengembalian.index')->with('success', $pesan);
        }

        return redirect()->route('petugas.aktif.index')->with('error', $hasil);
    }
}