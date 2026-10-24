@extends('layouts.petugas')
@section('title', 'Dashboard')

@section('content')
@php
    $jam = now()->hour;
    $sapaan = match (true) {
        $jam < 11 => 'Selamat pagi',
        $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore',
        default   => 'Selamat malam',
    };
    $namaDepan = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');
@endphp

{{-- Banner sapaan --}}
<section class="pt-hero">
    <div class="pt-hero-text">
        <span class="pt-hero-date">{{ now()->translatedFormat('l, d F Y') }}</span>
        <h2>{{ $sapaan }}, {{ $namaDepan }}!</h2>
        <p>
            @if ($stat['menunggu'] > 0 || $stat['terlambat'] > 0)
                Ada <strong>{{ $stat['menunggu'] }}</strong> pengajuan menunggu persetujuan
                dan <strong>{{ $stat['terlambat'] }}</strong> peminjaman terlambat hari ini.
            @else
                Semua beres. Tidak ada pengajuan menunggu maupun peminjaman terlambat.
            @endif
        </p>
        <div class="pt-hero-actions">
            <a href="{{ route('petugas.persetujuan.index') }}" class="pt-btn pt-btn-solid">Tinjau pengajuan</a>
            <a href="{{ route('petugas.aktif.index') }}" class="pt-btn">Peminjaman aktif</a>
        </div>
    </div>
    <div class="pt-hero-art" aria-hidden="true">
        <div class="pt-glass pt-glass-icon">@include('petugas.partials.icon', ['name' => 'chart', 'sw' => 1.5])</div>
    </div>
</section>

{{-- Kartu statistik --}}
<div class="pt-grid pt-grid-4 pt-mt">
    <a href="{{ route('petugas.persetujuan.index') }}" class="pt-card pt-stat pt-stat-link">
        <span class="pt-stat-ico">@include('petugas.partials.icon', ['name' => 'file'])</span>
        <div class="pt-stat-label">Pengajuan menunggu</div>
        <div class="pt-stat-value">{{ $stat['menunggu'] }}</div>
        <p class="pt-stat-note">Perlu ditinjau</p>
    </a>
    <a href="{{ route('petugas.aktif.index') }}" class="pt-card pt-stat pt-stat-link is-ok">
        <span class="pt-stat-ico">@include('petugas.partials.icon', ['name' => 'clock'])</span>
        <div class="pt-stat-label">Peminjaman aktif</div>
        <div class="pt-stat-value">{{ $stat['aktif'] }}</div>
        <p class="pt-stat-note">Sedang dipinjam</p>
    </a>
    <a href="{{ route('petugas.aktif.index', ['filter' => 'hari-ini']) }}" class="pt-card pt-stat pt-stat-link is-warn">
        <span class="pt-stat-ico">@include('petugas.partials.icon', ['name' => 'calendar'])</span>
        <div class="pt-stat-label">Jatuh tempo hari ini</div>
        <div class="pt-stat-value">{{ $stat['jatuh_tempo_hari_ini'] }}</div>
        <p class="pt-stat-note">Siapkan penerimaan alat</p>
    </a>
    <a href="{{ route('petugas.aktif.index', ['filter' => 'terlambat']) }}" class="pt-card pt-stat pt-stat-link is-bad">
        <span class="pt-stat-ico">@include('petugas.partials.icon', ['name' => 'alert'])</span>
        <div class="pt-stat-label">Terlambat</div>
        <div class="pt-stat-value">{{ $stat['terlambat'] }}</div>
        <p class="pt-stat-note">Perlu ditindaklanjuti</p>
    </a>
</div>

{{-- Grafik 7 hari + aktivitas terbaru --}}
<div class="pt-grid pt-grid-2 pt-mt">
    <section class="pt-card">
        <div class="pt-card-head">
            <div>
                <h2 class="pt-card-title">Pengajuan 7 hari terakhir</h2>
                <p class="pt-sub">{{ $grafikTotal }} pengajuan masuk dalam seminggu</p>
            </div>
        </div>
        <div class="pt-chart" role="img" aria-label="Grafik pengajuan 7 hari terakhir">
            @foreach ($grafik as $g)
                <div class="pt-chart-col {{ $g['hari_ini'] ? 'is-today' : '' }}" title="{{ $g['tanggal'] }}: {{ $g['total'] }} pengajuan">
                    <span class="pt-chart-val">{{ $g['total'] }}</span>
                    <div class="pt-chart-bar" style="height: {{ max(3, round($g['total'] / $grafikMaks * 78)) }}%"></div>
                    <span class="pt-chart-lbl">{{ $g['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="pt-card">
        <div class="pt-card-head">
            <div>
                <h2 class="pt-card-title">Aktivitas terbaru</h2>
                <p class="pt-sub">Pekerjaan Anda baru-baru ini</p>
            </div>
            <a href="{{ route('petugas.log.index') }}" class="pt-btn pt-btn-sm">Lihat semua</a>
        </div>
        @if ($aktivitas->isEmpty())
            <p class="pt-empty" style="padding:30px 0">Belum ada aktivitas. Setujui atau proses satu pengajuan, lalu catatannya muncul di sini.</p>
        @else
            <ul class="pt-activity">
                @foreach ($aktivitas as $a)
                    @php
                        $aksi = strtolower((string) (data_get($a, 'aksi') ?? data_get($a, 'jenis') ?? ''));
                        $judul = ucfirst(str_replace(['_', '-', '.'], ' ', $aksi)) ?: 'Aktivitas';
                        $teks = data_get($a, 'deskripsi') ?? data_get($a, 'keterangan') ?? data_get($a, 'detail') ?? data_get($a, 'pesan');
                        [$ikon, $warna] = match (true) {
                            str_contains($aksi, 'setuju') => ['check', 'is-ok'],
                            str_contains($aksi, 'tolak') => ['x', 'is-bad'],
                            str_contains($aksi, 'kembali') => ['undo', 'is-info'],
                            str_contains($aksi, 'ekspor'), str_contains($aksi, 'unduh') => ['download', 'is-warn'],
                            default => ['activity', ''],
                        };
                    @endphp
                    <li>
                        <span class="pt-activity-ico {{ $warna }}">@include('petugas.partials.icon', ['name' => $ikon])</span>
                        <div class="pt-activity-body">
                            <strong>{{ $judul }}</strong>
                            @if ($teks && $teks !== $judul)
                                <span class="pt-muted">{{ \Illuminate\Support\Str::limit($teks, 70) }}</span>
                            @endif
                        </div>
                        <span class="pt-activity-time">{{ \Carbon\Carbon::parse($a->created_at)->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>

{{-- Pengajuan terbaru + segera jatuh tempo --}}
<div class="pt-grid pt-grid-2 pt-mt">
    <section class="pt-card">
        <div class="pt-card-head">
            <div>
                <h2 class="pt-card-title">Pengajuan terbaru</h2>
                <p class="pt-sub">6 pengajuan terakhir yang masuk</p>
            </div>
            <a href="{{ route('petugas.pengajuan.index') }}" class="pt-btn pt-btn-sm">Lihat semua</a>
        </div>
        <div class="pt-table-wrap">
            <table class="pt-table">
                <thead><tr><th>Peminjam</th><th>Alat</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($terbaru as $r)
                    <tr>
                        <td class="pt-strong"><a href="{{ route('petugas.pengajuan.show', $r->id) }}" class="pt-link-plain">{{ $r->peminjam_nama }}</a></td>
                        <td>{{ $r->alat_nama }} <span class="pt-muted">×{{ $r->jumlah }}</span></td>
                        <td class="pt-num">{{ \Carbon\Carbon::parse($r->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                        <td><span class="pt-pill pt-pill-{{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="pt-empty">Belum ada pengajuan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="pt-card">
        <div class="pt-card-head">
            <div>
                <h2 class="pt-card-title">Segera jatuh tempo</h2>
                <p class="pt-sub">Diurutkan dari yang paling dekat</p>
            </div>
        </div>
        @forelse ($segera as $r)
            @php $telat = \Carbon\Carbon::parse($r->jatuh_tempo)->isPast(); @endphp
            <div class="pt-due">
                <div>
                    <div class="pt-strong">{{ $r->alat_nama }} <span class="pt-muted">×{{ $r->jumlah }}</span></div>
                    <div class="pt-muted">{{ $r->peminjam_nama }}</div>
                </div>
                <div class="pt-due-right">
                    <span class="pt-pill {{ $telat ? 'pt-pill-bad' : 'pt-pill-warn' }}">
                        {{ \Carbon\Carbon::parse($r->jatuh_tempo)->translatedFormat('d M, H:i') }}
                    </span>
                    <div class="pt-muted">{{ \Carbon\Carbon::parse($r->jatuh_tempo)->diffForHumans() }}</div>
                </div>
            </div>
        @empty
            <p class="pt-empty" style="padding:30px 0">Tidak ada peminjaman aktif.</p>
        @endforelse
    </section>
</div>
@endsection