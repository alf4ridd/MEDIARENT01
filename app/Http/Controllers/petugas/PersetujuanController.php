<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Petugas\Concerns\QueryPeminjaman;
use App\Support\PetugasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PersetujuanController extends Controller
{
    use QueryPeminjaman;

    public function index()
    {
        $antrean = $this->peminjamanQuery()
            ->where('p.status', 'menunggu')
            ->orderBy('p.created_at')
            ->paginate(10);

        return view('petugas.persetujuan.index', compact('antrean'));
    }

    public function setujui(int $id)
    {
        $hasil = DB::transaction(function () use ($id) {
            $p = DB::table('peminjaman')->where('id', $id)->lockForUpdate()->first();

            if (! $p || $p->status !== 'menunggu') {
                return 'Pengajuan ini sudah diproses atau tidak ditemukan.';
            }

            $alat = DB::table('alat')->where('id', $p->alat_id)->lockForUpdate()->first();

            if (! $alat || $alat->stok < $p->jumlah) {
                return 'Stok tidak cukup. Tersedia '.($alat->stok ?? 0).', diminta '.$p->jumlah.'.';
            }

            // Stok berkurang saat disetujui, bertambah lagi saat dikembalikan.
            DB::table('alat')->where('id', $alat->id)->decrement('stok', $p->jumlah);
            DB::table('peminjaman')->where('id', $id)->update([
                'status' => 'disetujui',
                'updated_at' => now(),
            ]);

            return ['alat' => $alat->nama ?? 'alat', 'jumlah' => $p->jumlah];
        });

        if (is_array($hasil)) {
            PetugasLog::catat(
                'setujui',
                Str::limit("Menyetujui pengajuan #{$id}: {$hasil['alat']} ({$hasil['jumlah']} unit)", 480),
                'peminjaman',
                $id
            );

            return back()->with('success', 'Pengajuan disetujui dan stok alat dikurangi.');
        }

        return back()->with('error', $hasil);
    }

    public function tolak(Request $request, int $id)
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $p = DB::table('peminjaman')->where('id', $id)->first();

        if (! $p || $p->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses atau tidak ditemukan.');
        }

        DB::table('peminjaman')->where('id', $id)->update([
            'status' => 'ditolak',
            'catatan' => trim(($p->catatan ? $p->catatan."\n" : '').'Ditolak: '.$data['alasan']),
            'updated_at' => now(),
        ]);

        PetugasLog::catat(
            'tolak',
            Str::limit("Menolak pengajuan #{$id}. Alasan: {$data['alasan']}", 480),
            'peminjaman',
            $id
        );

        return back()->with('success', 'Pengajuan ditolak.');
    }
}