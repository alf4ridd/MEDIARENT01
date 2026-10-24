@extends('layouts.petugas')
@section('title', 'Pengembalian')

@section('content')
<section class="pt-card">
    <div class="pt-card-head">
        <div>
            <h2 class="pt-card-title">Menunggu dikembalikan</h2>
            <p class="pt-sub">Pilih peminjaman untuk mencatat pengembalian.</p>
        </div>
        <a href="{{ route('petugas.aktif.index') }}" class="pt-btn pt-btn-sm">Semua peminjaman aktif</a>
    </div>
    <div class="pt-table-wrap">
        <table class="pt-table">
            <thead><tr><th>Peminjam</th><th>Alat</th><th>Jatuh tempo</th><th class="pt-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($menunggu as $r)
                <tr>
                    <td class="pt-strong">{{ $r->peminjam_nama }}</td>
                    <td>{{ $r->alat_nama }} <span class="pt-muted">×{{ $r->jumlah }}</span></td>
                    <td class="pt-num">
                        {{ \Carbon\Carbon::parse($r->jatuh_tempo)->translatedFormat('d M Y, H:i') }}
                        @if (\Carbon\Carbon::parse($r->jatuh_tempo)->isPast()) <span class="pt-pill pt-pill-bad">Terlambat</span> @endif
                    </td>
                    <td class="pt-right"><a class="pt-btn pt-btn-primary pt-btn-sm" href="{{ route('petugas.pengembalian.create', $r->id) }}">Proses</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="pt-empty">Semua alat sudah kembali.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="pt-card pt-mt">
    <div class="pt-card-head"><h2 class="pt-card-title">Riwayat pengembalian</h2></div>
    <div class="pt-table-wrap">
        <table class="pt-table">
            <thead>
                <tr><th>Dikembalikan</th><th>Peminjam</th><th>Alat</th><th>Kondisi</th><th>Terlambat</th><th class="pt-right">Denda</th><th>Petugas</th></tr>
            </thead>
            <tbody>
            @forelse ($riwayat as $r)
                <tr>
                    <td class="pt-num">{{ \Carbon\Carbon::parse($r->tanggal_kembali)->translatedFormat('d M Y, H:i') }}</td>
                    <td class="pt-strong">{{ $r->peminjam_nama }}</td>
                    <td>{{ $r->alat_nama }} <span class="pt-muted">×{{ $r->jumlah }}</span></td>
                    <td>
                        <span class="pt-pill {{ $r->kondisi_kembali === 'baik' ? 'pt-pill-ok' : ($r->kondisi_kembali === 'rusak_ringan' ? 'pt-pill-warn' : 'pt-pill-bad') }}">
                            {{ ucfirst(str_replace('_', ' ', $r->kondisi_kembali)) }}
                        </span>
                    </td>
                    <td class="pt-num">{{ $r->hari_terlambat ? $r->hari_terlambat.' hari' : '—' }}</td>
                    <td class="pt-num pt-right">{{ $r->total_denda ? 'Rp '.number_format($r->total_denda, 0, ',', '.') : '—' }}</td>
                    <td class="pt-muted">{{ $r->petugas_nama ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="pt-empty">Belum ada riwayat pengembalian.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-pager">{{ $riwayat->links() }}</div>
</section>
@endsection