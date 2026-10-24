{{-- Kartu alat untuk katalog dan dashboard. Variabel: $a (model Alat) --}}
@php
    $sisa = $a->tersedia;
    $tunggakan = \App\Support\Denda::tunggakan(auth()->id());
@endphp

@once
<style>
    /* Area foto punya tinggi tetap, foto apa pun dipotong rapi dan tidak menimpa teks. */
    .pj-alat .pj-alat-img { position: relative; aspect-ratio: 4 / 3; overflow: hidden; display: grid; place-items: center; }
    .pj-alat .pj-alat-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
</style>
@endonce

<article class="pj-alat">
    <div class="pj-alat-img">
        @if ($a->foto_url)
            <img src="{{ $a->foto_url }}" alt="{{ $a->nama }}" loading="lazy">
        @else
            @include('admin.partials.icon', ['name' => 'camera'])
        @endif
        <span class="pj-stok {{ $sisa <= 2 ? 'low' : '' }}">{{ $sisa }} unit tersedia</span>
    </div>
    <div class="pj-alat-body">
        <small>{{ $a->kategori->nama ?? 'Umum' }}</small>
        <b>{{ $a->nama }}</b>

        @if ($tunggakan['ada'])
            <a class="pj-btn pj-btn-soft pj-btn-sm" href="{{ route('peminjam.pengembalian') }}"
               title="Lunasi denda {{ \App\Support\Denda::rupiah($tunggakan['total']) }} untuk bisa mengajukan lagi">
                Bayar denda dulu
            </a>
        @else
            <a class="pj-btn pj-btn-primary pj-btn-sm" href="{{ route('peminjam.ajukan', ['alat' => $a->id]) }}">
                @include('admin.partials.icon', ['name' => 'plus']) Ajukan pinjam
            </a>
        @endif
    </div>
</article>