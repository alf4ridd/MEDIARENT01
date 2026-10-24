<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'menunggu');

        $peminjaman = Peminjaman::with(['user', 'alat.kategori'])
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->whereHas('user', fn ($u) => $u->where('name', 'like', "%$s%"))
                ->orWhereHas('alat', fn ($a) => $a->where('nama', 'like', "%$s%"))))
            ->latest()->paginate(10)->withQueryString();

        $hitung = Peminjaman::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.peminjaman.index', compact('peminjaman', 'status', 'hitung'));
    }

    public function create()
    {
        $alat = Alat::where('kondisi', 'baik')
            ->withSum(['peminjaman as jml_dipinjam' => fn ($q) => $q->where('status', 'disetujui')], 'jumlah')
            ->orderBy('nama')->get()
            ->filter(fn ($a) => $a->tersedia > 0)->values();

        return view('admin.peminjaman.create', [
            'users' => User::orderBy('name')->get(),
            'alat' => $alat,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'alat_id' => ['required', 'exists:alat,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $alat = Alat::findOrFail($data['alat_id']);
        if ($data['jumlah'] > $alat->tersedia) {
            return back()->withInput()->withErrors([
                'jumlah' => "Stok {$alat->nama} yang tersedia hanya {$alat->tersedia} unit.",
            ]);
        }

        Peminjaman::create($data + ['status' => 'menunggu']);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman ditambahkan dan menunggu persetujuan.');
    }

    public function setujui(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $error = DB::transaction(function () use ($peminjaman) {
            $alat = Alat::lockForUpdate()->find($peminjaman->alat_id);

            if ($alat->kondisi !== 'baik') {
                return "{$alat->nama} sedang tidak dalam kondisi baik.";
            }
            if ($alat->tersedia < $peminjaman->jumlah) {
                return "Stok {$alat->nama} tidak cukup (tersedia {$alat->tersedia} unit).";
            }

            $peminjaman->update(['status' => 'disetujui']);

            return null;
        });

        return $error ? back()->with('error', $error) : back()->with('success', 'Peminjaman disetujui.');
    }

    public function tolak(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $peminjaman->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Stok dihitung dari peminjaman aktif, jadi menghapus data otomatis mengembalikan stok.
        $peminjaman->delete();

        return back()->with('success', 'Data peminjaman dihapus.');
    }
}