@extends('layouts.petugas')
@section('title', 'Log Aktivitas')

@push('head')
<style>
    /* Daftar log aktivitas: ikon berukuran tetap + baris rapi */
    .pt-feed { display: flex; flex-direction: column; }
    .pt-feed .pt-feed-item {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 14px 4px; border-bottom: 1px solid #eef0f6;
    }
    .pt-feed .pt-feed-item:last-child { border-bottom: 0; }

    .pt-feed .pt-feed-item > .pt-chip {
        flex: none; width: 38px; height: 38px; padding: 0; margin: 0;
        display: grid; place-items: center;
        border: 0; border-radius: 12px;
        background: #f1f0fb;
        background: color-mix(in srgb, var(--c, #64748b) 14%, #fff);
        color: var(--c, #64748b);
    }
    .pt-feed .pt-chip svg { width: 18px; height: 18px; flex: none; }

    .pt-feed .pt-feed-body { flex: 1; min-width: 0; }
    .pt-feed .pt-feed-top { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 2px; }
    .pt-feed .pt-feed-tag { font-size: 12.5px; font-weight: 700; color: var(--c, #475569); }
    .pt-feed .pt-feed-text { font-size: 13.5px; line-height: 1.5; color: #1e293b; margin-bottom: 4px; word-break: break-word; }
    .pt-feed .pt-muted { font-size: 12px; }
    .pt-pager { margin-top: 16px; }
</style>
@endpush

@section('content')
@php $aksiMap = \App\Support\PetugasLog::AKSI; @endphp

<div class="pt-grid pt-grid-3">
    <div class="pt-card pt-stat has-ico pt-tone-slate">
        <span class="pt-stat-ico">@include('petugas.partials.icon', ['name' => 'activity'])</span>
        <div><div class="pt-stat-label">Aktivitas hari ini</div><div class="pt-stat-value">{{ $ringkas['hari_ini'] }}</div></div>
    </div>
    <div class="pt-card pt-stat has-ico pt-tone-blue">
        <span class="pt-stat-ico">@include('petugas.partials.icon', ['name' => 'calendar'])</span>
        <div><div class="pt-stat-label">7 hari terakhir</div><div class="pt-stat-value">{{ $ringkas['minggu'] }}</div></div>
    </div>
    <div class="pt-card pt-stat has-ico pt-tone-violet">
        <span class="pt-stat-ico">@include('petugas.partials.icon', ['name' => 'file'])</span>
        <div><div class="pt-stat-label">Total tercatat</div><div class="pt-stat-value">{{ $ringkas['total'] }}</div></div>
    </div>
</div>

<section class="pt-card pt-mt">
    <form method="GET" class="pt-filter" style="margin-bottom:18px">
        <div class="pt-field">
            <label for="q">Cari</label>
            <input class="pt-input" id="q" name="q" value="{{ $cari }}" placeholder="Kata kunci aktivitas">
        </div>
        <div class="pt-field">
            <label for="aksi">Jenis</label>
            <select class="pt-select" id="aksi" name="aksi">
                <option value="">Semua jenis</option>
                @foreach ($aksiMap as $k => $v)
                    <option value="{{ $k }}" @selected($aksi === $k)>{{ $v[0] }}</option>
                @endforeach
            </select>
        </div>
        <div class="pt-field">
            <label for="dari">Dari</label>
            <input class="pt-input" type="date" id="dari" name="dari" value="{{ $dari }}">
        </div>
        <div class="pt-field">
            <label for="sampai">Sampai</label>
            <input class="pt-input" type="date" id="sampai" name="sampai" value="{{ $sampai }}">
        </div>
        <button class="pt-btn pt-btn-primary">Terapkan</button>
        @if ($cari || $aksi || $dari || $sampai)
            <a href="{{ route('petugas.log.index') }}" class="pt-btn">Reset</a>
        @endif
    </form>
    @error('sampai') <p class="pt-error" style="margin:-6px 0 12px">{{ $message }}</p> @enderror

    <div class="pt-feed">
        @forelse ($daftar as $l)
            @php [$label, $ikon, $warna] = $aksiMap[$l->aksi] ?? [ucfirst($l->aksi), 'dot', '#64748b']; @endphp
            <div class="pt-feed-item" style="--c: {{ $warna }}">
                <span class="pt-chip">@include('petugas.partials.icon', ['name' => $ikon])</span>
                <div class="pt-feed-body">
                    <div class="pt-feed-top">
                        <span class="pt-feed-tag">{{ $label }}</span>
                        @if ($admin) <span class="pt-muted">oleh {{ $l->petugas_nama ?? '—' }}</span> @endif
                    </div>
                    <div class="pt-feed-text">{{ $l->deskripsi }}</div>
                    <div class="pt-muted">
                        {{ \Carbon\Carbon::parse($l->created_at)->translatedFormat('d M Y, H:i') }}
                        · {{ \Carbon\Carbon::parse($l->created_at)->diffForHumans() }}
                        @if ($l->ip) · IP {{ $l->ip }} @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="pt-empty">Belum ada aktivitas yang cocok.</p>
        @endforelse
    </div>
    <div class="pt-pager">{{ $daftar->links() }}</div>
</section>
@endsection