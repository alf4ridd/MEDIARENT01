@extends('admin.layout')
@section('title', 'Log aktivitas')

@section('content')
<style>
    .lg-stats { display:grid; grid-template-columns:repeat(3, 1fr); gap:16px; margin-bottom:16px; }
    .lg-filter { display:flex; flex-wrap:wrap; gap:12px; }
    .lg-filter .input { width:auto; flex:1 1 150px; }
    .lg-filter .lg-q { flex:2 1 240px; }
    .lg-desc { max-width:460px; line-height:1.5; }
    @media (max-width:700px) { .lg-stats { grid-template-columns:1fr; } }
</style>

<div class="head">
    <div>
        <h1>Log aktivitas</h1>
        <p>Jejak pengajuan, persetujuan, dan pengembalian peminjaman oleh pengguna dan admin.</p>
    </div>
</div>

<div class="lg-stats">
    <div class="card p-5">
        <div class="text-sm" style="color:var(--muted)">Aktivitas hari ini</div>
        <div class="text-3xl font-bold mt-1">{{ number_format($hariIni) }}</div>
    </div>
    <div class="card p-5">
        <div class="text-sm" style="color:var(--muted)">7 hari terakhir</div>
        <div class="text-3xl font-bold mt-1">{{ number_format($tujuhHari) }}</div>
    </div>
    <div class="card p-5">
        <div class="text-sm" style="color:var(--muted)">Pengguna yang mengajukan (7 hari)</div>
        <div class="text-3xl font-bold mt-1">{{ number_format($pengaju) }}</div>
    </div>
</div>

<form method="GET" class="card p-4 mb-4 lg-filter">
    <input type="search" name="q" value="{{ $q }}" class="input lg-q" placeholder="Cari nama pengguna, alat, atau kode" aria-label="Cari log">
    <select name="aksi" class="input" aria-label="Jenis aksi">
        <option value="">Semua aksi</option>
        @foreach (\App\Models\LogAktivitas::AKSI as $kunci => [$label])
            <option value="{{ $kunci }}" @selected($aksi === $kunci)>{{ $label }}</option>
        @endforeach
    </select>
    <input type="date" name="dari" value="{{ $dari }}" class="input" aria-label="Dari tanggal">
    <input type="date" name="sampai" value="{{ $sampai }}" class="input" aria-label="Sampai tanggal">
    <button class="btn btn-ghost">Terapkan</button>
    @if ($q !== '' || $aksi || $dari || $sampai)
        <a class="btn btn-ghost" href="{{ route('admin.log') }}">Reset</a>
    @endif
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pelaku</th>
                    <th>Aksi</th>
                    <th>Keterangan</th>
                    <th>Alamat IP</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($log as $l)
                @php [$labelAksi, $kelasAksi] = $l->badge; @endphp
                <tr>
                    <td class="whitespace-nowrap">
                        <div class="font-semibold">{{ $l->created_at->translatedFormat('j M Y') }}</div>
                        <div class="text-xs" style="color:var(--muted)">{{ $l->created_at->format('H:i') }} · {{ $l->created_at->diffForHumans() }}</div>
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <span class="avatar">{{ \App\Support\Ui::initials($l->pelaku->name ?? 'Sistem') }}</span>
                            <div class="min-w-0">
                                <div class="font-semibold truncate">{{ $l->pelaku->name ?? 'Sistem' }}</div>
                                <div class="text-xs truncate" style="color:var(--muted)">{{ $l->pelaku ? ucfirst($l->pelaku->role) : '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge {{ $kelasAksi }}">{{ $labelAksi }}</span></td>
                    <td class="lg-desc">{{ $l->deskripsi }}</td>
                    <td class="whitespace-nowrap text-xs" style="color:var(--muted)">{{ $l->ip ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-10" style="color:var(--muted)">
                        Belum ada aktivitas yang tercatat.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $log->links() }}</div>
@endsection