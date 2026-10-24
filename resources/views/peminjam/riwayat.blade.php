@extends('layouts.peminjam-sidebar')

@section('title', 'Riwayat')

@section('content')
@php
    $tab = [
        [null, 'Semua', $hitung->sum()],
        ['menunggu', 'Menunggu', $hitung['menunggu'] ?? 0],
        ['disetujui', 'Dipinjam', $hitung['disetujui'] ?? 0],
        ['dikembalikan', 'Dikembalikan', $hitung['dikembalikan'] ?? 0],
        ['ditolak', 'Ditolak', $hitung['ditolak'] ?? 0],
    ];
@endphp
<div class="pj-page">

    <section class="pj-hero" style="padding:28px 36px;">
        <div>
            <span class="pj-eyebrow">Riwayat</span>
            <h1>Semua peminjaman Anda</h1>
            <p>Lihat status, periode, dan catatan setiap pengajuan yang pernah dibuat.</p>
        </div>
        <a class="pj-btn pj-btn-white" href="{{ route('peminjam.ajukan') }}">@include('admin.partials.icon', ['name' => 'plus']) Ajukan baru</a>
    </section>

    <nav class="pj-tabs" aria-label="Filter status">
        @foreach ($tab as [$kunci, $label, $n])
            <a class="pj-tab {{ ($status ?? null) === $kunci ? 'on' : '' }}" href="{{ route('peminjam.riwayat', $kunci ? ['status' => $kunci] : []) }}">
                {{ $label }} <em>{{ $n }}</em>
            </a>
        @endforeach
    </nav>

    <section class="pj-card">
        @if ($riwayat->isNotEmpty())
            <div class="pj-table-wrap">
                <table class="pj-table">
                    <thead>
                        <tr><th>Kode</th><th>Alat</th><th>Jumlah</th><th>Periode</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $p)
                            @php $b = $p->badge; @endphp
                            <tr>
                                <td class="kode">{{ $p->kode }}</td>
                                <td>
                                    <div class="nama">
                                        <span class="pj-thumb">
                                            @if ($p->alat?->foto_url)<img src="{{ $p->alat->foto_url }}" alt="">@else @include('admin.partials.icon', ['name' => 'camera'])@endif
                                        </span>
                                        <span>{{ $p->alat->nama ?? 'Alat dihapus' }}</span>
                                    </div>
                                </td>
                                <td>{{ $p->jumlah }} unit</td>
                                <td>{{ $p->periodeLabel() }}</td>
                                <td><span class="pj-badge pj-{{ $b[1] }}">{{ $b[0] }}</span></td>
                                <td style="text-align:right;">
                                    @if ($p->status === 'menunggu')
                                        <form method="POST" action="{{ route('peminjam.batal', $p) }}" onsubmit="return confirm('Batalkan pengajuan {{ $p->kode }}?')">
                                            @csrf @method('DELETE')
                                            <button class="pj-btn pj-btn-danger pj-btn-sm" type="submit">Batalkan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($riwayat->hasPages())<div class="pj-pager">{{ $riwayat->links() }}</div>@endif
        @else
            <div class="pj-empty">
                <div class="pj-stat-ico blue">@include('admin.partials.icon', ['name' => 'swap'])</div>
                <h3>Belum ada riwayat</h3>
                <p>Peminjaman yang Anda ajukan akan muncul di sini.</p>
                <a class="pj-btn pj-btn-primary" href="{{ route('peminjam.alat') }}">Jelajahi katalog</a>
            </div>
        @endif
    </section>
</div>
@endsection