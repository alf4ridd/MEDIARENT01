@extends('admin.layout')
@section('title', 'Laporan')
@section('crumb', 'Laporan')
@section('content')
<div class="head">
    <div><h1>Laporan peminjaman</h1><p>Rekap peminjaman berdasarkan periode dan status.</p></div>
    <div class="tools">
        <a class="btn" href="{{ route('admin.laporan.excel', request()->only(['dari', 'sampai', 'status'])) }}">@include('admin.partials.icon', ['name' => 'download', 'class' => 'sm']) Unduh Excel</a>
        <button class="btn" type="button" onclick="window.print()">@include('admin.partials.icon', ['name' => 'print', 'class' => 'sm']) Cetak</button>
    </div>
</div>

<div class="stats">
    <div class="card stat"><div><small>Menunggu</small><strong>{{ $ringkasan['menunggu'] ?? 0 }}</strong></div></div>
    <div class="card stat"><div><small>Dipinjam</small><strong>{{ $ringkasan['disetujui'] ?? 0 }}</strong></div></div>
    <div class="card stat"><div><small>Dikembalikan</small><strong>{{ $ringkasan['dikembalikan'] ?? 0 }}</strong></div></div>
    <div class="card stat"><div><small>Ditolak</small><strong>{{ $ringkasan['ditolak'] ?? 0 }}</strong></div></div>
</div>

<div class="card">
    <form class="filters" method="GET">
        <input type="date" name="dari" value="{{ request('dari') }}" aria-label="Dari tanggal">
        <input type="date" name="sampai" value="{{ request('sampai') }}" aria-label="Sampai tanggal">
        <select name="status" aria-label="Status">
            <option value="">Semua status</option>
            @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'ditolak' => 'Ditolak'] as $v => $l)
                <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Terapkan</button>
        @if (request()->hasAny(['dari', 'sampai', 'status']))<a class="btn" href="{{ route('admin.laporan') }}">Atur ulang</a>@endif
    </form>
    @error('sampai')<div class="err" style="padding:0 20px 12px">{{ $message }}</div>@enderror

    <div class="table-wrap">
    <table>
        <thead><tr><th>KODE</th><th>PEMINJAM</th><th>ALAT</th><th>PERIODE</th><th>JUMLAH</th><th>STATUS</th></tr></thead>
        <tbody>
        @forelse ($data as $p)
            @php [$label, $cls] = $p->badge; @endphp
            <tr>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->user->name ?? '-' }}</td>
                <td><b>{{ $p->alat->nama ?? '-' }}</b><small>{{ $p->alat->kategori->nama ?? '-' }}</small></td>
                <td>{{ $p->periodeLabel() }}</td>
                <td>{{ $p->jumlah }} unit</td>
                <td><span class="badge {{ $cls }}">{{ $label }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6"><div class="empty"><b>Belum ada data</b>Ubah periode atau status untuk melihat peminjaman lain.</div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="table-foot"><span>Menampilkan {{ $data->count() }} dari {{ $data->total() }} peminjaman</span>{{ $data->links('admin.partials.pagination') }}</div>
</div>
@endsection