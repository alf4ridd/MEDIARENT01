@php
    $ptMenunggu = \Illuminate\Support\Facades\DB::table('peminjaman')->where('status', 'menunggu')->count();
    $ptTerlambat = \Illuminate\Support\Facades\DB::table('peminjaman')
        ->where('status', 'disetujui')
        ->whereNull('dikembalikan_pada')
        ->where('jatuh_tempo', '<', now())
        ->count();

    // [route tujuan, pola route aktif, label, ikon (path SVG), warna, badge, badge merah?]
    $menu = [
        ['petugas.dashboard',      'petugas.dashboard',      'Dashboard',            'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10',                '#8b5cf6', null,         false],
        ['petugas.pengajuan.index','petugas.pengajuan.*',    'Pengajuan Peminjaman', 'M9 12h6M9 16h6M7 3h7l5 5v13H7z',                    '#3b82f6', null,         false],
        ['petugas.persetujuan.index','petugas.persetujuan.*','Persetujuan',          'M5 13l4 4L19 7',                                     '#10b981', $ptMenunggu,  false],
        ['petugas.aktif.index',    'petugas.aktif.*',        'Peminjaman Aktif',     'M12 8v4l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z',      '#f59e0b', $ptTerlambat, true],
        ['petugas.pengembalian.index','petugas.pengembalian.*','Pengembalian',       'M9 14l-4-4 4-4M5 10h11a4 4 0 010 8h-1',              '#06b6d4', null,         false],
        ['petugas.laporan.index',  'petugas.laporan.*',      'Laporan',              'M4 20V10M10 20V4M16 20v-8M22 20H2',                  '#ec4899', null,         false],
    ];

    $tambahan = [
        ['petugas.log.index',      'petugas.log.*',      'Log Aktivitas',      'M4 6h16M4 12h16M4 18h10',                              '#6366f1'],
        ['petugas.bantuan.index',  'petugas.bantuan.*',  'Pusat Bantuan',      'M12 17h.01M9.1 9a3 3 0 115.8 1c-.6 1-1.9 1.4-1.9 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z', '#14b8a6'],
        ['petugas.profil.edit',    'petugas.profil.*',   'Profil & Kata Sandi','M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0',   '#a78bfa'],
    ];
@endphp

<aside class="pt-sidebar" id="ptSidebar" aria-label="Menu panel petugas">
    <div class="pt-brand">
        <span class="pt-brand-logo">M</span>
        <div>
            <div class="pt-brand-name">MediaRent</div>
            <div class="pt-brand-sub">Panel Petugas</div>
        </div>
        <button type="button" class="pt-side-close" aria-label="Tutup menu"
                onclick="document.getElementById('ptSidebar').classList.remove('is-open')">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    <nav class="pt-nav">
        <div class="pt-nav-label">Menu utama</div>
        @foreach ($menu as [$rute, $pola, $label, $ikon, $warna, $badge, $merah])
            <a href="{{ route($rute) }}"
               style="--c: {{ $warna }}"
               class="pt-nav-item {{ request()->routeIs($pola) ? 'is-active' : '' }}"
               @if (request()->routeIs($pola)) aria-current="page" @endif>
                <span class="pt-ico">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ikon }}"/></svg>
                </span>
                <span class="pt-nav-text">{{ $label }}</span>
                @if ($badge)
                    <em class="pt-badge {{ $merah ? 'pt-badge-red' : '' }}">{{ $badge > 99 ? '99+' : $badge }}</em>
                @endif
            </a>
        @endforeach

        <div class="pt-nav-label">Tambahan</div>
        @foreach ($tambahan as [$rute, $pola, $label, $ikon, $warna])
            <a href="{{ route($rute) }}"
               style="--c: {{ $warna }}"
               class="pt-nav-item {{ request()->routeIs($pola) ? 'is-active' : '' }}"
               @if (request()->routeIs($pola)) aria-current="page" @endif>
                <span class="pt-ico">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ikon }}"/></svg>
                </span>
                <span class="pt-nav-text">{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="pt-logout">
        @csrf
        <button type="submit" class="pt-nav-item" style="--c: #f43f5e">
            <span class="pt-ico">
                <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5V3h4M16 17l5-5-5-5M21 12H9"/></svg>
            </span>
            <span class="pt-nav-text">Keluar</span>
        </button>
    </form>
</aside>