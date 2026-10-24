<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => ['nullable', 'in:menunggu,disetujui,ditolak,dikembalikan'],
        ]);

        $query = Peminjaman::with(['user', 'alat.kategori'])
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_pinjam', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal_pinjam', '<=', $d))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s));

        $ringkasan = (clone $query)->reorder()
            ->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        $data = $query->latest('tanggal_pinjam')->latest('id')->paginate(15)->withQueryString();

        return view('admin.laporan', compact('data', 'ringkasan'));
    }
}