<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Support\PetugasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $aksi   = $request->query('aksi');
        $cari   = trim((string) $request->query('q'));
        $dari   = $request->query('dari');
        $sampai = $request->query('sampai');
        $admin  = $request->user()->role === 'admin';
        $uid    = $request->user()->id;

        // Petugas hanya melihat log miliknya; admin melihat semua.
        $dasar = fn () => DB::table('petugas_log as l')
            ->when(! $admin, fn ($q) => $q->where('l.user_id', $uid));

        $ringkas = [
            'hari_ini' => $dasar()->whereDate('l.created_at', today())->count(),
            'minggu'   => $dasar()->where('l.created_at', '>=', today()->subDays(6))->count(),
            'total'    => $dasar()->count(),
        ];

        $daftar = $dasar()
            ->leftJoin('users as u', 'u.id', '=', 'l.user_id')
            ->select('l.*', 'u.name as petugas_nama')
            ->when($aksi && array_key_exists($aksi, PetugasLog::AKSI), fn ($q) => $q->where('l.aksi', $aksi))
            ->when($cari !== '', fn ($q) => $q->where('l.deskripsi', 'like', "%{$cari}%"))
            ->when($dari, fn ($q) => $q->whereDate('l.created_at', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('l.created_at', '<=', $sampai))
            ->orderByDesc('l.id')
            ->paginate(15)
            ->withQueryString();

        return view('petugas.log.index', compact('daftar', 'ringkas', 'aksi', 'cari', 'dari', 'sampai', 'admin'));
    }
}