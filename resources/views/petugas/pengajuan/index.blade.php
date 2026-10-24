@extends('layouts.petugas')
@section('title', 'Pengajuan Peminjaman')

@section('content')
<section class="pt-card">
    <form method="GET" class="pt-filter" style="margin-bottom:16px">
        <div class="pt-field">
            <label for="q">Cari</label>
            <input class="pt-input" id="q" name="q" value="{{ $cari }}" placeholder="Nama peminjam atau alat">
        </div>
        <div class="pt-field">
            <label for="status">Status</label>
            <select class="pt-select" id="status" name="status">
                <option value="">Semua</option>
                @foreach (['menunggu', 'disetujui', 'ditolak', 'dikembalikan'] as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <button class="pt-btn pt-btn-primary">Terapkan</button>
        @if ($cari || $status)
            <a href="{{ route('petugas.pengajuan.index') }}" class="pt-btn">Reset</a>
        @endif
    </form>

    <div class="pt-table-wrap">
        <table class="pt-table">
            <thead>
                <tr><th>Peminjam</th><th>Alat</th><th>Jumlah</th><th>Pinjam</th><th>Jatuh tempo</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($daftar as $r)
                <tr>
                    <td><div class="pt-strong">{{ $r->peminjam_nama }}</div><div class="pt-muted">{{ $r->peminjam_email }}</div></td>
                    <td>{{ $r->alat_nama }}</td>
                    <td class="pt-num">{{ $r->jumlah }}</td>
                    <td class="pt-num">{{ \Carbon\Carbon::parse($r->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                    <td class="pt-num">{{ \Carbon\Carbon::parse($r->jatuh_tempo)->translatedFormat('d M Y, H:i') }}</td>
                    <td><span class="pt-pill pt-pill-{{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                    <td class="pt-right"><a class="pt-btn pt-btn-sm" href="{{ route('petugas.pengajuan.show', $r->id) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="pt-empty">Tidak ada pengajuan yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-pager">{{ $daftar->links() }}</div>
</section>
@endsection