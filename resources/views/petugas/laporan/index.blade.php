@extends('layouts.petugas')
@section('title', 'Laporan')

@section('content')
<section class="pt-card pt-no-print">
    <form method="GET" class="pt-filter">
        <div class="pt-field">
            <label for="dari">Dari tanggal</label>
            <input class="pt-input" type="date" id="dari" name="dari" value="{{ $dari }}">
        </div>
        <div class="pt-field">
            <label for="sampai">Sampai tanggal</label>
            <input class="pt-input" type="date" id="sampai" name="sampai" value="{{ $sampai }}">
        </div>
        <button class="pt-btn pt-btn-primary">Tampilkan</button>
        <a class="pt-btn" href="{{ route('petugas.laporan.ekspor', ['dari' => $dari, 'sampai' => $sampai]) }}">Ekspor CSV</a>
        <button type="button" class="pt-btn" onclick="window.print()">Cetak</button>
    </form>
    @error('sampai') <p class="pt-error" style="margin-top:8px">{{ $message }}</p> @enderror
</section>


<div class="pt-grid pt-grid-4 pt-mt" style="grid-template-columns:repeat(5,1fr)">
    <div class="pt-card pt-stat"><div class="pt-stat-label">Peminjaman disetujui</div><div class="pt-stat-value">{{ $ringkasan['peminjaman'] }}</div></div>
    <div class="pt-card pt-stat"><div class="pt-stat-label">Pengajuan ditolak</div><div class="pt-stat-value">{{ $ringkasan['ditolak'] }}</div></div>
    <div class="pt-card pt-stat"><div class="pt-stat-label">Pengembalian</div><div class="pt-stat-value">{{ $ringkasan['pengembalian'] }}</div></div>
    <div class="pt-card pt-stat is-warn"><div class="pt-stat-label">Terlambat</div><div class="pt-stat-value">{{ $ringkasan['terlambat'] }}</div></div>
    <div class="pt-card pt-stat is-bad"><div class="pt-stat-label">Total denda</div><div class="pt-stat-value" style="font-size:22px">Rp {{ number_format($ringkasan['denda'], 0, ',', '.') }}</div></div>
</div>

<section class="pt-card pt-mt">
    <div class="pt-card-head">
        <div>
            <h2 class="pt-card-title">Rincian peminjaman</h2>
            <p class="pt-sub">Periode {{ \Carbon\Carbon::parse($dari)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d M Y') }}</p>
        </div>
    </div>
    <div class="pt-table-wrap">
        <table class="pt-table">
            <thead>
                <tr><th>Tgl pinjam</th><th>Peminjam</th><th>Alat</th><th>Jml</th><th>Jatuh tempo</th><th>Kembali</th><th>Status</th><th>Telat</th><th class="pt-right">Denda</th></tr>
            </thead>
            <tbody>
            @forelse ($baris as $r)
                <tr>
                    <td class="pt-num">{{ \Carbon\Carbon::parse($r->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                    <td class="pt-strong">{{ $r->peminjam_nama }}</td>
                    <td>{{ $r->alat_nama }}</td>
                    <td class="pt-num">{{ $r->jumlah }}</td>
                    <td class="pt-num">{{ \Carbon\Carbon::parse($r->jatuh_tempo)->translatedFormat('d M Y') }}</td>
                    <td class="pt-num">{{ $r->tanggal_kembali ? \Carbon\Carbon::parse($r->tanggal_kembali)->translatedFormat('d M Y') : '—' }}</td>
                    <td><span class="pt-pill pt-pill-{{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                    <td class="pt-num">{{ $r->hari_terlambat ? $r->hari_terlambat.' hr' : '—' }}</td>
                    <td class="pt-num pt-right">{{ $r->total_denda ? 'Rp '.number_format($r->total_denda, 0, ',', '.') : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="pt-empty">Tidak ada data pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-pager pt-no-print">{{ $baris->links() }}</div>
</section>
@endsection