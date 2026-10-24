<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Saya - MediaRent</title>
    <meta name="description" content="Kenali pembuat dan pengelola MediaRent, sistem peminjaman alat elektronik dan multimedia.">
    <meta name="theme-color" content="#080D18">
    <meta name="color-scheme" content="dark">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #080D18;          /* background utama */
            --bg-2: #0B1220;        /* background section */
            --card: #101A2B;        /* card */
            --line: #1D2D45;        /* border tipis */
            --line-2: #26364D;      /* border tombol */
            --title: #F1F5F9;       /* judul */
            --text: #94A3B8;        /* deskripsi */
            --accent: #3B82F6;      /* aksen utama */
            --accent-h: #60A5FA;    /* aksen hover */
            --btn: #2563EB;         /* tombol solid */
            --ease: cubic-bezier(.2, .7, .2, 1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; background: var(--bg); }
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--text); line-height: 1.6; min-height: 100vh;
            display: flex; flex-direction: column; overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            background:
                radial-gradient(720px 460px at 88% -6%, rgba(59,130,246,.13), transparent 70%),
                radial-gradient(620px 420px at -8% 58%, rgba(37,99,235,.08), transparent 70%),
                linear-gradient(180deg, var(--bg) 0%, var(--bg-2) 100%);
            background-attachment: fixed;
        }
        /* Tekstur garis sangat tipis, memudar ke bawah */
        body::before {
            content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(148,163,184,.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,.045) 1px, transparent 1px);
            background-size: 64px 64px;
            -webkit-mask-image: radial-gradient(ellipse 80% 55% at 50% 0, #000, transparent 75%);
            mask-image: radial-gradient(ellipse 80% 55% at 50% 0, #000, transparent 75%);
        }
        .topbar, main, footer { position: relative; z-index: 1; }
        a { color: inherit; text-decoration: none; }
        :focus-visible { outline: 2px solid var(--accent-h); outline-offset: 3px; }
        .ico { width: 1em; height: 1em; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .wrap { width: 100%; max-width: 920px; margin: 0 auto; padding: 0 28px; }

        /* Animasi masuk (tanpa JS) */
        .fade { opacity: 0; transform: translateY(16px); animation: up .8s var(--ease) forwards; animation-delay: var(--d, 0ms); }
        @keyframes up { to { opacity: 1; transform: none; } }

        /* Bilah atas minimal: BUKAN navbar landing page */
        .topbar { padding: 22px 0; }
        .topbar .wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .back { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px 9px 12px; border-radius: 999px; border: 1px solid var(--line-2); background: transparent; color: #E2E8F0; font-size: 13.5px; font-weight: 600; transition: transform .3s var(--ease), border-color .3s, background .3s, color .3s; }
        .back .ico { font-size: 16px; transition: transform .3s var(--ease); }
        .back:hover { border-color: var(--accent); background: rgba(59,130,246,.07); color: var(--title); }
        .back:hover .ico { transform: translateX(-4px); }
        .stamp { font-size: 12px; font-weight: 600; letter-spacing: 1.6px; text-transform: uppercase; color: #64748B; }

        /* Profil */
        .profile { display: grid; grid-template-columns: 280px 1fr; gap: 56px; align-items: center; padding: 36px 0 60px; }
        .portrait { position: relative; }
        .photo { position: relative; aspect-ratio: 4 / 5; border-radius: 140px 140px 28px 28px; overflow: hidden; background: var(--bg-2); border: 1px solid rgba(59,130,246,.35); box-shadow: 0 28px 56px rgba(0,0,0,.5), 0 0 0 7px rgba(59,130,246,.05); display: grid; place-items: center; }
        .photo img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 18%; display: block; }
        .photo::after { content: ''; position: absolute; inset: 0; pointer-events: none; background: linear-gradient(180deg, transparent 62%, rgba(8,13,24,.38)); }
        .tag { position: absolute; right: -14px; bottom: 26px; padding: 9px 16px; border-radius: 12px; background: var(--card); border: 1px solid rgba(59,130,246,.4); color: var(--title); font-size: 12.5px; font-weight: 600; box-shadow: 0 12px 26px rgba(0,0,0,.4); }
        .eyebrow { display: inline-flex; align-items: center; gap: 10px; font-size: 12.5px; font-weight: 700; letter-spacing: 1.6px; text-transform: uppercase; color: var(--accent); margin-bottom: 16px; }
        .eyebrow::before { content: ''; width: 22px; height: 1px; background: var(--accent); }
        h1 { font-weight: 800; font-size: clamp(34px, 5.2vw, 56px); line-height: 1.07; letter-spacing: -1.6px; color: var(--title); }
        h1 em { font-style: normal; color: var(--accent-h); }
        .role { margin: 14px 0 18px; font-size: 16px; font-weight: 600; color: #CBD5E1; }
        .bio { max-width: 580px; font-size: 16px; color: var(--text); line-height: 1.85; }

        /* Bagian bernomor */
        .block { padding: 8px 0 60px; }
        .block h2 { font-weight: 800; font-size: clamp(24px, 3.2vw, 32px); letter-spacing: -.8px; color: var(--title); margin-bottom: 24px; }
        .story { display: grid; gap: 14px; }
        .row { display: grid; grid-template-columns: 64px 1fr; gap: 18px; padding: 26px 28px; border-radius: 18px; background: var(--card); border: 1px solid var(--line); transition: transform .35s var(--ease), border-color .3s, box-shadow .35s var(--ease); }
        .row:hover { transform: translateY(-3px); border-color: var(--accent); box-shadow: 0 18px 36px rgba(0,0,0,.32); }
        .num { font-weight: 800; font-size: 32px; line-height: 1.1; letter-spacing: -1px; color: var(--accent); }
        .row h3 { font-size: 17px; font-weight: 700; color: var(--title); margin-bottom: 6px; }
        .row p { font-size: 15px; color: var(--text); line-height: 1.8; }

        .chips { display: flex; flex-wrap: wrap; gap: 10px; }
        .chips span { padding: 9px 18px; border-radius: 999px; background: var(--bg-2); border: 1px solid var(--line); color: var(--title); font-size: 14px; font-weight: 600; transition: border-color .3s, transform .3s var(--ease), background .3s; }
        .chips span:hover { border-color: var(--accent); background: rgba(59,130,246,.08); transform: translateY(-2px); }

        /* Tautan kontak */
        .links { display: grid; gap: 12px; }
        .link { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 24px; border-radius: 18px; background: var(--card); border: 1px solid var(--line); transition: transform .3s var(--ease), border-color .3s, box-shadow .3s; }
        .link:hover { transform: translateY(-2px); border-color: var(--accent); box-shadow: 0 14px 30px rgba(0,0,0,.3); }
        .link b { display: block; font-size: 15px; color: var(--title); }
        .link small { color: var(--text); font-size: 13px; word-break: break-all; }
        .link .ico { flex: none; font-size: 20px; color: var(--accent); transition: transform .3s var(--ease), color .3s; }
        .link:hover .ico { transform: translate(3px, -3px); color: var(--accent-h); }

        /* Penutup (CTA) */
        .closing { position: relative; overflow: hidden; margin: 8px 0 68px; padding: 48px 36px; border-radius: 26px; text-align: center; background: #0F1A2E; border: 1px solid var(--line); }
        .closing::before { content: ''; position: absolute; left: 50%; top: -120px; width: 420px; height: 260px; transform: translateX(-50%); background: radial-gradient(closest-side, rgba(59,130,246,.16), transparent); pointer-events: none; }
        .closing p { position: relative; font-weight: 800; font-size: clamp(21px, 3vw, 28px); line-height: 1.3; letter-spacing: -.5px; color: var(--title); max-width: 520px; margin: 0 auto 24px; }
        .go { position: relative; display: inline-flex; align-items: center; gap: 9px; padding: 13px 26px; border-radius: 12px; background: var(--btn); color: #fff; font-weight: 600; font-size: 14.5px; box-shadow: 0 10px 24px rgba(37,99,235,.25); transition: transform .3s var(--ease), background .3s, box-shadow .3s; }
        .go:hover { background: var(--accent); transform: translateY(-2px); box-shadow: 0 14px 30px rgba(37,99,235,.35); }
        .go .ico { font-size: 17px; transition: transform .3s var(--ease); }
        .go:hover .ico { transform: translateX(4px); }

        footer { margin-top: auto; padding: 26px 0 34px; background: var(--bg); border-top: 1px solid var(--line); text-align: center; font-size: 13px; color: #64748B; }

        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition-duration: .01ms !important; } .fade { opacity: 1; transform: none; } }

        @media (max-width: 860px) {
            .profile { grid-template-columns: 240px 1fr; gap: 36px; }
        }
        @media (max-width: 760px) {
            .wrap { padding: 0 20px; }
            .profile { grid-template-columns: 1fr; gap: 34px; padding-top: 16px; }
            .portrait { max-width: 250px; }
            .stamp { display: none; }
            .row { grid-template-columns: 48px 1fr; gap: 12px; padding: 22px 20px; }
            .num { font-size: 26px; }
            .link { padding: 16px 18px; }
            .closing { padding: 38px 22px; }
        }
    </style>
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="i-back" viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></symbol>
        <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
        <symbol id="i-out" viewBox="0 0 24 24"><path d="M7 17L17 7M8 7h9v9"/></symbol>
    </defs>
</svg>

<div class="topbar">
    <div class="wrap">
        <a href="{{ url('/') }}" class="back"><svg class="ico"><use href="#i-back"/></svg> Kembali ke MediaRent</a>
        <span class="stamp">Di balik layar</span>
    </div>
</div>

<main class="wrap">
    <section class="profile">
        <div class="portrait fade">
            <div class="photo">
                {{-- Foto: simpan di public/images/foto-saya.jpg --}}
                <img src="{{ asset('images/foto-saya.jpg') }}" alt="Foto profil pembuat MediaRent" width="900" height="1350" fetchpriority="high">
            </div>
            <span class="tag">Pembuat MediaRent</span>
        </div>
        <div>
            <span class="eyebrow fade" style="--d:80ms">Tentang Saya</span>
            <h1 class="fade" style="--d:140ms">Halo, saya <em>alfarid fefrian</em></h1>
            <div class="role fade" style="--d:200ms">Siswa RPL SMKN 4 Payakumbuh &amp; Pengembang MediaRent</div>
            <p class="bio fade" style="--d:260ms">Saya merupakan siswa SMKN 4 Payakumbuh jurusan Rekayasa Perangkat Lunak (RPL) yang memiliki minat di bidang teknologi informasi, khususnya pengembangan website dan perangkat lunak. Saya memiliki pengetahuan dasar dalam pemrograman, pengembangan website, serta pengelolaan database. Saya adalah pribadi yang disiplin, bertanggung jawab, teliti, dan memiliki semangat belajar yang tinggi. Saya terus berusaha mengembangkan kemampuan serta menambah pengalaman dalam membangun aplikasi yang bermanfaat, mudah digunakan, dan dapat membantu menyelesaikan kebutuhan pengguna.</p>
        </div>
    </section>

    <section class="block fade" style="--d:320ms">
        <h2>Cerita singkat</h2>
        <div class="story">
            <div class="row">
                <span class="num">01</span>
                <div><h3>Kenapa MediaRent dibuat</h3><p>MediaRent dibuat untuk mempermudah proses peminjaman dan pengembalian alat elektronik serta multimedia di sekolah. Sistem ini hadir sebagai solusi untuk mengatasi pencatatan manual yang berisiko menimbulkan kesalahan, kehilangan data, dan kesulitan dalam memantau status peminjaman.</p></div>
            </div>
            <div class="row">
                <span class="num">02</span>
                <div><h3>Untuk siapa</h3><p>MediaRent ditujukan untuk siswa atau pengguna yang ingin meminjam alat, petugas yang mengelola proses peminjaman dan pengembalian, serta admin yang bertanggung jawab mengelola data peralatan, pengguna, dan laporan.</p></div>
            </div>
            <div class="row">
                <span class="num">03</span>
                <div><h3>Yang ingin dicapai</h3><p>MediaRent bertujuan menciptakan proses peminjaman yang lebih mudah, cepat, dan terorganisir. Dengan sistem ini, data peminjaman dan pengembalian dapat dikelola secara terstruktur, ketersediaan stok lebih mudah dipantau, serta aktivitas peminjaman dapat tercatat dengan jelas.</p></div>
            </div>
        </div>
    </section>

    <section class="block fade" style="--d:380ms">
        <h2>Dibangun dengan</h2>
        <div class="chips"><span>Laravel</span><span>PHP</span><span>MySQL</span><span>Blade</span><span>UI/UX</span></div>
    </section>

    <section class="block fade" style="--d:440ms">
        <h2>Mari terhubung</h2>
        <div class="links">
            <a class="link" href="mailto:wwindah400@gmail.com"><div><b>Email</b><small>wwindah400@gmail.com</small></div><svg class="ico"><use href="#i-out"/></svg></a>
            <a class="link" href="https://github.com/alf4ridd" target="_blank" rel="noopener"><div><b>GitHub</b><small>github.com/alf4ridd</small></div><svg class="ico"><use href="#i-out"/></svg></a>
            <a class="link" href="https://instagram.com/ri4nnnnnnn_" target="_blank" rel="noopener"><div><b>Instagram</b><small>@ri4nnnnnnn_</small></div><svg class="ico"><use href="#i-out"/></svg></a>
        </div>
    </section>

    <section class="closing fade" style="--d:500ms">
        <p>Ada pertanyaan atau saran untuk MediaRent?</p>
        <a href="{{ url('/') }}#kontak" class="go">Kirim pesan ke admin <svg class="ico"><use href="#i-arrow"/></svg></a>
    </section>
</main>

<footer>
    &copy; {{ date('Y') }} MediaRent. Sistem Peminjaman Alat Elektronik dan Multimedia.
</footer>

</body>
</html>