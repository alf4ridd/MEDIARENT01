@php
    $akun = auth()->user();
    $vs = $akun->verifikasi_status ?? 'belum';
    $terverifikasi = $vs === 'disetujui';

    $tag = [
        'belum'     => ['Belum', '#FFE1DE', '#B42318'],
        'menunggu'  => ['Diperiksa', '#FDF0D5', '#A15C07'],
        'ditolak'   => ['Ditolak', '#FFE1DE', '#B42318'],
        'disetujui' => ['Aktif', '#DFF5E9', '#0D7A45'],
    ][$vs] ?? ['Belum', '#FFE1DE', '#B42318'];

    // [route, label, ikon, pola route, perlu verifikasi?]
    $menu = [
        ['peminjam.dashboard',   'Dashboard',          'home',   'peminjam.dashboard',    false],
        ['peminjam.alat',        'Katalog alat',       'grid',   'peminjam.alat',         false],
        ['peminjam.ajukan',      'Ajukan peminjaman',  'plus',   'peminjam.ajukan',       true],
        ['peminjam.pengembalian', 'Pengembalian',      'undo',   'peminjam.pengembalian*', false],
        ['peminjam.riwayat',     'Riwayat',            'clock',  'peminjam.riwayat',      false],
    ];

    // Menu bagian AKUN (di bawah Verifikasi akun)
    // [route, label, ikon, pola route]
    $menuAkun = [
        ['peminjam.profil',     'Profil saya',      'user', 'peminjam.profil*'],
        ['peminjam.pengaturan', 'Pengaturan akun',  'gear', 'peminjam.pengaturan*'],
        ['peminjam.bantuan',    'Pusat bantuan',    'help', 'peminjam.bantuan*'],
    ];

    $ikon = [
        'home'   => '<path d="m3 11 9-8 9 8"/><path d="M5 10v10h14V10"/>',
        'grid'   => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'plus'   => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',
        'undo'   => '<path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 0 11H11"/>',
        'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'shield' => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'lock'   => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        'out'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
        'menu'   => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'camera' => '<path d="M4 8h3l2-3h6l2 3h3a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13" r="4"/>',
        'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 20c1-4 4-6 8-6s7 2 8 6"/>',
        'gear'   => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/>',
        'help'   => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 2-2.5 2-2.5 4"/><path d="M12 16.5v.1"/>',
    ];
    // Warna chip ikon per fitur: [warna terang, warna gelap]
    $warna = [
        'home'   => ['#38BDF8', '#0284C7'],   // Dashboard: biru langit
        'grid'   => ['#A78BFA', '#7C3AED'],   // Katalog alat: ungu
        'plus'   => ['#34D399', '#059669'],   // Ajukan peminjaman: hijau
        'undo'   => ['#F87171', '#DC2626'],   // Pengembalian: merah
        'clock'  => ['#FBBF24', '#D97706'],   // Riwayat: kuning
        'shield' => ['#2DD4BF', '#0D9488'],   // Verifikasi akun: tosca
        'user'   => ['#F472B6', '#DB2777'],   // Profil saya: merah muda
        'gear'   => ['#FB923C', '#EA580C'],   // Pengaturan akun: oranye
        'help'   => ['#818CF8', '#4F46E5'],   // Pusat bantuan: indigo
    ];
    $chip = fn ($n) => '--c1:' . $warna[$n][0] . ';--c2:' . $warna[$n][1];
    $svg = fn ($n) => '<svg viewBox="0 0 24 24" aria-hidden="true">' . $ikon[$n] . '</svg>';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Sistem Peminjaman Alat Multimedia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS kelas pj-* (katalog, riwayat) dan mr-* / aj-* (dashboard, ajukan) --}}
    @php
        $cssFiles = ['css/peminjam.css', 'css/mr.css', 'css/akun.css', 'css/animasi.css'];
        $cssHilang = collect($cssFiles)->reject(fn ($f) => file_exists(public_path($f)))->values();
    @endphp
    @foreach ($cssFiles as $f)
        @if (file_exists(public_path($f)))
            <link rel="stylesheet" href="{{ asset($f) }}?v={{ filemtime(public_path($f)) }}">
        @endif
    @endforeach

    {{-- Terapkan status sidebar (tertutup/terbuka) sebelum render supaya tidak berkedip --}}
    <script>
        document.documentElement.classList.add('js');
        try {
            if (window.innerWidth > 900 && localStorage.getItem('sbCollapsed') === '1') {
                document.documentElement.classList.add('sb-collapsed');
            }
        } catch (e) {}
    </script>

    <style>
        :root { --sb-ink:#1B2A4B; --sb-muted:#5F6E8C; --sb-line:#D9E0EE; --sb-w:284px; }
        * { box-sizing:border-box; }
        body { margin:0; background:#F4F7FD; color:var(--sb-ink); font-family:'Plus Jakarta Sans', system-ui, sans-serif; line-height:1.55; }
        body.sb-lock { overflow:hidden; }

        /* ===== Sidebar biru ===== */
        .sb { position:fixed; inset:0 auto 0 0; width:var(--sb-w); display:flex; flex-direction:column; padding:22px 14px; background:linear-gradient(180deg,#2760E0 0%,#1B43AE 55%,#16358C 100%); color:#fff; z-index:30; overflow-y:auto; scrollbar-width:thin; scrollbar-color:rgba(255,255,255,.35) transparent; transition:transform .3s ease, visibility .3s ease, box-shadow .3s ease; }
        .sb-brand { display:flex; gap:12px; align-items:center; padding:4px 8px 20px; font-weight:700; font-size:1rem; line-height:1.25; }
        .sb-mark { width:44px; height:44px; flex:none; border-radius:11px; display:grid; place-items:center; background:rgba(255,255,255,.18); box-shadow:inset 0 0 0 1px rgba(255,255,255,.25); }
        .sb-label { padding:14px 14px 8px; font-size:.76rem; font-weight:700; letter-spacing:.07em; color:rgba(255,255,255,.62); }
        .sb nav a { display:flex; align-items:center; gap:13px; padding:7px 12px 7px 8px; margin-bottom:4px; border-radius:14px; color:rgba(255,255,255,.94); text-decoration:none; font-size:.97rem; font-weight:500; white-space:nowrap; }
        .sb nav a:hover { background:rgba(255,255,255,.14); color:#fff; }
        .sb nav a.on { background:#fff; color:#1B43AE; font-weight:600; box-shadow:0 6px 16px rgba(8,22,70,.28); }
        .sb nav a:focus-visible, .sb-out:focus-visible { outline:2px solid #fff; outline-offset:2px; }
        .sb svg { width:22px; height:22px; flex:none; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
        .sb-ic { width:38px; height:38px; flex:none; border-radius:12px; display:grid; place-items:center; background:linear-gradient(135deg,var(--c1),var(--c2)); box-shadow:0 6px 14px -6px rgba(5,15,50,.6), inset 0 1px 0 rgba(255,255,255,.4); transition:transform .2s ease, box-shadow .2s ease; }
        .sb .sb-ic svg { width:20px; height:20px; stroke:#fff; stroke-width:2.1; }
        .sb nav a:hover .sb-ic { transform:scale(1.08) rotate(-4deg); }
        .sb nav a:hover .sb-ic svg { transform:none; }
        .sb nav a.on .sb-ic { box-shadow:0 8px 16px -6px var(--c2), inset 0 1px 0 rgba(255,255,255,.4); }
        .sb-lock-i { margin-left:auto; opacity:.8; display:grid; }
        .sb-lock-i svg { width:15px; height:15px; }
        .sb-tag { flex:none; margin-left:auto; padding:3px 10px; border-radius:999px; font-size:.72rem; font-weight:700; }
        .sb-foot { margin-top:auto; padding-top:18px; }
        .sb-out { width:100%; display:flex; gap:10px; align-items:center; justify-content:center; border:0; border-radius:14px; padding:13px; background:rgba(255,255,255,.14); color:#fff; font:inherit; font-weight:600; font-size:.97rem; cursor:pointer; transition:background-color .15s; }
        .sb-out:hover, .sb-out:active { background:#E5372B; }
        .sb-ver { margin-top:12px; text-align:center; font-size:.76rem; color:rgba(255,255,255,.6); }
        .sb-overlay { position:fixed; inset:0; background:rgba(15,25,50,.45); z-index:25; display:none; }
        .sb-overlay.show { display:block; }

        /* ===== Konten ===== */
        .sb-main { margin-left:var(--sb-w); min-width:0; min-height:100vh; background:radial-gradient(1100px 480px at 90% -8%, #e2eaff 0%, transparent 62%), #F4F7FD; transition:margin-left .3s ease; }
        .sb-top { position:sticky; top:0; z-index:20; display:flex; align-items:center; gap:12px; padding:12px 24px; background:rgba(255,255,255,.92); backdrop-filter:blur(8px); border-bottom:1px solid var(--sb-line); }
        .sb-burger { display:grid; flex:none; width:40px; height:40px; border:0; border-radius:10px; background:transparent; color:var(--sb-ink); place-items:center; cursor:pointer; transition:background-color .2s ease, transform .15s ease; }
        .sb-burger:hover { background:#E8EEFC; }
        .sb-burger:active { transform:scale(.92); }
        .sb-burger:focus-visible { outline:2px solid #2760E0; outline-offset:2px; }
        .sb-burger svg { width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; }
        .sb-title { font-weight:700; font-size:1rem; }
        .sb-me { margin-left:auto; display:flex; align-items:center; gap:10px; font-size:.85rem; }
        .sb-me small { display:block; color:var(--sb-muted); font-size:.74rem; }
        .sb-ava { width:36px; height:36px; border-radius:50%; display:grid; place-items:center; background:#E8EEFC; color:#1B43AE; font-weight:700; }
        .sb-content { width:100%; max-width:1320px; margin:0 auto; padding:24px; transition:max-width .3s ease; }
        .sb-flash { margin:0 0 16px; padding:12px 14px; border-radius:12px; font-size:.9rem; }
        .sb-flash.ok { background:#DFF5E9; color:#0D7A45; }
        .sb-flash.bad { background:#FDE4E1; color:#B42318; }

        /* Isi halaman (banner, kartu, gambar) mengikuti lebar kontainer; kelas yang lebih spesifik tetap menang */
        :where(.sb-content) > * { min-width:0; }
        :where(.sb-content img, .sb-content video, .sb-content canvas) { max-width:100%; }

        /* Ringkasan pengajuan tetap menempel di bawah header atas */
        .sb-main .aj-side { top:84px; }

        /* ===== Desktop: sidebar bisa ditutup, konten melebar penuh ===== */
        @media (min-width:901px) {
            html.sb-collapsed .sb { transform:translateX(-100%); visibility:hidden; box-shadow:none; }
            html.sb-collapsed .sb-main { margin-left:0; }
            html.sb-collapsed .sb-content { max-width:1560px; }
        }

        /* ===== Tablet & HP: sidebar menjadi laci ===== */
        @media (max-width:900px) {
            .sb { transform:translateX(-100%); visibility:hidden; box-shadow:0 0 40px rgba(8,22,70,.35); }
            .sb.open { transform:none; visibility:visible; }
            .sb-main { margin-left:0; }
            .sb-top { padding:10px 14px; }
            .sb-content { padding:16px 14px; }
            .sb-me div { display:none; }
            .sb-main .aj-side { top:0; }
        }
        @media (max-width:480px) {
            .sb { width:min(86vw, var(--sb-w)); }
            .sb-content { padding:12px 10px; }
        }
        @media (prefers-reduced-motion:reduce) { .sb, .sb-main, .sb-content { transition:none; } }
    </style>
    @stack('styles')
</head>
<body>

<div class="sb-overlay" id="sbOverlay"></div>

<aside class="sb" id="sb" aria-label="Menu samping">
    <div class="sb-brand">
        <div class="sb-mark">{!! $svg('camera') !!}</div>
        <div>Sistem Peminjaman<br>Alat Multimedia</div>
    </div>

    <div class="sb-label">MENU UTAMA</div>
    <nav aria-label="Menu utama">
        @foreach ($menu as [$route, $label, $ic, $pola, $perluVerif])
            @php $on = request()->routeIs($pola); @endphp
            <a href="{{ route($route) }}" class="{{ $on ? 'on' : '' }}" @if ($on) aria-current="page" @endif>
                <span class="sb-ic" style="{{ $chip($ic) }}">{!! $svg($ic) !!}</span> {{ $label }}
                @if ($perluVerif && ! $terverifikasi)
                    <span class="sb-lock-i" title="Perlu verifikasi akun">{!! $svg('lock') !!}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="sb-label">AKUN</div>
    <nav aria-label="Akun">
        @php $vOn = request()->routeIs('peminjam.verifikasi*'); @endphp
        <a href="{{ route('peminjam.verifikasi') }}" class="{{ $vOn ? 'on' : '' }}" @if ($vOn) aria-current="page" @endif>
            <span class="sb-ic" style="{{ $chip('shield') }}">{!! $svg('shield') !!}</span> Verifikasi akun
            <span class="sb-tag" style="background:{{ $tag[1] }};color:{{ $tag[2] }}">{{ $tag[0] }}</span>
        </a>

        @foreach ($menuAkun as [$route, $label, $ic, $pola])
            @php $on = request()->routeIs($pola); @endphp
            <a href="{{ route($route) }}" class="{{ $on ? 'on' : '' }}" @if ($on) aria-current="page" @endif>
                <span class="sb-ic" style="{{ $chip($ic) }}">{!! $svg($ic) !!}</span> {{ $label }}
            </a>
        @endforeach
    </nav>

    <div class="sb-foot">
        <form method="POST" action="{{ route('logout') }}"
              data-confirm="Anda perlu masuk kembali untuk mengakses akun ini."
              data-confirm-title="Keluar dari akun?"
              data-confirm-ok="Ya, keluar"
              data-confirm-tone="danger"
              data-confirm-icon="logout">
            @csrf
            <button class="sb-out" type="submit">{!! $svg('out') !!} Keluar</button>
        </form>
        <div class="sb-ver">Peminjam · Versi 1.0</div>
    </div>
</aside>

{{-- pj-body di sini (bukan di <body>) supaya CSS lama tidak menggeser konten dua kali --}}
<div class="sb-main pj-body">
    <header class="sb-top">
        <button class="sb-burger" id="sbBurger" type="button" aria-label="Buka atau tutup sidebar" title="Buka/tutup sidebar" aria-controls="sb" aria-expanded="true">
            {!! $svg('menu') !!}
        </button>
        <div class="sb-title">@yield('title', 'Dashboard')</div>
        <div class="sb-me">
            <div>{{ $akun->name }}<small>Peminjam</small></div>
            <span class="sb-ava" aria-hidden="true">{{ mb_strtoupper(mb_substr($akun->name, 0, 1)) }}</span>
        </div>
    </header>

    <main class="sb-content">
        @if (session('success'))
            <div class="sb-flash ok" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="sb-flash bad" role="alert">{{ session('error') }}</div>
        @endif
        @if (session('info') || session('warning'))
            <div class="sb-flash bad" role="alert">{{ session('info') ?? session('warning') }}</div>
        @endif

        @if ($cssHilang->isNotEmpty())
            <div class="sb-flash bad" role="alert">
                File CSS belum ditemukan, jadi tampilan polos. Simpan file berikut di folder <b>public</b> proyek Anda:
                <b>{{ $cssHilang->implode(', ') }}</b>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
(() => {
    const root = document.documentElement;
    const sb = document.getElementById('sb'), ov = document.getElementById('sbOverlay'), bg = document.getElementById('sbBurger');
    const KEY = 'sbCollapsed';
    const mobile = () => window.innerWidth <= 900;

    // Layar kecil: sidebar sebagai laci
    const setOpen = buka => {
        sb.classList.toggle('open', buka);
        ov.classList.toggle('show', buka);
        document.body.classList.toggle('sb-lock', buka);
        bg.setAttribute('aria-expanded', buka ? 'true' : 'false');
    };

    // Desktop: sidebar ditutup/dibuka, pilihan diingat
    const setCollapsed = tutup => {
        root.classList.toggle('sb-collapsed', tutup);
        try { localStorage.setItem(KEY, tutup ? '1' : '0'); } catch (e) {}
        bg.setAttribute('aria-expanded', tutup ? 'false' : 'true');
        // Beri tahu slider/grafik agar menghitung ulang lebar setelah animasi selesai
        setTimeout(() => window.dispatchEvent(new Event('resize')), 330);
    };

    const syncAria = () => {
        bg.setAttribute('aria-expanded', mobile()
            ? (sb.classList.contains('open') ? 'true' : 'false')
            : (root.classList.contains('sb-collapsed') ? 'false' : 'true'));
    };
    syncAria();

    bg.addEventListener('click', () => {
        if (mobile()) setOpen(!sb.classList.contains('open'));
        else setCollapsed(!root.classList.contains('sb-collapsed'));
    });
    ov.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') setOpen(false); });
    window.addEventListener('resize', () => {
        if (!mobile() && sb.classList.contains('open')) setOpen(false);
        syncAria();
    });
})();
</script>
@if (file_exists(public_path('js/peminjam-ui.js')))
    <script src="{{ asset('js/peminjam-ui.js') }}?v={{ filemtime(public_path('js/peminjam-ui.js')) }}"></script>
@endif
@stack('scripts')
</body>
</html>