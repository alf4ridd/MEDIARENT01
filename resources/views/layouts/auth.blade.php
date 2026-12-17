<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Sistem Peminjaman Alat Multimedia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS mandiri. TIDAK memakai @vite / Tailwind, jadi tampilan sama di semua perangkat. --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ file_exists(public_path('css/auth.css')) ? filemtime(public_path('css/auth.css')) : 1 }}">
    @stack('styles')
</head>

<body class="auth-body">

{{-- LATAR BELAKANG ANIMASI --}}
<div class="auth-bg" aria-hidden="true">
    <span class="orb orb-1"></span>
    <span class="orb orb-2"></span>
    <span class="orb orb-3"></span>
    <span class="grid"></span>
</div>

<main class="auth-main">

    {{-- SISI KIRI (hanya tampil di laptop/komputer) --}}
    <aside class="panel reveal reveal-1">
        <span class="aurora aurora-1" aria-hidden="true"></span>
        <span class="aurora aurora-2" aria-hidden="true"></span>
        <span class="aurora aurora-3" aria-hidden="true"></span>
        <span class="grain" aria-hidden="true"></span>

        <div class="panel-brand">
            <div class="panel-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/>
                    <circle cx="12" cy="13" r="3"/>
                </svg>
            </div>
            <p>Sistem Peminjaman<br>Alat Multimedia</p>
        </div>

        <div class="panel-copy">
            <p class="panel-kicker">Sistem peminjaman peralatan</p>
            <h1 class="panel-title">Ide besar dimulai<br>dari alat yang tepat.</h1>
            <p class="panel-lead">
                Pinjam perlengkapan multimedia dengan mudah. Wujudkan tugas, karya, dan cerita terbaikmu.
            </p>
        </div>

        <div class="panel-hero">
            {{-- ikon kaca melayang --}}
            <div class="float-chip chip-1" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><path d="M12 19v3"/></svg>
            </div>
            <div class="float-chip chip-2" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14v-2a9 9 0 0 1 18 0v2"/><path d="M21 15a2 2 0 0 1-2 2h-1v-5h1a2 2 0 0 1 2 2z"/><path d="M3 15a2 2 0 0 0 2 2h1v-5H5a2 2 0 0 0-2 2z"/></svg>
            </div>
            <div class="float-chip chip-3" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m22 8-6 4 6 4V8z"/><rect x="2" y="6" width="14" height="12" rx="2"/></svg>
            </div>

            <div class="hero-frame">
                <img src="{{ asset('images/hero-multimedia.jpg') }}"
                     alt="Kamera, headphone, dan mikrofon di atas podium biru"
                     onerror="this.remove()">
            </div>
        </div>

        <ol class="panel-steps" aria-label="Langkah singkat">
            <li class="step-chip"><b>1</b> Pilih alat</li>
            <li class="step-chip"><b>2</b> Ajukan peminjaman</li>
            <li class="step-chip"><b>3</b> Mulai berkarya</li>
        </ol>
    </aside>

    {{-- SISI KANAN --}}
    <section class="auth-side">

        <header class="auth-top reveal reveal-1">
            <div class="auth-brand-m">
                <div class="auth-logo-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/>
                        <circle cx="12" cy="13" r="3"/>
                    </svg>
                </div>
                <span>Peminjaman Alat</span>
            </div>

            <p class="secure-pill">
                <span class="dot" aria-hidden="true"></span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                Akses aman dan terpercaya
            </p>
        </header>

        <div class="auth-center">
            <div class="auth-card reveal reveal-2">
                @yield('form')
            </div>
        </div>

        <footer class="auth-foot reveal reveal-3">
            &copy; 2026 Sistem Peminjaman Alat Multimedia
        </footer>
    </section>
</main>

@stack('scripts')
</body>
</html>