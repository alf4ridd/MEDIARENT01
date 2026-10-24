<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    /**
     * Menampilkan halaman profil peminjam.
     *
     * Data yang ditampilkan:
     * - Informasi pengguna yang sedang login.
     * - Status verifikasi akun.
     * - Ringkasan aktivitas peminjaman.
     */
    public function show(Request $request)
    {
        // Mengambil pengguna yang sedang login.
        $user = $request->user();

        // Menghitung jumlah peminjaman berdasarkan status
        // khusus untuk pengguna yang sedang login.
        $hitung = Peminjaman::where('user_id', $user->id)
            ->selectRaw('status, COUNT(*) as n')
            ->groupBy('status')
            ->pluck('n', 'status');

        // Mengirim data pengguna dan statistik ke halaman profil.
        return view('peminjam.profil', [
            'user' => $user,
            'hitung' => $hitung,
        ]);
    }

    /**
     * Memperbarui nama profil peminjam.
     *
     * Email tidak dapat diubah melalui halaman profil ini.
     */
    public function update(Request $request)
    {
        // Validasi nama yang dikirim dari formulir.
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.string' => 'Nama harus berupa teks.',
            'name.min' => 'Nama minimal 3 karakter.',
            'name.max' => 'Nama maksimal 100 karakter.',
        ]);

        // Menghapus spasi di awal dan akhir nama.
        $nama = trim($data['name']);

        // Memastikan nama tetap valid setelah spasi dihapus.
        if (mb_strlen($nama) < 3) {
            return back()
                ->withErrors([
                    'name' => 'Nama minimal 3 karakter.',
                ])
                ->withInput();
        }

        // Memperbarui nama pengguna yang sedang login.
        $user = $request->user();

        $user->forceFill([
            'name' => $nama,
        ])->save();

        // Kembali ke halaman profil dengan pesan berhasil.
        return redirect()
            ->route('peminjam.profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}