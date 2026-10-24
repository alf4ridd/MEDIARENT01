@extends('layouts.peminjam-sidebar')

@section('title', 'Katalog alat')

@section('content')
<div class="pj-page">

    <section class="pj-hero" style="padding:28px 36px;">
        <div>
            <span class="pj-eyebrow">Katalog</span>
            <h1>Temukan alat yang Anda butuhkan</h1>
            <p>Hanya alat berkondisi baik dengan stok tersedia yang ditampilkan di sini.</p>
        </div>
    </section>

    <div class="pj-toolbar">
        <form class="pj-search" method="GET" action="{{ route('peminjam.alat') }}" role="search">
            @include('admin.partials.icon', ['name' => 'search'])
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama alat..." aria-label="Cari alat">
            @if ($kategoriId)<input type="hidden" name="kategori" value="{{ $kategoriId }}">@endif
        </form>

        <nav class="pj-chips" aria-label="Filter kategori">
            <a class="pj-chip {{ $kategoriId ? '' : 'on' }}" href="{{ route('peminjam.alat', array_filter(['q' => $q])) }}">Semua</a>
            @foreach ($kategori as $k)
                <a class="pj-chip {{ (string) $kategoriId === (string) $k->id ? 'on' : '' }}"
                   href="{{ route('peminjam.alat', array_filter(['q' => $q, 'kategori' => $k->id])) }}">{{ $k->nama }}</a>
            @endforeach
        </nav>
    </div>

    @if ($alat->isNotEmpty())
        <div class="pj-cards">
            @foreach ($alat as $a) @include('peminjam.partials.alat-card') @endforeach
        </div>
        @if ($alat->hasPages())<div class="pj-pager" style="padding-inline:0;">{{ $alat->links() }}</div>@endif
    @else
        <div class="pj-card">
            <div class="pj-empty">
                <div class="pj-stat-ico blue">@include('admin.partials.icon', ['name' => 'search'])</div>
                <h3>Alat tidak ditemukan</h3>
                <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                <a class="pj-btn pj-btn-soft" href="{{ route('peminjam.alat') }}">Reset filter</a>
            </div>
        </div>
    @endif
</div>
@endsection