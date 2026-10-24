<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Support\PetugasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BantuanController extends Controller
{
    public const KATEGORI = [
        'aplikasi'   => 'Aplikasi / error sistem',
        'peminjaman' => 'Data peminjaman',
        'stok'       => 'Stok alat',
        'akun'       => 'Akun & kata sandi',
        'lainnya'    => 'Lainnya',
    ];

    public function index()
    {
        $wa    = $this->nomorWa(config('petugas.bantuan.whatsapp'));
        $email = config('petugas.bantuan.email');

        $kendala = DB::table('kendala_petugas')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('petugas.bantuan.index', [
            'wa'       => $wa,
            'email'    => $email,
            'kendala'  => $kendala,
            'kategori' => self::KATEGORI,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori'  => ['required', 'in:'.implode(',', array_keys(self::KATEGORI))],
            'prioritas' => ['required', 'in:rendah,sedang,tinggi'],
            'judul'     => ['required', 'string', 'min:5', 'max:150'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'judul.required'     => 'Judul kendala wajib diisi.',
            'judul.min'          => 'Judul minimal 5 karakter.',
            'deskripsi.required' => 'Jelaskan kendala yang Anda alami.',
            'deskripsi.min'      => 'Deskripsi minimal 10 karakter.',
        ]);

        $id = DB::table('kendala_petugas')->insertGetId([
            'user_id'    => auth()->id(),
            'kategori'   => $data['kategori'],
            'prioritas'  => $data['prioritas'],
            'judul'      => $data['judul'],
            'deskripsi'  => $data['deskripsi'],
            'status'     => 'baru',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        PetugasLog::catat('kendala', "Mengirim kendala #{$id} ke admin: {$data['judul']}", 'kendala', $id);

        return back()->with('success', 'Kendala berhasil dikirim ke admin. Kami akan menindaklanjutinya secepatnya.');
    }

    /** 0838... -> 62838... (format wa.me) */
    private function nomorWa(?string $nomor): ?string
    {
        $angka = preg_replace('/\D+/', '', (string) $nomor);

        if ($angka === '') {
            return null;
        }
        if (str_starts_with($angka, '0')) {
            return '62'.substr($angka, 1);
        }

        return $angka;
    }
}