@extends('layouts.petugas')
@section('title', 'Detail Pengajuan #'.$p->id)

@section('content')
<div class="pt-grid pt-grid-eq">
    <section class="pt-card">
        <div class="pt-card-head">
            <h2 class="pt-card-title">Data peminjam</h2>
            <span class="pt-pill pt-pill-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
        </div>
        <dl class="pt-dl">
            <dt>Nama</dt><dd>{{ $p->peminjam_nama }}</dd>
            <dt>Email</dt><dd>{{ $p->peminjam_email }}</dd>
            <dt>Diajukan</dt><dd>{{ \Carbon\Carbon::parse($p->created_at)->translatedFormat('d M Y, H:i') }}</dd>
            <dt>Catatan</dt><dd style="white-space:pre-line">{{ $p->catatan ?: '—' }}</dd>
        </dl>
    </section>

    <section class="pt-card">
        <h2 class="pt-card-title" style="margin-bottom:14px">Alat & jadwal</h2>
        <dl class="pt-dl">
            <dt>Alat</dt><dd>{{ $p->alat_nama }}</dd>
            <dt>Jumlah</dt><dd>{{ $p->jumlah }} unit</dd>
            <dt>Stok tersedia</dt><dd>{{ $p->alat_stok }} unit</dd>
            <dt>Tanggal pinjam</dt><dd>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->translatedFormat('d M Y') }}</dd>
            <dt>Jatuh tempo</dt><dd>{{ \Carbon\Carbon::parse($p->jatuh_tempo)->translatedFormat('d M Y, H:i') }}</dd>
            @if ($pengembalian)
                <dt>Dikembalikan</dt><dd>{{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->translatedFormat('d M Y, H:i') }}</dd>
                <dt>Kondisi</dt><dd>{{ str_replace('_', ' ', ucfirst($pengembalian->kondisi_kembali)) }}</dd>
                <dt>Total denda</dt><dd>Rp {{ number_format($pengembalian->total_denda, 0, ',', '.') }}</dd>
            @endif
        </dl>
    </section>
</div>

<div class="pt-actions pt-mt">
    <a href="{{ route('petugas.pengajuan.index') }}" class="pt-btn">← Kembali</a>
    @if ($p->status === 'menunggu')
        <a href="{{ route('petugas.persetujuan.index') }}" class="pt-btn pt-btn-primary">Ke halaman Persetujuan</a>
    @elseif ($p->status === 'disetujui')
        <a href="{{ route('petugas.pengembalian.create', $p->id) }}" class="pt-btn pt-btn-primary">Proses pengembalian</a>
    @endif
</div>
@endsection