<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Sistem Peminjaman Alat Multimedia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif; }

        /* =====================================================
           LATAR BELAKANG HALAMAN (animasi orb + grid halus)
           ===================================================== */
        .auth-bg {
            position: fixed; inset: 0; z-index: -1; overflow: hidden;
            background: linear-gradient(135deg, #F4F8FF 0%, #EEF3FF 50%, #F7F4FF 100%);
        }
        .auth-bg .orb {
            position: absolute; border-radius: 9999px;
            filter: blur(90px); opacity: .55; will-change: transform;
        }
        .auth-bg .orb-1 { width: 38rem; height: 38rem; background: #8DB8FF; top: -12rem; right: -10rem; animation: drift-a 24s ease-in-out infinite; }
        .auth-bg .orb-2 { width: 30rem; height: 30rem; background: #C7B8FF; bottom: -14rem; right: 18%; animation: drift-b 30s ease-in-out infinite; }
        .auth-bg .orb-3 { width: 24rem; height: 24rem; background: #8BE0F7; top: 34%; left: 38%; opacity: .4; animation: drift-c 26s ease-in-out infinite; }
        .auth-bg .grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(to right, rgba(37, 99, 235, .06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(37, 99, 235, .06) 1px, transparent 1px);
            background-size: 44px 44px;
            -webkit-mask-image: radial-gradient(ellipse 70% 60% at 70% 40%, #000 20%, transparent 75%);
                    mask-image: radial-gradient(ellipse 70% 60% at 70% 40%, #000 20%, transparent 75%);
            animation: grid-pan 40s linear infinite;
        }

        @keyframes drift-a { 0%,100% { transform: translate3d(0,0,0) scale(1); }   50% { transform: translate3d(-80px, 70px, 0) scale(1.12); } }
        @keyframes drift-b { 0%,100% { transform: translate3d(0,0,0) scale(1); }   50% { transform: translate3d(90px, -60px, 0) scale(1.1); } }
        @keyframes drift-c { 0%,100% { transform: translate3d(0,0,0) scale(1); }   50% { transform: translate3d(-60px, -80px, 0) scale(.92); } }
        @keyframes grid-pan { to { background-position: 44px 44px, 44px 44px; } }

        /* =====================================================
           PANEL KIRI (gelap, aurora bergerak, grain)
           ===================================================== */
        .panel {
            position: relative; isolation: isolate; overflow: hidden;
            background:
                radial-gradient(120% 80% at 0% 0%, #1B3FA8 0%, transparent 55%),
                linear-gradient(160deg, #0A1A44 0%, #0E2A78 55%, #1747D6 130%);
            box-shadow: 0 30px 80px -30px rgba(15, 40, 120, .55), inset 0 1px 0 rgba(255,255,255,.12);
        }
        .panel .aurora { position: absolute; border-radius: 9999px; filter: blur(70px); mix-blend-mode: screen; will-change: transform; z-index: -1; }
        .panel .aurora-1 { width: 26rem; height: 26rem; background: #2F7BFF; top: -8rem; left: -6rem; opacity: .65; animation: drift-b 20s ease-in-out infinite; }
        .panel .aurora-2 { width: 22rem; height: 22rem; background: #7C5CFF; bottom: -8rem; right: -6rem; opacity: .5;  animation: drift-a 26s ease-in-out infinite; }
        .panel .aurora-3 { width: 16rem; height: 16rem; background: #22D3EE; top: 42%; left: 45%; opacity: .28; animation: drift-c 22s ease-in-out infinite; }
        .panel .grain {
            position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .18; mix-blend-mode: overlay;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>");
        }

        /* Bingkai gambar hero */
        .hero-frame {
            position: absolute; inset: 0; overflow: hidden;
            border: 1px solid rgba(255,255,255,.22);
            box-shadow: 0 25px 60px -20px rgba(0,0,0,.55), inset 0 0 0 1px rgba(255,255,255,.05);
        }
        .hero-frame::after { /* kilau yang menyapu */
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(115deg, transparent 35%, rgba(255,255,255,.28) 50%, transparent 65%);
            transform: translateX(-120%);
            animation: sheen 7s ease-in-out 1.6s infinite;
        }
        @keyframes sheen { 0%, 60% { transform: translateX(-120%); } 100% { transform: translateX(120%); } }

        /* Ikon kaca melayang */
        .float-chip {
            position: absolute; display: grid; place-items: center;
            width: 3rem; height: 3rem; border-radius: 1rem; color: #fff;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.3);
            -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);
            box-shadow: 0 12px 30px -10px rgba(0,0,0,.45);
            animation: bob 6s ease-in-out infinite;
        }
        @keyframes bob { 0%,100% { transform: translateY(0) rotate(-2deg); } 50% { transform: translateY(-14px) rotate(3deg); } }

        /* Langkah singkat */
        .step-chip {
            display: flex; align-items: center; gap: .5rem;
            padding: .5rem .85rem .5rem .5rem; border-radius: 9999px;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16);
            -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
            color: #E6EEFF; font-size: .8125rem; font-weight: 500; white-space: nowrap;
        }
        .step-chip b {
            display: grid; place-items: center; width: 1.5rem; height: 1.5rem; border-radius: 9999px;
            background: #fff; color: #1747D6; font-size: .75rem; font-weight: 700;
        }

        /* =====================================================
           KARTU FORM (kaca, tepi bercahaya)
           ===================================================== */
        .auth-card {
            position: relative; border-radius: 1.75rem; padding: 2.25rem 2rem;
            background: rgba(255,255,255,.78);
            -webkit-backdrop-filter: blur(22px) saturate(160%); backdrop-filter: blur(22px) saturate(160%);
            box-shadow:
                0 1px 0 rgba(255,255,255,.9) inset,
                0 0 0 1px rgba(255,255,255,.7),
                0 40px 80px -30px rgba(30, 64, 175, .35),
                0 12px 24px -12px rgba(30, 64, 175, .15);
        }
        .auth-card::before { /* garis gradasi tipis di tepi */
            content: ""; position: absolute; inset: 0; border-radius: inherit; padding: 1px; pointer-events: none;
            background: linear-gradient(145deg, rgba(59,130,246,.55), rgba(255,255,255,0) 35%, rgba(255,255,255,0) 65%, rgba(139,92,246,.45));
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor; mask-composite: exclude;
        }
        @media (min-width: 640px) { .auth-card { padding: 2.5rem 2.5rem; } }

        .secure-pill {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .4rem .8rem; border-radius: 9999px; font-size: .75rem; font-weight: 500; color: #334155;
            background: rgba(255,255,255,.7); border: 1px solid rgba(255,255,255,.9);
            -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
            box-shadow: 0 4px 14px -6px rgba(30,64,175,.25);
        }
        .secure-pill .dot { position: relative; width: .5rem; height: .5rem; border-radius: 9999px; background: #22C55E; }
        .secure-pill .dot::after { content: ""; position: absolute; inset: 0; border-radius: inherit; background: #22C55E; animation: ping 2s cubic-bezier(0,0,.2,1) infinite; }
        @keyframes ping { 75%, 100% { transform: scale(2.6); opacity: 0; } }

        /* =====================================================
           ANIMASI MASUK (satu rangkaian saat halaman dibuka)
           ===================================================== */
        .reveal { opacity: 0; animation: reveal .9s cubic-bezier(.2,.7,.2,1) forwards; }
        .reveal-1 { animation-delay: .05s; }
        .reveal-2 { animation-delay: .22s; }
        .reveal-3 { animation-delay: .38s; }
        @keyframes reveal { from { opacity: 0; transform: translateY(18px) scale(.99); } to { opacity: 1; transform: none; } }

        /* =====================================================
           KOMPONEN FORM (dipakai login & register)
           ===================================================== */
        .input {
            display: block; width: 100%; border-radius: .875rem;
            border: 1px solid #D6E0F2; background: rgba(255,255,255,.92);
            padding: .9rem 1rem; font-size: .875rem; color: #0F172A;
            box-shadow: 0 1px 2px rgba(15,23,42,.04);
            transition: border-color .2s, box-shadow .2s, background-color .2s;
        }
        .input::placeholder { color: #94A3B8; }
        .input:hover { border-color: #B6C6E6; }
        .input:focus { outline: none; border-color: #2563EB; background: #fff; box-shadow: 0 0 0 4px rgba(37,99,235,.14); }
        .input.is-error { border-color: #F87171; }
        .input.is-error:focus { border-color: #EF4444; box-shadow: 0 0 0 4px rgba(239,68,68,.14); }
        .input:-webkit-autofill,
        .input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #fff inset;
            -webkit-text-fill-color: #0F172A;
            caret-color: #0F172A;
        }

        .btn-primary {
            position: relative; overflow: hidden; width: 100%;
            border-radius: .875rem; padding: .95rem 1rem;
            font-size: .875rem; font-weight: 600; color: #fff;
            background: linear-gradient(135deg, #2563EB 0%, #4F46E5 100%);
            box-shadow: 0 12px 26px -10px rgba(37,99,235,.7), inset 0 1px 0 rgba(255,255,255,.28);
            transition: transform .2s, box-shadow .2s, filter .2s;
        }
        .btn-primary::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(115deg, transparent 30%, rgba(255,255,255,.35) 50%, transparent 70%);
            transform: translateX(-130%); transition: transform .8s ease;
        }
        .btn-primary:hover { transform: translateY(-1px); filter: brightness(1.06); box-shadow: 0 16px 30px -10px rgba(37,99,235,.75), inset 0 1px 0 rgba(255,255,255,.3); }
        .btn-primary:hover::after { transform: translateX(130%); }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { cursor: not-allowed; opacity: .7; transform: none; }

        .btn-google {
            display: flex; width: 100%; align-items: center; justify-content: center; gap: .75rem;
            border-radius: .875rem; border: 1px solid #D6E0F2; background: rgba(255,255,255,.95);
            padding: .9rem 1rem; font-size: .875rem; font-weight: 600; color: #334155;
            box-shadow: 0 1px 2px rgba(15,23,42,.05);
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }
        .btn-google:hover { transform: translateY(-1px); border-color: #B6C6E6; box-shadow: 0 10px 22px -12px rgba(30,64,175,.35); }

        .divider { display: flex; align-items: center; gap: 1rem; font-size: .75rem; color: #64748B; }
        .divider::before, .divider::after { content: ""; height: 1px; flex: 1; background: linear-gradient(to right, transparent, #CBD5E1, transparent); }

        .form-eyebrow {
            display: inline-flex; align-items: center; gap: .5rem;
            padding: .3rem .75rem; border-radius: 9999px;
            font-size: .75rem; font-weight: 600; color: #1D4ED8;
            background: rgba(37,99,235,.09); border: 1px solid rgba(37,99,235,.18);
        }

        /* Fokus keyboard yang terlihat jelas */
        .auth-card a:focus-visible, .auth-card button:focus-visible, .auth-card input:focus-visible {
            outline: 2px solid #2563EB; outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .reveal { opacity: 1; }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen text-slate-700 antialiased">

{{-- LATAR BELAKANG ANIMASI --}}
<div class="auth-bg" aria-hidden="true">
    <span class="orb orb-1"></span>
    <span class="orb orb-2"></span>
    <span class="orb orb-3"></span>
    <span class="grid"></span>
</div>

<main class="min-h-screen lg:grid lg:grid-cols-2 lg:gap-6 lg:p-6">

    {{-- SISI KIRI --}}
    <aside class="panel reveal reveal-1 hidden flex-col rounded-[2rem] p-10 text-white lg:flex xl:p-12">
        <span class="aurora aurora-1" aria-hidden="true"></span>
        <span class="aurora aurora-2" aria-hidden="true"></span>
        <span class="aurora aurora-3" aria-hidden="true"></span>
        <span class="grain" aria-hidden="true"></span>

        <div class="flex items-center gap-3">
            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/15 text-white ring-1 ring-white/30 backdrop-blur">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/>
                    <circle cx="12" cy="13" r="3"/>
                </svg>
            </div>
            <p class="text-base font-semibold leading-snug">
                Sistem Peminjaman<br>Alat Multimedia
            </p>
        </div>

        <div class="mt-10">
            <p class="text-sm font-medium text-blue-200/90">Sistem peminjaman peralatan</p>
            <h1 class="mt-3 text-4xl font-extrabold leading-[1.15] tracking-tight xl:text-5xl">
                Ide besar dimulai<br>dari alat yang tepat.
            </h1>
            <p class="mt-5 max-w-md text-base leading-relaxed text-blue-100/80">
                Pinjam perlengkapan multimedia dengan mudah. Wujudkan tugas, karya, dan cerita terbaikmu.
            </p>
        </div>

        <div class="relative mt-8 min-h-[16rem] flex-1">
            {{-- ikon kaca melayang --}}
            <div class="float-chip -left-3 top-6 z-10" style="animation-delay:0s" aria-hidden="true">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><path d="M12 19v3"/></svg>
            </div>
            <div class="float-chip -right-3 top-16 z-10" style="animation-delay:1.4s" aria-hidden="true">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14v-2a9 9 0 0 1 18 0v2"/><path d="M21 15a2 2 0 0 1-2 2h-1v-5h1a2 2 0 0 1 2 2z"/><path d="M3 15a2 2 0 0 0 2 2h1v-5H5a2 2 0 0 0-2 2z"/></svg>
            </div>
            <div class="float-chip -bottom-3 right-10 z-10" style="animation-delay:2.6s" aria-hidden="true">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m22 8-6 4 6 4V8z"/><rect x="2" y="6" width="14" height="12" rx="2"/></svg>
            </div>

            <div class="hero-frame absolute inset-0 overflow-hidden rounded-2xl bg-gradient-to-br from-blue-300/30 to-sky-200/20">
                <img src="{{ asset('images/hero-multimedia.jpg') }}"
                     alt="Kamera, headphone, dan mikrofon di atas podium biru"
                     class="absolute inset-0 h-full w-full object-cover"
                     onerror="this.remove()">
            </div>
        </div>

        <ol class="mt-6 flex items-center justify-between gap-2 border-t border-white/15 pt-5" aria-label="Langkah singkat">
            <li class="step-chip"><b>1</b> Pilih alat</li>
            <li class="step-chip"><b>2</b> Ajukan peminjaman</li>
            <li class="step-chip"><b>3</b> Mulai berkarya</li>
        </ol>
    </aside>

    {{-- SISI KANAN --}}
    <section class="flex min-h-screen flex-col px-5 py-6 sm:px-10 lg:min-h-0">

        <header class="flex items-center justify-between lg:justify-end">
            <div class="flex items-center gap-2.5 lg:hidden">
                <div class="grid h-9 w-9 place-items-center rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg shadow-blue-500/30">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/>
                        <circle cx="12" cy="13" r="3"/>
                    </svg>
                </div>
                <span class="text-sm font-semibold text-[#172B4D]">Peminjaman Alat</span>
            </div>

            <p class="secure-pill">
                <span class="dot" aria-hidden="true"></span>
                <svg class="h-4 w-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                Akses aman dan terpercaya
            </p>
        </header>

        <div class="flex flex-1 items-center justify-center py-10">
            <div class="auth-card reveal reveal-2 w-full max-w-md">
                @yield('form')
            </div>
        </div>

        <footer class="reveal reveal-3 text-center text-xs text-slate-500">
            &copy; 2026 Sistem Peminjaman Alat Multimedia
        </footer>
    </section>
</main>

@stack('scripts')
</body>
</html>