<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LogPetugasController extends Controller
{
    private const TABEL = 'petugas_log';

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
        if (! Schema::hasTable(self::TABEL)) {
            abort(404, 'Tabel petugas_log belum ada. Jalankan php artisan migrate.');
        }

        $kolomUser = $this->kolom(['user_id', 'petugas_id']);
        $kolomAksi = $this->kolom(['aksi', 'jenis']);
        $kolomIsi = $this->kolom(['deskripsi', 'keterangan', 'detail', 'pesan']);

        $petugasId = $request->query('petugas');
        $aksi = $request->query('aksi');
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');
        $q = trim((string) $request->query('q', ''));

        $query = DB::table(self::TABEL . ' as l')->select('l.*');

        if ($kolomUser) {
            $query->leftJoin('users as u', 'u.id', '=', 'l.' . $kolomUser)
                ->addSelect('u.name as petugas_nama');

            if ($petugasId) {
                $query->where('l.' . $kolomUser, $petugasId);
            }
        }

        if ($kolomAksi && $aksi) {
            $query->where('l.' . $kolomAksi, $aksi);
        }

        if ($dari) {
            $query->whereDate('l.created_at', '>=', $dari);
        }

        if ($sampai) {
            $query->whereDate('l.created_at', '<=', $sampai);
        }

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($w) use ($like, $kolomIsi, $kolomAksi, $kolomUser) {
                if ($kolomIsi) {
                    $w->orWhere('l.' . $kolomIsi, 'like', $like);
                }
                if ($kolomAksi) {
                    $w->orWhere('l.' . $kolomAksi, 'like', $like);
                }
                if ($kolomUser) {
                    $w->orWhere('u.name', 'like', $like);
                }
                if (! $kolomIsi && ! $kolomAksi && ! $kolomUser) {
                    $w->whereRaw('1 = 0');
                }
            });
        }

        $log = $query->orderByDesc('l.id')->paginate(20)->withQueryString();

        $ringkas = [
            'total' => DB::table(self::TABEL)->count(),
            'hari_ini' => DB::table(self::TABEL)->whereDate('created_at', today())->count(),
            'seminggu' => DB::table(self::TABEL)->where('created_at', '>=', today()->subDays(6))->count(),
        ];

        return view('admin.petugas-log.index', [
            'log' => $log,
            'ringkas' => $ringkas,
            'daftarPetugas' => DB::table('users')->where('role', 'petugas')->orderBy('name')->get(['id', 'name']),
            'daftarAksi' => $kolomAksi
                ? DB::table(self::TABEL)->whereNotNull($kolomAksi)->distinct()->orderBy($kolomAksi)->pluck($kolomAksi)
                : collect(),
            'kolomAksi' => $kolomAksi,
            'kolomIsi' => $kolomIsi,
            'filter' => compact('petugasId', 'aksi', 'dari', 'sampai', 'q'),
        ]);
    }
}