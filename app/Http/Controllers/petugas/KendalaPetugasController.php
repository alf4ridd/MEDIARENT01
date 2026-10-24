<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Petugas\BantuanController;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KendalaPetugasController extends Controller
{
    private const TABEL = 'kendala_petugas';

    private const LABEL_STATUS = [
        'baru'     => 'Baru',
        'diproses' => 'Diproses',
        'selesai'  => 'Selesai',
    ];

    /** Cari nama kolom pertama yang benar-benar ada di tabel. */
    private function kolom(array $kandidat): ?string
    {
        foreach ($kandidat as $nama) {
            if (Schema::hasColumn(self::TABEL, $nama)) {
                return $nama;
            }
        }

        return null;
    }

    public function index(Request $request)
    {
        $status = $request->query('status');
        $prioritas = $request->query('prioritas');
        $q = trim((string) $request->query('q', ''));

        // Tabel belum ada: tampilkan halaman kosong, bukan error 500
        if (! Schema::hasTable(self::TABEL)) {
            return view('admin.kendala.index', [
                'kendala'   => new LengthAwarePaginator([], 0, 10),
                'hitung'    => collect(),
                'total'     => 0,
                'status'    => $status,
                'prioritas' => $prioritas,
                'q'         => $q,
                'kolomIsi'  => null,
                'kategori'  => BantuanController::KATEGORI,
            ]);
        }

        $kolomUser = $this->kolom(['user_id', 'petugas_id']);
        $kolomIsi = $this->kolom(['deskripsi', 'penjelasan', 'isi', 'pesan']);

        $query = DB::table(self::TABEL . ' as k')->select('k.*');

        if ($kolomUser) {
            $query->leftJoin('users as u', 'u.id', '=', 'k.' . $kolomUser)
                ->addSelect('u.name as petugas_nama', 'u.email as petugas_email');
        }

        if (in_array($status, ['baru', 'diproses', 'selesai'], true)) {
            $query->where('k.status', $status);
        }

        if (in_array($prioritas, ['rendah', 'sedang', 'tinggi'], true)) {
            $query->where('k.prioritas', $prioritas);
        }

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($w) use ($like, $kolomIsi, $kolomUser) {
                $w->where('k.judul', 'like', $like);
                if ($kolomIsi) {
                    $w->orWhere('k.' . $kolomIsi, 'like', $like);
                }
                if ($kolomUser) {
                    $w->orWhere('u.name', 'like', $like);
                }
            });
        }

        $kendala = $query
            ->orderByRaw("FIELD(k.status, 'baru', 'diproses', 'selesai')")
            ->orderByRaw("FIELD(k.prioritas, 'tinggi', 'sedang', 'rendah')")
            ->orderByDesc('k.created_at')
            ->paginate(10)
            ->withQueryString();

        $hitung = DB::table(self::TABEL)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.kendala.index', [
            'kendala'   => $kendala,
            'hitung'    => $hitung,
            'total'     => (int) $hitung->sum(),
            'status'    => $status,
            'prioritas' => $prioritas,
            'q'         => $q,
            'kolomIsi'  => $kolomIsi,
            'kategori'  => BantuanController::KATEGORI,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'status'    => ['required', 'in:baru,diproses,selesai'],
            'tanggapan' => ['nullable', 'string', 'max:2000'],
        ]);

        $baris = DB::table(self::TABEL)->where('id', $id)->first();
        abort_if(! $baris, 404);

        $ubah = ['status' => $data['status']];
        $tanggapanBaru = false;

        // Tanggapan hanya diubah bila memang dikirim (tombol cepat tidak mengirimnya)
        if ($request->has('tanggapan')) {
            $tanggapan = trim((string) ($data['tanggapan'] ?? ''));
            $ubah['tanggapan'] = $tanggapan !== '' ? $tanggapan : null;

            if ($tanggapan !== '') {
                $tanggapanBaru = $tanggapan !== trim((string) ($baris->tanggapan ?? ''));

                if (Schema::hasColumn(self::TABEL, 'ditanggapi_oleh')) {
                    $ubah['ditanggapi_oleh'] = $request->user()->id;
                }
                if (Schema::hasColumn(self::TABEL, 'ditanggapi_pada')) {
                    $ubah['ditanggapi_pada'] = now();
                }
            }
        }

        if (Schema::hasColumn(self::TABEL, 'updated_at')) {
            $ubah['updated_at'] = now();
        }

        DB::table(self::TABEL)->where('id', $id)->update($ubah);

        $label = self::LABEL_STATUS[$data['status']];
        $pesan = $tanggapanBaru
            ? 'Tanggapan tersimpan dan status diubah menjadi ' . $label . '.'
            : 'Status kendala diubah menjadi ' . $label . '.';

        // Kembali ke halaman semula (filter tetap terbawa), langsung ke kartu yang diubah
        $kembali = strtok(url()->previous(route('admin.kendala.index')), '#');

        return redirect($kembali . '#kendala-' . $id)->with('success', $pesan);
    }
}