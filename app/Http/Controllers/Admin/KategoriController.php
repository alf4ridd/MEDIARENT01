<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    private function tabel(): string
    {
        return (new Kategori)->getTable();
    }

    /** Nama kolom foreign key kategori di tabel alat (dibaca dari relasi model). */
    private function fk(): string
    {
        return (new Alat)->kategori()->getForeignKeyName();
    }

    public function index(Request $request)
    {
        $items = Kategori::query()
            ->when($request->q, fn ($q, $s) => $q->where('nama', 'like', "%{$s}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $fk     = $this->fk();
        $ids    = $items->getCollection()->pluck((new Kategori)->getKeyName());
        $jumlah = Alat::whereIn($fk, $ids)
            ->selectRaw("{$fk} as k, COUNT(*) as n")->groupBy($fk)->pluck('n', 'k');

        return view('admin.kategori.index', [
            'items'          => $items,
            'jumlah'         => $jumlah,
            'totalKategori'  => Kategori::count(),
            'punyaDeskripsi' => Schema::hasColumn($this->tabel(), 'deskripsi'),
        ]);
    }

    /** Tambah kategori baru. */
    public function store(Request $request)
    {
        $request->merge(['nama' => trim((string) $request->nama)]);
        $data = $request->validate($this->aturan(), $this->pesan());

        $kategori = new Kategori;
        $this->simpan($kategori, $data);

        return redirect()->route('admin.kategori.index')
            ->with('success', "Kategori \"{$kategori->nama}\" berhasil ditambahkan.");
    }

    /** Ubah nama kategori. */
    public function update(Request $request, Kategori $kategori)
    {
        $request->merge(['nama' => trim((string) $request->nama)]);
        $data = $request->validate($this->aturan($kategori), $this->pesan());

        $this->simpan($kategori, $data);

        return redirect()->route('admin.kategori.index')
            ->with('success', "Kategori \"{$kategori->nama}\" berhasil diperbarui.");
    }

    /** Hapus kategori (ditolak bila masih dipakai alat). */
    public function destroy(Kategori $kategori)
    {
        $dipakai = Alat::where($this->fk(), $kategori->getKey())->count();

        if ($dipakai > 0) {
            return back()->with('error', "Kategori \"{$kategori->nama}\" masih dipakai {$dipakai} alat, jadi belum bisa dihapus.");
        }

        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }

    private function aturan(?Kategori $kategori = null): array
    {
        $unik = Rule::unique($this->tabel(), 'nama');
        if ($kategori) {
            $unik = $unik->ignore($kategori->getKey(), $kategori->getKeyName());
        }

        $aturan = ['nama' => ['required', 'string', 'max:100', $unik]];

        if (Schema::hasColumn($this->tabel(), 'deskripsi')) {
            $aturan['deskripsi'] = ['nullable', 'string', 'max:255'];
        }

        return $aturan;
    }

    private function pesan(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max'      => 'Nama kategori maksimal 100 karakter.',
            'nama.unique'   => 'Kategori dengan nama ini sudah ada.',
        ];
    }

    /** Simpan dengan forceFill supaya tidak bergantung pada $fillable model. */
    private function simpan(Kategori $kategori, array $data): void
    {
        $tabel = $this->tabel();
        $kategori->forceFill(['nama' => $data['nama']]);

        if (Schema::hasColumn($tabel, 'slug')) {
            $dasar = Str::slug($data['nama']) ?: 'kategori';
            $slug  = $dasar;
            while (Kategori::where('slug', $slug)->where($kategori->getKeyName(), '!=', $kategori->getKey() ?? 0)->exists()) {
                $slug = $dasar . '-' . Str::lower(Str::random(4));
            }
            $kategori->forceFill(['slug' => $slug]);
        }

        if (Schema::hasColumn($tabel, 'deskripsi')) {
            $kategori->forceFill(['deskripsi' => $data['deskripsi'] ?? null]);
        }

        $kategori->save();
    }
}