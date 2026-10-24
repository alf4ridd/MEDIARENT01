@extends('admin.layout')
@section('title', 'Kategori')

@section('content')
<style>
    .kat-dlg { margin:auto; border:0; border-radius:16px; padding:24px; width:calc(100% - 32px); max-width:440px; color:var(--ink); font-family:inherit; box-shadow:0 24px 60px rgba(15,25,50,.25); }
    .kat-dlg::backdrop { background:rgba(15,25,50,.45); backdrop-filter:blur(4px); }
    .kat-dlg[open] { animation:kat-in .18s ease-out; }
    @keyframes kat-in { from { opacity:0; transform:translateY(8px) scale(.98); } to { opacity:1; transform:none; } }
    @media (prefers-reduced-motion:reduce) { .kat-dlg[open] { animation:none; } }
    .kat-dlg h2 { font-size:1.1rem; font-weight:700; margin:0 0 4px; }
    .kat-dlg .sub { color:var(--muted); font-size:.85rem; margin:0 0 18px; }
    .kat-dlg .row { margin-bottom:14px; }
    .kat-dlg .acts { display:flex; justify-content:flex-end; gap:10px; margin-top:20px; }
    .kat-tile { width:38px; height:38px; border-radius:10px; display:grid; place-items:center; flex:none; background:color-mix(in srgb, var(--accent) 14%, #fff); color:var(--accent); font-weight:700; }
</style>

<div class="head">
    <div><h1>Kategori alat</h1><p>Kelompokkan alat multimedia agar mudah dicari dan dikelola.</p></div>
    <div class="tools">
        <button class="btn btn-primary" type="button" id="btnTambah">
            @include('admin.partials.icon', ['name' => 'plus', 'class' => 'sm']) Tambah kategori
        </button>
    </div>
</div>

<div class="card">
    <form method="GET" class="p-4 flex flex-col sm:flex-row gap-3" style="border-bottom:1px solid var(--line)">
        <input type="search" name="q" value="{{ request('q') }}" class="input sm:flex-1" placeholder="Cari nama kategori" aria-label="Cari kategori">
        <button class="btn btn-ghost">Cari</button>
        @if (request('q'))<a class="btn btn-ghost" href="{{ route('admin.kategori.index') }}">Atur ulang</a>@endif
    </form>

    <div class="overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Kategori</th>
                    @if ($punyaDeskripsi)<th>Deskripsi</th>@endif
                    <th>Jumlah alat</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($items as $k)
                @php $n = (int) ($jumlah[$k->getKey()] ?? 0); @endphp
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="kat-tile">{{ strtoupper(mb_substr($k->nama, 0, 1)) }}</div>
                            <div class="font-semibold">{{ $k->nama }}</div>
                        </div>
                    </td>
                    @if ($punyaDeskripsi)<td style="color:var(--muted)">{{ $k->deskripsi ?: '-' }}</td>@endif
                    <td><span class="badge {{ $n ? 'b-green' : 'b-gray' }}">{{ $n }} alat</span></td>
                    <td>
                        <div class="flex justify-end gap-2">
                            <button type="button" class="btn btn-ghost btn-sm" data-edit
                                    data-id="{{ $k->getKey() }}" data-nama="{{ $k->nama }}" data-deskripsi="{{ $k->deskripsi ?? '' }}">Edit</button>
                            <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}"
                                  onsubmit="return confirm('Hapus kategori {{ addslashes($k->nama) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit" @disabled($n > 0)
                                        @if ($n > 0) title="Masih dipakai {{ $n }} alat" @endif>Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $punyaDeskripsi ? 4 : 3 }}" class="text-center py-10" style="color:var(--muted)">
                        {{ request('q') ? 'Kategori tidak ditemukan.' : 'Belum ada kategori. Klik "Tambah kategori" untuk membuat yang pertama.' }}
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $items->links() }}</div>

{{-- Form tambah / ubah kategori --}}
<dialog class="kat-dlg" id="katDlg" aria-labelledby="katJudul">
    <form method="POST" id="katForm" action="{{ route('admin.kategori.store') }}">
        @csrf
        <span id="katMethod"></span>
        <input type="hidden" name="_form" id="katMode" value="tambah">
        <input type="hidden" name="_id" id="katId" value="">

        <h2 id="katJudul">Tambah kategori</h2>
        <p class="sub" id="katSub">Isi nama kategori baru.</p>

        <div class="row">
            <label class="label" for="katNama">Nama kategori</label>
            <input class="input @error('nama') is-invalid @enderror" id="katNama" name="nama" value="{{ old('nama') }}" maxlength="100" required placeholder="Contoh: Kamera">
            @error('nama')<div class="err">{{ $message }}</div>@enderror
        </div>

        @if ($punyaDeskripsi)
        <div class="row">
            <label class="label" for="katDesk">Deskripsi (opsional)</label>
            <input class="input @error('deskripsi') is-invalid @enderror" id="katDesk" name="deskripsi" value="{{ old('deskripsi') }}" maxlength="255">
            @error('deskripsi')<div class="err">{{ $message }}</div>@enderror
        </div>
        @endif

        <div class="acts">
            <button type="button" class="btn btn-ghost" id="katBatal">Batal</button>
            <button type="submit" class="btn btn-primary" id="katSimpan">Simpan</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
(() => {
    const dlg = document.getElementById('katDlg'), form = document.getElementById('katForm');
    const mode = document.getElementById('katMode'), idIn = document.getElementById('katId');
    const nama = document.getElementById('katNama'), desk = document.getElementById('katDesk');
    const judul = document.getElementById('katJudul'), sub = document.getElementById('katSub');
    const metode = document.getElementById('katMethod'), simpan = document.getElementById('katSimpan');
    const urlTambah = @json(route('admin.kategori.store'));
    const urlUbah = @json(route('admin.kategori.update', '__ID__'));

    const buka = (m, id = '', n = '', d = '', pertahankanError = false) => {
        const edit = m === 'edit';
        form.action = edit ? urlUbah.replace('__ID__', id) : urlTambah;
        metode.innerHTML = edit ? '<input type="hidden" name="_method" value="PUT">' : '';
        mode.value = m; idIn.value = id;
        judul.textContent = edit ? 'Ubah kategori' : 'Tambah kategori';
        sub.textContent = edit ? 'Perbarui nama kategori.' : 'Isi nama kategori baru.';
        simpan.textContent = edit ? 'Simpan perubahan' : 'Simpan';
        nama.value = n; if (desk) desk.value = d;
        if (!pertahankanError) {
            dlg.querySelectorAll('.err').forEach(e => e.remove());
            dlg.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
        }
        dlg.showModal();
        nama.focus(); nama.select();
    };

    document.getElementById('btnTambah').addEventListener('click', () => buka('tambah'));
    document.getElementById('katBatal').addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', e => {
        const r = dlg.getBoundingClientRect();
        if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dlg.close();
    });
    document.querySelectorAll('[data-edit]').forEach(b => b.addEventListener('click', () =>
        buka('edit', b.dataset.id, b.dataset.nama, b.dataset.deskripsi || '')));

    @if ($errors->any() && old('_form'))
        buka(@json(old('_form')), @json((string) old('_id')), @json((string) old('nama')), @json((string) old('deskripsi')), true);
    @endif
})();
</script>
@endpush