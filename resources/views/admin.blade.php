<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Panel Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --ink:#0F2A52; --ink-2:#1B3A6B; --blue:#2F6FED; --blue-dk:#1F5BD4; --tint:#E8F1FE; --bg:#F4F7FC; --line:#E1E8F5; --text:#1B2640; --muted:#6B7A99; }
        body { font-family:'Inter',ui-sans-serif,system-ui,sans-serif; background:var(--bg); color:var(--text); }
        .card { background:#fff; border:1px solid var(--line); border-radius:16px; }
        .input { width:100%; border:1px solid #D5DEEE; border-radius:12px; padding:.65rem .9rem; background:#fff; font-size:.9rem; color:var(--text); }
        .input:focus { outline:2px solid var(--blue); outline-offset:1px; border-color:var(--blue); }
        .input.is-invalid { border-color:#D92D20; }
        .label { display:block; font-size:.8rem; font-weight:600; margin-bottom:.35rem; color:#33415F; }
        .hint { font-size:.78rem; color:var(--muted); margin-top:.3rem; }
        .err { font-size:.78rem; color:#B42318; margin-top:.3rem; }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:.4rem; border-radius:12px; padding:.6rem 1rem; font-weight:600; font-size:.875rem; cursor:pointer; border:1px solid transparent; line-height:1.2; text-decoration:none; }
        .btn:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }
        .btn-primary { background:var(--blue); color:#fff; } .btn-primary:hover { background:var(--blue-dk); }
        .btn-ghost { background:#fff; border-color:#D5DEEE; color:#24324F; } .btn-ghost:hover { background:var(--tint); }
        .btn-danger { background:#FDECEC; color:#B42318; } .btn-danger:hover { background:#FBD5D2; }
        .btn-success { background:#E3F6EA; color:#12703A; } .btn-success:hover { background:#CBEFD8; }
        .btn-sm { padding:.4rem .7rem; font-size:.8rem; border-radius:10px; }
        .badge { display:inline-block; padding:.15rem .6rem; border-radius:999px; font-size:.75rem; font-weight:600; white-space:nowrap; }
        .b-blue { background:var(--tint); color:#1F5BD4; } .b-green { background:#E3F6EA; color:#12703A; }
        .b-amber { background:#FFF2D6; color:#8A5A00; } .b-red { background:#FDECEC; color:#B42318; }
        .b-gray, .b-grey { background:#EEF1F7; color:#4A5775; }
        .tbl { width:100%; border-collapse:collapse; font-size:.875rem; }
        .tbl th { text-align:left; font-weight:600; font-size:.78rem; color:var(--muted); padding:.8rem 1rem; border-bottom:1px solid var(--line); white-space:nowrap; }
        .tbl td { padding:.8rem 1rem; border-bottom:1px solid #EEF2FA; vertical-align:middle; }
        .tbl tr:last-child td { border-bottom:0; }
        .tbl tbody tr:hover { background:#F8FAFE; }
        .nav a { display:flex; align-items:center; gap:.7rem; padding:.65rem .9rem; border-radius:12px; color:#B9C8E6; font-size:.9rem; font-weight:500; text-decoration:none; }
        .nav a:hover { background:rgba(255,255,255,.07); color:#fff; }
        .nav a.active { background:#fff; color:var(--ink); font-weight:600; }
        .nav svg { width:18px; height:18px; flex:none; }
        @media (prefers-reduced-motion:reduce) { * { transition:none !important; } }
    </style>
</head>
<body class="min-h-screen">
@php
    $menu = [
        ['admin.dashboard',         'Dashboard',    'admin',               '<path d="M3 12l9-8 9 8M5 10v10h5v-6h4v6h5V10"/>'],
        ['admin.peminjaman.index',  'Peminjaman',   'admin/peminjaman*',   '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5h6M9 12h6M9 16h4"/>'],
        ['admin.pengembalian.index','Pengembalian', 'admin/pengembalian*', '<path d="M3 12a9 9 0 1 0 3-6.7M3 4v5h5"/>'],
        ['admin.alat.index',        'Data alat',    'admin/alat*',         '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>'],
        ['admin.kategori.index',    'Kategori',     'admin/kategori*',     '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>'],
        ['admin.users.index',       'Pengguna',     'admin/users*',        '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.5a3.5 3.5 0 010 7M18 14.5c2.2.7 3.5 2.5 3.5 5.5"/>'],
        ['admin.laporan',           'Laporan',      'admin/laporan*',      '<path d="M5 3h10l4 4v14H5zM14 3v5h5M9 13h6M9 17h6"/>'],
    ];
@endphp

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>
    <aside id="sidebar" class="fixed lg:sticky top-0 z-40 h-screen w-64 shrink-0 -translate-x-full lg:translate-x-0 transition-transform flex flex-col p-4" style="background:var(--ink)">
        <div class="flex items-center gap-3 px-2 py-3 mb-4">
            <div class="grid place-items-center w-10 h-10 rounded-xl" style="background:var(--blue)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg>
            </div>
            <div class="leading-tight">
                <div class="text-white font-bold">Multimedia</div>
                <div class="text-xs" style="color:#8FA6CF">Panel admin</div>
            </div>
        </div>

        <nav class="nav flex flex-col gap-1 flex-1 overflow-y-auto" aria-label="Menu utama">
            @foreach ($menu as [$route, $label, $pattern, $icon])
                <a href="{{ route($route) }}" class="{{ request()->is($pattern) ? 'active' : '' }}" @if(request()->is($pattern)) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="rounded-2xl p-3 flex items-center gap-3 mt-3" style="background:var(--ink-2)">
            <div class="grid place-items-center w-9 h-9 rounded-full bg-white font-bold" style="color:var(--ink)">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="min-w-0 flex-1">
                <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-xs" style="color:#8FA6CF">Admin</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="p-2 rounded-lg text-white/80 hover:bg-white/10" title="Keluar" aria-label="Keluar">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten --}}
    <div class="flex-1 min-w-0">
        <header class="sticky top-0 z-20 flex items-center gap-3 px-4 lg:px-8 h-16 border-b" style="background:rgba(244,247,252,.9);backdrop-filter:blur(8px);border-color:var(--line)">
            <button id="menuBtn" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-white" aria-label="Buka menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <h1 class="text-lg font-bold">@yield('title', 'Dashboard')</h1>
            <div class="ml-auto">@yield('actions')</div>
        </header>

        <main class="p-4 lg:p-8 max-w-6xl">
            @if (session('success'))
                <div role="status" class="mb-5 rounded-xl px-4 py-3 text-sm font-medium b-green">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" class="mb-5 rounded-xl px-4 py-3 text-sm font-medium b-red">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    const sb = document.getElementById('sidebar'), ov = document.getElementById('overlay');
    const toggle = open => { sb.classList.toggle('-translate-x-full', !open); ov.classList.toggle('hidden', !open); };
    document.getElementById('menuBtn').addEventListener('click', () => toggle(true));
    ov.addEventListener('click', () => toggle(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') toggle(false); });
</script>
@stack('scripts')
</body>
</html>