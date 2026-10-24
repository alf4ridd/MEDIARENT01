<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VerifikasiController extends Controller
{
    /** Halaman verifikasi: pilih jalur, unggah foto/isi data, atau lihat status. */
    public function show(Request $request)
    {
        return view('peminjam.verifikasi', ['user' => $request->user()]);
    }

    /** Peminjam mengirim verifikasi (jalur umum atau pelajar) untuk diperiksa admin. */
    public function store(Request $request)
    {
        $user = $request->user();

        if (in_array($user->verifikasi_status, ['menunggu', 'disetujui'], true)) {
            return redirect()->route('peminjam.verifikasi')
                ->with('error', 'Verifikasi Anda sudah dikirim atau sudah disetujui. Hapus data verifikasi dulu bila ingin mengulang.');
        }

        $jenis = $request->validate(
            ['jenis' => ['required', 'in:umum,siswa']],
            ['jenis.*' => 'Pilih jenis verifikasi: umum atau pelajar.']
        )['jenis'];

        return $jenis === 'siswa'
            ? $this->simpanSiswa($request, $user)
            : $this->simpanUmum($request, $user);
    }

    /** Jalur umum: foto KTP + foto selfie sambil memegang KTP. */
    private function simpanUmum(Request $request, User $user)
    {
        $aturan = ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];

        $request->validate([
            'ktp' => $aturan,
            'selfie' => $aturan,
        ], [
            'ktp.required' => 'Foto KTP wajib diunggah atau diambil dengan kamera.',
            'selfie.required' => 'Foto selfie sambil memegang KTP wajib diunggah atau diambil dengan kamera.',
            '*.image' => 'File harus berupa gambar.',
            '*.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            '*.max' => 'Ukuran gambar maksimal 5 MB.',
            '*.uploaded' => 'Gambar gagal diunggah. Coba lagi dengan file yang lebih kecil.',
        ]);

        // Disimpan di disk privat; hanya bisa dibuka lewat rute verifikasi.foto
        $lama = array_filter([$user->verifikasi_ktp, $user->verifikasi_selfie]);
        $dir = 'verifikasi/' . $user->id;
        $ktp = $request->file('ktp')->store($dir, 'local');
        $selfie = $request->file('selfie')->store($dir, 'local');
        Storage::disk('local')->delete($lama);

        $user->forceFill(array_merge($this->kosong(), [
            'verifikasi_jenis' => 'umum',
            'verifikasi_ktp' => $ktp,
            'verifikasi_selfie' => $selfie,
            'verifikasi_status' => 'menunggu',
            'verifikasi_dikirim_at' => now(),
        ]))->save();

        return redirect()->route('peminjam.verifikasi')
            ->with('success', 'Verifikasi terkirim. Admin akan memeriksanya.');
    }

    /** Jalur pelajar: cukup NIS, data diri, dan asal sekolah (tanpa foto). */
    private function simpanSiswa(Request $request, User $user)
    {
        $d = $request->validate([
            'nis' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9.\-\/]+$/',
                Rule::unique('users', 'verifikasi_nis')->ignore($user->id)],
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:120'],
            'kelas' => ['required', 'string', 'max:40'],
            'asal_sekolah' => ['required', 'string', 'min:3', 'max:150'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'alamat' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'nis.required' => 'Isi Nomor Induk Siswa (NIS).',
            'nis.regex' => 'NIS hanya boleh berisi huruf, angka, titik, strip, atau garis miring.',
            'nis.unique' => 'NIS ini sudah dipakai akun lain. Hubungi admin bila ini keliru.',
            'nama_lengkap.required' => 'Isi nama lengkap sesuai data sekolah.',
            'nama_lengkap.min' => 'Nama lengkap terlalu singkat.',
            'kelas.required' => 'Isi kelas atau jurusan.',
            'asal_sekolah.required' => 'Isi asal sekolah.',
            'asal_sekolah.min' => 'Nama sekolah terlalu singkat.',
            'no_hp.required' => 'Isi nomor HP yang bisa dihubungi.',
            'no_hp.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'alamat.required' => 'Isi alamat.',
            'alamat.min' => 'Alamat terlalu singkat.',
        ]);

        // Pindah dari jalur umum: buang foto lama
        Storage::disk('local')->delete(array_filter([$user->verifikasi_ktp, $user->verifikasi_selfie]));

        $user->forceFill(array_merge($this->kosong(), [
            'verifikasi_jenis' => 'siswa',
            'verifikasi_nis' => $d['nis'],
            'verifikasi_nama_lengkap' => $d['nama_lengkap'],
            'verifikasi_kelas' => $d['kelas'],
            'verifikasi_asal_sekolah' => $d['asal_sekolah'],
            'verifikasi_no_hp' => $d['no_hp'],
            'verifikasi_alamat' => $d['alamat'],
            'verifikasi_status' => 'menunggu',
            'verifikasi_dikirim_at' => now(),
        ]))->save();

        return redirect()->route('peminjam.verifikasi')
            ->with('success', 'Data pelajar terkirim. Admin akan memeriksanya.');
    }

    /** Hapus semua data verifikasi (foto dihapus dari server) dan kembali ke status "belum". */
    public function hapus(Request $request)
    {
        $user = $request->user();

        Storage::disk('local')->delete(array_filter([$user->verifikasi_ktp, $user->verifikasi_selfie]));

        $user->forceFill(array_merge($this->kosong(), ['verifikasi_status' => 'belum']))->save();

        return redirect()->route('peminjam.verifikasi')
            ->with('success', 'Data verifikasi dan foto sudah dihapus. Verifikasi lagi sebelum mengajukan peminjaman.');
    }

    /** Menampilkan foto verifikasi: hanya pemilik, admin, atau petugas. */
    public function foto(Request $request, User $user, string $jenis)
    {
        $saya = $request->user();

        abort_unless(
            $saya->id === $user->id || in_array($saya->role, ['admin', 'petugas'], true),
            403
        );

        $path = $user->fotoVerifikasi($jenis);
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Semua kolom verifikasi dikosongkan (kecuali status). */
    private function kosong(): array
    {
        return array_fill_keys([
            'verifikasi_jenis', 'verifikasi_ktp', 'verifikasi_selfie',
            'verifikasi_alasan', 'verifikasi_dikirim_at', 'verifikasi_diproses_at',
            'verifikasi_nis', 'verifikasi_nama_lengkap', 'verifikasi_kelas',
            'verifikasi_asal_sekolah', 'verifikasi_no_hp', 'verifikasi_alamat',
        ], null);
    }
}