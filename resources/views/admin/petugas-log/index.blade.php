@extends('admin.layout')
@section('title', 'Log petugas')

@section('content')
<style>
    .lp-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin: 18px 0; }
    .lp-stat {
        padding: 16px 18px; border-radius: 14px; background: #fff; border: 1px solid var(--line, #e3e8f3);
        border-top: 3px solid var(--c); transition: transform .2s, box-shadow .2s; animation: lp-rise .4s ease both;
    }
    .lp-stat:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(27,42,75,.1); }
    .lp-stat:nth-child(2) { animation-delay: .05s; }
    .lp-stat:nth-child(3) { animation-delay: .1s; }
    .lp-stat small { display: block; font-weight: 600; color: var(--muted, #6b7897); }
    .lp-stat b { display: block; font-size: 1.8rem; line-height: 1.2; color: var(--c); }
    @keyframes lp-rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }

    .lp-filter { display: flex; gap: 10px; flex-wrap: wrap; align-items: end; margin-bottom: 16px; }
    .lp-filter .field { display: flex; flex-direction: column; gap: 4px; }
    .lp-filter .input { width: auto; min-width: 150px; }
    .lp-filter .lp-q { flex: 1 1 220px; }
    .lp-filter .lp-q .input { width: 100%; }

    .lp-badge { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: .74rem; font-weight: 700; white-space: nowrap; background: var(--grey-soft, #eef1f7); color: #5a6a8c; }
    .lp-ok { background: #DCFCE7; color: #166534; }
    .lp-bad { background: #FEE2E2; color: #991B1B; }
    .lp-info { background: #DBEAFE; color: #1D4ED8; }
    .lp-warn { background: #FEF3C7; color: #92400E; }
    .lp-who { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; white-space: nowrap; }
    .lp-av { width: 26px; height: 26px; border-radius: 50%; display: grid; place-items: center; background: var(--accent); color: #fff; font-size: .7rem; font-weight: 700; }
    .lp-time b { display: block; font-weight: 600; white-space: nowrap; }
    .lp-time small { color: var(--muted, #6b7897); }
    .lp-text { max-width: 460px; overflow-wrap: anywhere; }
    .lp-empty { text-align: center; padding: 40px 16px !important; color: var(--muted, #6b7897); }
    .lp-pager { margin-top: 18px; }

    .lp-card .tbl tbody tr { animation: lp-rise .35s ease both; }

    @media (max-width: 760px) { .lp-stats { grid-template-columns: 1fr; } .lp-filter .input, .lp-filter .btn, .lp-filter .field { width: 100%; } }
    @media (prefers-reduced-motion: reduce) { .lp-stat, .lp-card .tbl tbody tr { animation: none; } }
</style>

<div class="head">
    <div>
        <h1>Log petugas</h1>
        <p class="hint">Riwayat pekerjaan semua petugas: persetujuan, penolakan, pengembalian, dan ekspor laporan.</p>
    </div>
</div>

<div class="lp-stats">
    <div class="lp-stat" style="--c:#6366F1"><small>Total catatan</small><b>{{ $ringkas['total'] }}</b></div>
    <div class="lp-stat" style="--c:#10B981"><small>Hari ini</small><b>{{ $ringkas['hari_ini'] }}</b></div>
    <div class="lp-stat" style="--c:#F59E0B"><small>7 hari terakhir</small><b>{{ $ringkas['seminggu'] }}</b></div>
</div>

<form method="GET" action="{{ route('admin.petugas-log') }}" class="lp-filter">
    <div class="field lp-q">
        <label class="label" for="q">Cari</label>
        <input id="q" type="search" name="q" value="{{ $filter['q'] }}" class="input" placeholder="Nama petugas atau keterangan...">
    </div>
    <div class="field">
        <label class="label" for="petugas">Petugas</label>
        <select id="petugas" name="petugas" class="input">
            <option value="">Semua petugas</option>
            @foreach ($daftarPetugas as $p)
                <option value="{{ $p->id }}" @selected((string) $filter['petugasId'] === (string) $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    @if ($daftarAksi->isNotEmpty())
        <div class="field">
            <label class="label" for="aksi">Aksi</label>
            <select id="aksi" name="aksi" class="input">
                <option value="">Semua aksi</option>
                @foreach ($daftarAksi as $a)
                    <option value="{{ $a }}" @selected($filter['aksi'] === $a)>{{ ucfirst(str_replace(['_', '-', '.'], ' ', $a)) }}</option>
                @endforeach
            </select>
        </div>
    @endif
    <div class="field">
        <label class="label" for="dari">Dari</label>
        <input id="dari" type="date" name="dari" value="{{ $filter['dari'] }}" class="input">
    </div>
    <div class="field">
        <label class="label" for="sampai">Sampai</label>
        <input id="sampai" type="date" name="sampai" value="{{ $filter['sampai'] }}" class="input">
    </div>
    <button class="btn btn-primary" type="submit">Terapkan</button>
    @if (array_filter($filter))
        <a class="btn btn-ghost" href="{{ route('admin.petugas-log') }}">Reset</a>
    @endif
</form>

<div class="card lp-card">
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr><th>Waktu</th><th>Petugas</th><th>Aksi</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
            @forelse ($log as $r)
                @php
                    $aksi = strtolower((string) ($kolomAksi ? ($r->{$kolomAksi} ?? '') : ''));
                    $kelas = match (true) {
                        str_contains($aksi, 'setuju') => 'lp-ok',
                        str_contains($aksi, 'tolak') => 'lp-bad',
                        str_contains($aksi, 'kembali') => 'lp-info',
                        str_contains($aksi, 'ekspor'), str_contains($aksi, 'unduh') => 'lp-warn',
                        default => '',
                    };
                    $teks = $kolomIsi ? ($r->{$kolomIsi} ?? '') : '';
                    $nama = $r->petugas_nama ?? 'Petugas';
                    $waktu = \Carbon\Carbon::parse($r->created_at);
                @endphp
                <tr>
                    <td class="lp-time"><b>{{ $waktu->translatedFormat('d M Y, H:i') }}</b><small>{{ $waktu->diffForHumans() }}</small></td>
                    <td><span class="lp-who"><span class="lp-av">{{ \App\Support\Ui::initials($nama) }}</span>{{ $nama }}</span></td>
                    <td><span class="lp-badge {{ $kelas }}">{{ ucfirst(str_replace(['_', '-', '.'], ' ', $aksi)) ?: 'Aktivitas' }}</span></td>
                    <td class="lp-text">{{ $teks ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="lp-empty">Belum ada catatan yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="lp-pager">{{ $log->links() }}</div>
@endsection