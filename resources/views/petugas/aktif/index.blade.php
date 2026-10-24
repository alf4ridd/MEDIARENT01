@extends('layouts.petugas')
@section('title', 'Peminjaman Aktif')

@section('content')
<section class="pt-card">
    <form method="GET" class="pt-filter" style="margin-bottom:16px">
        <div class="pt-field">
            <label for="q">Cari</label>
            <input class="pt-input" id="q" name="q" value="{{ $cari }}" placeholder="Nama peminjam atau alat">
        </div>
        <div class="pt-field">
            <label for="filter">Tampilkan</label>
            <select class="pt-select" id="filter" name="filter">
                <option value="">Semua aktif</option>
                <option value="hari-ini" @selected($filter === 'hari-ini')>Jatuh tempo hari ini</option>
                <option value="terlambat" @selected($filter === 'terlambat')>Terlambat</option>
            </select>
        </div>
        <button class="pt-btn pt-btn-primary">Terapkan</button>
        @if ($cari || $filter)
            <a href="{{ route('petugas.aktif.index') }}" class="pt-btn">Reset</a>
        @endif
    </form>

    <div class="pt-table-wrap">
        <table class="pt-table">
            <thead>
                <tr><th>Peminjam</th><th>Alat</th><th>Jumlah</th><th>Pinjam</th><th>Jatuh tempo</th><th>Keterangan</th><th class="pt-right">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($daftar as $r)
                @php
                    $tempo = \Carbon\Carbon::parse($r->jatuh_tempo);
                    $telat = $tempo->isPast();
                    $hariIni = ! $telat && $tempo->isToday();
                @endphp
                <tr class="{{ $telat ? 'pt-row-bad' : ($hariIni ? 'pt-row-warn' : '') }}">
                    <td class="pt-strong">{{ $r->peminjam_nama }}</td>
                    <td>{{ $r->alat_nama }}</td>
                    <td class="pt-num">{{ $r->jumlah }}</td>
                    <td class="pt-num">{{ \Carbon\Carbon::parse($r->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                    <td class="pt-num">{{ $tempo->translatedFormat('d M Y, H:i') }}</td>
                    <td>
                        @if ($telat)
                            <span class="pt-pill pt-pill-bad">Terlambat {{ $tempo->diffForHumans(null, true) }}</span>
                        @elseif ($hariIni)
                            <span class="pt-pill pt-pill-warn">Jatuh tempo hari ini</span>
                        @else
                            <span class="pt-pill pt-pill-ok">{{ $tempo->diffForHumans() }}</span>
                        @endif
                    </td>
                    <td class="pt-right">
                        <a class="pt-btn pt-btn-primary pt-btn-sm" href="{{ route('petugas.pengembalian.create', $r->id) }}">Proses pengembalian</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="pt-empty">Tidak ada peminjaman aktif.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-pager">{{ $daftar->links() }}</div>
</section>
@endsection