<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>MediaRent - Peminjaman Alat Elektronik dan Multimedia</title>
    <meta name="description" content="MediaRent adalah sistem informasi peminjaman alat elektronik dan multimedia: kamera, laptop, tripod, sound system, dan lainnya.">
    <meta name="theme-color" content="#06132E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js');</script>

    <style>
        :root {
            --blue-500: #2f7bff; --blue-400: #4a9bff; --blue-300: #6db4ff;
            --ink: #0f1d45; --muted: #6b7a99; --line: #e6ecf7;
            --nav-h: 76px; --ease: cubic-bezier(.2, .7, .2, 1);
            /* Foto banner: public/images/banner-hero.png
               PENTING: pakai path relatif (bukan asset()) supaya ikut skema https
               saat dibuka lewat devtunnels / hosting. Tidak ada lagi mixed content. */
            --bn: url('/images/banner-hero.png');

            /* Area gambar banner yang DITAMPILKAN (sisanya disembunyikan).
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
        .cta { display: flex; gap: .95cqw; flex-wrap: wrap; align-items: center; margin-bottom: 1.5cqw; }
        .cta .btn-login { min-width: 9.8cqw; height: 3cqw; padding: 0 2.4cqw; font-size: 1cqw; gap: .6cqw; }
        .cta .btn-login .ico { font-size: 1.2cqw; }
        .m-visual { display: none; }

        /* ===== FITUR DI BANNER (klik = animasi) ===== */
        .trust { display: flex; flex-wrap: wrap; gap: .8cqw; }
        .tr-green  { --c: #34D399; --cr: 52,211,153; }
        .tr-amber  { --c: #FBBF24; --cr: 251,191,36; }
        .tr-violet { --c: #A78BFA; --cr: 167,139,250; }
        .trust-item {
            position: relative; isolation: isolate; overflow: hidden; cursor: pointer; -webkit-tap-highlight-color: transparent;
            display: flex; align-items: center; gap: .7cqw; text-align: left; font-family: inherit;
            padding: .5cqw 1.1cqw .5cqw .5cqw; border-radius: 16px; color: #e6ecfa;
            font-size: clamp(11px, .8cqw, 14px); line-height: 1.35; font-weight: 600;
            background: rgba(var(--cr), .09); border: 1px solid rgba(var(--cr), .32);
            transition: transform .3s var(--ease), box-shadow .3s var(--ease), background .3s, border-color .3s;
        }
        .trust-item:hover { transform: translateY(-3px); background: rgba(var(--cr), .16); border-color: rgba(var(--cr), .7); box-shadow: 0 12px 26px rgba(var(--cr), .22); }
        .trust-item:active { transform: scale(.94); transition-duration: .1s; }
        .trust-item:focus-visible { outline-color: var(--c); }
        .tr-ico { flex: none; display: grid; place-items: center; width: clamp(30px, 2.5cqw, 44px); height: clamp(30px, 2.5cqw, 44px); border-radius: 12px; font-size: clamp(16px, 1.3cqw, 24px); color: var(--c); background: rgba(var(--cr), .16); border: 1px solid rgba(var(--cr), .4); transition: transform .35s var(--ease), background .3s, color .3s, box-shadow .3s; }
        .trust-item:hover .tr-ico { transform: translateY(-2px) rotate(-6deg) scale(1.08); }
        .trust-item.on { background: rgba(var(--cr), .2); border-color: var(--c); box-shadow: 0 0 0 3px rgba(var(--cr), .16), 0 14px 30px rgba(var(--cr), .3); }
        .trust-item.on .tr-ico { background: var(--c); color: #06132E; box-shadow: 0 6px 16px rgba(var(--cr), .55); }
        .trust-item.fx { animation: trPop .55s var(--ease); }
        .trust-item.fx .tr-ico { animation: trSpin .65s var(--ease); }
        @keyframes trPop { 0% { transform: scale(.92); } 45% { transform: scale(1.06); } 100% { transform: scale(1); } }
        @keyframes trSpin { 0% { transform: rotate(0) scale(.8); } 55% { transform: rotate(-18deg) scale(1.3); } 100% { transform: rotate(0) scale(1); } }
        .tr-rip { position: absolute; z-index: -1; border-radius: 50%; pointer-events: none; background: radial-gradient(circle, rgba(var(--cr), .6), rgba(var(--cr), 0) 70%); transform: scale(0); animation: trRip .7s ease-out forwards; }
        @keyframes trRip { to { transform: scale(1); opacity: 0; } }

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

        /* ===== FORMULIR KONTAK (sekarang di dalam Pusat Bantuan > Hubungi Admin) ===== */
        .c-form { display: grid; gap: 16px; padding: 30px; border-radius: 24px; background: rgba(255,255,255,.04); border: 1px solid rgba(147,197,253,.18); }
        .c-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .c-form label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 700; color: #DCE7F8; }
        .c-form input, .c-form textarea { width: 100%; font: inherit; font-size: 14.5px; color: #fff; padding: 13px 15px; border: 1px solid rgba(147,197,253,.22); border-radius: 12px; background: #0F2A5C; transition: border-color .25s, box-shadow .25s, transform .25s var(--ease); }
        .c-form textarea { min-height: 130px; resize: vertical; }
        .c-form input::placeholder, .c-form textarea::placeholder { color: #7F93B8; }
        .c-form input:focus, .c-form textarea:focus { outline: 0; border-color: #3B82F6; box-shadow: 0 0 0 4px rgba(59,130,246,.25); transform: translateY(-1px); }
        .c-form .btn-login { width: 100%; }
        .c-hp { position: absolute; left: -9999px; }
        .alert { padding: 13px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; }
        .alert-ok { background: rgba(34,197,94,.12); color: #86EFAC; border: 1px solid rgba(134,239,172,.3); }
        .alert-err { background: rgba(244,63,94,.12); color: #FDA4AF; border: 1px solid rgba(253,164,175,.3); }
        .alert-err ul { margin-left: 18px; }

        /* ===== FOOTER ===== */
        footer { padding: 36px 0 40px; border-top: 1px solid var(--line); text-align: center; color: var(--muted); font-size: 13.5px; }
        footer b { display: block; margin-bottom: 6px; font-size: 16px; color: var(--ink); font-weight: 800; }
        footer b em { font-style: normal; color: var(--blue-500); }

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
            .cta { gap: 12px; margin-bottom: 22px; }
            .cta .btn-login { height: auto; min-width: 150px; padding: 15px 34px; font-size: 15px; gap: 9px; }
            .cta .btn-login .ico { font-size: 17px; }
            .trust { gap: 10px; }
            .trust-item { font-size: 13px; gap: 11px; padding: 8px 16px 8px 8px; }
            .tr-ico { width: 38px; height: 38px; font-size: 20px; }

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
            .trust { flex-direction: column; align-items: stretch; }
            .trust-item { width: 100%; }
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

        /* =====================================================================
           PREMIUM BLUE: palet Midnight Navy / Royal Blue / Ice Blue / Soft White
           ===================================================================== */
        :root {
            --navy-900: #06132E; --navy-800: #0A1F49; --royal: #2563EB; --electric: #3B82F6;
            --ice: #EAF2FF; --soft: #F7FAFF; --border-blue: #DCE7F8;
            --blue-500: #2563EB; --blue-400: #3B82F6; --blue-300: #60A5FA;
            --ink: #0A1F49; --muted: #64748B; --line: #DCE7F8;
        }
        body {
            background:
                radial-gradient(900px 620px at 88% 16%, rgba(59,130,246,.10), transparent 70%),
                radial-gradient(800px 600px at 6% 46%, rgba(37,99,235,.07), transparent 70%),
                linear-gradient(180deg, #EAF2FF 0%, #F7FAFF 28%, #EEF4FF 62%, #F7FAFF 100%);
        }
        .nav.scrolled { background: rgba(6,19,46,.84); }
        .btn-login { background: linear-gradient(90deg, #2563EB, #3B82F6); box-shadow: 0 10px 24px rgba(37,99,235,.38), inset 0 1px 0 rgba(255,255,255,.25); }
        .btn-login:hover { box-shadow: 0 14px 30px rgba(37,99,235,.5), inset 0 1px 0 rgba(255,255,255,.3); }
        .brand-icon, .step-no, .to-top { background: linear-gradient(145deg, #3B82F6, #2563EB); }
        @keyframes ring {
            0%   { box-shadow: 0 10px 24px rgba(37,99,235,.38), 0 0 0 0 rgba(59,130,246,.5); }
            70%  { box-shadow: 0 10px 24px rgba(37,99,235,.38), 0 0 0 14px rgba(59,130,246,0); }
            100% { box-shadow: 0 10px 24px rgba(37,99,235,.38), 0 0 0 0 rgba(59,130,246,0); }
        }

        /* ---------- HERO ---------- */
        .banner { background: linear-gradient(180deg, #06132E 0%, #0A1F49 100%); }
        .banner-img { background: radial-gradient(ellipse 45% 70% at 76% 46%, rgba(59,130,246,.38), transparent 70%), radial-gradient(ellipse 32% 55% at 6% 100%, rgba(37,99,235,.22), transparent 70%); }
        .banner-inner::before { content: ''; position: absolute; right: -8%; top: -32%; width: 46%; aspect-ratio: 1; border-radius: 50%; border: 1px solid rgba(96,165,250,.16); box-shadow: inset 0 0 120px rgba(37,99,235,.14); pointer-events: none; }
        .banner-inner::after { content: ''; position: absolute; left: -6%; bottom: -40%; width: 30%; aspect-ratio: 1; border-radius: 32%; border: 1px solid rgba(96,165,250,.13); transform: rotate(28deg); pointer-events: none; }
        .copy h1 .grad { background: linear-gradient(90deg, #3B82F6, #7DB4FF); -webkit-background-clip: text; background-clip: text; }
        .badge { background: rgba(37,99,235,.18); border-color: rgba(96,165,250,.28); }

        /* Transisi halus: hero gelap menuju konten terang */
        .strip-wrap { margin-top: 0; padding-top: 18px; }
        .strip-wrap::before { content: ''; position: absolute; left: 0; right: 0; top: 0; height: 260px; z-index: -1; pointer-events: none; background: linear-gradient(180deg, #0A1F49 0%, rgba(10,31,73,.7) 22%, rgba(37,99,235,.14) 55%, rgba(234,242,255,0) 100%); }

        /* ---------- LATAR KONTEN ---------- */
        main { position: relative; isolation: isolate; overflow-x: clip; }
        main::before { content: ''; position: absolute; z-index: -1; pointer-events: none; right: -14%; top: 12%; width: 44vw; max-width: 640px; aspect-ratio: 1; border-radius: 50%; background: radial-gradient(circle, rgba(59,130,246,.10), transparent 68%); border: 1px solid rgba(37,99,235,.08); }
        main::after { content: ''; position: absolute; z-index: -1; pointer-events: none; left: -16%; top: 44%; width: 40vw; max-width: 560px; aspect-ratio: 1; border-radius: 46% 54% 50% 50% / 52% 46% 54% 48%; background: radial-gradient(circle, rgba(37,99,235,.08), transparent 68%); border: 1px solid rgba(37,99,235,.08); }
        section.block { position: relative; }
        #cara-kerja { padding-bottom: 96px; }
        #tentang::before, #alat::before, #fitur::before, #cara-kerja::before { content: ''; position: absolute; z-index: -1; pointer-events: none; }
        #tentang::before { right: 4%; top: 58%; width: 560px; height: 440px; transform: translateY(-45%); background: radial-gradient(ellipse, rgba(59,130,246,.20), transparent 70%); }
        #alat::before { left: 50%; top: 52%; width: 960px; height: 520px; transform: translate(-50%, -40%); background: radial-gradient(ellipse, rgba(59,130,246,.12), transparent 70%); }
        #fitur::before { left: 0; top: 46%; width: 520px; height: 420px; transform: translate(-30%, -30%); background: radial-gradient(ellipse, rgba(37,99,235,.09), transparent 70%); }
        #cara-kerja::before { left: 50%; top: 56%; width: 880px; height: 300px; transform: translate(-50%, -40%); background: radial-gradient(ellipse, rgba(59,130,246,.09), transparent 70%); }

        /* ---------- KARTU & PANEL ---------- */
        .tile { box-shadow: 0 8px 18px rgba(37,99,235,.25); }
        .t-indigo, .t-green, .t-orange, .t-purple, .t-blue, .t-rose { background: linear-gradient(145deg, #3B82F6, #2563EB); }
        .strip { border-radius: 20px; border: 1px solid var(--border-blue); box-shadow: 0 18px 46px rgba(6,19,46,.10); }
        .card, .tool { border: 1px solid var(--border-blue); box-shadow: 0 10px 28px rgba(6,19,46,.06); }
        .card { border-radius: 18px; }
        .tool { border-radius: 18px; }
        .card:hover, .tool:hover { transform: translateY(-6px); border-color: #93B8F5; box-shadow: 0 18px 38px rgba(6,19,46,.10); }
        .card:hover .tile, .strip-item:hover .tile { transform: scale(1.06); box-shadow: 0 10px 22px rgba(37,99,235,.32); }
        .tool:hover .tile { animation: none; transform: translateY(-2px) scale(1.04); }
        .about-card { border-radius: 24px; background: linear-gradient(135deg, #06132E 0%, #0A1F49 48%, #1D4ED8 135%); border: 1px solid rgba(147,197,253,.2); box-shadow: 0 30px 60px rgba(6,19,46,.24); }
        .about-card::after { background: rgba(96,165,250,.22); }
        .about-stat { border-radius: 16px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); }
        .about-stat:hover { transform: translateY(-4px); background: rgba(255,255,255,.12); border-color: rgba(147,197,253,.4); }
        .checks li { color: #1E3A6D; }

        /* ---------- CARA KERJA ---------- */
        .steps::before { border-top: 0; height: 2px; background: linear-gradient(90deg, transparent, #BFD4F6 12%, #BFD4F6 88%, transparent); }
        .step-no { border: 5px solid #F3F8FF; box-shadow: 0 12px 24px rgba(37,99,235,.32); }
        .step:hover .step-no { transform: scale(1.1); box-shadow: 0 16px 30px rgba(37,99,235,.42); }
        .step h3 { color: var(--navy-800); }

        /* ---------- FOOTER ---------- */
        footer { padding: 0; text-align: left; font-size: 14px; color: #9FB2D6; position: relative; overflow: hidden; border-top: 1px solid rgba(96,165,250,.28); background: radial-gradient(640px 220px at 50% 118%, rgba(59,130,246,.22), transparent 70%), linear-gradient(180deg, #0A1F49 0%, #06132E 100%); }
        .f-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1.2fr; gap: 40px; padding: 64px 0 44px; }
        .f-logo { display: inline-flex; align-items: center; gap: 12px; color: #fff; }
        .f-logo .brand-icon { width: 42px; height: 42px; font-size: 22px; }
        footer .f-logo b { display: block; margin: 0; font-size: 21px; color: #fff; font-weight: 800; letter-spacing: -.3px; }
        footer .f-logo b em { color: #60A5FA; }
        .f-brand p { margin-top: 16px; max-width: 280px; line-height: 1.7; color: #9FB2D6; }
        .f-col h4 { margin-bottom: 14px; font-size: 12.5px; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; color: #fff; }
        .f-col a, .f-col span { display: block; padding: 5px 0; font-size: 14px; color: #9FB2D6; transition: color .25s, transform .25s var(--ease); }
        .f-col a:hover { color: #fff; transform: translateX(4px); }
        .f-bottom { display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center; padding: 24px 0 30px; border-top: 1px solid rgba(96,165,250,.18); font-size: 13px; }

        .f-me { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 18px; }
        .f-me-link { position: relative; font-size: 13.5px; font-weight: 700; color: #DCE7F8; padding: 2px 0; transition: color .25s; }
        .f-me-link::after { content: ''; position: absolute; left: 0; right: 0; bottom: -2px; height: 2px; border-radius: 2px; background: linear-gradient(90deg, #60A5FA, #fff); transform: scaleX(0); transform-origin: left; transition: transform .35s var(--ease); }
        .f-me-link:hover, .f-me-link:focus-visible { color: #fff; }
        .f-me-link:hover::after, .f-me-link:focus-visible::after { transform: scaleX(1); }
        .f-sep { width: 1px; height: 16px; background: rgba(147,197,253,.3); }
        .f-soc { display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 600; color: #9FB2D6; transition: color .25s, transform .3s var(--ease); }
        .f-soc .ico { width: 20px; height: 20px; flex: none; transition: transform .35s var(--ease), color .25s; }
        .f-soc:hover { color: #fff; transform: translateY(-2px); }
        .f-soc:hover .ico { transform: rotate(-8deg) scale(1.15); }
        .f-ig:hover .ico { color: #F472B6; }
        .f-gh:hover .ico { color: #fff; }

        @media (max-width: 1080px) {
            .f-grid { grid-template-columns: 1fr 1fr; }
            .f-brand { grid-column: 1 / -1; }
        }
        @media (max-width: 640px) {
            .f-grid { gap: 28px; padding: 48px 0 32px; }
            .f-col:last-child { grid-column: 1 / -1; }
            .f-bottom { flex-direction: column; align-items: flex-start; }
            .f-sep { display: none; }
        }

        /* =====================================================================
           LATAR ALA REFERENSI: hero navy bergelombang, latar es-biru,
           bentuk kaca biru transparan, kartu kaca buram, footer navy pekat
           ===================================================================== */
        body {
            background:
                radial-gradient(1000px 700px at 100% 8%, rgba(96,165,250,.20), transparent 70%),
                radial-gradient(900px 700px at 0% 40%, rgba(59,130,246,.14), transparent 70%),
                radial-gradient(900px 700px at 100% 78%, rgba(96,165,250,.16), transparent 70%),
                linear-gradient(180deg, #EEF5FF 0%, #F6F9FF 26%, #EAF2FF 56%, #F5F9FF 100%);
            background-attachment: scroll;
        }

        .banner {
            position: relative;
            background:
                radial-gradient(60% 90% at 84% 8%, rgba(59,130,246,.46), transparent 62%),
                radial-gradient(42% 70% at 4% 100%, rgba(37,99,235,.30), transparent 70%),
                linear-gradient(118deg, #030A1F 0%, #061739 42%, #0A2A72 100%);
        }
        .banner::before { content: ''; position: absolute; z-index: 0; pointer-events: none; right: 6%; top: -30%; width: 3px; height: 150%; transform: rotate(24deg); background: linear-gradient(180deg, transparent, rgba(147,197,253,.75), transparent); filter: blur(2px); opacity: .55; }
        .banner::after {
            content: ''; position: absolute; z-index: 1; left: 0; right: 0; bottom: -1px; pointer-events: none;
            height: clamp(22px, 3.4vw, 54px);
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 80' preserveAspectRatio='none'%3E%3Cpath fill='%23EEF5FF' d='M0 58C260 22 520 82 800 54C1080 26 1260 68 1440 46L1440 80L0 80Z'/%3E%3C/svg%3E") center bottom / 100% 100% no-repeat, url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 80' preserveAspectRatio='none'%3E%3Cpath fill='rgba(96,165,250,0.38)' d='M0 34C240 86 500 0 780 28C1060 56 1250 8 1440 36L1440 80L0 80Z'/%3E%3C/svg%3E") center bottom / 100% 100% no-repeat;
        }
        .strip-wrap { margin-top: -14px; padding-top: 0; }
        .strip-wrap::before { display: none; }

        .strip, .card, .tool {
            background: rgba(255,255,255,.66);
            -webkit-backdrop-filter: blur(16px) saturate(1.25); backdrop-filter: blur(16px) saturate(1.25);
            border: 1px solid rgba(255,255,255,.9);
            box-shadow: 0 16px 42px rgba(37,99,235,.11), inset 0 1px 0 rgba(255,255,255,.95);
        }
        .card:hover, .tool:hover { background: rgba(255,255,255,.86); border-color: rgba(147,197,253,.9); box-shadow: 0 22px 46px rgba(37,99,235,.18), inset 0 1px 0 #fff; }

        .about-card {
            background: radial-gradient(120% 90% at 100% 0%, rgba(59,130,246,.38), transparent 60%), linear-gradient(150deg, #0B2C78 0%, #071A45 55%, #040E2B 100%);
            border: 1px solid rgba(96,165,250,.6);
            box-shadow: 0 0 0 4px rgba(37,99,235,.10), 0 0 60px rgba(37,99,235,.38), 0 34px 70px rgba(6,19,46,.34), inset 0 1px 0 rgba(255,255,255,.18);
        }
        .about-stat { background: linear-gradient(145deg, rgba(255,255,255,.10), rgba(255,255,255,.03)); border: 1px solid rgba(147,197,253,.28); box-shadow: inset 0 1px 0 rgba(255,255,255,.14), 0 8px 22px rgba(0,8,30,.28); }

        main::before, main::after { display: none; }
        #tentang::before, #tentang::after, #alat::before, #fitur::before, #fitur::after, #cara-kerja::before, #cara-kerja::after {
            content: ''; position: absolute; z-index: -1; pointer-events: none; right: auto; bottom: auto; left: auto; top: auto; transform: none; filter: none;
            background: linear-gradient(145deg, rgba(147,197,253,.62), rgba(37,99,235,.28) 58%, rgba(191,219,254,.22)); border: 1px solid rgba(255,255,255,.55); box-shadow: inset 8px 8px 30px rgba(255,255,255,.55), inset -16px -18px 44px rgba(37,99,235,.28), 0 30px 60px rgba(37,99,235,.14);
        }
        #tentang::before { left: -130px; top: 4%; width: 300px; height: 380px; border-radius: 46% 54% 58% 42% / 52% 40% 60% 48%; transform: rotate(-22deg); }
        #tentang::after  { right: -90px; bottom: -70px; width: 230px; height: 210px; border-radius: 52% 48% 40% 60% / 46% 58% 42% 54%; transform: rotate(18deg); }
        #alat::before    { right: -120px; top: 2%; width: 260px; height: 320px; border-radius: 58% 42% 50% 50% / 44% 54% 46% 56%; transform: rotate(24deg); }
        #fitur::before   { left: -150px; top: -2%; width: 340px; height: 420px; border-radius: 44% 56% 50% 50% / 56% 42% 58% 44%; transform: rotate(-12deg); }
        #fitur::after    { right: -110px; top: 38%; width: 250px; height: 300px; border-radius: 50% 50% 44% 56% / 48% 60% 40% 52%; transform: rotate(30deg); }
        #cara-kerja::before { left: -120px; top: 28%; width: 270px; height: 340px; border-radius: 48% 52% 56% 44% / 50% 44% 56% 50%; transform: rotate(14deg); }
        #cara-kerja::after  { right: -100px; top: 8%; width: 200px; height: 240px; border-radius: 56% 44% 48% 52% / 44% 56% 44% 56%; transform: rotate(-26deg); }

        footer { border-top: 1px solid rgba(96,165,250,.22); background: radial-gradient(700px 200px at 50% 130%, rgba(37,99,235,.30), transparent 70%), linear-gradient(180deg, #061231 0%, #030A1E 100%); }

        @media (max-width: 900px) {
            #tentang::before, #fitur::before { width: 200px; height: 260px; left: -120px; }
            #tentang::after, #alat::before, #fitur::after, #cara-kerja::before, #cara-kerja::after { width: 150px; height: 180px; opacity: .8; }
        }

        /* ---- Perbaikan: gelombang tidak boleh menutupi tombol fitur ---- */
        .banner-inner { z-index: 2; }
        .banner::after { height: clamp(18px, 2.4vw, 36px); }
        .strip-wrap { margin-top: -8px; }
        @media (min-width: 901px) {
            .badge { margin-bottom: 1cqw; }
            .copy h1 { margin-bottom: .8cqw; }
            .lead { margin-bottom: 1.15cqw; }
            .cta { margin-bottom: 1.1cqw; }
        }

        @media (min-width: 901px) and (max-width: 1250px) {
            .copy { width: 46%; }
            .trust { flex-wrap: nowrap; gap: 8px; }
            .trust-item { gap: 7px; padding: 6px 10px 6px 6px; font-size: 10.5px; border-radius: 13px; }
            .tr-ico { width: 26px; height: 26px; font-size: 14px; border-radius: 9px; }
        }

        /* ---- Warna ikon: ungu, hijau, oranye, biru ---- */
        .tile { --tc: 37,99,235; box-shadow: 0 8px 18px rgba(var(--tc), .30); }
        .t-indigo, .t-purple { --tc: 124,58,237;  background: linear-gradient(145deg, #A78BFA, #7C3AED); }
        .t-green             { --tc: 16,185,129;  background: linear-gradient(145deg, #34D399, #10B981); }
        .t-orange            { --tc: 245,158,11;  background: linear-gradient(145deg, #FBBF24, #F59E0B); }
        .t-blue              { --tc: 37,99,235;   background: linear-gradient(145deg, #3B82F6, #2563EB); }
        .t-rose              { --tc: 225,29,72;   background: linear-gradient(145deg, #FB7185, #E11D48); }
        .card:hover .tile, .strip-item:hover .tile, .tool:hover .tile { box-shadow: 0 12px 24px rgba(var(--tc), .42); }
        .card:hover h3 { color: var(--navy-800); }

        /* Logo huruf M */
        .brand-icon { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-weight: 800; line-height: 1; color: #fff; letter-spacing: -.5px; text-shadow: 0 2px 8px rgba(6,19,46,.35); }

        /* =====================================================================
           KONTRAS LATAR + ANIMASI INTERAKSI + RESPONSIF
           ===================================================================== */
        body {
            background-color: #CFE1FF;
            background-image:
                radial-gradient(1000px 640px at 100% 30%, rgba(37,99,235,.34), transparent 68%),
                radial-gradient(900px 700px at 0% 44%, rgba(59,130,246,.30), transparent 68%),
                radial-gradient(900px 700px at 100% 80%, rgba(37,99,235,.30), transparent 68%),
                linear-gradient(180deg, #DCE8FF 0%, #E8F0FF 26%, #C7DBFF 56%, #E2ECFF 100%);
        }
        body::before {
            content: ''; position: fixed; inset: 0; z-index: -1; pointer-events: none;
            background-image: radial-gradient(rgba(29,78,216,.30) 1.2px, transparent 1.6px); background-size: 24px 24px;
            -webkit-mask-image: linear-gradient(180deg, #000, transparent 72%); mask-image: linear-gradient(180deg, #000, transparent 72%);
        }
        .banner::after {
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 80' preserveAspectRatio='none'%3E%3Cpath fill='%23DCE8FF' d='M0 58C260 22 520 82 800 54C1080 26 1260 68 1440 46L1440 80L0 80Z'/%3E%3C/svg%3E") center bottom / 100% 100% no-repeat, url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 80' preserveAspectRatio='none'%3E%3Cpath fill='rgba(96,165,250,0.45)' d='M0 34C240 86 500 0 780 28C1060 56 1250 8 1440 36L1440 80L0 80Z'/%3E%3C/svg%3E") center bottom / 100% 100% no-repeat;
        }
        .sec-lead, .note { color: #475569; }

        #tentang::before, #tentang::after, #alat::before, #alat::after, #fitur::before, #fitur::after, #cara-kerja::before, #cara-kerja::after {
            background: linear-gradient(145deg, rgba(96,165,250,.95), rgba(37,99,235,.70) 55%, rgba(29,78,216,.55));
            border: 1.5px solid rgba(255,255,255,.9);
            box-shadow: inset 10px 10px 30px rgba(255,255,255,.75), inset -18px -20px 46px rgba(30,58,138,.5), 0 30px 60px rgba(30,64,175,.32);
            animation: glassFloat 14s ease-in-out infinite alternate;
        }
        #alat::after { content: ''; position: absolute; z-index: -1; pointer-events: none; left: -110px; bottom: 6%; width: 250px; height: 290px; border-radius: 52% 48% 46% 54% / 48% 56% 44% 52%; transform: rotate(-18deg); }
        #tentang::after, #fitur::after { animation-duration: 18s; }
        #cara-kerja::before { animation-duration: 16s; }
        @keyframes glassFloat { from { translate: 0 0; } to { translate: 0 -22px; } }

        .strip, .card, .tool {
            background: rgba(255,255,255,.88);
            border: 1px solid #fff;
            box-shadow: 0 16px 40px rgba(30,64,175,.16), inset 0 1px 0 #fff;
        }
        .card:hover, .tool:hover { background: #fff; border-color: #93C5FD; box-shadow: 0 24px 50px rgba(30,64,175,.26), inset 0 1px 0 #fff; }

        .card, .tool { position: relative; overflow: hidden; }
        .card > *, .tool > * { position: relative; z-index: 1; }
        .card::before, .tool::before {
            content: ''; position: absolute; inset: 0; z-index: 0; border-radius: inherit; pointer-events: none; opacity: 0; transition: opacity .3s ease;
            background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(59,130,246,.20), transparent 70%);
        }
        .card:hover::before, .tool:hover::before { opacity: 1; }

        .banner-img::before { animation: heroFloat 7s ease-in-out 1.8s infinite alternate; }
        @keyframes heroFloat { from { translate: 0 0; } to { translate: 0 -7px; } }

        .js .steps::before { transform: scaleX(0); transform-origin: left; transition: transform 1.3s var(--ease) .2s; }
        .js .steps.in::before { transform: none; }

        .center .eyebrow { position: relative; padding-bottom: 8px; }
        .center .eyebrow::after { content: ''; position: absolute; left: 50%; bottom: 0; width: 34px; height: 3px; border-radius: 3px; background: linear-gradient(90deg, #3B82F6, #93C5FD); transform: translateX(-50%) scaleX(0); transition: transform .7s var(--ease) .25s; }
        .center.in .eyebrow::after { transform: translateX(-50%) scaleX(1); }

        .btn-login .rip { position: absolute; z-index: -1; border-radius: 50%; pointer-events: none; background: rgba(255,255,255,.5); transform: scale(0); animation: bRip .6s ease-out forwards; }
        @keyframes bRip { to { transform: scale(1); opacity: 0; } }
        .btn-login.loading { pointer-events: none; filter: saturate(.8) brightness(.95); }
        .btn-login.loading .ico { display: none; }
        .btn-login.loading::after { content: ''; width: 16px; height: 16px; border-radius: 50%; border: 2px solid rgba(255,255,255,.4); border-top-color: #fff; animation: spin .7s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .brand-txt b { transition: letter-spacing .3s var(--ease); }
        .brand:hover .brand-txt b { letter-spacing: .2px; }
        .lang-btn:active, .burger:active { transform: scale(.94); }
        .f-brand .f-logo:hover .brand-icon { transform: rotate(-8deg) scale(1.08); }

        @media (hover: none) {
            .card:hover, .tool:hover, .about-stat:hover, .checks li:hover { transform: none; }
            .card::before, .tool::before { display: none; }
        }

        .to-top { right: max(22px, env(safe-area-inset-right)); bottom: max(22px, env(safe-area-inset-bottom)); }
        .about-stat strong { font-size: clamp(24px, 6vw, 32px); }
        @media (max-width: 900px) {
            #alat::after { display: none; }
            .banner-img::before { animation: none; }
            .copy { padding-left: max(22px, env(safe-area-inset-left)); padding-right: max(22px, env(safe-area-inset-right)); }
        }
        @media (max-width: 640px) {
            .cta .btn-login { width: 100%; }
            .about-card { padding: 22px; }
            .about-stat { padding: 16px; }
            .h2 { letter-spacing: -.5px; }
            .card { padding: 24px; }
            .f-me { gap: 10px 16px; }
            #tentang::before, #fitur::before, #alat::before, #cara-kerja::before { opacity: .65; }
        }
        @media (max-width: 380px) {
            .grid-4 { grid-template-columns: 1fr; }
            .container { padding: 0 14px; }
        }
        @media (max-height: 480px) and (orientation: landscape) and (max-width: 900px) {
            .copy { padding-top: calc(var(--nav-h) + 12px); }
            .m-visual { display: none; }
        }

        /* =====================================================================
           TOMBOL "PUSAT BANTUAN" DI BANNER + KONTAK DI FOOTER
           ===================================================================== */
        .tr-blue { --c: #60A5FA; --cr: 96,165,250; }

        .f-col .f-ct { display: flex; align-items: flex-start; gap: 10px; padding: 6px 0; line-height: 1.5; word-break: break-word; }
        .f-ct .ico { flex: none; margin-top: 2px; font-size: 17px; color: #60A5FA; transition: transform .3s var(--ease); }
        .f-col a.f-ct:hover .ico { transform: scale(1.15) rotate(-6deg); }
        @media (min-width: 1081px) { .f-grid { grid-template-columns: 1.4fr 1fr 1fr 1fr 1.6fr; } }

        @media (min-width: 901px) and (max-width: 1250px) {
            .trust { gap: 6px; }
            .trust-item { gap: 6px; padding: 5px 8px 5px 5px; font-size: 10px; }
            .tr-ico { width: 24px; height: 24px; font-size: 13px; }
        }

        /* =====================================================================
           TAUTAN LEGAL DI FOOTER: Kebijakan Privasi + Syarat & Ketentuan
           ===================================================================== */
        .f-legal { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 18px; }
        .f-legal a { position: relative; font-size: 13.5px; font-weight: 600; color: #DCE7F8; padding: 2px 0; transition: color .25s; }
        .f-legal a::after { content: ''; position: absolute; left: 0; right: 0; bottom: -2px; height: 2px; border-radius: 2px; background: linear-gradient(90deg, #60A5FA, #fff); transform: scaleX(0); transform-origin: left; transition: transform .35s var(--ease); }
        .f-legal a:hover, .f-legal a:focus-visible { color: #fff; }
        .f-legal a:hover::after, .f-legal a:focus-visible::after { transform: scaleX(1); }
        @media (max-width: 640px) { .f-legal { gap: 8px 16px; } }

        /* =====================================================================
           PUSAT BANTUAN (jendela: Panduan, Masalah & Solusi, Hubungi Admin)
           ===================================================================== */
        html.help-open { overflow: hidden; }
        .help { position: fixed; inset: 0; z-index: 200; display: grid; place-items: center; padding: 24px; visibility: hidden; pointer-events: none; transition: visibility 0s linear .4s; }
        .help.open { visibility: visible; pointer-events: auto; transition-delay: 0s; }
        .help-backdrop { position: absolute; inset: 0; background: rgba(3,10,30,.62); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); opacity: 0; transition: opacity .35s ease; }
        .help.open .help-backdrop { opacity: 1; }
        .help-panel {
            position: relative; width: min(960px, 100%); max-height: min(90vh, 880px); max-height: min(90dvh, 880px); display: flex; flex-direction: column; overflow: hidden; color: #fff; border-radius: 26px;
            background: radial-gradient(520px 320px at 100% 0%, rgba(59,130,246,.30), transparent 70%), radial-gradient(420px 280px at 0% 100%, rgba(37,99,235,.22), transparent 70%), linear-gradient(150deg, #0A1F49, #06132E 60%, #040E2B);
            border: 1px solid rgba(96,165,250,.45); box-shadow: 0 0 0 4px rgba(37,99,235,.08), 0 0 70px rgba(37,99,235,.28), 0 40px 90px rgba(0,8,30,.6);
            opacity: 0; transform: translateY(26px) scale(.97); transition: opacity .35s ease, transform .5s var(--ease);
        }
        .help.open .help-panel { opacity: 1; transform: none; }

        .help-head, .help-tabs, .help-foot { flex: none; }
        .help-head { display: flex; align-items: center; gap: 14px; padding: 20px 24px 14px; }
        .help-ico { flex: none; width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; font-size: 24px; background: linear-gradient(145deg, #3B82F6, #2563EB); box-shadow: 0 10px 24px rgba(37,99,235,.45), inset 0 1px 0 rgba(255,255,255,.3); }
        .help-head h2 { font-size: 22px; font-weight: 800; letter-spacing: -.4px; line-height: 1.2; }
        .help-head p { margin-top: 3px; font-size: 13px; line-height: 1.5; color: #A9B8D6; }
        .help-x { margin-left: auto; flex: none; width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 20px; color: #fff; cursor: pointer; background: rgba(255,255,255,.07); border: 1px solid rgba(147,197,253,.25); transition: transform .3s var(--ease), background .25s; }
        .help-x:hover { background: rgba(255,255,255,.16); transform: rotate(90deg); }
        .help-x:active { transform: rotate(90deg) scale(.92); }

        .help-tabs { display: flex; gap: 8px; padding: 0 24px 14px; overflow-x: auto; scrollbar-width: none; border-bottom: 1px solid rgba(96,165,250,.18); }
        .help-tabs::-webkit-scrollbar { display: none; }
        .help-tab { flex: none; display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; font: inherit; font-size: 14px; font-weight: 700; color: #C7D5F0; cursor: pointer; border-radius: 999px; background: rgba(255,255,255,.05); border: 1px solid rgba(147,197,253,.2); transition: color .25s, background .25s, transform .3s var(--ease), box-shadow .3s; }
        .help-tab .ico { font-size: 17px; }
        .help-tab:hover { color: #fff; background: rgba(255,255,255,.1); transform: translateY(-2px); }
        .help-tab:active { transform: scale(.96); }
        .help-tab.is-on { color: #fff; background: linear-gradient(90deg, #2563EB, #3B82F6); border-color: transparent; box-shadow: 0 8px 20px rgba(37,99,235,.4); }

        .help-body { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; padding: 22px 24px 26px; }
        .help-body::-webkit-scrollbar { width: 8px; }
        .help-body::-webkit-scrollbar-thumb { background: rgba(147,197,253,.25); border-radius: 8px; }
        .help-pane { display: none; }
        .help-pane.is-on { display: block; animation: helpIn .45s var(--ease) both; }
        @keyframes helpIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }

        /* ---------- Panduan (didesain ulang) ---------- */
        .g-flow { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 6px; margin-bottom: 18px; padding: 14px 16px; border-radius: 18px; background: linear-gradient(135deg, rgba(37,99,235,.22), rgba(59,130,246,.08)); border: 1px solid rgba(96,165,250,.32); }
        .g-flow b { margin-right: 6px; font-size: 11.5px; font-weight: 800; letter-spacing: 1.1px; text-transform: uppercase; color: #93C5FD; }
        .g-flow span { padding: 6px 12px; border-radius: 999px; font-size: 12.5px; font-weight: 700; color: #E6EEFF; background: rgba(255,255,255,.08); border: 1px solid rgba(147,197,253,.25); transition: background .25s, transform .3s var(--ease); }
        .g-flow span:hover { background: rgba(59,130,246,.35); transform: translateY(-2px); }
        .g-flow i { font-style: normal; font-size: 15px; color: #60A5FA; }

        .guide-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; align-items: start; }
        .guide { position: relative; overflow: hidden; border-radius: 22px; background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.025)); border: 1px solid rgba(147,197,253,.2); transition: border-color .3s, transform .35s var(--ease), box-shadow .35s; }
        .guide::before { content: ''; position: absolute; right: -70px; top: -70px; width: 210px; height: 210px; border-radius: 50%; background: radial-gradient(circle, rgba(59,130,246,.30), transparent 70%); pointer-events: none; }
        .guide:hover { border-color: rgba(96,165,250,.55); box-shadow: 0 18px 40px rgba(0,8,30,.4); }
        .g-head { position: relative; display: flex; align-items: center; gap: 14px; padding: 18px 18px 16px; border-bottom: 1px solid rgba(96,165,250,.16); }
        .g-ico { flex: none; width: 46px; height: 46px; border-radius: 14px; display: grid; place-items: center; font-size: 23px; background: linear-gradient(145deg, #3B82F6, #2563EB); box-shadow: 0 8px 20px rgba(37,99,235,.45), inset 0 1px 0 rgba(255,255,255,.3); }
        .g-head h3 { font-size: 16.5px; font-weight: 800; line-height: 1.25; }
        .g-head p { margin-top: 3px; font-size: 12.5px; line-height: 1.5; color: #9FB2D6; }
        .g-count { margin-left: auto; flex: none; padding: 5px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 800; white-space: nowrap; color: #BFDBFE; background: rgba(59,130,246,.18); border: 1px solid rgba(96,165,250,.35); }

        .g-steps { list-style: none; counter-reset: gs; padding: 14px 12px 14px; }
        .g-steps li { counter-increment: gs; position: relative; display: flex; gap: 14px; padding: 10px 8px; border-radius: 14px; transition: background .25s; }
        .g-steps li:hover { background: rgba(255,255,255,.05); }
        .g-steps li::after { content: ''; position: absolute; left: 28px; top: 54px; bottom: -8px; width: 2px; background: linear-gradient(180deg, rgba(96,165,250,.45), rgba(96,165,250,.08)); }
        .g-steps li:last-child::after { display: none; }
        .g-n { position: relative; flex: none; width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; font-size: 19px; color: #93C5FD; background: rgba(59,130,246,.16); border: 1px solid rgba(96,165,250,.35); transition: transform .35s var(--ease), background .3s, color .3s; }
        .g-steps li:hover .g-n { color: #fff; background: linear-gradient(145deg, #3B82F6, #2563EB); transform: translateY(-2px) rotate(-5deg); }
        .g-steps li > div { min-width: 0; padding-top: 1px; }
        .g-steps li > div::before { content: 'Langkah ' counter(gs); display: block; margin-bottom: 2px; font-size: 10.5px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; color: #60A5FA; }
        .g-steps li > div > b { display: block; margin-bottom: 3px; font-size: 14.5px; color: #fff; }
        .g-steps li > div > span { display: block; font-size: 13px; line-height: 1.6; color: #A9B8D6; }
        .g-tip { display: flex; gap: 10px; margin: 2px 14px 16px; padding: 12px 14px; border-radius: 14px; font-size: 13px; line-height: 1.6; color: #DCE7F8; background: rgba(59,130,246,.14); border: 1px solid rgba(96,165,250,.3); }
        .g-tip .ico { flex: none; margin-top: 2px; font-size: 18px; color: #93C5FD; }
        .g-tip b { color: #93C5FD; }

        /* ---------- Masalah & solusi ---------- */
        .help-search { position: relative; margin-bottom: 16px; }
        .help-search .ico { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); font-size: 18px; color: #7F93B8; pointer-events: none; }
        .help-search input { width: 100%; font: inherit; font-size: 14.5px; color: #fff; padding: 13px 15px 13px 44px; border-radius: 14px; border: 1px solid rgba(147,197,253,.22); background: #0F2A5C; transition: border-color .25s, box-shadow .25s; }
        .help-search input::placeholder { color: #7F93B8; }
        .help-search input:focus { outline: 0; border-color: #3B82F6; box-shadow: 0 0 0 4px rgba(59,130,246,.25); }
        .acc { display: grid; gap: 12px; }
        .acc-item { border-radius: 18px; background: rgba(255,255,255,.05); border: 1px solid rgba(147,197,253,.18); transition: border-color .3s, background .3s, box-shadow .3s; }
        .acc-item:hover { border-color: rgba(96,165,250,.45); }
        .acc-item.open { background: rgba(59,130,246,.10); border-color: rgba(96,165,250,.55); box-shadow: 0 12px 30px rgba(0,8,30,.3); }
        .acc-q { width: 100%; display: flex; align-items: center; gap: 14px; padding: 16px 18px; font: inherit; font-size: 15px; font-weight: 700; color: #fff; text-align: left; background: none; border: 0; border-radius: 18px; cursor: pointer; }
        .acc-q .q-ico { flex: none; width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; font-size: 18px; color: #93C5FD; background: rgba(59,130,246,.2); border: 1px solid rgba(96,165,250,.3); transition: background .3s, color .3s, transform .35s var(--ease); }
        .acc-q:hover .q-ico { transform: rotate(-8deg) scale(1.08); }
        .acc-item.open .q-ico { color: #fff; background: linear-gradient(145deg, #3B82F6, #2563EB); border-color: transparent; }
        .acc-q .chev { margin-left: auto; flex: none; font-size: 18px; color: #93C5FD; transition: transform .35s var(--ease); }
        .acc-item.open .acc-q .chev { transform: rotate(180deg); }
        .acc-a { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .4s var(--ease); }
        .acc-item.open .acc-a { grid-template-rows: 1fr; }
        .acc-a > div { overflow: hidden; }
        .acc-a-in { padding: 2px 18px 18px 68px; font-size: 13.5px; line-height: 1.7; color: #C7D5F0; }
        .acc-a-in h5 { margin: 8px 0 6px; font-size: 11.5px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; color: #93C5FD; }
        .acc-a-in ol { margin-left: 18px; display: grid; gap: 6px; }
        .acc-a-in li::marker { color: #60A5FA; font-weight: 700; }
        .help-empty { display: none; text-align: center; padding: 34px 10px 10px; color: #A9B8D6; font-size: 13.5px; }
        .help-empty .ico { display: block; margin: 0 auto 10px; font-size: 30px; color: #60A5FA; }
        .help-empty b { display: block; margin-bottom: 4px; font-size: 15px; color: #fff; }

        .help-foot { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 14px 24px; font-size: 13.5px; color: #A9B8D6; border-top: 1px solid rgba(96,165,250,.18); background: rgba(3,10,30,.45); }
        .help-foot b { color: #fff; }
        .help-foot .btn-login { padding: 10px 22px; font-size: 13.5px; }
        .help-panel[data-tab="kontak"] .help-foot { display: none; }

        @media (max-height: 720px) {
            .help-head { padding-top: 14px; padding-bottom: 10px; }
            .help-head p { display: none; }
            .help-ico { width: 40px; height: 40px; font-size: 20px; }
            .help-tabs { padding-bottom: 10px; }
            .help-tab { padding: 8px 16px; }
        }
        @media (max-width: 760px) {
            .help { padding: 0; place-items: end center; }
            .help-panel { width: 100%; max-height: 92vh; max-height: 92dvh; border-radius: 24px 24px 0 0; transform: translateY(40px); }
            .help-head { padding: 16px 18px 12px; gap: 12px; }
            .help-ico { width: 42px; height: 42px; font-size: 21px; border-radius: 13px; }
            .help-head h2 { font-size: 19px; }
            .help-head p { font-size: 12.5px; }
            .help-tabs { padding: 0 18px 12px; }
            .help-body { padding: 18px 18px 22px; }
            .guide-grid { grid-template-columns: 1fr; }
            .g-flow { padding: 12px 14px; }
            .acc-a-in { padding-left: 18px; }
            .acc-q { padding: 14px; font-size: 14.5px; }
            .help-foot { padding: 12px 18px calc(12px + env(safe-area-inset-bottom)); }
            .help-foot .btn-login { width: 100%; }
        }

        /* ---------- Hubungi Admin: panduan cara mengisi ---------- */
        .k-wrap { display: grid; grid-template-columns: minmax(0, .95fr) minmax(0, 1.25fr); gap: 18px; align-items: start; }
        .k-wrap .c-form { padding: 24px; }
        .k-guide { position: relative; overflow: hidden; border-radius: 22px; background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.025)); border: 1px solid rgba(147,197,253,.2); }
        .k-guide::before { content: ''; position: absolute; right: -70px; top: -70px; width: 210px; height: 210px; border-radius: 50%; background: radial-gradient(circle, rgba(59,130,246,.30), transparent 70%); pointer-events: none; }
        .k-head { position: relative; display: flex; align-items: center; gap: 14px; padding: 18px 18px 16px; border-bottom: 1px solid rgba(96,165,250,.16); }
        .k-ico { flex: none; width: 44px; height: 44px; border-radius: 13px; display: grid; place-items: center; font-size: 22px; background: linear-gradient(145deg, #3B82F6, #2563EB); box-shadow: 0 8px 20px rgba(37,99,235,.45), inset 0 1px 0 rgba(255,255,255,.3); }
        .k-head h3 { font-size: 16px; font-weight: 800; line-height: 1.25; }
        .k-head p { margin-top: 3px; font-size: 12.5px; line-height: 1.5; color: #9FB2D6; }
        .k-steps { list-style: none; counter-reset: ks; padding: 12px 10px 6px; }
        .k-steps li { counter-increment: ks; position: relative; display: flex; gap: 13px; padding: 9px 8px; border-radius: 14px; transition: background .25s; }
        .k-steps li:hover { background: rgba(255,255,255,.05); }
        .k-steps li::after { content: ''; position: absolute; left: 27px; top: 50px; bottom: -6px; width: 2px; background: linear-gradient(180deg, rgba(96,165,250,.45), rgba(96,165,250,.08)); }
        .k-steps li:last-child::after { display: none; }
        .k-n { position: relative; flex: none; width: 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; font-size: 18px; color: #93C5FD; background: rgba(59,130,246,.16); border: 1px solid rgba(96,165,250,.35); transition: transform .35s var(--ease), background .3s, color .3s; }
        .k-steps li:hover .k-n { color: #fff; background: linear-gradient(145deg, #3B82F6, #2563EB); transform: translateY(-2px) rotate(-5deg); }
        .k-steps li > div { min-width: 0; padding-top: 1px; }
        .k-steps li > div::before { content: 'Langkah ' counter(ks); display: block; margin-bottom: 2px; font-size: 10.5px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; color: #60A5FA; }
        .k-steps li > div > b { display: block; margin-bottom: 2px; font-size: 14.5px; color: #fff; }
        .k-steps li > div > span { display: block; font-size: 12.8px; line-height: 1.6; color: #A9B8D6; }
        .k-ex { display: block; margin-top: 7px; padding: 6px 11px; border-radius: 10px; font-size: 12px; line-height: 1.5; color: #D5E3FB; background: rgba(59,130,246,.12); border: 1px dashed rgba(96,165,250,.42); }
        .k-ex i { margin-right: 7px; font-style: normal; font-size: 10px; font-weight: 800; letter-spacing: .9px; text-transform: uppercase; color: #60A5FA; }
        .k-tip { display: flex; gap: 10px; margin: 6px 14px 12px; padding: 12px 14px; border-radius: 14px; font-size: 12.8px; line-height: 1.6; color: #DCE7F8; background: rgba(59,130,246,.14); border: 1px solid rgba(96,165,250,.3); }
        .k-tip .ico { flex: none; margin-top: 2px; font-size: 18px; color: #93C5FD; }
        .k-tip b { color: #93C5FD; }
        .k-note { display: flex; align-items: center; gap: 12px; margin: 0 14px 16px; padding: 11px 14px; border-radius: 14px; background: rgba(255,255,255,.05); border: 1px solid rgba(147,197,253,.18); }
        .k-note .ico { flex: none; width: 34px; height: 34px; padding: 8px; border-radius: 10px; color: #93C5FD; background: rgba(59,130,246,.2); border: 1px solid rgba(96,165,250,.3); }
        .k-note b { display: block; font-size: 13px; color: #fff; }
        .k-note span { font-size: 12.5px; color: #A9B8D6; }
        .k-count { display: block; margin-top: 6px; text-align: right; font-size: 11.5px; color: #7F93B8; }
        .c-form textarea::placeholder, .c-form input::placeholder { font-size: 13.5px; }
        @media (max-width: 860px) { .k-wrap { grid-template-columns: 1fr; } }
        @media (max-width: 640px) { .k-wrap .c-form { padding: 20px; } .k-ex { font-size: 11.5px; } }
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
        <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5A7 7 0 005 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
        <symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
        <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 7l8.5 6 8.5-6"/></symbol>
        <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></symbol>
        <symbol id="i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
        <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></symbol>
        <symbol id="i-ig" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5.2"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r=".9" fill="currentColor" stroke="none"/></symbol>
        <symbol id="i-gh" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></symbol>
    </defs>
</svg>

{{-- ============================== NAVBAR ============================== --}}
<nav class="nav" id="nav" aria-label="Navigasi utama">
    <div class="nav-in">
        <a href="#beranda" class="brand" aria-label="MediaRent, ke beranda">
            <span class="brand-icon" aria-hidden="true">M</span>
            <span class="brand-txt"><b>Media<em>Rent</em></b><small>Peminjaman Alat Lebih Mudah</small></span>
        </a>
        <div class="nav-links" id="navLinks">
            <a href="#beranda" class="active">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#bantuan" data-help-open="kontak" aria-haspopup="dialog">Kontak</a>
        </div>
        <div class="nav-right">
            <svg width="0" height="0" style="position:absolute" aria-hidden="true">
                <defs>
                    <symbol id="i-chev" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
                    <symbol id="f-id" viewBox="0 0 60 40"><rect width="60" height="20" fill="#e70011"/><rect y="20" width="60" height="20" fill="#fff"/></symbol>
                    <symbol id="f-en" viewBox="0 0 60 40"><rect width="60" height="40" fill="#012169"/><path d="M0 0l60 40M60 0L0 40" stroke="#fff" stroke-width="8"/><path d="M0 0l60 40M60 0L0 40" stroke="#c8102e" stroke-width="3"/><path d="M30 0v40M0 20h60" stroke="#fff" stroke-width="13"/><path d="M30 0v40M0 20h60" stroke="#c8102e" stroke-width="8"/></symbol>
                </defs>
            </svg>

            <style>
            .lang { position: relative; }
            .lang-btn { display: inline-flex; align-items: center; gap: 8px; height: 42px; padding: 0 12px 0 11px; font: inherit; font-size: 13.5px; font-weight: 700; color: #fff; cursor: pointer; border-radius: 999px; background: rgba(255,255,255,.07); border: 1px solid rgba(74,155,255,.35); transition: background .25s, border-color .25s, box-shadow .25s; }
            .lang-btn:hover, .lang.open .lang-btn { background: rgba(47,123,255,.18); border-color: rgba(109,180,255,.7); box-shadow: 0 0 0 4px rgba(47,123,255,.12); }
            .lang-btn .chev { font-size: 15px; color: var(--blue-300); transition: transform .3s var(--ease); }
            .lang.open .chev { transform: rotate(180deg); }
            .flag { width: 21px; height: 14px; border-radius: 3px; flex: none; box-shadow: 0 0 0 1px rgba(255,255,255,.28); }
            .lang-menu { position: absolute; top: calc(100% + 10px); right: 0; z-index: 120; min-width: 200px; padding: 6px; border-radius: 16px; background: rgba(6,16,46,.97); -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px); border: 1px solid rgba(74,155,255,.3); box-shadow: 0 24px 50px rgba(0,10,40,.5); opacity: 0; visibility: hidden; transform: translateY(-8px); transition: opacity .25s, transform .3s var(--ease), visibility .25s; }
            .lang.open .lang-menu { opacity: 1; visibility: visible; transform: none; }
            .lang-opt { display: flex; align-items: center; gap: 10px; width: 100%; padding: 11px 12px; font: inherit; font-size: 14px; font-weight: 600; color: #dfe8ff; text-align: left; background: none; border: 0; border-radius: 11px; cursor: pointer; transition: background .2s, color .2s, transform .2s var(--ease); }
            .lang-opt:hover { background: rgba(255,255,255,.08); color: #fff; transform: translateX(3px); }
            .lang-opt.is-on { background: rgba(47,123,255,.22); color: #fff; }
            .lang-opt .tick { margin-left: auto; font-size: 16px; color: var(--blue-400); stroke-width: 3; opacity: 0; }
            .lang-opt.is-on .tick { opacity: 1; }
            .lang-m { display: none; }
            @media (max-width: 640px) {
                .lang { display: none; }
                .nav-links .lang-m { display: flex; gap: 8px; margin-top: 6px; padding: 12px 6px 4px; border-top: 1px solid rgba(255,255,255,.1); }
                .lang-m .lang-opt { flex: 1; justify-content: center; border: 1px solid rgba(74,155,255,.3); }
                .lang-m .lang-opt:hover { transform: none; }
                .lang-m .tick { display: none; }
            }
            </style>

            <div class="lang" id="lang">
                <button type="button" class="lang-btn" id="langBtn" aria-haspopup="listbox" aria-expanded="false" aria-controls="langMenu" aria-label="Pilih bahasa">
                    <svg class="flag"><use href="#f-id"/></svg><span class="lang-code">ID</span><svg class="ico chev"><use href="#i-chev"/></svg>
                </button>
                <div class="lang-menu" id="langMenu" role="listbox">
                    <button type="button" class="lang-opt is-on" role="option" data-lang="id" aria-selected="true"><svg class="flag"><use href="#f-id"/></svg>Bahasa Indonesia<svg class="ico tick"><use href="#i-check"/></svg></button>
                    <button type="button" class="lang-opt" role="option" data-lang="en" aria-selected="false"><svg class="flag"><use href="#f-en"/></svg>English<svg class="ico tick"><use href="#i-check"/></svg></button>
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function () {
                var d = document, KEY = 'mediarent_lang', CORE = /\S(?:[\s\S]*\S)?/, items = [];
                var EN = {
                    'MediaRent - Peminjaman Alat Elektronik dan Multimedia': 'MediaRent - Electronics & Multimedia Equipment Borrowing',
                    'MediaRent adalah sistem informasi peminjaman alat elektronik dan multimedia: kamera, laptop, tripod, sound system, dan lainnya.': 'MediaRent is an information system for borrowing electronics and multimedia equipment: cameras, laptops, tripods, sound systems, and more.',
                    'Navigasi utama': 'Main navigation', 'MediaRent, ke beranda': 'MediaRent, back to home', 'Buka menu': 'Open menu',
                    'Kembali ke atas': 'Back to top', 'MediaRent - kamera, laptop, tripod, dan aplikasi di ponsel': 'MediaRent - camera, laptop, tripod, and the app on a phone',
                    'Kenali pembuat MediaRent': 'Meet the creator of MediaRent',
                    'Beranda': 'Home', 'Tentang': 'About', 'Cara Kerja': 'How It Works', 'Kontak': 'Contact', 'Masuk': 'Login',
                    'Peminjaman Alat Lebih Mudah': 'Easier Equipment Borrowing',
                    'Alat Elektronik & Multimedia, Siap Dipinjam': 'Electronics & Multimedia Equipment, Ready to Borrow',
                    'Peminjaman Alat': 'Equipment Borrowing', 'Jadi': 'Made', 'Lebih Mudah': 'Easier',
                    'Pinjam kamera, laptop, tripod, sound system, dan alat multimedia lainnya secara online. Ajukan dalam hitungan menit, pantau persetujuan, dan kembalikan tepat waktu.': 'Borrow cameras, laptops, tripods, sound systems, and other multimedia equipment online. Apply in minutes, track approvals, and return on time.',
                    'Aman': 'Safe', '& Terpercaya': '& Trusted', 'Proses Cepat': 'Fast Process', '& Mudah': '& Easy',
                    'Untuk Peminjam,': 'For Borrowers,', 'Petugas & Admin': 'Staff & Admins',
                    'Banyak Pilihan Alat': 'Many Equipment Choices', 'Tersedia berbagai alat elektronik dan multimedia sesuai kebutuhan Anda.': 'A wide range of electronics and multimedia equipment to fit your needs.',
                    'Data Aman': 'Secure Data', 'Sistem keamanan data yang terjamin dan terpercaya.': 'A reliable, trusted data security system.',
                    'Mudah Digunakan': 'Easy to Use', 'Tampilan yang sederhana dan user-friendly.': 'A simple, user-friendly interface.',
                    'Dukungan Penuh': 'Full Support', 'Tim kami siap membantu kapan saja.': 'Our team is ready to help anytime.',
                    'Tentang MediaRent': 'About MediaRent', 'Satu sistem untuk semua peminjaman alat multimedia': 'One system for all multimedia equipment borrowing',
                    'Tidak ada lagi catatan manual yang berantakan. MediaRent membantu peminjam, petugas, dan admin mengelola alat elektronik dan multimedia, mulai dari pengajuan hingga pengembalian, dalam satu tempat.': 'No more messy manual records. MediaRent helps borrowers, staff, and admins manage electronics and multimedia equipment, from request to return, in one place.',
                    'Pengajuan dan persetujuan peminjaman berjalan online.': 'Borrowing requests and approvals run online.',
                    'Stok alat, kondisi pengembalian, dan denda tercatat otomatis.': 'Equipment stock, return condition, and fines are recorded automatically.',
                    'Peran terpisah untuk admin, petugas, dan peminjam.': 'Separate roles for admins, staff, and borrowers.',
                    'Peran pengguna': 'User roles', 'Akses kapan saja': 'Access anytime', 'Tercatat digital': 'Digitally recorded', 'Status peminjaman': 'Borrowing status',
                    'Alat Elektronik & Multimedia': 'Electronics & Multimedia Equipment', 'Contoh alat yang bisa dipinjam': 'Equipment you can borrow',
                    'Dari perlengkapan foto dan video sampai audio dan presentasi, semuanya terdata rapi di MediaRent.': 'From photo and video gear to audio and presentation tools, everything is neatly tracked in MediaRent.',
                    'Kamera': 'Camera', 'DSLR, mirrorless, dan action cam.': 'DSLR, mirrorless, and action cams.',
                    'Untuk editing, desain, dan presentasi.': 'For editing, design, and presentations.', 'Tripod dan penyangga kamera.': 'Tripods and camera supports.',
                    'Speaker, mixer, dan perlengkapan audio.': 'Speakers, mixers, and audio equipment.',
                    'Mikrofon': 'Microphone', 'Mikrofon kabel maupun nirkabel.': 'Wired and wireless microphones.',
                    'Proyektor': 'Projector', 'Proyektor dan layar untuk presentasi.': 'Projectors and screens for presentations.',
                    'Lampu studio dan ring light.': 'Studio lights and ring lights.', 'Aksesori': 'Accessories', 'Kabel, baterai, dan memory card.': 'Cables, batteries, and memory cards.',
                    'Daftar alat lengkap beserta ketersediaannya dapat dilihat setelah masuk.': 'The full equipment list and availability can be viewed after logging in.',
                    'Fitur Unggulan': 'Key Features', 'Semua yang dibutuhkan untuk mengelola alat': 'Everything you need to manage equipment',
                    'Fitur lengkap yang dirancang agar proses peminjaman terasa ringan bagi semua pihak.': 'Complete features designed to make borrowing smooth for everyone.',
                    'Katalog Alat': 'Equipment Catalog', 'Lihat daftar alat beserta kategori, stok, dan ketersediaannya sebelum mengajukan peminjaman.': 'Browse equipment with categories, stock, and availability before submitting a request.',
                    'Persetujuan Cepat': 'Fast Approval', 'Petugas dan admin dapat menyetujui atau menolak pengajuan langsung dari panel masing-masing.': 'Staff and admins can approve or reject requests directly from their own panels.',
                    'Pengingat Pengembalian': 'Return Reminders', 'Kalender pengingat dan perhitungan denda keterlambatan membantu peminjam tertib waktu.': 'Reminder calendars and late-fine calculation help borrowers return on time.',
                    'Verifikasi Akun': 'Account Verification', 'Verifikasi identitas peminjam oleh admin menjaga alat hanya dipinjam oleh pengguna yang sah.': 'Identity verification by admins ensures equipment is only borrowed by legitimate users.',
                    'Laporan & Ekspor': 'Reports & Export', 'Laporan peminjaman dan pengembalian siap dilihat serta diekspor ke Excel kapan pun diperlukan.': 'Borrowing and return reports are ready to view and export to Excel anytime.',
                    'Pusat Bantuan': 'Help Center', 'Laporkan kendala langsung ke admin dan dapatkan tindak lanjut dengan cepat.': 'Report issues directly to the admin and get quick follow-up.',
                    'Pinjam alat hanya dalam empat langkah': 'Borrow equipment in just four steps', 'Alurnya singkat dan jelas, dari masuk sampai alat dikembalikan.': 'A short, clear flow, from login to returning the equipment.',
                    'Masuk Akun': 'Log In', 'Masuk ke akun Anda. Lengkapi verifikasi identitas agar bisa mengajukan.': 'Log in to your account. Complete identity verification so you can submit requests.',
                    'Pilih Alat': 'Choose Equipment', 'Telusuri katalog dan pilih alat serta tanggal pinjam yang dibutuhkan.': 'Browse the catalog and choose the equipment and borrowing dates you need.',
                    'Tunggu Persetujuan': 'Wait for Approval', 'Petugas memeriksa pengajuan dan memberi persetujuan lewat sistem.': 'Staff review your request and approve it through the system.',
                    'Kembalikan Alat': 'Return Equipment', 'Kembalikan tepat waktu. Kondisi alat dicatat dan denda dihitung otomatis.': 'Return on time. Equipment condition is recorded and fines are calculated automatically.',
                    'Ada kendala? Kirim pesan ke admin': 'Having issues? Send a message to the admin', 'Pesan Anda langsung masuk ke panel admin dan akan ditindaklanjuti.': 'Your message goes straight to the admin panel and will be followed up.',
                    'Respon pada jam kerja': 'Responses during working hours', 'Jam Layanan': 'Service Hours', 'Senin - Jumat, 08.00 - 16.00': 'Monday - Friday, 08:00 - 16:00',
                    'Pesan hanya dibaca admin': 'Messages are read by admins only',
                    'Nama': 'Name', 'Subjek': 'Subject', 'Pesan': 'Message', 'Kirim Pesan': 'Send Message',
                    'Sistem Peminjaman Alat Elektronik dan Multimedia.': 'Electronics & Multimedia Equipment Borrowing System.',
                    'Dibuat oleh': 'Created by', 'Tentang Saya': 'About Me',
                    'Kebijakan Privasi': 'Privacy Policy', 'Syarat & Ketentuan': 'Terms & Conditions',
                    'Navigasi': 'Navigation', 'Layanan': 'Services',
                    'Kontak Kami': 'Contact Us', 'Alamat': 'Address', 'Telepon': 'Phone',
                    'Bantuan': 'Help', 'FAQ': 'FAQ', 'Panduan Peminjaman': 'Borrowing Guide', 'Bantuan & Dukungan': 'Help & Support', 'Panduan': 'Guide', 'Masalah & Solusi': 'Problems & Solutions', 'Hubungi Admin': 'Contact Admin',
                    'Cara Mengisi Formulir': 'How to Fill In the Form', 'Ikuti 5 langkah singkat agar pesan Anda cepat ditanggapi admin.': 'Follow these 5 short steps so the admin can respond to your message quickly.',
                    'Contoh': 'Example', 'Email': 'Email',
                    'Tulis nama lengkap Anda, sesuai nama di akun MediaRent.': 'Write your full name, matching the name on your MediaRent account.',
                    'Gunakan email yang aktif. Balasan admin dikirim ke alamat ini.': 'Use an active email. The admin reply is sent to this address.',
                    'Ringkas inti kendala dalam satu kalimat pendek.': 'Summarize the issue in one short sentence.',
                    'Ceritakan kendala dengan runtut: apa yang terjadi, kapan, dan alat apa yang terkait.': 'Describe the issue clearly: what happened, when, and which equipment is involved.',
                    'Periksa kembali isiannya, lalu klik tombol Kirim Pesan. Notifikasi berhasil muncul di atas formulir.': 'Review your entries, then click Send Message. A success notice appears above the form.',
                    'Tips:': 'Tips:', 'sertakan nama alat, tanggal pinjam, dan kronologi singkat. Jangan menulis kata sandi di dalam pesan.': 'include the equipment name, borrowing date, and a short timeline. Never write your password in the message.'
                };
                var UI = { id: { code: 'ID', flag: '#f-id', aria: 'Pilih bahasa' }, en: { code: 'EN', flag: '#f-en', aria: 'Select language' } };

                // Pilihan bahasa versi ponsel: disisipkan ke menu burger
                var navLinks = d.getElementById('navLinks');
                if (navLinks) {
                    var m = d.createElement('div');
                    m.className = 'lang-m'; m.setAttribute('role', 'group'); m.setAttribute('aria-label', 'Pilih bahasa');
                    m.innerHTML = '<button type="button" class="lang-opt is-on" data-lang="id" aria-pressed="true"><svg class="flag"><use href="#f-id"/></svg>ID</button>' +
                                  '<button type="button" class="lang-opt" data-lang="en" aria-pressed="false"><svg class="flag"><use href="#f-en"/></svg>EN</button>';
                    navLinks.appendChild(m);
                }

                function reg(orig, set) { var k = (orig || '').replace(/\s+/g, ' ').trim(); if (EN[k]) items.push({ o: orig, k: k, set: set }); }

                var w = d.createTreeWalker(d.body, NodeFilter.SHOW_TEXT), n;
                while ((n = w.nextNode())) {
                    if (n.parentNode.closest('script,style,textarea,svg,.lang,.lang-m')) continue;
                    (function (t) { reg(t.nodeValue, function (v) { t.nodeValue = v; }); })(n);
                }
                d.querySelectorAll('[aria-label]').forEach(function (el) {
                    if (el.closest('.lang,.lang-m')) return;
                    reg(el.getAttribute('aria-label'), function (v) { el.setAttribute('aria-label', v); });
                });
                reg(d.title, function (v) { d.title = v; });
                var meta = d.querySelector('meta[name="description"]');
                if (meta) reg(meta.content, function (v) { meta.content = v; });

                var box = d.getElementById('lang'), btn = d.getElementById('langBtn');
                var flag = btn.querySelector('use'), code = btn.querySelector('.lang-code');

                function setLang(l, save) {
                    var en = l === 'en';
                    items.forEach(function (it) { it.set(en ? it.o.replace(CORE, function () { return EN[it.k]; }) : it.o); });
                    d.documentElement.lang = l;
                    flag.setAttribute('href', UI[l].flag); code.textContent = UI[l].code; btn.setAttribute('aria-label', UI[l].aria);
                    d.querySelectorAll('[data-lang]').forEach(function (b) {
                        var on = b.getAttribute('data-lang') === l;
                        b.classList.toggle('is-on', on);
                        b.setAttribute(b.hasAttribute('role') ? 'aria-selected' : 'aria-pressed', on ? 'true' : 'false');
                    });
                    if (save) { try { localStorage.setItem(KEY, l); } catch (e) {} }
                }
                function openLang(o) { box.classList.toggle('open', o); btn.setAttribute('aria-expanded', o ? 'true' : 'false'); }

                btn.addEventListener('click', function (e) { e.stopPropagation(); openLang(!box.classList.contains('open')); });
                d.addEventListener('click', function (e) { if (!box.contains(e.target)) openLang(false); });
                d.addEventListener('keydown', function (e) { if (e.key === 'Escape') openLang(false); });
                d.querySelectorAll('[data-lang]').forEach(function (b) {
                    b.addEventListener('click', function () {
                        setLang(b.getAttribute('data-lang'), true);
                        openLang(false);
                        var nav = d.getElementById('nav'), bg = d.getElementById('burger');
                        if (nav) nav.classList.remove('open');
                        if (bg) bg.setAttribute('aria-expanded', 'false');
                    });
                });

                var saved = null; try { saved = localStorage.getItem(KEY); } catch (e) {}
                setLang(saved === 'en' ? 'en' : 'id', false);   // default: Indonesia
            });
            </script>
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
                <button type="button" class="trust-item tr-green" aria-pressed="false"><span class="tr-ico"><svg class="ico"><use href="#i-shield"/></svg></span><span>Aman<br>&amp; Terpercaya</span></button>
                <button type="button" class="trust-item tr-amber" aria-pressed="false"><span class="tr-ico"><svg class="ico"><use href="#i-bolt"/></svg></span><span>Proses Cepat<br>&amp; Mudah</span></button>
                <button type="button" class="trust-item tr-violet" aria-pressed="false"><span class="tr-ico"><svg class="ico"><use href="#i-users"/></svg></span><span>Untuk Peminjam,<br>Petugas &amp; Admin</span></button>
                <button type="button" class="trust-item tr-blue" data-help-open aria-haspopup="dialog"><span class="tr-ico"><svg class="ico"><use href="#i-headset"/></svg></span><span>Pusat Bantuan</span></button>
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
                <div class="card"><span class="tile t-blue"><svg class="ico"><use href="#i-chart"/></svg></span><h3>Laporan &amp; Ekspor</h3><p>Laporan peminjaman dan pengembalian siap dilihat serta diekspor ke Excel kapan pun diperlukan.</p></div>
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
</main>

<footer>
    <div class="container">
        <div class="f-grid">
            <div class="f-brand">
                <a href="#beranda" class="f-logo" aria-label="MediaRent, ke beranda">
                    <span class="brand-icon" aria-hidden="true">M</span>
                    <b>Media<em>Rent</em></b>
                </a>
                <p>Sistem Peminjaman Alat Elektronik dan Multimedia.</p>
            </div>
            <div class="f-col">
                <h4>Navigasi</h4>
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#bantuan" data-help-open="kontak" aria-haspopup="dialog">Kontak</a>
            </div>
            <div class="f-col">
                <h4>Layanan</h4>
                <a href="#alat">Katalog Alat</a>
                <a href="#fitur">Persetujuan Cepat</a>
                <a href="#fitur">Pengingat Pengembalian</a>
                <a href="#fitur">Laporan &amp; Ekspor</a>
            </div>
            <div class="f-col">
                <h4>Pusat Bantuan</h4>
                <a href="#bantuan" data-help-open="masalah" aria-haspopup="dialog">FAQ</a>
                <a href="#bantuan" data-help-open="kontak" aria-haspopup="dialog">Hubungi Admin</a>
                <a href="#bantuan" data-help-open="panduan" aria-haspopup="dialog">Panduan Peminjaman</a>
                <a href="#bantuan" data-help-open="cari" aria-haspopup="dialog">Bantuan &amp; Dukungan</a>
            </div>
            <div class="f-col">
                <h4>Kontak Kami</h4>
                <span class="f-ct"><svg class="ico"><use href="#i-pin"/></svg><span>Jl. Sarilamak Muaro Ketinggian</span></span>
                <a href="tel:083809887630" class="f-ct"><svg class="ico"><use href="#i-phone"/></svg><span>083809887630</span></a>
                <a href="mailto:wwindah@gmail.com" class="f-ct"><svg class="ico"><use href="#i-mail"/></svg><span>wwindah@gmail.com</span></a>
                <span class="f-ct"><svg class="ico"><use href="#i-clock"/></svg><span>Senin - Jumat, 08.00 - 16.00</span></span>
            </div>
        </div>
        <div class="f-bottom">
            <div class="f-legal">
                <span>&copy; {{ date('Y') }} MediaRent.</span>
                <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
                <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
            </div>
            <div class="f-me">
                <a href="{{ route('tentang-saya') }}" class="f-me-link" aria-label="Kenali pembuat MediaRent">Tentang Saya</a>
                <span class="f-sep" aria-hidden="true"></span>
                <a href="https://instagram.com/ri4nnnnnnn_" class="f-soc f-ig" target="_blank" rel="noopener noreferrer" aria-label="Instagram ri4nnnnnnn_"><svg class="ico"><use href="#i-ig"/></svg><span>ri4nnnnnnn_</span></a>
                <a href="https://github.com/alf4ridd" class="f-soc f-gh" target="_blank" rel="noopener noreferrer" aria-label="GitHub alf4ridd"><svg class="ico"><use href="#i-gh"/></svg><span>alf4ridd</span></a>
            </div>
        </div>
    </div>
</footer>

{{-- ============================== PUSAT BANTUAN ============================== --}}
<div class="help" id="help" role="dialog" aria-modal="true" aria-labelledby="helpTitle" aria-hidden="true">
    <div class="help-backdrop" data-help-close></div>
    <div class="help-panel" data-tab="panduan">
        <div class="help-head">
            <span class="help-ico" aria-hidden="true"><svg class="ico"><use href="#i-headset"/></svg></span>
            <div>
                <h2 id="helpTitle">Pusat Bantuan</h2>
                <p>Panduan langkah demi langkah dan solusi untuk kendala yang sering terjadi di MediaRent.</p>
            </div>
            <button type="button" class="help-x" data-help-close aria-label="Tutup pusat bantuan"><svg class="ico"><use href="#i-x"/></svg></button>
        </div>

        <div class="help-tabs" role="tablist">
            <button type="button" class="help-tab is-on" role="tab" data-tab="panduan" aria-selected="true"><svg class="ico"><use href="#i-layers"/></svg>Panduan</button>
            <button type="button" class="help-tab" role="tab" data-tab="masalah" aria-selected="false"><svg class="ico"><use href="#i-shield"/></svg>Masalah &amp; Solusi</button>
            <button type="button" class="help-tab" role="tab" data-tab="kontak" aria-selected="false"><svg class="ico"><use href="#i-headset"/></svg>Hubungi Admin</button>
        </div>

        <div class="help-body">

            {{-- ---------- PANDUAN ---------- --}}
            <section class="help-pane is-on" data-pane="panduan" role="tabpanel">
                <div class="g-flow" aria-label="Alur singkat peminjaman">
                    <b>Alur singkat</b>
                    <span>Masuk</span><i>&rsaquo;</i><span>Verifikasi</span><i>&rsaquo;</i><span>Pilih alat</span><i>&rsaquo;</i><span>Ajukan</span><i>&rsaquo;</i><span>Disetujui</span><i>&rsaquo;</i><span>Kembalikan</span>
                </div>

                <div class="guide-grid">
                    <article class="guide">
                        <div class="g-head">
                            <span class="g-ico"><svg class="ico"><use href="#i-camera"/></svg></span>
                            <div><h3>Cara Meminjam Alat</h3><p>Untuk peminjam, dari masuk sampai alat siap diambil.</p></div>
                            <span class="g-count">6 langkah</span>
                        </div>
                        <ol class="g-steps">
                            <li><span class="g-n"><svg class="ico"><use href="#i-login"/></svg></span><div><b>Masuk ke akun</b><span>Klik tombol Masuk, lalu isi data akun Anda dengan benar.</span></div></li>
                            <li><span class="g-n"><svg class="ico"><use href="#i-shield"/></svg></span><div><b>Lengkapi verifikasi identitas</b><span>Isi data identitas yang diminta dan tunggu admin memeriksanya. Pengajuan baru bisa dibuat setelah akun terverifikasi.</span></div></li>
                            <li><span class="g-n"><svg class="ico"><use href="#i-layers"/></svg></span><div><b>Pilih alat di katalog</b><span>Lihat kategori, stok, dan ketersediaan, lalu pilih alat serta jumlah yang dibutuhkan.</span></div></li>
                            <li><span class="g-n"><svg class="ico"><use href="#i-clock"/></svg></span><div><b>Isi tanggal dan kirim pengajuan</b><span>Tentukan tanggal pinjam dan tanggal kembali, tulis keperluan singkat, lalu kirim.</span></div></li>
                            <li><span class="g-n"><svg class="ico"><use href="#i-users"/></svg></span><div><b>Tunggu persetujuan</b><span>Petugas atau admin memeriksa pengajuan. Pantau statusnya langsung di akun Anda.</span></div></li>
                            <li><span class="g-n"><svg class="ico"><use href="#i-check"/></svg></span><div><b>Ambil alat dan cek kondisinya</b><span>Setelah disetujui, ambil alat sesuai jadwal. Periksa kelengkapan dan kondisinya bersama petugas.</span></div></li>
                        </ol>
                    </article>

                    <article class="guide">
                        <div class="g-head">
                            <span class="g-ico"><svg class="ico"><use href="#i-clock"/></svg></span>
                            <div><h3>Cara Mengembalikan Alat</h3><p>Supaya pengembalian lancar dan bebas denda.</p></div>
                            <span class="g-count">4 langkah</span>
                        </div>
                        <ol class="g-steps">
                            <li><span class="g-n"><svg class="ico"><use href="#i-clock"/></svg></span><div><b>Cek tanggal kembali</b><span>Lihat kalender pengingat di akun Anda agar tidak terlambat.</span></div></li>
                            <li><span class="g-n"><svg class="ico"><use href="#i-plug"/></svg></span><div><b>Siapkan alat dan kelengkapannya</b><span>Kumpulkan alat beserta kabel, baterai, tas, atau aksesori yang ikut dipinjam.</span></div></li>
                            <li><span class="g-n"><svg class="ico"><use href="#i-users"/></svg></span><div><b>Serahkan ke petugas</b><span>Petugas memeriksa kondisi alat dan mencatatnya di sistem.</span></div></li>
                            <li><span class="g-n"><svg class="ico"><use href="#i-check"/></svg></span><div><b>Pastikan status tercatat</b><span>Cek bahwa peminjaman sudah tercatat sebagai dikembalikan. Jika terlambat, denda dihitung otomatis.</span></div></li>
                        </ol>
                        <div class="g-tip"><svg class="ico"><use href="#i-bolt"/></svg><p><b>Tips:</b> ajukan peminjaman minimal sehari sebelum alat dipakai agar ada waktu untuk persetujuan.</p></div>
                    </article>
                </div>
            </section>

            {{-- ---------- MASALAH & SOLUSI ---------- --}}
            <section class="help-pane" data-pane="masalah" role="tabpanel">
                <div class="help-search">
                    <svg class="ico" aria-hidden="true"><use href="#i-search"/></svg>
                    <input type="search" id="helpSearch" placeholder="Cari kendala, misalnya: lupa kata sandi, denda, ditolak" autocomplete="off" aria-label="Cari bantuan">
                </div>

                <div class="acc">

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-login"/></svg></span><span>Saya tidak bisa masuk ke akun</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Kemungkinan penyebab</h5>
                            <p>Email atau kata sandi salah, akun belum aktif, atau koneksi sedang bermasalah.</p>
                            <h5>Solusi</h5>
                            <ol>
                                <li>Pastikan email dan kata sandi diketik dengan benar. Periksa huruf besar-kecil dan matikan Caps Lock.</li>
                                <li>Muat ulang halaman, lalu coba masuk lagi.</li>
                                <li>Jika lupa kata sandi atau akun belum aktif, hubungi admin agar akun diperiksa atau diatur ulang.</li>
                                <li>Coba browser lain atau hapus cache bila halaman masuk terus gagal.</li>
                            </ol>
                        </div></div></div>
                    </div>

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-shield"/></svg></span><span>Verifikasi identitas saya belum disetujui</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Kemungkinan penyebab</h5>
                            <p>Data belum lengkap, berkas kurang jelas, atau admin belum sempat memeriksa karena di luar jam layanan.</p>
                            <h5>Solusi</h5>
                            <ol>
                                <li>Periksa kembali bahwa semua data terisi lengkap dan sesuai identitas asli.</li>
                                <li>Pastikan berkas atau foto yang diunggah terbaca jelas, tidak buram, dan tidak terpotong.</li>
                                <li>Tunggu pemeriksaan pada jam layanan, Senin - Jumat, 08.00 - 16.00.</li>
                                <li>Jika sudah lama belum ada kabar, hubungi admin lewat formulir kontak atau telepon.</li>
                            </ol>
                        </div></div></div>
                    </div>

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-camera"/></svg></span><span>Saya tidak bisa mengajukan peminjaman</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Kemungkinan penyebab</h5>
                            <p>Akun belum terverifikasi, stok alat habis, tanggal belum sesuai, atau ada peminjaman lama yang belum selesai.</p>
                            <h5>Solusi</h5>
                            <ol>
                                <li>Pastikan verifikasi identitas Anda sudah disetujui admin.</li>
                                <li>Cek stok dan ketersediaan alat di katalog.</li>
                                <li>Pastikan tanggal kembali tidak lebih awal dari tanggal pinjam.</li>
                                <li>Jika ada peminjaman atau denda sebelumnya, selesaikan dulu lalu coba lagi.</li>
                            </ol>
                        </div></div></div>
                    </div>

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-users"/></svg></span><span>Pengajuan saya ditolak</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Kemungkinan penyebab</h5>
                            <p>Jadwal bentrok dengan peminjam lain, data kurang lengkap, atau alat sedang dipakai atau dirawat.</p>
                            <h5>Solusi</h5>
                            <ol>
                                <li>Baca alasan penolakan pada status pengajuan Anda.</li>
                                <li>Perbaiki data, lalu ajukan ulang dengan tanggal atau alat yang berbeda.</li>
                                <li>Jika alasannya kurang jelas, tanyakan langsung ke petugas.</li>
                            </ol>
                        </div></div></div>
                    </div>

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-layers"/></svg></span><span>Alat yang saya cari tidak tersedia</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Kemungkinan penyebab</h5>
                            <p>Alat sedang dipinjam orang lain atau sedang dalam perawatan.</p>
                            <h5>Solusi</h5>
                            <ol>
                                <li>Pilih tanggal pinjam yang lain.</li>
                                <li>Pilih alat sejenis yang masih tersedia.</li>
                                <li>Cek lagi secara berkala, karena stok diperbarui saat alat dikembalikan.</li>
                            </ol>
                        </div></div></div>
                    </div>

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-clock"/></svg></span><span>Saya terlambat mengembalikan alat</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Yang perlu diketahui</h5>
                            <p>Keterlambatan membuat denda dihitung otomatis sesuai ketentuan yang berlaku.</p>
                            <h5>Solusi</h5>
                            <ol>
                                <li>Kembalikan alat secepatnya agar denda tidak bertambah.</li>
                                <li>Konfirmasi ke petugas dan tanyakan rincian denda Anda.</li>
                                <li>Jika ada keadaan mendesak, hubungi admin sebelum tanggal kembali.</li>
                                <li>Gunakan kalender pengingat di akun agar tidak terlambat lagi.</li>
                            </ol>
                        </div></div></div>
                    </div>

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-bolt"/></svg></span><span>Alat rusak atau ada yang hilang saat dipinjam</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Solusi</h5>
                            <ol>
                                <li>Jangan memperbaiki alat sendiri.</li>
                                <li>Segera laporkan ke petugas atau admin, sertakan kronologi singkat kejadiannya.</li>
                                <li>Serahkan alat apa adanya saat pengembalian agar kondisinya tercatat dengan benar.</li>
                                <li>Ikuti tindak lanjut dari petugas sesuai ketentuan yang berlaku.</li>
                            </ol>
                        </div></div></div>
                    </div>

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-laptop"/></svg></span><span>Halaman tampil berantakan atau lambat</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Solusi</h5>
                            <ol>
                                <li>Muat ulang halaman (Ctrl + F5 di komputer, atau tarik layar ke bawah di ponsel).</li>
                                <li>Periksa koneksi internet Anda.</li>
                                <li>Perbarui browser ke versi terbaru dan hapus cache.</li>
                                <li>Coba buka lewat browser lain.</li>
                            </ol>
                        </div></div></div>
                    </div>

                    <div class="acc-item">
                        <button type="button" class="acc-q" aria-expanded="false"><span class="q-ico"><svg class="ico"><use href="#i-headset"/></svg></span><span>Pesan saya ke admin belum dibalas</span><svg class="ico chev"><use href="#i-chev"/></svg></button>
                        <div class="acc-a"><div><div class="acc-a-in">
                            <h5>Kemungkinan penyebab</h5>
                            <p>Pesan dikirim di luar jam layanan, atau balasan masuk ke folder spam.</p>
                            <h5>Solusi</h5>
                            <ol>
                                <li>Admin merespons pada jam kerja, Senin - Jumat, 08.00 - 16.00.</li>
                                <li>Periksa email Anda, termasuk folder spam, dan pastikan alamat email yang diisi benar.</li>
                                <li>Untuk urusan mendesak, hubungi langsung lewat telepon 083809887630.</li>
                            </ol>
                        </div></div></div>
                    </div>

                </div>
                <div class="help-empty" id="helpEmpty">
                    <svg class="ico" aria-hidden="true"><use href="#i-search"/></svg>
                    <b>Tidak ada hasil yang cocok</b>
                    <span>Coba kata kunci lain, atau hubungi admin untuk bantuan langsung.</span>
                </div>
            </section>

            {{-- ---------- HUBUNGI ADMIN (formulir) ---------- --}}
            <section class="help-pane" data-pane="kontak" role="tabpanel">
                <div class="k-wrap">

                    {{-- Panduan cara mengisi --}}
                    <aside class="k-guide" aria-label="Cara mengisi formulir">
                        <div class="k-head">
                            <span class="k-ico"><svg class="ico"><use href="#i-mail"/></svg></span>
                            <div><h3>Cara Mengisi Formulir</h3><p>Ikuti 5 langkah singkat agar pesan Anda cepat ditanggapi admin.</p></div>
                        </div>
                        <ol class="k-steps">
                            <li><span class="k-n"><svg class="ico"><use href="#i-users"/></svg></span><div><b>Nama</b><span>Tulis nama lengkap Anda, sesuai nama di akun MediaRent.</span><small class="k-ex"><i>Contoh</i>Budi Santoso</small></div></li>
                            <li><span class="k-n"><svg class="ico"><use href="#i-mail"/></svg></span><div><b>Email</b><span>Gunakan email yang aktif. Balasan admin dikirim ke alamat ini.</span><small class="k-ex"><i>Contoh</i>budi@gmail.com</small></div></li>
                            <li><span class="k-n"><svg class="ico"><use href="#i-light"/></svg></span><div><b>Subjek</b><span>Ringkas inti kendala dalam satu kalimat pendek.</span><small class="k-ex"><i>Contoh</i>Verifikasi identitas belum disetujui</small></div></li>
                            <li><span class="k-n"><svg class="ico"><use href="#i-headset"/></svg></span><div><b>Pesan</b><span>Ceritakan kendala dengan runtut: apa yang terjadi, kapan, dan alat apa yang terkait.</span><small class="k-ex"><i>Contoh</i>Saya mengajukan peminjaman kamera pada 25 Oktober, tetapi statusnya masih menunggu.</small></div></li>
                            <li><span class="k-n"><svg class="ico"><use href="#i-arrow"/></svg></span><div><b>Kirim Pesan</b><span>Periksa kembali isiannya, lalu klik tombol Kirim Pesan. Notifikasi berhasil muncul di atas formulir.</span></div></li>
                        </ol>
                        <div class="k-tip"><svg class="ico"><use href="#i-bolt"/></svg><p><b>Tips:</b> sertakan nama alat, tanggal pinjam, dan kronologi singkat. Jangan menulis kata sandi di dalam pesan.</p></div>
                        <div class="k-note"><svg class="ico"><use href="#i-clock"/></svg><div><b>Jam Layanan</b><span>Senin - Jumat, 08.00 - 16.00</span></div></div>
                    </aside>

                    {{-- Formulir --}}
                    <form class="c-form" method="POST" action="{{ route('kontak.kirim') }}">
                        @csrf
                        @if (session('sukses'))
                            <div class="alert alert-ok">{{ session('sukses') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                        @endif
                        <div class="c-row">
                            <div><label for="k-nama">Nama</label><input id="k-nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required maxlength="100"></div>
                            <div><label for="k-email">Email</label><input id="k-email" type="email" name="email" value="{{ old('email') }}" placeholder="Contoh: budi@gmail.com" required maxlength="150"></div>
                        </div>
                        <div><label for="k-subjek">Subjek</label><input id="k-subjek" name="subjek" value="{{ old('subjek') }}" placeholder="Contoh: Verifikasi identitas belum disetujui" required maxlength="150"></div>
                        <div>
                            <label for="k-pesan">Pesan</label>
                            <textarea id="k-pesan" name="pesan" placeholder="Jelaskan kendala Anda: apa yang terjadi, kapan, dan alat apa yang terkait." required maxlength="2000">{{ old('pesan') }}</textarea>
                            <small class="k-count"><span id="kCount">0</span> / 2000 karakter</small>
                        </div>
                        <input class="c-hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <button type="submit" class="btn-login">Kirim Pesan <svg class="ico"><use href="#i-arrow"/></svg></button>
                    </form>

                </div>
            </section>
        </div>

        <div class="help-foot">
            <span>Belum menemukan jawaban? <b>Admin siap membantu.</b></span>
            <button type="button" class="btn-login" data-help-tab="kontak">Hubungi Admin <svg class="ico"><use href="#i-arrow"/></svg></button>
        </div>
    </div>
</div>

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

    // Fitur di banner: riak warna + pop + ikon berputar saat diklik, klik lagi untuk menonaktifkan
    d.querySelectorAll('.trust-item').forEach(function (b) {
        b.addEventListener('click', function (e) {
            var r = b.getBoundingClientRect(), size = Math.max(r.width, r.height) * 2.2;
            var cx = e.detail === 0 ? r.width / 2 : e.clientX - r.left;
            var cy = e.detail === 0 ? r.height / 2 : e.clientY - r.top;
            var s = d.createElement('span');
            s.className = 'tr-rip';
            s.style.cssText = 'width:' + size + 'px;height:' + size + 'px;left:' + (cx - size / 2) + 'px;top:' + (cy - size / 2) + 'px';
            b.appendChild(s);
            setTimeout(function () { if (s.parentNode) s.parentNode.removeChild(s); }, 750);
            b.classList.remove('fx'); void b.offsetWidth; b.classList.add('fx');
            if (b.hasAttribute('data-help-open')) return;
            var on = b.classList.toggle('on');
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
    });

    // Riak pada tombol Masuk / Kirim Pesan saat diklik
    if (!reduce) {
        d.addEventListener('pointerdown', function (e) {
            var t = e.target.closest ? e.target.closest('.btn-login') : null;
            if (!t) return;
            var r = t.getBoundingClientRect(), size = Math.max(r.width, r.height) * 2;
            var s = d.createElement('span');
            s.className = 'rip';
            s.style.cssText = 'width:' + size + 'px;height:' + size + 'px;left:' + (e.clientX - r.left - size / 2) + 'px;top:' + (e.clientY - r.top - size / 2) + 'px';
            t.appendChild(s);
            setTimeout(function () { if (s.parentNode) s.parentNode.removeChild(s); }, 650);
        });
    }

    // Sorotan cahaya mengikuti kursor di kartu (hanya perangkat dengan mouse)
    if (!reduce && w.matchMedia && w.matchMedia('(hover: hover)').matches) {
        d.addEventListener('pointermove', function (e) {
            var c = e.target.closest ? e.target.closest('.card, .tool') : null;
            if (!c) return;
            var r = c.getBoundingClientRect();
            c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            c.style.setProperty('--my', (e.clientY - r.top) + 'px');
        }, { passive: true });
    }

    // Tombol kirim pesan: tampilkan animasi memproses
    var form = d.querySelector('.c-form');
    if (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('.btn-login');
            if (btn) btn.classList.add('loading');
        });
    }

    var links = [].slice.call(d.querySelectorAll('.nav-links a[href^="#"]'));
    var secs = links.map(function (a) { return d.querySelector(a.getAttribute('href')); });
    function onScroll() {
        var y = w.pageYOffset, h = d.documentElement.scrollHeight - w.innerHeight;
        nav.classList.toggle('scrolled', y > 20);
        toTop.classList.toggle('show', y > 600);
        prog.style.setProperty('--p', h > 0 ? (y / h).toFixed(4) : 0);
        var cur = 0;
        secs.forEach(function (s, i) { if (s && s.getBoundingClientRect().top <= 130) cur = i; });
        links.forEach(function (a, i) { a.classList.toggle('active', i === cur); });
    }
    w.addEventListener('scroll', onScroll, { passive: true });
    w.addEventListener('resize', onScroll);
    onScroll();

    var groups = ['.strip-item', '.about > div', '.center', '.checks li', '.about-stat', '.tool', '.card', '.steps', '.step'];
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
})();
</script>

<script>
/* Pusat Bantuan: buka/tutup, tab, akordeon, pencarian */
(function () {
    var d = document, root = d.documentElement;
    var help = d.getElementById('help');
    if (!help) return;

    var panel = help.querySelector('.help-panel');
    var body = help.querySelector('.help-body');
    var closeBtn = help.querySelector('.help-x');
    var tabs = [].slice.call(help.querySelectorAll('.help-tab'));
    var panes = [].slice.call(help.querySelectorAll('.help-pane'));
    var accs = [].slice.call(help.querySelectorAll('.acc-item'));
    var search = d.getElementById('helpSearch');
    var empty = d.getElementById('helpEmpty');
    var lastFocus = null;

    function setTab(name) {
        tabs.forEach(function (t) {
            var on = t.getAttribute('data-tab') === name;
            t.classList.toggle('is-on', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panes.forEach(function (p) { p.classList.toggle('is-on', p.getAttribute('data-pane') === name); });
        panel.setAttribute('data-tab', name);
        if (body) body.scrollTop = 0;
    }
    function openHelp(tab, focusSearch) {
        var nv = d.getElementById('nav'), bg = d.getElementById('burger');
        if (nv) nv.classList.remove('open');
        if (bg) bg.setAttribute('aria-expanded', 'false');
        lastFocus = d.activeElement;
        setTab(tab || 'panduan');
        help.classList.add('open');
        help.setAttribute('aria-hidden', 'false');
        root.classList.add('help-open');
        setTimeout(function () {
            var target = (focusSearch && search) ? search : closeBtn;
            if (target) target.focus();
        }, 80);
    }
    function closeHelp(restoreFocus) {
        help.classList.remove('open');
        help.setAttribute('aria-hidden', 'true');
        root.classList.remove('help-open');
        if (restoreFocus !== false && lastFocus && lastFocus.focus) { try { lastFocus.focus(); } catch (e) {} }
    }

    // Pembuka: nav, footer, dan tombol banner
    d.querySelectorAll('[data-help-open]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            var t = el.getAttribute('data-help-open');
            if (t === 'cari') openHelp('masalah', true);
            else openHelp(t || 'panduan');
        });
    });
    // Penutup: latar gelap dan tombol silang
    help.querySelectorAll('[data-help-close]').forEach(function (el) {
        el.addEventListener('click', function () { closeHelp(); });
    });
    // Tombol pindah tab (mis. "Hubungi Admin" di bawah)
    help.querySelectorAll('[data-help-tab]').forEach(function (el) {
        el.addEventListener('click', function () { setTab(el.getAttribute('data-help-tab')); });
    });

    tabs.forEach(function (t) {
        t.addEventListener('click', function () { setTab(t.getAttribute('data-tab')); });
    });

    // Akordeon: satu jawaban terbuka pada satu waktu
    accs.forEach(function (item) {
        var q = item.querySelector('.acc-q');
        q.addEventListener('click', function () {
            var willOpen = !item.classList.contains('open');
            accs.forEach(function (o) {
                o.classList.remove('open');
                o.querySelector('.acc-q').setAttribute('aria-expanded', 'false');
            });
            if (willOpen) {
                item.classList.add('open');
                q.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // Pencarian: saring daftar masalah
    if (search) {
        search.addEventListener('input', function () {
            var q = search.value.trim().toLowerCase();
            var shown = 0;
            accs.forEach(function (item) {
                var hit = !q || item.textContent.toLowerCase().indexOf(q) !== -1;
                item.style.display = hit ? '' : 'none';
                if (hit) shown++;
            });
            if (empty) empty.style.display = (q && shown === 0) ? 'block' : 'none';
        });
    }

    // Keyboard: Esc menutup, Tab tetap berada di dalam jendela
    d.addEventListener('keydown', function (e) {
        if (!help.classList.contains('open')) return;
        if (e.key === 'Escape') { closeHelp(); return; }
        if (e.key !== 'Tab') return;
        var f = [].slice.call(panel.querySelectorAll('button, a[href], input, textarea')).filter(function (el) { return el.offsetParent !== null && el.tabIndex >= 0; });
        if (!f.length) return;
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && d.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && d.activeElement === last) { e.preventDefault(); first.focus(); }
    });

    // Setelah formulir dikirim (sukses/error), buka lagi tab Hubungi Admin agar pesannya terlihat
    if (help.querySelector('.alert')) openHelp('kontak');
    // Tautan langsung: #bantuan membuka Pusat Bantuan, #kontak membuka formulir
    else if (location.hash === '#bantuan') openHelp('panduan');
    else if (location.hash === '#kontak') openHelp('kontak');
})();
</script>

<script>
/* Penghitung karakter kolom Pesan */
(function () {
    var t = document.getElementById('k-pesan'), c = document.getElementById('kCount');
    if (!t || !c) return;
    function u() { c.textContent = t.value.length; }
    t.addEventListener('input', u); u();
})();
</script>

</body>
</html>