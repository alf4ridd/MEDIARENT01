<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediaRent - Peminjaman Alat Elektronik dan Multimedia</title>
    <meta name="description" content="MediaRent adalah sistem informasi peminjaman alat elektronik dan multimedia: kamera, laptop, tripod, sound system, dan lainnya.">
    <meta name="theme-color" content="#050d26">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js');</script>

    <style>
        :root {
            --blue-500: #2f7bff; --blue-400: #4a9bff; --blue-300: #6db4ff;
            --ink: #0f1d45; --muted: #6b7a99; --line: #e6ecf7;
            --nav-h: 76px; --ease: cubic-bezier(.2, .7, .2, 1);
            /* Foto banner: public/images/banner-hero.png */
            --bn: url('{{ asset('images/banner-hero.png') }}');

            /* Area gambar banner yang DITAMPILKAN (sisanya disembunyikan).
               Dipakai agar teks/nav/strip yang ikut "tertanam" di dalam PNG tidak muncul dobel.
               Kalau PNG sudah bersih (tanpa teks), set ketiganya ke 0%. */
            --crop-t: 11%;    /* potong bagian atas (navbar di dalam gambar) */
            --crop-b: 28.5%;  /* potong bagian bawah (strip keunggulan di dalam gambar) */
            --crop-l: 43.5%;  /* potong bagian kiri (teks hero di dalam gambar) */
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-padding-top: 80px; }
        html:not(.js) { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif; color: var(--ink); background: #f6f9ff; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; text-decoration: none; }
        :focus-visible { outline: 2px solid var(--blue-400); outline-offset: 3px; }
        .container { width: 100%; max-width: 1240px; margin: 0 auto; padding: 0 28px; }
        .ico { width: 1em; height: 1em; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* ===== TOMBOL MASUK ===== */
        .btn-login {
            position: relative; isolation: isolate; overflow: hidden;
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            font-family: inherit; font-weight: 700; font-size: 14px; cursor: pointer; border-radius: 999px;
            padding: 13px 28px; color: #fff; border: 1px solid rgba(255,255,255,.2);
            background: linear-gradient(90deg, #2a6cf0, #4aa3ff);
            box-shadow: 0 10px 26px rgba(47,123,255,.45), inset 0 1px 0 rgba(255,255,255,.3);
            transition: transform .3s var(--ease), box-shadow .3s var(--ease), filter .3s;
        }
        .btn-login::before { content: ''; position: absolute; top: 0; bottom: 0; left: -70%; width: 45%; z-index: -1; background: linear-gradient(110deg, transparent, rgba(255,255,255,.55), transparent); transform: skewX(-20deg); transition: left .7s ease; }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(47,123,255,.6), inset 0 1px 0 rgba(255,255,255,.35); filter: brightness(1.06); }
        .btn-login:hover::before { left: 130%; }
        .btn-login:active { transform: translateY(0) scale(.96); }
        .btn-login .ico { font-size: 17px; transition: transform .3s var(--ease); }
        .btn-login:hover .ico { transform: translateX(5px); }
        .pulse { animation: ring 2.6s ease-out infinite; }
        .pulse:hover { animation-play-state: paused; }
        @keyframes ring {
            0%   { box-shadow: 0 10px 26px rgba(47,123,255,.45), 0 0 0 0 rgba(74,163,255,.55); }
            70%  { box-shadow: 0 10px 26px rgba(47,123,255,.45), 0 0 0 16px rgba(74,163,255,0); }
            100% { box-shadow: 0 10px 26px rgba(47,123,255,.45), 0 0 0 0 rgba(74,163,255,0); }
        }

        /* ===== NAVBAR ===== */
        .nav { position: fixed; top: 0; left: 0; right: 0; z-index: 100; transition: background .35s, box-shadow .35s; }
        .nav.scrolled { background: rgba(5,13,38,.82); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 10px 30px rgba(0,10,40,.35); }
        .nav-in { width: min(80%, 1400px); margin: 0 auto; height: var(--nav-h); display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; transition: height .3s var(--ease); }
        .nav.scrolled .nav-in { height: 64px; }
        .brand { display: flex; align-items: center; gap: 14px; justify-self: start; color: #fff; }
        .brand-icon { width: 46px; height: 46px; border-radius: 13px; display: grid; place-items: center; font-size: 24px; flex: none; background: linear-gradient(145deg, #3d8bff, #1a55e0); box-shadow: 0 8px 22px rgba(47,123,255,.45), inset 0 1px 0 rgba(255,255,255,.35); transition: transform .35s var(--ease); }
        .brand:hover .brand-icon { transform: rotate(-8deg) scale(1.08); }
        .brand-icon .ico { stroke: #fff; }
        .brand-txt b { display: block; font-size: 24px; font-weight: 800; line-height: 1.1; letter-spacing: -.3px; }
        .brand-txt b em { font-style: normal; color: var(--blue-400); }
        .brand-txt small { display: block; font-size: 12px; color: #aebbdc; font-weight: 500; margin-top: 2px; }

        .nav-links { display: flex; gap: 6px; }
        .nav-links a { position: relative; padding: 10px 17px; font-size: 14.5px; font-weight: 600; color: #dfe8ff; border-radius: 999px; transition: color .25s, background .25s; }
        .nav-links a::after { content: ''; position: absolute; left: 17px; right: 17px; bottom: 4px; height: 2px; border-radius: 2px; background: linear-gradient(90deg, #6db4ff, #fff); transform: scaleX(0); transform-origin: left; transition: transform .4s var(--ease); }
        .nav-links a:hover { color: #fff; background: rgba(255,255,255,.07); }
        .nav-links a:hover::after, .nav-links a.active::after { transform: scaleX(1); }
        .nav-links a.active { color: #fff; }
        .nav-right { justify-self: end; display: flex; align-items: center; gap: 10px; }
        .nav-login { padding: 11px 26px; font-size: 14px; }

        .burger { display: none; position: relative; width: 44px; height: 44px; border-radius: 13px; cursor: pointer; border: 1px solid rgba(255,255,255,.25); background: rgba(255,255,255,.07); transition: background .25s; }
        .burger:hover { background: rgba(255,255,255,.14); }
        .burger span { position: absolute; left: 12px; right: 12px; height: 2px; border-radius: 2px; background: #fff; transition: transform .35s var(--ease), opacity .25s, top .35s var(--ease); }
        .burger span:nth-child(1) { top: 15px; } .burger span:nth-child(2) { top: 21px; } .burger span:nth-child(3) { top: 27px; }
        .nav.open .burger span:nth-child(1) { top: 21px; transform: rotate(45deg); }
        .nav.open .burger span:nth-child(2) { opacity: 0; }
        .nav.open .burger span:nth-child(3) { top: 21px; transform: rotate(-45deg); }
        .progress { position: absolute; left: 0; bottom: 0; width: 100%; height: 3px; transform-origin: left; transform: scaleX(var(--p, 0)); background: linear-gradient(90deg, #2f7bff, #6db4ff, #fff); opacity: 0; transition: opacity .3s; }
        .nav.scrolled .progress { opacity: 1; }

        /* ===== BANNER ===== */
        .banner { background: #050d26; overflow: hidden; }
        .banner-inner { position: relative; max-width: 1920px; margin: 0 auto; container-type: inline-size; }

        /* Latar gradien + gambar produk yang sudah dipotong (hanya laptop, kamera, tripod, ponsel) */
        .banner-img { position: relative; display: block; width: 100%; aspect-ratio: 1536 / 501; overflow: hidden; background: radial-gradient(ellipse 45% 70% at 75% 48%, rgba(40,110,235,.35), transparent 70%), linear-gradient(135deg, #050d26, #0a2a73); animation: zoomOut 1.8s ease-out both; }
        .banner-img::before {
            content: ''; position: absolute; inset: 0;
            background: var(--bn) center / 100% 100% no-repeat;
            -webkit-mask-image:
                linear-gradient(90deg, transparent var(--crop-l), #000 calc(var(--crop-l) + 4%)),
                linear-gradient(180deg, transparent var(--crop-t), #000 calc(var(--crop-t) + 5%), #000 calc(100% - var(--crop-b) - 4%), transparent calc(100% - var(--crop-b)));
            mask-image:
                linear-gradient(90deg, transparent var(--crop-l), #000 calc(var(--crop-l) + 4%)),
                linear-gradient(180deg, transparent var(--crop-t), #000 calc(var(--crop-t) + 5%), #000 calc(100% - var(--crop-b) - 4%), transparent calc(100% - var(--crop-b)));
            -webkit-mask-composite: source-in;
            mask-composite: intersect;
        }
        @keyframes zoomOut { from { transform: scale(1.05); opacity: .55; } to { transform: none; opacity: 1; } }

        .copy { position: absolute; left: 10%; top: 19.2%; width: 40%; color: #fff; z-index: 2; }
        .copy > * { animation: rise .85s var(--ease) both; }
        .copy > :nth-child(1) { animation-delay: .15s; } .copy > :nth-child(2) { animation-delay: .28s; }
        .copy > :nth-child(3) { animation-delay: .42s; } .copy > :nth-child(4) { animation-delay: .56s; }
        .copy > :nth-child(5) { animation-delay: .7s; }
        @keyframes rise { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }

        .badge { display: inline-flex; align-items: center; gap: .55cqw; padding: .42cqw 1.15cqw; border-radius: 999px; background: rgba(20,50,120,.65); border: 1px solid rgba(120,160,255,.25); font-size: .85cqw; font-weight: 700; color: #ffd86b; margin-bottom: 1.25cqw; }
        .badge .ico { color: #fff; font-size: .95cqw; }
        .copy h1 { font-size: 3.5cqw; line-height: 1.05; font-weight: 800; letter-spacing: -.07cqw; margin-bottom: 1cqw; }
        .copy h1 .grad { background: linear-gradient(90deg, #2f7bff, #5cb0ff); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .lead { max-width: 33cqw; font-size: 1.07cqw; line-height: 1.5; color: #c9d4ee; margin-bottom: 1.5cqw; }
        .cta { display: flex; gap: .95cqw; flex-wrap: wrap; margin-bottom: 1.5cqw; }
        .cta .btn-login { min-width: 9.8cqw; height: 3cqw; padding: 0 2.4cqw; font-size: 1cqw; gap: .6cqw; }
        .cta .btn-login .ico { font-size: 1.2cqw; }
        .trust { display: flex; flex-wrap: wrap; }
        .trust-item { display: flex; align-items: center; gap: .75cqw; font-size: .78cqw; line-height: 1.4; color: #d6def2; font-weight: 500; }
        .trust-item + .trust-item { margin-left: 1.9cqw; padding-left: 1.9cqw; border-left: 1px solid rgba(255,255,255,.14); }
        .trust-item .ico { font-size: 2cqw; color: var(--blue-400); transition: transform .35s var(--ease); }
        .trust-item:hover .ico { transform: translateY(-3px) scale(1.15); }
        .m-visual { display: none; }

        /* ===== STRIP KEUNGGULAN ===== */
        .strip-wrap { position: relative; z-index: 2; margin-top: 18px; }
        .strip-wrap .container { max-width: 1326px; }
        .strip { background: #fff; border-radius: 22px; padding: 30px 12px; display: grid; grid-template-columns: repeat(4, 1fr); box-shadow: 0 18px 50px rgba(10,35,100,.12); border: 1px solid #edf1fa; }
        .strip-item { display: flex; align-items: center; gap: 18px; padding: 4px 30px; }
        .strip-item + .strip-item { border-left: 1px solid var(--line); }
        .strip-item:hover .tile { transform: rotate(-8deg) scale(1.12); box-shadow: 0 14px 26px rgba(0,0,0,.18); }
        .tile { flex: none; width: 58px; height: 58px; border-radius: 16px; display: grid; place-items: center; font-size: 28px; color: #fff; box-shadow: 0 10px 20px rgba(0,0,0,.12); transition: transform .4s var(--ease), box-shadow .4s var(--ease); }
        .t-indigo { background: linear-gradient(145deg, #8b8cf7, #5c63e8); }
        .t-green { background: linear-gradient(145deg, #3fd68a, #17ae62); }
        .t-orange { background: linear-gradient(145deg, #ffc23e, #ff9b12); }
        .t-purple { background: linear-gradient(145deg, #a86bff, #7b3fe4); }
        .t-blue { background: linear-gradient(145deg, #4aa3ff, #2a6cf0); }
        .t-rose { background: linear-gradient(145deg, #ff7a8e, #e0344a); }
        .strip-item h3 { font-size: 15.5px; font-weight: 800; margin-bottom: 4px; }
        .strip-item p { font-size: 13px; color: var(--muted); line-height: 1.55; }

        /* ===== SECTION UMUM ===== */
        section.block { padding: 96px 0 0; }
        .eyebrow { display: inline-block; font-size: 13px; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; color: var(--blue-500); margin-bottom: 12px; }
        .h2 { font-size: clamp(28px, 3.4vw, 40px); font-weight: 800; letter-spacing: -.8px; line-height: 1.2; margin-bottom: 14px; }
        .sec-lead { color: var(--muted); font-size: 16px; line-height: 1.8; max-width: 640px; }
        .center { text-align: center; } .center .sec-lead { margin: 0 auto; }

        .about { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; }
        .about-card { border-radius: 26px; padding: 34px; color: #fff; position: relative; overflow: hidden; background: linear-gradient(135deg, #081a45, #0d3a9a); box-shadow: 0 25px 55px rgba(10,35,100,.25); }
        .about-card::after { content: ''; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px; border-radius: 50%; background: rgba(90,160,255,.25); filter: blur(10px); animation: drift 7s ease-in-out infinite alternate; }
        @keyframes drift { from { transform: translate(0,0); } to { transform: translate(-30px, 26px); } }
        .about-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; position: relative; z-index: 1; }
        .about-stat { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); border-radius: 18px; padding: 22px; transition: transform .35s var(--ease), background .3s, border-color .3s; }
        .about-stat:hover { transform: translateY(-6px); background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.3); }
        .about-stat strong { display: block; font-size: 32px; font-weight: 800; }
        .about-stat span { font-size: 13px; color: #bfcdef; }
        .checks { list-style: none; margin-top: 24px; display: grid; gap: 14px; }
        .checks li { display: flex; gap: 12px; align-items: flex-start; font-size: 15px; color: #364469; font-weight: 600; line-height: 1.6; transition: transform .3s var(--ease), color .3s; }
        .checks li:hover { transform: translateX(8px); color: var(--ink); }
        .checks .ico { flex: none; margin-top: 3px; font-size: 20px; color: #fff; background: var(--blue-500); border-radius: 50%; padding: 4px; stroke-width: 3; transition: transform .35s var(--ease); }
        .checks li:hover .ico { transform: scale(1.2) rotate(-10deg); }

        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 50px; }
        .card { background: #fff; border-radius: 22px; padding: 30px; border: 1px solid var(--line); box-shadow: 0 10px 30px rgba(15,40,110,.06); transition: transform .35s var(--ease), box-shadow .35s var(--ease), border-color .3s; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 24px 46px rgba(15,40,110,.15); border-color: #cfe0ff; }
        .card:hover .tile { transform: rotate(-8deg) scale(1.12); }
        .card:hover h3 { color: var(--blue-500); }
        .card .tile { width: 52px; height: 52px; font-size: 25px; border-radius: 14px; margin-bottom: 20px; }
        .card h3 { font-size: 18px; font-weight: 800; margin-bottom: 8px; transition: color .25s; }
        .card p { color: var(--muted); font-size: 14.5px; line-height: 1.7; }

        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 50px; }
        .tool { background: #fff; border: 1px solid var(--line); border-radius: 20px; padding: 26px 22px; text-align: center; box-shadow: 0 8px 24px rgba(15,40,110,.05); transition: transform .35s var(--ease), box-shadow .35s var(--ease), border-color .3s; }
        .tool:hover { transform: translateY(-8px); box-shadow: 0 22px 42px rgba(15,40,110,.14); border-color: #cfe0ff; }
        .tool:hover .tile { animation: hop .6s var(--ease); }
        @keyframes hop { 0% { transform: translateY(0); } 35% { transform: translateY(-12px) rotate(-6deg); } 70% { transform: translateY(0) rotate(4deg); } 100% { transform: none; } }
        .tool .tile { width: 56px; height: 56px; margin: 0 auto 16px; }
        .tool h3 { font-size: 16px; font-weight: 800; margin-bottom: 6px; }
        .tool p { font-size: 13px; color: var(--muted); line-height: 1.6; }
        .note { margin-top: 26px; text-align: center; font-size: 14px; color: var(--muted); }

        .steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-top: 54px; position: relative; }
        .steps::before { content: ''; position: absolute; top: 31px; left: 12%; right: 12%; border-top: 2px dashed #bcd0f5; }
        .step { text-align: center; position: relative; }
        .step-no { width: 62px; height: 62px; margin: 0 auto 20px; border-radius: 50%; display: grid; place-items: center; font-size: 22px; font-weight: 800; color: #fff; background: linear-gradient(145deg, #3d8bff, #1a55e0); box-shadow: 0 12px 26px rgba(47,123,255,.4); border: 5px solid #f6f9ff; transition: transform .4s var(--ease), box-shadow .4s var(--ease); }
        .step:hover .step-no { transform: scale(1.15) rotate(-6deg); box-shadow: 0 16px 34px rgba(47,123,255,.6); }
        .step h3 { font-size: 17px; font-weight: 800; margin-bottom: 8px; }
        .step p { color: var(--muted); font-size: 14px; line-height: 1.7; }

        /* ===== KONTAK ===== */
        #kontak { padding-bottom: 88px; }
        .contact { display: grid; grid-template-columns: 1fr 1.25fr; gap: 40px; margin-top: 50px; align-items: start; }
        .c-info { display: grid; gap: 16px; }
        .c-item { display: flex; gap: 16px; align-items: center; background: #fff; border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; transition: transform .3s var(--ease), box-shadow .3s; }
        .c-item:hover { transform: translateX(6px); box-shadow: 0 14px 30px rgba(15,40,110,.1); }
        .c-item .tile { width: 46px; height: 46px; font-size: 22px; border-radius: 13px; }
        .c-item b { display: block; font-size: 14.5px; }
        .c-item .c-sub { font-size: 13.5px; color: var(--muted); }
        .c-form { background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: 32px; box-shadow: 0 18px 50px rgba(10,35,100,.08); display: grid; gap: 16px; }
        .c-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .c-form label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; }
        .c-form input, .c-form textarea { width: 100%; font: inherit; font-size: 14.5px; color: var(--ink); padding: 13px 15px; border: 1px solid #d7e1f5; border-radius: 12px; background: #f8fbff; transition: border-color .25s, box-shadow .25s; }
        .c-form textarea { min-height: 130px; resize: vertical; }
        .c-form input:focus, .c-form textarea:focus { outline: 0; border-color: var(--blue-500); box-shadow: 0 0 0 4px rgba(47,123,255,.15); }
        .c-form .btn-login { width: 100%; }
        .c-hp { position: absolute; left: -9999px; }
        .alert { padding: 13px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; }
        .alert-ok { background: #e8f8ef; color: #12804a; border: 1px solid #bfead2; }
        .alert-err { background: #fdecef; color: #b3263b; border: 1px solid #f6c5cd; }
        .alert-err ul { margin-left: 18px; }

        /* ===== FOOTER ===== */
        footer { padding: 36px 0 40px; border-top: 1px solid var(--line); text-align: center; color: var(--muted); font-size: 13.5px; }
        footer b { display: block; margin-bottom: 6px; font-size: 16px; color: var(--ink); font-weight: 800; }
        footer b em { font-style: normal; color: var(--blue-500); }

        /* Chip kecil "Tentang Saya" di paling bawah */
        .me-chip { display: inline-flex; align-items: center; gap: 10px; margin-top: 20px; padding: 6px 16px 6px 6px; border-radius: 999px; background: #fff; border: 1px solid var(--line); box-shadow: 0 6px 18px rgba(15,40,110,.06); text-align: left; transition: transform .3s var(--ease), box-shadow .3s var(--ease), border-color .3s; }
        .me-chip:hover { transform: translateY(-3px); border-color: #cfe0ff; box-shadow: 0 14px 28px rgba(15,40,110,.12); }
        .me-av { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; font-size: 12px; font-weight: 800; color: #fff; background: linear-gradient(145deg, #3d8bff, #1a55e0); transition: transform .35s var(--ease); }
        .me-chip:hover .me-av { transform: rotate(-10deg) scale(1.08); }
        .me-tx small { display: block; font-size: 11px; line-height: 1.2; color: var(--muted); font-weight: 500; }
        .me-tx strong { display: block; font-size: 13px; line-height: 1.3; color: var(--ink); font-weight: 800; }
        .me-chip .ico { font-size: 15px; color: var(--blue-500); transition: transform .3s var(--ease); }
        .me-chip:hover .ico { transform: translateX(4px); }

        /* ===== KEMBALI KE ATAS ===== */
        .to-top { position: fixed; right: 22px; bottom: 22px; z-index: 90; width: 48px; height: 48px; border-radius: 50%; border: 0; cursor: pointer; display: grid; place-items: center; font-size: 22px; color: #fff; background: linear-gradient(145deg, #3d8bff, #1a55e0); box-shadow: 0 12px 28px rgba(47,123,255,.5); opacity: 0; transform: translateY(20px) scale(.8); pointer-events: none; transition: opacity .35s, transform .35s var(--ease), box-shadow .3s; }
        .to-top.show { opacity: 1; transform: none; pointer-events: auto; }
        .to-top:hover { transform: translateY(-5px); box-shadow: 0 18px 36px rgba(47,123,255,.65); }
        .to-top .ico { stroke-width: 2.6; transition: transform .3s var(--ease); }
        .to-top:hover .ico { transform: translateY(-3px); }

        /* ===== ANIMASI MUNCUL SAAT SCROLL ===== */
        .js .reveal { opacity: 0; translate: 0 32px; transition: opacity .8s ease var(--d, 0ms), translate .8s var(--ease) var(--d, 0ms), transform .35s var(--ease), box-shadow .35s var(--ease), border-color .3s, background .3s, color .3s; }
        .js .reveal.in { opacity: 1; translate: 0 0; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition-duration: .01ms !important; transition-delay: 0ms !important; }
            .js .reveal { opacity: 1; translate: 0 0; }
        }

        /* ===== RESPONSIF ===== */
        @media (max-width: 1100px) { .brand-txt small { display: none; } }
        @media (max-width: 1080px) {
            .strip { grid-template-columns: repeat(2, 1fr); row-gap: 26px; }
            .strip-item:nth-child(3) { border-left: 0; }
            .about { grid-template-columns: 1fr; }
            .grid-3, .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .steps { grid-template-columns: repeat(2, 1fr); row-gap: 40px; }
            .steps::before { display: none; }
            .contact { grid-template-columns: 1fr; }
        }
        @media (max-width: 900px) {
            :root { --nav-h: 68px; }
            .nav-in { width: calc(100% - 32px); grid-template-columns: auto 1fr; }
            .nav.scrolled .nav-in { height: 60px; }
            .nav.open { background: rgba(5,13,38,.94); }
            .burger { display: block; }
            .nav-login { padding: 10px 22px; }
            .brand-txt b { font-size: 21px; }
            .brand-icon { width: 40px; height: 40px; font-size: 21px; border-radius: 12px; }
            .nav-links { position: absolute; top: calc(100% + 8px); left: 16px; right: 16px; flex-direction: column; gap: 2px; padding: 10px; background: rgba(6,16,46,.97); -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,.12); border-radius: 18px; box-shadow: 0 24px 50px rgba(0,10,40,.5); opacity: 0; visibility: hidden; transform: translateY(-12px); transition: opacity .3s, transform .35s var(--ease), visibility .3s; }
            .nav.open .nav-links { opacity: 1; visibility: visible; transform: none; }
            .nav-links a { padding: 14px 16px; font-size: 15px; border-radius: 12px; }
            .nav-links a::after { left: 16px; right: auto; width: 22px; bottom: 9px; }

            .banner { background: linear-gradient(180deg, #050d26, #0a2a73); }
            .banner-img { display: none; }
            .banner-inner { container-type: normal; }
            .copy { position: static; width: auto; padding: calc(var(--nav-h) + 26px) 22px 8px; }
            .badge { font-size: 12.5px; padding: 8px 15px; gap: 8px; margin-bottom: 20px; }
            .badge .ico { font-size: 14px; }
            .copy h1 { font-size: clamp(36px, 9.5vw, 54px); letter-spacing: -1px; margin-bottom: 16px; }
            .lead { max-width: 560px; font-size: 15.5px; margin-bottom: 24px; }
            .cta { gap: 12px; margin-bottom: 26px; }
            .cta .btn-login { height: auto; min-width: 150px; padding: 15px 34px; font-size: 15px; gap: 9px; }
            .cta .btn-login .ico { font-size: 17px; }
            .trust { gap: 16px 0; }
            .trust-item { font-size: 12.5px; gap: 10px; }
            .trust-item + .trust-item { margin-left: 18px; padding-left: 18px; }
            .trust-item .ico { font-size: 26px; }

            /* Gambar produk di mobile: pakai potongan yang sama dengan desktop */
            .m-visual { display: block; position: relative; height: 185px; overflow: hidden; margin-top: 8px; }
            .m-pic { position: absolute; right: -24px; top: -14px; height: 250px; aspect-ratio: 1536 / 501; background: var(--bn) center / 100% 100% no-repeat;
                -webkit-mask-image:
                    linear-gradient(90deg, transparent var(--crop-l), #000 calc(var(--crop-l) + 4%)),
                    linear-gradient(180deg, transparent var(--crop-t), #000 calc(var(--crop-t) + 5%), #000 calc(100% - var(--crop-b) - 4%), transparent calc(100% - var(--crop-b)));
                mask-image:
                    linear-gradient(90deg, transparent var(--crop-l), #000 calc(var(--crop-l) + 4%)),
                    linear-gradient(180deg, transparent var(--crop-t), #000 calc(var(--crop-t) + 5%), #000 calc(100% - var(--crop-b) - 4%), transparent calc(100% - var(--crop-b)));
                -webkit-mask-composite: source-in;
                mask-composite: intersect; }
        }
        @media (max-width: 640px) {
            .container { padding: 0 18px; }
            .strip { grid-template-columns: 1fr; padding: 22px 8px; }
            .strip-item + .strip-item { border-left: 0; border-top: 1px solid var(--line); padding-top: 22px; }
            .trust { flex-direction: column; gap: 14px; }
            .trust-item + .trust-item { margin-left: 0; padding-left: 0; border-left: 0; }
            .grid-3, .steps { grid-template-columns: 1fr; }
            .grid-4 { grid-template-columns: 1fr 1fr; gap: 14px; }
            .tool { padding: 20px 14px; }
            section.block { padding-top: 72px; }
            .to-top { right: 16px; bottom: 16px; width: 44px; height: 44px; }
            .c-row { grid-template-columns: 1fr; }
            .c-form { padding: 22px; }
        }
        @media (max-width: 380px) {
            .brand-txt b { font-size: 19px; }
            .nav-login { padding: 9px 16px; font-size: 13px; }
        }
    </style>
</head>
<body>

{{-- ============ SIMBOL IKON ============ --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="i-video" viewBox="0 0 24 24"><rect x="3" y="6" width="12" height="12" rx="3"/><path d="M15 10l6-3v10l-6-3z"/></symbol>
        <symbol id="i-bolt" viewBox="0 0 24 24"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></symbol>
        <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.4 8.2-8 9-4.6-.8-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></symbol>
        <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.4 2.7-6 6-6s6 2.6 6 6"/><circle cx="17.5" cy="9" r="2.5"/><path d="M17 14c2.5 0 4.5 2 4.5 5"/></symbol>
        <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
        <symbol id="i-login" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><path d="M10 17l5-5-5-5M15 12H3"/></symbol>
        <symbol id="i-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
        <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></symbol>
        <symbol id="i-headset" viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0116 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M19 19c0 1.5-2 2.5-5 2.5"/></symbol>
        <symbol id="i-layers" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="12" rx="3"/><path d="M8 20h8M12 16v4"/></symbol>
        <symbol id="i-camera" viewBox="0 0 24 24"><path d="M4 8h3l1.5-2.5h7L17 8h3a1 1 0 011 1v9a1 1 0 01-1 1H4a1 1 0 01-1-1V9a1 1 0 011-1z"/><circle cx="12" cy="13" r="3.5"/></symbol>
        <symbol id="i-laptop" viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="11" rx="2"/><path d="M2 20h20"/></symbol>
        <symbol id="i-tripod" viewBox="0 0 24 24"><rect x="8" y="3" width="8" height="5" rx="1"/><path d="M12 8v4M12 12l-5 9M12 12l5 9M12 12v9"/></symbol>
        <symbol id="i-speaker" viewBox="0 0 24 24"><rect x="6" y="3" width="12" height="18" rx="2.5"/><circle cx="12" cy="14.5" r="3"/><circle cx="12" cy="7.5" r="1"/></symbol>
        <symbol id="i-mic" viewBox="0 0 24 24"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0014 0M12 18v3M9 21h6"/></symbol>
        <symbol id="i-projector" viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="9" rx="2.5"/><circle cx="14" cy="12.5" r="2.5"/><path d="M6 20h2M16 20h2M6.5 12.5h2"/></symbol>
        <symbol id="i-light" viewBox="0 0 24 24"><path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 00-3.5 10.9V16h7v-2.1A6 6 0 0012 3z"/></symbol>
        <symbol id="i-plug" viewBox="0 0 24 24"><path d="M9 3v5M15 3v5"/><path d="M6 8h12v3a6 6 0 01-12 0z"/><path d="M12 17v4"/></symbol>
        <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
        <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></symbol>
    </defs>
</svg>

{{-- ============================== NAVBAR ============================== --}}
<nav class="nav" id="nav" aria-label="Navigasi utama">
    <div class="nav-in">
        <a href="#beranda" class="brand" aria-label="MediaRent, ke beranda">
            <span class="brand-icon"><svg class="ico"><use href="#i-video"/></svg></span>
            <span class="brand-txt"><b>Media<em>Rent</em></b><small>Peminjaman Alat Lebih Mudah</small></span>
        </a>
        <div class="nav-links" id="navLinks">
            <a href="#beranda" class="active">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#kontak">Kontak</a>
        </div>
        <div class="nav-right">
            <a href="{{ route('login') }}" class="btn-login nav-login"><svg class="ico"><use href="#i-login"/></svg> Masuk</a>
            <button type="button" class="burger" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks"><span></span><span></span><span></span></button>
        </div>
    </div>
    <div class="progress"></div>
</nav>

{{-- ============================== BANNER ============================== --}}
<header class="banner" id="beranda">
    <div class="banner-inner">
        <div class="banner-img" role="img" aria-label="MediaRent - kamera, laptop, tripod, dan aplikasi di ponsel"></div>

        <div class="copy">
            <span class="badge"><svg class="ico"><use href="#i-bolt"/></svg> Alat Elektronik &amp; Multimedia, Siap Dipinjam</span>
            <h1>Peminjaman Alat<br>Jadi <span class="grad">Lebih Mudah</span></h1>
            <p class="lead">
                Pinjam kamera, laptop, tripod, sound system, dan alat multimedia lainnya secara online.
                Ajukan dalam hitungan menit, pantau persetujuan, dan kembalikan tepat waktu.
            </p>
            <div class="cta">
                <a href="{{ route('login') }}" class="btn-login pulse">Masuk <svg class="ico"><use href="#i-arrow"/></svg></a>
            </div>
            <div class="trust">
                <div class="trust-item"><svg class="ico"><use href="#i-shield"/></svg><span>Aman<br>&amp; Terpercaya</span></div>
                <div class="trust-item"><svg class="ico"><use href="#i-bolt"/></svg><span>Proses Cepat<br>&amp; Mudah</span></div>
                <div class="trust-item"><svg class="ico"><use href="#i-users"/></svg><span>Untuk Peminjam,<br>Petugas &amp; Admin</span></div>
            </div>
        </div>
    </div>

    <div class="m-visual" aria-hidden="true"><div class="m-pic"></div></div>
</header>

{{-- ============================== STRIP KEUNGGULAN ============================== --}}
<div class="strip-wrap">
    <div class="container">
        <div class="strip">
            <div class="strip-item"><span class="tile t-indigo"><svg class="ico"><use href="#i-layers"/></svg></span><div><h3>Banyak Pilihan Alat</h3><p>Tersedia berbagai alat elektronik dan multimedia sesuai kebutuhan Anda.</p></div></div>
            <div class="strip-item"><span class="tile t-green"><svg class="ico"><use href="#i-shield"/></svg></span><div><h3>Data Aman</h3><p>Sistem keamanan data yang terjamin dan terpercaya.</p></div></div>
            <div class="strip-item"><span class="tile t-orange"><svg class="ico"><use href="#i-clock"/></svg></span><div><h3>Mudah Digunakan</h3><p>Tampilan yang sederhana dan user-friendly.</p></div></div>
            <div class="strip-item"><span class="tile t-purple"><svg class="ico"><use href="#i-headset"/></svg></span><div><h3>Dukungan Penuh</h3><p>Tim kami siap membantu kapan saja.</p></div></div>
        </div>
    </div>
</div>

<main>
    <section class="block" id="tentang">
        <div class="container about">
            <div>
                <span class="eyebrow">Tentang MediaRent</span>
                <h2 class="h2">Satu sistem untuk semua peminjaman alat multimedia</h2>
                <p class="sec-lead">Tidak ada lagi catatan manual yang berantakan. MediaRent membantu peminjam, petugas, dan admin mengelola alat elektronik dan multimedia, mulai dari pengajuan hingga pengembalian, dalam satu tempat.</p>
                <ul class="checks">
                    <li><svg class="ico"><use href="#i-check"/></svg> Pengajuan dan persetujuan peminjaman berjalan online.</li>
                    <li><svg class="ico"><use href="#i-check"/></svg> Stok alat, kondisi pengembalian, dan denda tercatat otomatis.</li>
                    <li><svg class="ico"><use href="#i-check"/></svg> Peran terpisah untuk admin, petugas, dan peminjam.</li>
                </ul>
            </div>
            <div class="about-card">
                <div class="about-stats">
                    <div class="about-stat"><strong data-count="3">3</strong><span>Peran pengguna</span></div>
                    <div class="about-stat"><strong>24/7</strong><span>Akses kapan saja</span></div>
                    <div class="about-stat"><strong data-count="100" data-suffix="%">100%</strong><span>Tercatat digital</span></div>
                    <div class="about-stat"><strong>Real-time</strong><span>Status peminjaman</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="block" id="alat">
        <div class="container">
            <div class="center">
                <span class="eyebrow">Alat Elektronik &amp; Multimedia</span>
                <h2 class="h2">Contoh alat yang bisa dipinjam</h2>
                <p class="sec-lead">Dari perlengkapan foto dan video sampai audio dan presentasi, semuanya terdata rapi di MediaRent.</p>
            </div>
            <div class="grid-4">
                <div class="tool"><span class="tile t-blue"><svg class="ico"><use href="#i-camera"/></svg></span><h3>Kamera</h3><p>DSLR, mirrorless, dan action cam.</p></div>
                <div class="tool"><span class="tile t-indigo"><svg class="ico"><use href="#i-laptop"/></svg></span><h3>Laptop</h3><p>Untuk editing, desain, dan presentasi.</p></div>
                <div class="tool"><span class="tile t-orange"><svg class="ico"><use href="#i-tripod"/></svg></span><h3>Tripod</h3><p>Tripod dan penyangga kamera.</p></div>
                <div class="tool"><span class="tile t-purple"><svg class="ico"><use href="#i-speaker"/></svg></span><h3>Sound System</h3><p>Speaker, mixer, dan perlengkapan audio.</p></div>
                <div class="tool"><span class="tile t-green"><svg class="ico"><use href="#i-mic"/></svg></span><h3>Mikrofon</h3><p>Mikrofon kabel maupun nirkabel.</p></div>
                <div class="tool"><span class="tile t-rose"><svg class="ico"><use href="#i-projector"/></svg></span><h3>Proyektor</h3><p>Proyektor dan layar untuk presentasi.</p></div>
                <div class="tool"><span class="tile t-orange"><svg class="ico"><use href="#i-light"/></svg></span><h3>Lighting</h3><p>Lampu studio dan ring light.</p></div>
                <div class="tool"><span class="tile t-blue"><svg class="ico"><use href="#i-plug"/></svg></span><h3>Aksesori</h3><p>Kabel, baterai, dan memory card.</p></div>
            </div>
            <p class="note">Daftar alat lengkap beserta ketersediaannya dapat dilihat setelah masuk.</p>
        </div>
    </section>

    <section class="block" id="fitur">
        <div class="container">
            <div class="center">
                <span class="eyebrow">Fitur Unggulan</span>
                <h2 class="h2">Semua yang dibutuhkan untuk mengelola alat</h2>
                <p class="sec-lead">Fitur lengkap yang dirancang agar proses peminjaman terasa ringan bagi semua pihak.</p>
            </div>
            <div class="grid-3">
                <div class="card"><span class="tile t-indigo"><svg class="ico"><use href="#i-camera"/></svg></span><h3>Katalog Alat</h3><p>Lihat daftar alat beserta kategori, stok, dan ketersediaannya sebelum mengajukan peminjaman.</p></div>
                <div class="card"><span class="tile t-green"><svg class="ico"><use href="#i-check"/></svg></span><h3>Persetujuan Cepat</h3><p>Petugas dan admin dapat menyetujui atau menolak pengajuan langsung dari panel masing-masing.</p></div>
                <div class="card"><span class="tile t-orange"><svg class="ico"><use href="#i-clock"/></svg></span><h3>Pengingat Pengembalian</h3><p>Kalender pengingat dan perhitungan denda keterlambatan membantu peminjam tertib waktu.</p></div>
                <div class="card"><span class="tile t-purple"><svg class="ico"><use href="#i-shield"/></svg></span><h3>Verifikasi Akun</h3><p>Verifikasi identitas peminjam oleh admin menjaga alat hanya dipinjam oleh pengguna yang sah.</p></div>
                <div class="card"><span class="tile t-indigo"><svg class="ico"><use href="#i-chart"/></svg></span><h3>Laporan &amp; Ekspor</h3><p>Laporan peminjaman dan pengembalian siap dilihat serta diekspor ke Excel kapan pun diperlukan.</p></div>
                <div class="card"><span class="tile t-green"><svg class="ico"><use href="#i-headset"/></svg></span><h3>Pusat Bantuan</h3><p>Laporkan kendala langsung ke admin dan dapatkan tindak lanjut dengan cepat.</p></div>
            </div>
        </div>
    </section>

    <section class="block" id="cara-kerja">
        <div class="container">
            <div class="center">
                <span class="eyebrow">Cara Kerja</span>
                <h2 class="h2">Pinjam alat hanya dalam empat langkah</h2>
                <p class="sec-lead">Alurnya singkat dan jelas, dari masuk sampai alat dikembalikan.</p>
            </div>
            <div class="steps">
                <div class="step"><div class="step-no">1</div><h3>Masuk Akun</h3><p>Masuk ke akun Anda. Lengkapi verifikasi identitas agar bisa mengajukan.</p></div>
                <div class="step"><div class="step-no">2</div><h3>Pilih Alat</h3><p>Telusuri katalog dan pilih alat serta tanggal pinjam yang dibutuhkan.</p></div>
                <div class="step"><div class="step-no">3</div><h3>Tunggu Persetujuan</h3><p>Petugas memeriksa pengajuan dan memberi persetujuan lewat sistem.</p></div>
                <div class="step"><div class="step-no">4</div><h3>Kembalikan Alat</h3><p>Kembalikan tepat waktu. Kondisi alat dicatat dan denda dihitung otomatis.</p></div>
            </div>
        </div>
    </section>

    {{-- ============================== KONTAK ============================== --}}
    <section class="block" id="kontak">
        <div class="container">
            <div class="center">
                <span class="eyebrow">Kontak</span>
                <h2 class="h2">Ada kendala? Kirim pesan ke admin</h2>
                <p class="sec-lead">Pesan Anda langsung masuk ke panel admin dan akan ditindaklanjuti.</p>
            </div>
            <div class="contact">
                <div class="c-info">
                    <div class="c-item"><span class="tile t-blue"><svg class="ico"><use href="#i-headset"/></svg></span><div><b>Pusat Bantuan</b><span class="c-sub">Respon pada jam kerja</span></div></div>
                    <div class="c-item"><span class="tile t-green"><svg class="ico"><use href="#i-clock"/></svg></span><div><b>Jam Layanan</b><span class="c-sub">Senin - Jumat, 08.00 - 16.00</span></div></div>
                    <div class="c-item"><span class="tile t-orange"><svg class="ico"><use href="#i-shield"/></svg></span><div><b>Data Aman</b><span class="c-sub">Pesan hanya dibaca admin</span></div></div>
                </div>

                <form class="c-form" method="POST" action="{{ route('kontak.kirim') }}">
                    @csrf
                    @if (session('sukses'))
                        <div class="alert alert-ok">{{ session('sukses') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif
                    <div class="c-row">
                        <div><label for="k-nama">Nama</label><input id="k-nama" name="nama" value="{{ old('nama') }}" required maxlength="100"></div>
                        <div><label for="k-email">Email</label><input id="k-email" type="email" name="email" value="{{ old('email') }}" required maxlength="150"></div>
                    </div>
                    <div><label for="k-subjek">Subjek</label><input id="k-subjek" name="subjek" value="{{ old('subjek') }}" required maxlength="150"></div>
                    <div><label for="k-pesan">Pesan</label><textarea id="k-pesan" name="pesan" required maxlength="2000">{{ old('pesan') }}</textarea></div>
                    <input class="c-hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <button type="submit" class="btn-login">Kirim Pesan <svg class="ico"><use href="#i-arrow"/></svg></button>
                </form>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        <b>Media<em>Rent</em></b>
        &copy; {{ date('Y') }} MediaRent. Sistem Peminjaman Alat Elektronik dan Multimedia.
        <div>
            {{-- Ganti "GN" dengan inisial Anda --}}
            <a href="{{ route('tentang-saya') }}" class="me-chip" aria-label="Kenali pembuat MediaRent">
                <span class="me-av">GN</span>
                <span class="me-tx"><small>Dibuat oleh</small><strong>Tentang Saya</strong></span>
                <svg class="ico"><use href="#i-arrow"/></svg>
            </a>
        </div>
    </div>
</footer>

<button type="button" class="to-top" id="toTop" aria-label="Kembali ke atas"><svg class="ico"><use href="#i-up"/></svg></button>

<script>
(function () {
    var d = document, w = window;
    var nav = d.getElementById('nav'), toTop = d.getElementById('toTop'), burger = d.getElementById('burger');
    var prog = nav.querySelector('.progress');
    var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function ease(t) { return t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; }
    function smoothTo(y) {
        var max = d.documentElement.scrollHeight - w.innerHeight;
        y = Math.max(0, Math.min(y, max));
        if (reduce) { w.scrollTo(0, y); return; }
        var start = w.pageYOffset, dist = y - start, t0 = null;
        var dur = Math.min(1100, Math.max(550, Math.abs(dist) * 0.55));
        function step(ts) {
            if (t0 === null) t0 = ts;
            var p = Math.min((ts - t0) / dur, 1);
            w.scrollTo(0, start + dist * ease(p));
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }
    function targetY(id) {
        var el = d.querySelector(id);
        if (!el) return null;
        if (id === '#beranda') return 0;
        return el.getBoundingClientRect().top + w.pageYOffset - 72;
    }
    function closeMenu() { nav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); }

    d.querySelectorAll('a[href^="#"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var id = a.getAttribute('href');
            if (id === '#' || id.length < 2) return;
            var y = targetY(id);
            if (y === null) return;
            e.preventDefault();
            closeMenu();
            smoothTo(y);
            if (history.pushState) history.pushState(null, '', id);
        });
    });
    toTop.addEventListener('click', function () { smoothTo(0); });

    burger.addEventListener('click', function () {
        var open = nav.classList.toggle('open');
        burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    d.addEventListener('click', function (e) { if (!nav.contains(e.target)) closeMenu(); });
    w.addEventListener('resize', function () { if (w.innerWidth > 900) closeMenu(); });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });

    var links = [].slice.call(d.querySelectorAll('.nav-links a[href^="#"]'));
    var secs = links.map(function (a) { return d.querySelector(a.getAttribute('href')); });
    function onScroll() {
        var y = w.pageYOffset, h = d.documentElement.scrollHeight - w.innerHeight;
        nav.classList.toggle('scrolled', y > 20);
        toTop.classList.toggle('show', y > 600);
        prog.style.setProperty('--p', h > 0 ? (y / h).toFixed(4) : 0);
        var cur = 0;
        secs.forEach(function (s, i) { if (s && s.getBoundingClientRect().top <= 130) cur = i; });
        if (h - y < 4) cur = secs.length - 1;
        links.forEach(function (a, i) { a.classList.toggle('active', i === cur); });
    }
    w.addEventListener('scroll', onScroll, { passive: true });
    w.addEventListener('resize', onScroll);
    onScroll();

    var groups = ['.strip-item', '.about > div', '.center', '.checks li', '.about-stat', '.tool', '.card', '.step', '.c-item', '.c-form'];
    var items = [];
    groups.forEach(function (sel) {
        d.querySelectorAll(sel).forEach(function (el) {
            var idx = [].indexOf.call(el.parentNode.children, el);
            el.classList.add('reveal');
            el.style.setProperty('--d', ((idx % 4) * 110) + 'ms');
            items.push(el);
        });
    });
    function countUp(el) {
        var to = +el.getAttribute('data-count'), suf = el.getAttribute('data-suffix') || '', t0 = null;
        function s(ts) {
            if (t0 === null) t0 = ts;
            var p = Math.min((ts - t0) / 1300, 1);
            el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))) + suf;
            if (p < 1) requestAnimationFrame(s);
        }
        requestAnimationFrame(s);
    }
    function show(el) {
        var n = el.querySelector ? el.querySelector('[data-count]') : null;
        if (n && !reduce) { n.textContent = '0' + (n.getAttribute('data-suffix') || ''); countUp(n); }
        el.classList.add('in');
    }
    if ('IntersectionObserver' in w && !reduce) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { show(en.target); io.unobserve(en.target); } });
        }, { threshold: 0.15, rootMargin: '0px 0px -6% 0px' });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('in'); });
    }

    // Setelah kirim form, gulir ke bagian Kontak agar pesan sukses/error terlihat
    if (d.querySelector('.alert')) {
        var k = d.getElementById('kontak');
        if (k) setTimeout(function () { smoothTo(k.getBoundingClientRect().top + w.pageYOffset - 72); }, 150);
    }
})();
</script>

</body>
</html>