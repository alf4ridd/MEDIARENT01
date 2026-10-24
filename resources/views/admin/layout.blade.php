@php
    // Ringkasan real-time (badge + sidik jari data untuk polling)
    $snap = \App\Http\Controllers\Admin\RealtimeController::snapshot();
    $menungguCount = $snap['menunggu'];

    // Jumlah verifikasi peminjam yang menunggu diperiksa (badge menu Verifikasi peminjam)
    $verifPending = \App\Models\User::where('role', 'peminjam')->where('verifikasi_status', 'menunggu')->count();

    // Jumlah kendala baru dari petugas (badge menu Bantuan petugas)
    $kendalaBaru = \Illuminate\Support\Facades\Schema::hasTable('kendala_petugas')
        ? \Illuminate\Support\Facades\DB::table('kendala_petugas')->where('status', 'baru')->count()
        : 0;

    // Jumlah pesan kontak (dari form landing page) yang belum dibaca (badge menu Pesan masuk)
    $pesanBaru = $snap['pesan'] ?? (\Illuminate\Support\Facades\Schema::hasTable('pesan_kontak')
        ? \Illuminate\Support\Facades\DB::table('pesan_kontak')->where('dibaca', false)->count()
        : 0);

    // Item tunggal: [route, label, ikon, pola route, warna]
    // Kelompok: ['grup' => nama, 'icon' => ikon, 'color' => warna, 'items' => [item, ...]]
    $menu = [
        ['admin.dashboard', 'Dashboard', 'grid', 'admin.dashboard', '#38BDF8'],
        ['grup' => 'Transaksi', 'icon' => 'swap', 'color' => '#8B5CF6', 'items' => [
            ['admin.peminjaman.index',   'Peminjaman',    'swap',    'admin.peminjaman.*',   '#8B5CF6'],
            ['admin.pengembalian.index', 'Pengembalian',  'undo',    'admin.pengembalian.*', '#10B981'],
            ['admin.log',                'Log aktivitas', 'history', 'admin.log',            '#64748B'],
        ]],
        ['grup' => 'Inventaris', 'icon' => 'camera', 'color' => '#F97316', 'items' => [
            ['admin.alat.index',     'Data alat', 'camera', 'admin.alat.*',     '#0EA5E9'],
            ['admin.kategori.index', 'Kategori',  'box',    'admin.kategori.*', '#F97316'],
        ]],
        ['admin.users.index', 'Pengguna', 'users', 'admin.users.*', '#EC4899'],
        ['admin.verifikasi.index', 'Verifikasi peminjam', 'check', 'admin.verifikasi.*', '#22C55E'],
        ['admin.pesan.index', 'Pesan masuk', 'mail', 'admin.pesan.*', '#0891B2'],
        ['grup' => 'Petugas', 'icon' => 'users', 'color' => '#A855F7', 'items' => [
            ['admin.kendala.index', 'Bantuan petugas', 'help',    'admin.kendala.*',  '#F43F5E'],
            ['admin.petugas-log',   'Log petugas',     'history', 'admin.petugas-log', '#6366F1'],
        ]],
        ['grup' => 'Laporan & Keuangan', 'icon' => 'chart', 'color' => '#14B8A6', 'items' => [
            ['admin.laporan',        'Laporan',  'chart',  'admin.laporan',     '#6366F1'],
            ['admin.keuangan.index', 'Keuangan', 'wallet', 'admin.keuangan.*',  '#14B8A6'],
        ]],
    ];

    // Warna aksen halaman = warna menu yang sedang aktif
    $accent = '#2F6FED';
    foreach ($menu as $m) {
        foreach (isset($m['grup']) ? $m['items'] : [$m] as $it) {
            if (request()->routeIs($it[3])) { $accent = $it[4]; }
        }
    }

    // Mode real-time halaman: reload penuh (dashboard), ganti isi (daftar), atau hanya beri tahu
    $liveMode = request()->routeIs('admin.dashboard') ? 'reload'
        : (request()->routeIs('admin.pesan.index') ? 'own'
        : (request()->routeIs('admin.peminjaman.index', 'admin.pengembalian.index', 'admin.alat.index', 'admin.log', 'admin.laporan') ? 'swap' : 'notify'));

    $user = auth()->user();
    $flashOk = session('success') ?? session('status');
    $notif = $flashOk
        ? ['ok', 'Berhasil', $flashOk]
        : (session('error') ? ['bad', 'Gagal', session('error')] : null);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Sistem Peminjaman Alat Multimedia</title>

    {{-- Pulihkan status sidebar (buka/tutup) sebelum halaman tampil, supaya tidak berkedip --}}
    <script>try { if (localStorage.getItem('sidebarOff') === '1') document.documentElement.classList.add('side-off'); } catch (e) {}</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Urutan layer: CSS panel ada di atas base Tailwind tapi di bawah utility, jadi class Tailwind di view lamamu tetap menang --}}
    <style>@layer theme, base, admin, components, utilities;</style>
    <style>@import url('{{ asset('css/admin.css') }}') layer(admin);</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @layer admin {
            /* Kompatibilitas dengan view lama (Kategori, Pengguna) */
            .input { width:100%; border:1px solid #D9E0EE; border-radius:10px; padding:.65rem .9rem; background:#fff; font-size:.9rem; color:var(--ink); font-family:inherit; }
            .input:focus { outline:0; border-color:var(--blue); box-shadow:0 0 0 3px var(--blue-soft); }
            .input.is-invalid { border-color:#D92D20; }
            .label { display:block; font-size:.8rem; font-weight:600; margin-bottom:.35rem; color:#33415F; }
            .hint { font-size:.78rem; color:var(--muted); margin-top:.3rem; }
            .err { font-size:.78rem; color:#B42318; margin-top:.3rem; }
            .btn-ghost { background:#fff; border-color:#D9E0EE; color:#24324F; }
            .btn-ghost:hover { background:var(--blue-soft); }
            .btn-danger { background:var(--red-soft); color:#B42318; border-color:transparent; }
            .btn-danger:hover { background:#FBD5D2; }
            .b-gray { background:var(--grey-soft); color:#5a6a8c; }
            .tbl { width:100%; border-collapse:collapse; font-size:.875rem; }
            .tbl th { text-align:left; font-weight:600; font-size:.78rem; color:var(--muted); padding:.8rem 1rem; border-bottom:1px solid var(--line); white-space:nowrap; }
            .tbl td { padding:.8rem 1rem; border-bottom:1px solid #EEF2FA; vertical-align:middle; }
            .tbl tr:last-child td { border-bottom:0; }
            .tbl tbody tr:hover { background:#F8FAFE; }

            /* Efek saat scroll */
            .scroll-progress { position:fixed; top:0; left:0; right:0; height:3px; background:var(--accent, var(--blue)); transform:scaleX(0); transform-origin:left; z-index:60; pointer-events:none; }
            .topbar { transition:box-shadow .2s, background-color .2s; }
            .topbar.scrolled { box-shadow:0 6px 18px rgba(27,42,75,.08); }
            .to-top { position:fixed; right:24px; bottom:24px; width:44px; height:44px; border-radius:50%; border:0; background:var(--blue); color:#fff; display:grid; place-items:center; cursor:pointer; box-shadow:0 8px 20px rgba(47,99,216,.35); opacity:0; visibility:hidden; transform:translateY(10px); transition:opacity .2s, transform .2s, visibility .2s; z-index:40; }
            .to-top.show { opacity:1; visibility:visible; transform:none; }
            .to-top:hover { background:var(--blue-dark); }
            .overlay { position:fixed; inset:0; background:rgba(15,25,50,.4); z-index:25; display:none; }
            .overlay.show { display:block; }
            body.lock { overflow:hidden; }

            /* Smooth scroll (dimatikan otomatis bila perangkat meminta gerakan dikurangi) */
            html { scroll-padding-top:88px; }
            @media (prefers-reduced-motion:no-preference) {
                html, .sidebar, .overflow-x-auto { scroll-behavior:smooth; }
            }
            .sidebar { overscroll-behavior:contain; }
            .overflow-x-auto { -webkit-overflow-scrolling:touch; overscroll-behavior-x:contain; }
            [id] { scroll-margin-top:88px; }
            @media (min-width:901px) { .overlay { display:none !important; } }

            /* Sidebar bisa dibuka/tutup (desktop) */
            .side-toggle { display:none; width:40px; height:40px; flex:none; border:0; border-radius:10px; background:transparent; color:var(--ink); place-items:center; cursor:pointer; transition:background-color .15s; }
            .side-toggle:hover { background:var(--blue-soft); }
            .side-toggle:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }
            .side-toggle svg { width:22px; height:22px; }
            @media (min-width:901px) {
                .side-toggle { display:grid; }
                .sidebar { transition:transform .25s ease, visibility .25s; }
                .main { transition:margin-left .25s ease, padding-left .25s ease; }
                html.side-off .sidebar { transform:translateX(-100%); visibility:hidden; }
                html.side-off .main { margin-left:0 !important; padding-left:0 !important; }
            }
            @media (prefers-reduced-motion:reduce) {
                .sidebar, .main { transition:none !important; }
            }

            /* Notifikasi modal */
            .notif { margin:auto; border:0; border-radius:16px; padding:28px 28px 24px; width:calc(100% - 32px); max-width:380px; text-align:center; color:var(--ink); font-family:inherit; box-shadow:0 24px 60px rgba(15,25,50,.25); }
            .notif::backdrop { background:rgba(15,25,50,.45); backdrop-filter:blur(4px); }
            .notif[open] { animation:notif-in .18s ease-out; }
            @keyframes notif-in { from { opacity:0; transform:translateY(8px) scale(.98); } to { opacity:1; transform:none; } }
            @media (prefers-reduced-motion:reduce) { .notif[open] { animation:none; } }
            .notif-ico { width:56px; height:56px; border-radius:50%; display:grid; place-items:center; margin:0 auto 14px; }
            .notif-ico svg { width:26px; height:26px; }
            .notif-ico.ok { background:#DFF5E9; color:#0D7A45; }
            .notif-ico.bad { background:var(--red-soft); color:#B42318; }
            .notif h2 { font-size:1.1rem; font-weight:700; margin:0 0 6px; }
            .notif p { margin:0 0 20px; color:var(--muted); font-size:.9rem; line-height:1.5; }
            .notif .btn { min-width:110px; justify-content:center; }
            .notif-ico.warn { background:#FDF0D5; color:#A15C07; }
            .btn-confirm { background:#D92D20; color:#fff; border-color:transparent; }
            .btn-confirm:hover { background:#B42318; }

            /* ===== Sidebar biru ===== */
            aside.sidebar { background:linear-gradient(180deg,#2760E0 0%,#1B43AE 55%,#16358C 100%); color:#fff; border-right:0; scrollbar-width:thin; scrollbar-color:rgba(255,255,255,.35) transparent; }
            aside.sidebar .brand { color:#fff; }
            aside.sidebar .brand-mark { background:rgba(255,255,255,.18); color:#fff; box-shadow:inset 0 0 0 1px rgba(255,255,255,.25); }
            aside.sidebar .nav-label { color:rgba(255,255,255,.6); }
            aside.sidebar .nav a { display:flex; align-items:center; gap:10px; color:rgba(255,255,255,.9); border-radius:10px; }
            aside.sidebar .nav a:hover { background:rgba(255,255,255,.14); color:#fff; }
            aside.sidebar .nav a.active { background:#fff; color:#1B43AE; font-weight:600; box-shadow:0 6px 16px rgba(8,22,70,.28); }
            aside.sidebar .nav a .count { margin-left:auto; background:#FF5A4D; color:#fff; border-radius:999px; min-width:20px; padding:1px 7px; font-size:.72rem; font-weight:700; text-align:center; }
            aside.sidebar .nav-end .count { margin-left:0; }
            .count[hidden], .bell i[hidden] { display:none !important; }

            /* Ikon berwarna per fitur */
            aside.sidebar .chip { width:28px; height:28px; flex:none; border-radius:8px; display:grid; place-items:center; background:var(--c); color:#fff; box-shadow:0 2px 6px rgba(8,22,70,.25); }
            aside.sidebar .chip svg { width:16px; height:16px; color:#fff; stroke:#fff; }
            aside.sidebar .nav a.active .chip { box-shadow:0 2px 8px color-mix(in srgb, var(--c) 55%, transparent); }

            /* Grup menu sidebar (bisa dibuka/tutup) */
            .nav-parent { cursor:pointer; user-select:none; }
            .nav-end { margin-left:auto; display:flex; align-items:center; gap:8px; }
            .nav-chev { display:grid; place-items:center; color:rgba(255,255,255,.75); }
            .nav-chev svg { width:14px; height:14px; transform:rotate(-90deg); }
            .nav-group.open .nav-chev svg { transform:none; }
            aside.sidebar .nav-group.has-active > .nav-parent { background:rgba(255,255,255,.16); color:#fff; font-weight:600; }
            .nav-sub { display:grid; grid-template-rows:0fr; }
            .nav-group.open > .nav-sub { grid-template-rows:1fr; }
            .nav-sub-in { min-height:0; overflow:hidden; visibility:hidden; margin-left:24px; padding-left:8px; border-left:1px solid rgba(255,255,255,.25); display:flex; flex-direction:column; gap:2px; }
            .nav-group.open > .nav-sub > .nav-sub-in { visibility:visible; }
            html.nav-ready .nav-chev svg { transition:transform .2s ease; }
            html.nav-ready .nav-sub { transition:grid-template-rows .22s ease; }
            html.nav-ready .nav-sub-in { transition:visibility 0s linear .22s; }
            html.nav-ready .nav-group.open > .nav-sub > .nav-sub-in { transition-delay:0s; }
            @media (prefers-reduced-motion:reduce) { .nav-sub, .nav-sub-in, .nav-chev svg { transition:none !important; } }

            aside.sidebar .logout { background:rgba(255,255,255,.14); color:#fff; border-color:transparent; transition:background-color .15s, box-shadow .15s, transform .15s; }
            aside.sidebar .logout:hover,
            aside.sidebar .logout:focus-visible,
            aside.sidebar .logout:active { background:#E5372B; color:#fff; box-shadow:0 8px 18px rgba(217,45,32,.45); }
            aside.sidebar .logout:active { background:#C42A1F; transform:translateY(1px); }
            aside.sidebar .logout:focus-visible { outline:2px solid #fff; outline-offset:2px; }
            aside.sidebar .ver { color:rgba(255,255,255,.6); }

            /* ===== Warna aksen per fitur (mengikuti menu yang aktif) ===== */
            .crumb b { color:var(--accent); }
            .content .head h1 { position:relative; padding-left:14px; }
            .content .head h1::before { content:""; position:absolute; left:0; top:.16em; bottom:.16em; width:5px; border-radius:4px; background:var(--accent); }
            .content .btn-primary { background:var(--accent); border-color:var(--accent); color:#fff; }
            .content .btn-primary:hover { background:var(--accent); filter:brightness(.92); }
            .content .card:has(table) { border-top:3px solid var(--accent); }
            .content table thead th { background:color-mix(in srgb, var(--accent) 9%, #fff); }
            .content .stats .card.stat:nth-child(4n+1) { border-top:3px solid #F59E0B; }
            .content .stats .card.stat:nth-child(4n+2) { border-top:3px solid #2F6FED; }
            .content .stats .card.stat:nth-child(4n+3) { border-top:3px solid #10B981; }
            .content .stats .card.stat:nth-child(4n+4) { border-top:3px solid #EF4444; }

            /* ===== Real-time ===== */
            .live { display:inline-flex; align-items:center; gap:6px; font-size:.72rem; font-weight:700; letter-spacing:.02em; color:#0D7A45; background:#DFF5E9; border-radius:999px; padding:4px 10px; white-space:nowrap; }
            .live i { width:8px; height:8px; border-radius:50%; background:#12B76A; animation:live-pulse 1.8s infinite; }
            .live.off { color:#5a6a8c; background:var(--grey-soft); }
            .live.off i { background:#98A2B3; animation:none; }
            @keyframes live-pulse { 0% { box-shadow:0 0 0 0 rgba(18,183,106,.5); } 70% { box-shadow:0 0 0 7px rgba(18,183,106,0); } 100% { box-shadow:0 0 0 0 rgba(18,183,106,0); } }
            @media (prefers-reduced-motion:reduce) { .live i { animation:none; } }
            @media (max-width:640px) { .live b { display:none; } }
            .toasts { position:fixed; top:84px; right:20px; z-index:70; display:flex; flex-direction:column; gap:10px; width:min(360px, calc(100vw - 32px)); pointer-events:none; }
            .toast { pointer-events:auto; background:#fff; border:1px solid var(--line); border-left:4px solid var(--blue); border-radius:12px; padding:12px 14px; box-shadow:0 12px 30px rgba(15,25,50,.18); display:flex; gap:12px; align-items:flex-start; animation:notif-in .2s ease-out; }
            .toast.warn { border-left-color:#F59E0B; }
            .toast b { display:block; font-size:.88rem; }
            .toast span { display:block; font-size:.82rem; color:var(--muted); margin-top:2px; }
            .toast .go { display:inline-block; margin-top:6px; font-size:.82rem; font-weight:600; color:var(--blue); background:none; border:0; padding:0; cursor:pointer; text-decoration:none; }
            .toast .x { margin-left:auto; border:0; background:none; color:var(--muted); cursor:pointer; font-size:1.1rem; line-height:1; padding:0 2px; }
        }
    </style>
</head>
<body style="--accent: {{ $accent }}"
      data-live="{{ $liveMode }}"
      data-live-url="{{ route('admin.realtime') }}"
      data-sig="{{ $snap['sig'] }}"
      data-menunggu="{{ $menungguCount }}"
      data-pesan="{{ $pesanBaru }}">

<div class="scroll-progress" id="scrollBar" aria-hidden="true"></div>
<div class="overlay" id="overlay"></div>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar" aria-label="Menu samping">
    <div class="brand">
        <div class="brand-mark">@include('admin.partials.icon', ['name' => 'camera'])</div>
        <div>Sistem Peminjaman<br>Alat Multimedia</div>
    </div>

    <div class="nav-label">MENU UTAMA</div>
    <nav class="nav" aria-label="Menu utama">
        @foreach ($menu as $m)
            @if (isset($m['grup']))
                @php
                    $adaAktif   = collect($m['items'])->contains(fn ($it) => request()->routeIs($it[3]));
                    $punyaBadge = collect($m['items'])->contains(fn ($it) => $it[0] === 'admin.peminjaman.index');
                    $kunci      = \Illuminate\Support\Str::slug($m['grup']);
                @endphp
                <div class="nav-group {{ $adaAktif ? 'open has-active' : '' }}" data-group="{{ $kunci }}">
                    <a href="#" class="nav-parent" role="button" aria-expanded="{{ $adaAktif ? 'true' : 'false' }}" aria-controls="sub-{{ $kunci }}">
                        <span class="chip" style="--c:{{ $m['color'] }}">@include('admin.partials.icon', ['name' => $m['icon']])</span> {{ $m['grup'] }}
                        <span class="nav-end">
                            @if ($punyaBadge)<span class="count" data-badge="menunggu" @if(! $menungguCount) hidden @endif>{{ $menungguCount }}</span>@endif
                            @if ($kunci === 'petugas' && $kendalaBaru)<span class="count">{{ $kendalaBaru }}</span>@endif
                            <span class="nav-chev">@include('admin.partials.icon', ['name' => 'chevron'])</span>
                        </span>
                    </a>
                    <div class="nav-sub" id="sub-{{ $kunci }}">
                        <div class="nav-sub-in">
                            @foreach ($m['items'] as [$route, $label, $icon, $pattern, $warna])
                                @php $active = request()->routeIs($pattern); @endphp
                                <a href="{{ route($route) }}" class="{{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>
                                    <span class="chip" style="--c:{{ $warna }}">@include('admin.partials.icon', ['name' => $icon])</span> {{ $label }}
                                    @if ($route === 'admin.peminjaman.index')<span class="count" data-badge="menunggu" @if(! $menungguCount) hidden @endif>{{ $menungguCount }}</span>@endif
                                    @if ($route === 'admin.kendala.index' && $kendalaBaru)<span class="count">{{ $kendalaBaru }}</span>@endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                @php [$route, $label, $icon, $pattern, $warna] = $m; $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" class="{{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>
                    <span class="chip" style="--c:{{ $warna }}">
                        @if ($icon === 'mail')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        @else
                            @include('admin.partials.icon', ['name' => $icon])
                        @endif
                    </span> {{ $label }}
                    @if ($route === 'admin.verifikasi.index' && $verifPending)<span class="count">{{ $verifPending }}</span>@endif
                    @if ($route === 'admin.pesan.index')<span class="count" data-badge="pesan" @if(! $pesanBaru) hidden @endif>{{ $pesanBaru }}</span>@endif
                </a>
            @endif
        @endforeach
    </nav>

    <div class="nav-label">PREFERENSI</div>
    <nav class="nav" aria-label="Preferensi">
        @php $pengaturanAktif = request()->routeIs('admin.pengaturan*'); @endphp
        <a href="{{ route('admin.pengaturan') }}" class="{{ $pengaturanAktif ? 'active' : '' }}" @if($pengaturanAktif) aria-current="page" @endif><span class="chip" style="--c:#0EA5E9">@include('admin.partials.icon', ['name' => 'sliders'])</span> Pengaturan</a>
        @php $bantuanAktif = request()->routeIs('admin.bantuan'); @endphp
        <a href="{{ route('admin.bantuan') }}" class="{{ $bantuanAktif ? 'active' : '' }}" @if($bantuanAktif) aria-current="page" @endif><span class="chip" style="--c:#F59E0B">@include('admin.partials.icon', ['name' => 'help'])</span> Informasi</a>
    </nav>

    <form method="POST" action="{{ route('logout') }}"
          onsubmit="return confirm('Anda akan keluar dari panel administrator. Lanjutkan?')"
          data-cf-title="Keluar dari akun?" data-cf-yes="Ya, keluar">
        @csrf
        <button class="logout" type="submit">@include('admin.partials.icon', ['name' => 'logout']) Keluar</button>
    </form>
    <div class="ver">Panel administrator · Versi 1.0</div>
</aside>

{{-- Konten --}}
<div class="main">
    <header class="topbar" id="topbar">
        <button class="menu-btn" id="menuBtn" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
            @include('admin.partials.icon', ['name' => 'menu'])
        </button>

        {{-- Tombol buka/tutup sidebar (desktop) --}}
        <button class="side-toggle" id="sideToggle" type="button" aria-label="Buka/tutup sidebar" title="Buka/tutup sidebar (Ctrl+B)" aria-controls="sidebar" aria-expanded="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/></svg>
        </button>

        <div class="crumb">
            Ruang admin <span>›</span>
            <b>@hasSection('crumb')@yield('crumb')@else @yield('title', 'Dashboard') @endif</b>
        </div>

        <form class="search" method="GET" action="{{ route('admin.alat.index') }}" role="search">
            @include('admin.partials.icon', ['name' => 'search'])
            <input type="search" name="q" placeholder="Cari alat atau kode..." aria-label="Cari alat">
        </form>

        <div>@yield('actions')</div>

        <span class="live" id="livePill" role="status" title="Data diperbarui otomatis"><i></i><b>Live</b></span>

        <a class="bell" href="{{ route('admin.peminjaman.index') }}" aria-label="Pengajuan menunggu">
            @include('admin.partials.icon', ['name' => 'bell'])
            <i data-bell @if(! $menungguCount) hidden @endif></i>
        </a>

        <div class="me">
            <span class="avatar">{{ \App\Support\Ui::initials($user->name) }}</span>
            <div><b>{{ $user->name }}</b><small>{{ $user->role === 'admin' ? 'Administrator' : ucfirst($user->role) }}</small></div>
        </div>
    </header>

    <main class="content" id="liveContent">
        @yield('content')
    </main>

    <footer class="footer">
        <span>Panel administrator</span>
        <span>© {{ date('Y') }} Sistem Peminjaman Alat Multimedia</span>
    </footer>
</div>

<div class="toasts" id="toasts" aria-live="polite"></div>

{{-- Notifikasi (modal) --}}
@if ($notif)
    <dialog class="notif" id="notif" aria-labelledby="notifTitle" aria-describedby="notifMsg">
        <div class="notif-ico {{ $notif[0] }}">@include('admin.partials.icon', ['name' => $notif[0] === 'ok' ? 'check' : 'x'])</div>
        <h2 id="notifTitle">{{ $notif[1] }}</h2>
        <p id="notifMsg">{{ $notif[2] }}</p>
        <form method="dialog">
            <button class="btn btn-primary" type="submit" autofocus>OK</button>
        </form>
    </dialog>
@endif

{{-- Konfirmasi (modal), menggantikan confirm() bawaan browser --}}
<dialog class="notif" id="confirmDlg" aria-labelledby="cfTitle" aria-describedby="cfMsg">
    <div class="notif-ico warn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
    </div>
    <h2 id="cfTitle">Konfirmasi tindakan</h2>
    <p id="cfMsg"></p>
    <div class="flex gap-3 justify-center">
        <button class="btn btn-ghost" id="cfNo" type="button">Batal</button>
        <button class="btn btn-confirm" id="cfYes" type="button">Ya, lanjutkan</button>
    </div>
</dialog>

<button class="to-top" id="toTop" type="button" aria-label="Kembali ke atas">
    @include('admin.partials.icon', ['name' => 'chevron', 'class' => ''])
</button>

<script>
(() => {
    const $ = id => document.getElementById(id);
    const html = document.documentElement;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const sidebar = $('sidebar'), overlay = $('overlay'), menuBtn = $('menuBtn');
    const topbar = $('topbar'), bar = $('scrollBar'), toTop = $('toTop');
    const sideToggle = $('sideToggle');

    // Ikon panah pada tombol "kembali ke atas" diputar agar menunjuk ke atas
    toTop.querySelector('svg').style.transform = 'rotate(180deg)';

    // Menu samping (mobile)
    const setMenu = open => {
        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('show', open);
        document.body.classList.toggle('lock', open);
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    menuBtn.addEventListener('click', () => setMenu(!sidebar.classList.contains('open')));
    overlay.addEventListener('click', () => setMenu(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') setMenu(false); });

    // Sidebar buka/tutup (desktop), statusnya diingat antar halaman
    const setSide = tutup => {
        html.classList.toggle('side-off', tutup);
        sideToggle.setAttribute('aria-expanded', tutup ? 'false' : 'true');
        try { localStorage.setItem('sidebarOff', tutup ? '1' : '0'); } catch (e) {}
    };
    sideToggle.setAttribute('aria-expanded', html.classList.contains('side-off') ? 'false' : 'true');
    sideToggle.addEventListener('click', () => setSide(!html.classList.contains('side-off')));
    document.addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b' && window.innerWidth > 900) {
            e.preventDefault();
            setSide(!html.classList.contains('side-off'));
        }
    });

    // Grup menu sidebar: buka/tutup, pilihan pengguna diingat antar halaman
    let grupTersimpan = [];
    try { grupTersimpan = JSON.parse(localStorage.getItem('navGroupsOpen') || '[]'); } catch (e) {}
    const simpanGrup = () => {
        try { localStorage.setItem('navGroupsOpen', JSON.stringify([...document.querySelectorAll('.nav-group.open')].map(g => g.dataset.group))); } catch (e) {}
    };
    document.querySelectorAll('.nav-group').forEach(g => {
        const induk = g.querySelector('.nav-parent');
        if (grupTersimpan.includes(g.dataset.group)) { g.classList.add('open'); induk.setAttribute('aria-expanded', 'true'); }
        induk.addEventListener('click', e => {
            e.preventDefault();
            const buka = g.classList.toggle('open');
            induk.setAttribute('aria-expanded', buka ? 'true' : 'false');
            simpanGrup();
        });
        induk.addEventListener('keydown', e => { if (e.key === ' ') { e.preventDefault(); induk.click(); } });
    });
    requestAnimationFrame(() => html.classList.add('nav-ready')); // aktifkan animasi setelah keadaan awal terpasang

    // Efek saat halaman di-scroll
    let ticking = false;
    const onScroll = () => {
        const y = window.scrollY;
        const max = html.scrollHeight - window.innerHeight;

        bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(y / max, 1) : 0) + ')'; // progress baca
        topbar.classList.toggle('scrolled', y > 8);                                    // bayangan bilah atas
        toTop.classList.toggle('show', y > 400);                                       // tombol ke atas
        ticking = false;
    };
    window.addEventListener('scroll', () => {
        if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
    }, { passive: true });
    window.addEventListener('resize', () => { if (window.innerWidth > 900) setMenu(false); onScroll(); });
    onScroll();

    toTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    });

    const perilaku = reduce ? 'auto' : 'smooth';

    // Menu aktif selalu terlihat di sidebar yang bisa di-scroll
    const active = document.querySelector('.nav a.active');
    if (active) active.scrollIntoView({ block: 'nearest', behavior: perilaku });

    // Link anchor (#bagian) bergulir halus ke tujuannya
    document.addEventListener('click', e => {
        const a = e.target.closest('a[href^="#"]');
        if (!a || a.getAttribute('href') === '#') return;
        const tujuan = document.getElementById(decodeURIComponent(a.getAttribute('href').slice(1)));
        if (!tujuan) return;
        e.preventDefault();
        tujuan.scrollIntoView({ behavior: perilaku, block: 'start' });
        history.replaceState(null, '', a.getAttribute('href'));
    });

    // Setelah form gagal divalidasi, gulir halus ke kolom yang salah
    const salah = document.querySelector('.is-invalid');
    if (salah && !document.getElementById('notif') && !salah.closest('dialog')) {
        salah.scrollIntoView({ behavior: perilaku, block: 'center' });
        salah.focus({ preventScroll: true });
    }

    // Panduan (accordion): bagian yang dibuka digulir agar terlihat penuh
    document.querySelectorAll('details.faq').forEach(d => {
        d.addEventListener('toggle', () => {
            if (d.open) d.scrollIntoView({ behavior: perilaku, block: 'nearest' });
        });
    });

    // Notifikasi modal: tampil otomatis, tutup lewat tombol OK, klik di luar kotak, atau Esc
    const notif = $('notif');
    if (notif) {
        notif.showModal();
        notif.addEventListener('click', e => {
            const r = notif.getBoundingClientRect();
            const luar = e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            if (luar) notif.close();
        });
    }

    // Konfirmasi modal: mengganti onsubmit/onclick="return confirm('...')" di semua halaman
    const cfDlg = $('confirmDlg');
    let cfAksi = null;
    const tanya = (pesan, lanjut, judul = 'Konfirmasi tindakan', ya = 'Ya, lanjutkan') => {
        $('cfTitle').textContent = judul;
        $('cfMsg').textContent = pesan;
        $('cfYes').textContent = ya;
        cfAksi = lanjut;
        cfDlg.showModal();
    };
    $('cfYes').addEventListener('click', () => {
        const jalankan = cfAksi;
        cfAksi = null;
        cfDlg.close();
        if (jalankan) jalankan();
    });
    $('cfNo').addEventListener('click', () => { cfAksi = null; cfDlg.close(); });
    cfDlg.addEventListener('click', e => {
        const r = cfDlg.getBoundingClientRect();
        if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) { cfAksi = null; cfDlg.close(); }
    });

    const polaConfirm = /confirm\(\s*(['"])((?:\\.|(?!\1)[^\\])*)\1\s*\)/;
    const pasangConfirm = root => root.querySelectorAll('[onsubmit], [onclick]').forEach(el => {
        const attr = el.hasAttribute('onsubmit') ? 'onsubmit' : 'onclick';
        const cocok = (el.getAttribute(attr) || '').match(polaConfirm);
        if (!cocok) return;

        const pesan = cocok[2].replace(/\\(.)/g, '$1');
        el.removeAttribute(attr);

        if (attr === 'onsubmit') {
            el.addEventListener('submit', e => {
                if (el.dataset.ok) return;
                e.preventDefault();
                const pengirim = e.submitter || undefined;
                tanya(pesan, () => { el.dataset.ok = '1'; el.requestSubmit(pengirim); }, el.dataset.cfTitle, el.dataset.cfYes);
            });
        } else {
            el.addEventListener('click', e => {
                if (el.dataset.ok) { delete el.dataset.ok; return; }
                e.preventDefault();
                tanya(pesan, () => { el.dataset.ok = '1'; el.click(); }, el.dataset.cfTitle, el.dataset.cfYes);
            });
        }
    });
    pasangConfirm(document);

    // ===== Real-time: polling ringan, jeda otomatis saat tab tidak aktif =====
    const body = document.body, pill = $('livePill'), toasts = $('toasts');
    const modeLive = body.dataset.live, urlLive = body.dataset.liveUrl;
    let sig = body.dataset.sig, menunggu = parseInt(body.dataset.menunggu, 10) || 0, pesan = parseInt(body.dataset.pesan, 10) || 0;
    let gagal = 0, tertunda = false, toastMuat = null;

    const status = on => {
        pill.classList.toggle('off', !on);
        pill.querySelector('b').textContent = on ? 'Live' : 'Offline';
        pill.title = on ? 'Data diperbarui otomatis' : 'Tidak terhubung, mencoba lagi...';
    };

    const toast = ({ judul, pesan, href, aksi, onAksi, warn = false, tetap = false }) => {
        const el = document.createElement('div');
        el.className = 'toast' + (warn ? ' warn' : '');
        const isi = document.createElement('div');
        const b = document.createElement('b'); b.textContent = judul;
        const s = document.createElement('span'); s.textContent = pesan || '';
        isi.append(b, s);
        if (aksi) {
            const go = document.createElement(href ? 'a' : 'button');
            go.className = 'go'; go.textContent = aksi;
            if (href) go.href = href; else go.type = 'button';
            if (onAksi) go.addEventListener('click', e => { e.preventDefault(); onAksi(); });
            isi.append(go);
        }
        const x = document.createElement('button');
        x.className = 'x'; x.type = 'button'; x.setAttribute('aria-label', 'Tutup'); x.textContent = '×';
        const tutup = () => el.remove();
        x.addEventListener('click', tutup);
        el.append(isi, x);
        toasts.append(el);
        if (!tetap) setTimeout(tutup, 9000);
        return el;
    };

    const perbaruiBadge = d => {
        document.querySelectorAll('[data-badge="menunggu"]').forEach(el => {
            el.textContent = d.menunggu; el.hidden = !d.menunggu;
        });
        if (d.pesan !== undefined) {
            document.querySelectorAll('[data-badge="pesan"]').forEach(el => {
                el.textContent = d.pesan; el.hidden = !d.pesan;
            });
        }
        const bel = document.querySelector('[data-bell]');
        if (bel) bel.hidden = !d.menunggu;
    };

    // Aman diganti hanya bila admin tidak sedang mengetik atau membuka kotak dialog
    const santai = () => {
        const a = document.activeElement;
        return !document.querySelector('dialog[open]')
            && !(a && /^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName) && a.closest('#liveContent'));
    };

    const segarkan = async () => {
        if (modeLive === 'reload') { location.reload(); return; }
        const r = await fetch(location.href, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!r.ok) throw new Error('gagal');
        const doc = new DOMParser().parseFromString(await r.text(), 'text/html');
        const baru = doc.getElementById('liveContent');
        if (!baru) throw new Error('kosong');
        $('liveContent').innerHTML = baru.innerHTML;
        pasangConfirm($('liveContent'));
    };

    const terapkan = async () => {
        if (!tertunda) return;
        if (modeLive === 'own') { tertunda = false; return; }
        if (modeLive === 'notify' || !santai()) {
            if (!toastMuat || !toastMuat.isConnected) {
                toastMuat = toast({ judul: 'Data diperbarui', pesan: 'Ada perubahan terbaru di halaman ini.', aksi: 'Muat ulang', onAksi: () => location.reload(), warn: true, tetap: true });
            }
            if (modeLive === 'notify') tertunda = false;
            return;
        }
        tertunda = false;
        if (toastMuat) { toastMuat.remove(); toastMuat = null; }
        try { await segarkan(); } catch (e) { tertunda = true; }
    };

    const tick = async () => {
        if (document.hidden) return;
        try {
            const r = await fetch(urlLive, { credentials: 'same-origin', cache: 'no-store', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!r.ok) throw new Error('http');
            const d = await r.json();
            gagal = 0; status(true);
            perbaruiBadge(d);
            if (d.menunggu > menunggu && d.terbaru) {
                toast({ judul: 'Pengajuan peminjaman baru', pesan: d.terbaru.peminjam + ' meminjam ' + d.terbaru.alat, href: @json(route('admin.peminjaman.index')), aksi: 'Lihat pengajuan' });
            }
            menunggu = d.menunggu;
            if (d.pesan !== undefined) {
                if (d.pesan > pesan && d.pesanTerbaru) {
                    const dihalamanPesan = modeLive === 'own';
                    toast(Object.assign({
                        judul: 'Pesan baru dari form Kontak',
                        pesan: d.pesanTerbaru.nama + ': ' + d.pesanTerbaru.subjek,
                    }, dihalamanPesan
                        ? { aksi: 'Muat ulang', onAksi: () => location.reload() }
                        : { href: @json(route('admin.pesan.index')), aksi: 'Lihat pesan' }));
                }
                if (d.pesan !== pesan && modeLive === 'reload') tertunda = true; // dashboard menampilkan jumlah pesan
                pesan = d.pesan;
            }
            if (d.sig !== sig) { sig = d.sig; tertunda = true; }
            await terapkan();
        } catch (e) {
            if (++gagal >= 2) status(false);
        }
    };

    setInterval(tick, 5000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) tick(); });
})();
</script>
@stack('scripts')
</body>
</html>