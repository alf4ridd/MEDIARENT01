<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $alat = Alat::with('kategori')
            ->withSum(['peminjaman as jml_dipinjam' => fn ($q) => $q->where('status', 'disetujui')], 'jumlah')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%$s%")->orWhere('kode', 'like', "%$s%")->orWhere('merek', 'like', "%$s%")))
            ->when($request->kategori_id, fn ($q, $k) => $q->where('kategori_id', $k))
            ->orderBy('nama')->paginate(10)->withQueryString();

        $kategori = Kategori::orderBy('nama')->get();

        return view('admin.alat.index', compact('alat', 'kategori'));
    }

    public function create()
    {
        return view('admin.alat.create', [
            'alat' => new Alat(['kondisi' => 'baik', 'stok' => 1]),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('alat', 'public');
        }

        Alat::create($data);

        return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function edit(Alat $alat)
    {
        return view('admin.alat.edit', [
            'alat' => $alat,
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Alat $alat)
    {
        $data = $this->validated($request, $alat);

        if ($data['stok'] < $alat->dipinjam) {
            return back()->withInput()->withErrors([
                'stok' => "Stok tidak boleh kurang dari unit yang sedang dipinjam ({$alat->dipinjam}).",
            ]);
        }

        if ($request->hasFile('foto')) {
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }
            $data['foto'] = $request->file('foto')->store('alat', 'public');
        } else {
            unset($data['foto']);
        }

        $alat->update($data);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        if ($alat->peminjaman()->exists()) {
            return back()->with('error', 'Alat ini punya riwayat peminjaman, jadi tidak bisa dihapus. Ubah kondisinya menjadi "Rusak" bila sudah tidak dipakai.');
        }

        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }
        $alat->delete();

        return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil dihapus.');
    }

    private function validated(Request $request, ?Alat $alat = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique('alat', 'kode')->ignore($alat?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'merek' => ['nullable', 'string', 'max:255'],
            'kondisi' => ['required', Rule::in(array_keys(Alat::KONDISI))],
            'stok' => ['required', 'integer', 'min:1', 'max:9999'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}