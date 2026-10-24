<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $aksi = $request->query('aksi');
        $aksi = is_string($aksi) && isset(LogAktivitas::AKSI[$aksi]) ? $aksi : null;
        $q = trim((string) $request->query('q'));
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $log = LogAktivitas::with('pelaku')
            ->when($aksi, fn ($w) => $w->where('aksi', $aksi))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('deskripsi', 'like', "%{$q}%")
                ->orWhereHas('pelaku', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%"))))
            ->when($dari, fn ($w) => $w->whereDate('created_at', '>=', $dari))
            ->when($sampai, fn ($w) => $w->whereDate('created_at', '<=', $sampai))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $hariIni = LogAktivitas::whereDate('created_at', today())->count();
        $tujuhHari = LogAktivitas::where('created_at', '>=', now()->subDays(6)->startOfDay())->count();
        $pengaju = LogAktivitas::where('aksi', 'ajukan')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->distinct()->count('user_id');

        return view('admin.log.index', compact('log', 'aksi', 'q', 'dari', 'sampai', 'hariIni', 'tujuhHari', 'pengaju'));
    }
}