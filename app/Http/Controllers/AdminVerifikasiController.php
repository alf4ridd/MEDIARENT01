<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminVerifikasiController extends Controller
{
    private const TAB = ['menunggu', 'disetujui', 'ditolak'];

    /** Daftar verifikasi per tab (Menunggu / Disetujui / Ditolak) + pencarian. */
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), self::TAB, true) ? $request->query('tab') : 'menunggu';
        $q = trim((string) $request->query('q'));

        $dasar = User::where('role', 'peminjam');

        $hitung = (clone $dasar)
            ->selectRaw('verifikasi_status, count(*) as n')
            ->groupBy('verifikasi_status')
            ->pluck('n', 'verifikasi_status');

        $users = (clone $dasar)
            ->where('verifikasi_status', $tab)
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('verifikasi_nis', 'like', "%{$q}%")
                    ->orWhere('verifikasi_asal_sekolah', 'like', "%{$q}%")
            ))
            ->orderByDesc('verifikasi_dikirim_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.verifikasi.index', compact('users', 'tab', 'q', 'hitung'));
    }

    public function setujui(User $user)
    {
        if ($user->role !== 'peminjam' || $user->verifikasi_status !== 'menunggu') {
            return back()->with('error', 'Hanya verifikasi yang berstatus menunggu yang bisa disetujui.');
        }

        $user->forceFill([
            'verifikasi_status' => 'disetujui',
            'verifikasi_alasan' => null,
            'verifikasi_diproses_at' => now(),
        ])->save();

        return back()->with('success', $user->name . ' sekarang bisa mengajukan peminjaman.');
    }

    public function tolak(Request $request, User $user)
    {
        if ($user->role !== 'peminjam' || $user->verifikasi_status !== 'menunggu') {
            return back()->with('error', 'Hanya verifikasi yang berstatus menunggu yang bisa ditolak.');
        }

        $v = Validator::make($request->all(), [
            'alasan' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'alasan.required' => 'Tulis alasan penolakan.',
            'alasan.min' => 'Alasan penolakan terlalu singkat.',
            'alasan.max' => 'Alasan penolakan maksimal 255 karakter.',
        ]);

        if ($v->fails()) {
            return back()->with('error', $v->errors()->first());
        }

        $user->forceFill([
            'verifikasi_status' => 'ditolak',
            'verifikasi_alasan' => $v->validated()['alasan'],
            'verifikasi_diproses_at' => now(),
        ])->save();

        return back()->with('success', 'Verifikasi ' . $user->name . ' ditolak.');
    }
}