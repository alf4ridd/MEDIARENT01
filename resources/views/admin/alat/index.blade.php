@extends('admin.layout')
@section('title', 'Data alat')
@section('crumb', 'Data alat')
@section('content')

<style>
    /* Foto alat: besar, jelas, dan bisa diklik untuk memperbesar */
    .alat-thumb, .alat-ph {
        flex: none; width: 64px; height: 64px; border-radius: 14px;
    }
    .alat-thumb {
        position: relative; padding: 0; cursor: zoom-in; overflow: hidden;
        background: #f1f5f9; border: 1px solid var(--line, #dbe3ef);
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .alat-thumb img { display: block; width: 100%; height: 100%; object-fit: contain; }
    .alat-thumb:hover { transform: scale(1.06); border-color: #00aeef; box-shadow: 0 8px 20px rgba(15, 40, 90, .18); }
    .alat-thumb:focus-visible { outline: 3px solid rgba(0, 174, 239, .45); outline-offset: 2px; }
    .alat-thumb::after {
        content: ''; position: absolute; right: 4px; bottom: 4px; width: 16px; height: 16px; border-radius: 50%;
        background: rgba(15, 23, 42, .55) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='6'/%3E%3Cpath d='m20 20-4-4'/%3E%3C/svg%3E") center / 10px no-repeat;
        opacity: 0; transition: opacity .18s ease;
    }
    .alat-thumb:hover::after { opacity: 1; }
    .avatar.alat-ph { display: grid; place-items: center; border-radius: 14px; }
    .alat-ph svg { width: 26px; height: 26px; }
    .who { gap: 14px; }

    /* Jendela pratinjau foto */
    .foto-lb {
        position: fixed; inset: 0; z-index: 9999; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 14px;
        padding: 24px; background: rgba(8, 15, 35, .78); -webkit-backdrop-filter: blur(5px); backdrop-filter: blur(5px);
        opacity: 0; visibility: hidden; transition: opacity .2s ease, visibility .2s ease;
    }
    .foto-lb.open { opacity: 1; visibility: visible; }
    .foto-lb-img {
        max-width: min(92vw, 900px); max-height: 78vh; border-radius: 16px; background: #fff;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .5); transform: scale(.94); transition: transform .25s cubic-bezier(.2, 1.1, .4, 1);
    }
    .foto-lb.open .foto-lb-img { transform: none; }
    .foto-lb-cap { color: #fff; font-weight: 600; font-size: .95rem; text-align: center; }
    .foto-lb-x {
        position: absolute; top: 16px; right: 16px; width: 40px; height: 40px; border: 0; border-radius: 50%; cursor: pointer;
        background: rgba(255, 255, 255, .16); color: #fff; font-size: 22px; line-height: 1; transition: background-color .2s ease, transform .15s ease;
    }
    .foto-lb-x:hover { background: #e5372b; }
    .foto-lb-x:active { transform: scale(.92); }
    @media (prefers-reduced-motion: reduce) { .alat-thumb, .foto-lb, .foto-lb-img { transition: none; } }
</style>

<div class="head">
    <div><h1>Data alat</h1><p>Kelola inventaris alat multimedia dan stoknya.</p></div>
    <div class="tools"><a class="btn btn-primary" href="{{ route('admin.alat.create') }}">@include('admin.partials.icon', ['name' => 'plus', 'class' => 'sm']) Tambah alat</a></div>
</div>

<div class="card">
    <form class="filters" method="GET">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, kode, atau merek" aria-label="Cari alat">
        <select name="kategori_id" aria-label="Kategori" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)<option value="{{ $k->id }}" @selected((string) request('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>@endforeach
        </select>
        <button class="btn" type="submit">Cari</button>
    </form>

    <div class="table-wrap">
    <table>
        <thead><tr><th>ALAT</th><th>KODE</th><th>KATEGORI</th><th>STOK</th><th>KONDISI</th><th>AKSI</th></tr></thead>
        <tbody>
        @forelse ($alat as $a)
            <tr>
                <td>
                    <div class="who">
                        @if ($a->foto_url)
                            <button type="button" class="alat-thumb" data-foto="{{ $a->foto_url }}" data-nama="{{ $a->nama }}" aria-label="Perbesar foto {{ $a->nama }}">
                                <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" loading="lazy">
                            </button>
                        @else
                            <span class="avatar alat-ph" title="Belum ada foto">@include('admin.partials.icon', ['name' => \App\Support\Ui::kategoriIcon($a->kategori->nama ?? ''), 'class' => 'sm'])</span>
                        @endif
                        <div><b>{{ $a->nama }}</b><small>{{ $a->merek ?: 'Tanpa merek' }}</small></div>
                    </div>
                </td>
                <td>{{ $a->kode }}</td>
                <td>{{ $a->kategori->nama ?? '-' }}</td>
                <td><b>{{ $a->tersedia }}</b> / {{ $a->stok }} <small>tersedia</small></td>
                <td><span class="badge {{ ['baik' => 'b-green', 'perawatan' => 'b-amber', 'rusak' => 'b-red'][$a->kondisi] ?? 'b-grey' }}">{{ \App\Models\Alat::KONDISI[$a->kondisi] ?? ucfirst($a->kondisi) }}</span></td>
                <td>
                    <div class="actions">
                        <a class="icon-btn" href="{{ route('admin.alat.edit', $a) }}" aria-label="Ubah {{ $a->nama }}">@include('admin.partials.icon', ['name' => 'edit', 'class' => 'sm'])</a>
                        <form method="POST" action="{{ route('admin.alat.destroy', $a) }}" onsubmit="return confirm('Hapus {{ addslashes($a->nama) }}?')">@csrf @method('DELETE')
                            <button class="icon-btn danger" type="submit" aria-label="Hapus {{ $a->nama }}">@include('admin.partials.icon', ['name' => 'trash', 'class' => 'sm'])</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6"><div class="empty"><b>Alat tidak ditemukan</b>Ubah kata kunci atau tambahkan alat baru.</div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="table-foot"><span>Menampilkan {{ $alat->count() }} dari {{ $alat->total() }} alat</span>{{ $alat->links('admin.partials.pagination') }}</div>
</div>

{{-- Jendela pratinjau foto --}}
<div class="foto-lb" id="fotoLb" role="dialog" aria-modal="true" aria-label="Pratinjau foto alat" aria-hidden="true">
    <button type="button" class="foto-lb-x" id="fotoLbX" aria-label="Tutup">&times;</button>
    <img class="foto-lb-img" id="fotoLbImg" alt="">
    <div class="foto-lb-cap" id="fotoLbCap"></div>
</div>

<script>
(function () {
    var lb = document.getElementById('fotoLb'), img = document.getElementById('fotoLbImg'),
        cap = document.getElementById('fotoLbCap'), x = document.getElementById('fotoLbX'), last = null;

    function open(btn) {
        last = btn;
        img.src = btn.dataset.foto;
        img.alt = 'Foto ' + btn.dataset.nama;
        cap.textContent = btn.dataset.nama;
        lb.classList.add('open');
        lb.setAttribute('aria-hidden', 'false');
        x.focus();
    }
    function close() {
        lb.classList.remove('open');
        lb.setAttribute('aria-hidden', 'true');
        if (last) last.focus();
    }

    document.addEventListener('click', function (e) {
        var b = e.target.closest ? e.target.closest('.alat-thumb') : null;
        if (b) { open(b); return; }
        if (e.target === lb || e.target === x) close();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && lb.classList.contains('open')) close();
    });
})();
</script>
@endsection