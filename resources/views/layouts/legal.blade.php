<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title') - MediaRent</title>
    <meta name="description" content="@yield('description')">
    <meta name="theme-color" content="#FFFFFF">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js');</script>
    <style>
        :root {
            --hh:108px;
            --blue:#2563EB; --blue-d:#1D4ED8; --sky:#60A5FA; --ice:#EAF2FF; --soft:#F8FAFD;
            --navy:#0A1F49; --ink:#202124; --text:#3C4043; --muted:#5F6368; --line:#DADCE0;
            --ease:cubic-bezier(.2,.7,.2,1);
        }
        * { box-sizing:border-box; margin:0; padding:0; }
        html { scroll-behavior:smooth; }
        body { font-family:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',sans-serif; color:var(--text); -webkit-font-smoothing:antialiased; min-height:100vh; display:flex; flex-direction:column; overflow-x:hidden;
            background-color:#E6EFFE;
            background-image:
                radial-gradient(900px 560px at 100% 18%, rgba(37,99,235,.22), transparent 68%),
                radial-gradient(820px 600px at 0% 55%, rgba(96,165,250,.26), transparent 68%),
                radial-gradient(700px 500px at 85% 92%, rgba(59,130,246,.18), transparent 70%),
                linear-gradient(180deg,#EEF4FF 0%,#E2ECFF 45%,#EAF2FF 100%); }
        body::before { content:''; position:fixed; inset:0; z-index:-2; pointer-events:none; background-image:radial-gradient(rgba(29,78,216,.22) 1.2px,transparent 1.6px); background-size:26px 26px; -webkit-mask-image:linear-gradient(180deg,#000 0%,transparent 85%); mask-image:linear-gradient(180deg,#000 0%,transparent 85%); }

        /* ---------- Bentuk kaca melayang di latar ---------- */
        .bg-deco { position:fixed; inset:0; z-index:-1; pointer-events:none; overflow:hidden; }
        .bg-deco i { position:absolute; background:linear-gradient(145deg,rgba(147,197,253,.85),rgba(37,99,235,.5) 58%,rgba(29,78,216,.42)); border:1.5px solid rgba(255,255,255,.85); box-shadow:inset 10px 10px 28px rgba(255,255,255,.65),inset -16px -18px 40px rgba(30,58,138,.35),0 26px 56px rgba(30,64,175,.22); animation:orb 14s ease-in-out infinite alternate; }
        .bg-deco i:nth-child(1) { left:-120px; top:38%; width:250px; height:320px; border-radius:46% 54% 58% 42% / 52% 40% 60% 48%; transform:rotate(-22deg); }
        .bg-deco i:nth-child(2) { right:-110px; top:52%; width:230px; height:290px; border-radius:52% 48% 40% 60% / 46% 58% 42% 54%; transform:rotate(24deg); animation-duration:18s; }
        .bg-deco i:nth-child(3) { right:12%; top:-90px; width:200px; height:150px; border-radius:58% 42% 50% 50% / 44% 54% 46% 56%; transform:rotate(12deg); animation-duration:16s; opacity:.7; }
        @keyframes orb { from { translate:0 0; } to { translate:0 -24px; } }
        a { color:inherit; text-decoration:none; }
        button { font:inherit; }
        :focus-visible { outline:2px solid var(--blue); outline-offset:3px; border-radius:6px; }
        .container { width:100%; max-width:1120px; margin:0 auto; padding:0 28px; }
        .ico { width:1em; height:1em; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

        /* ---------- Bar progres baca ---------- */
        .rp { position:fixed; top:0; left:0; right:0; height:3px; z-index:100; transform-origin:left; transform:scaleX(var(--p,0)); background:linear-gradient(90deg,#2563EB,#60A5FA); pointer-events:none; }

        /* ---------- Header + tab ---------- */
        .gh { position:sticky; top:0; z-index:60; background:rgba(255,255,255,.93); -webkit-backdrop-filter:blur(14px); backdrop-filter:blur(14px); border-bottom:1px solid var(--line); }
        .gh-top { display:flex; align-items:center; justify-content:space-between; gap:16px; height:60px; }
        .gh-l { display:flex; align-items:center; gap:14px; min-width:0; }
        .brand { display:flex; align-items:center; gap:10px; flex:none; }
        .brand-icon { width:36px; height:36px; border-radius:11px; display:grid; place-items:center; font-size:19px; font-weight:800; color:#fff; background:linear-gradient(145deg,#3B82F6,#2563EB); box-shadow:0 6px 16px rgba(37,99,235,.35); transition:transform .35s var(--ease); }
        .brand:hover .brand-icon { transform:rotate(-8deg) scale(1.08); }
        .brand b { font-size:20px; font-weight:800; letter-spacing:-.3px; color:var(--navy); }
        .brand b em { font-style:normal; color:var(--blue); }
        .gh-sep { width:1px; height:22px; background:var(--line); }
        .gh-name { font-size:15px; font-weight:600; color:var(--muted); white-space:nowrap; }
        .gh-r { display:flex; align-items:center; gap:6px; }
        .gh-r > a:not(.btn) { padding:9px 14px; font-size:14px; font-weight:600; color:var(--muted); border-radius:999px; transition:background .2s,color .2s; }
        .gh-r > a:not(.btn):hover { background:var(--soft); color:var(--ink); }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 22px; font-size:14px; font-weight:700; color:#fff; border:0; border-radius:999px; cursor:pointer; background:linear-gradient(90deg,#2563EB,#3B82F6); box-shadow:0 8px 20px rgba(37,99,235,.3); transition:transform .3s var(--ease),box-shadow .3s; }
        .btn:hover { transform:translateY(-2px); box-shadow:0 12px 26px rgba(37,99,235,.42); }
        .btn:active { transform:scale(.97); }
        .btn-ghost { color:var(--blue); background:#fff; border:1px solid var(--line); box-shadow:none; }
        .btn-ghost:hover { border-color:#93B8F5; background:var(--ice); box-shadow:none; }
        .gh-r .btn { padding:9px 22px; }

        .gh-tabs { display:flex; gap:2px; height:48px; overflow-x:auto; scrollbar-width:none; }
        .gh-tabs::-webkit-scrollbar { display:none; }
        .gh-tabs a { position:relative; flex:none; display:flex; align-items:center; padding:0 18px; font-size:14px; font-weight:600; color:var(--muted); border-radius:10px 10px 0 0; transition:color .2s,background .2s; }
        .gh-tabs a::after { content:''; position:absolute; left:12px; right:12px; bottom:0; height:3px; border-radius:3px 3px 0 0; background:var(--blue); transform:scaleX(0); transition:transform .45s var(--ease); }
        .gh-tabs a:hover { background:var(--soft); color:var(--ink); }
        .gh-tabs a.on { color:var(--blue); }
        .gh-tabs a.on::after { transform:scaleX(1); }

        /* ---------- Hero ---------- */
        .hero { position:relative; overflow:hidden; background:linear-gradient(180deg,rgba(234,242,255,.95) 0%,rgba(234,242,255,.55) 70%,rgba(234,242,255,0) 100%); border-bottom:0; }
        .hero::before { content:''; position:absolute; right:-110px; top:-150px; width:470px; height:470px; border-radius:50%; background:radial-gradient(circle at 32% 32%,rgba(96,165,250,.42),rgba(37,99,235,.10) 58%,transparent 70%); animation:drift 12s ease-in-out infinite alternate; pointer-events:none; }
        .hero::after { content:''; position:absolute; left:-90px; bottom:-170px; width:340px; height:340px; border-radius:42%; border:1.5px solid rgba(37,99,235,.14); transform:rotate(24deg); animation:spin 40s linear infinite; pointer-events:none; }
        @keyframes drift { from { transform:translate(0,0) scale(1); } to { transform:translate(-34px,26px) scale(1.06); } }
        @keyframes spin { to { transform:rotate(384deg); } }
        .hero-in { position:relative; z-index:1; padding:40px 0 38px; max-width:760px; }
        .crumb { display:flex; flex-wrap:wrap; align-items:center; gap:8px; font-size:13px; color:var(--muted); }
        .crumb a:hover { color:var(--blue); }
        .crumb b { color:var(--ink); font-weight:700; }
        .hero h1 { margin-top:18px; font-size:clamp(34px,5vw,54px); font-weight:800; line-height:1.08; letter-spacing:-1.4px; color:var(--navy); }
        .hero p { margin-top:14px; max-width:620px; font-size:17px; line-height:1.7; color:var(--muted); }
        .hero-meta { display:flex; flex-wrap:wrap; align-items:center; gap:12px; margin-top:24px; }
        .chip { display:inline-flex; align-items:center; gap:8px; padding:9px 16px; font-size:13px; font-weight:600; color:var(--blue-d); background:#fff; border:1px solid #CFE0FB; border-radius:999px; }
        .chip .ico { font-size:15px; }
        .hero .crumb, .hero h1, .hero p, .hero-meta { animation:rise .8s var(--ease) both; }
        .hero h1 { animation-delay:.1s; } .hero p { animation-delay:.22s; } .hero-meta { animation-delay:.34s; }
        @keyframes rise { from { opacity:0; transform:translateY(22px); } to { opacity:1; transform:none; } }

        /* ---------- Daftar isi (ponsel) ---------- */
        .toc-m { display:none; position:sticky; top:var(--hh); z-index:40; margin:0 -28px; padding:0 28px; background:rgba(255,255,255,.95); -webkit-backdrop-filter:blur(12px); backdrop-filter:blur(12px); border-bottom:1px solid var(--line); }
        .toc-m > button { width:100%; display:flex; align-items:center; gap:10px; padding:12px 0; text-align:left; background:none; border:0; cursor:pointer; color:var(--ink); }
        .toc-m .lbl { flex:none; font-size:11.5px; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:var(--blue); }
        .toc-m .cur { flex:1; min-width:0; font-size:14px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .toc-m .chev { flex:none; font-size:18px; color:var(--muted); transition:transform .35s var(--ease); }
        .toc-m.open .chev { transform:rotate(180deg); }
        .toc-m .panel { position:absolute; left:0; right:0; top:100%; max-height:min(60vh,440px); overflow-y:auto; padding:8px 20px 14px; background:#fff; border-bottom:1px solid var(--line); box-shadow:0 20px 40px rgba(10,31,73,.14); opacity:0; visibility:hidden; transform:translateY(-8px); transition:opacity .25s,transform .35s var(--ease),visibility .25s; }
        .toc-m.open .panel { opacity:1; visibility:visible; transform:none; }
        .toc-m ol { list-style:none; display:grid; gap:2px; }

        /* ---------- Isi ---------- */
        .l-main { display:grid; grid-template-columns:250px minmax(0,1fr); gap:40px; align-items:start; padding:34px 0 72px; }
        .l-toc { position:sticky; top:calc(var(--hh) + 24px); max-height:calc(100vh - var(--hh) - 48px); overflow-y:auto; scrollbar-width:none; padding:20px 14px 16px 18px; background:rgba(255,255,255,.82); -webkit-backdrop-filter:blur(12px); backdrop-filter:blur(12px); border:1px solid #fff; border-radius:22px; box-shadow:0 16px 40px rgba(30,64,175,.12); }
        .l-toc::-webkit-scrollbar { display:none; }
        .l-toc h2 { margin-bottom:14px; font-size:11.5px; font-weight:800; letter-spacing:1.3px; text-transform:uppercase; color:var(--muted); }
        .toc-wrap { position:relative; border-left:2px solid #E8EAED; }
        .toc-ind { position:absolute; left:-2px; top:0; width:2px; height:0; border-radius:2px; background:var(--blue); transition:transform .45s var(--ease),height .45s var(--ease); }
        .l-toc ol { list-style:none; }
        .l-toc a, .toc-m a { display:flex; align-items:flex-start; gap:10px; padding:8px 12px 8px 16px; font-size:13.5px; font-weight:500; line-height:1.4; color:var(--muted); transition:color .2s,background .2s,transform .25s var(--ease); }
        .toc-m a { padding:11px 8px; border-radius:10px; }
        .l-toc a:hover, .toc-m a:hover { color:var(--ink); background:var(--soft); }
        .l-toc a:hover { transform:translateX(2px); }
        .l-toc a .n, .toc-m a .n { flex:none; min-width:18px; font-size:12px; font-weight:700; color:#9AA0A6; transition:color .2s; }
        .l-toc a.on, .toc-m a.on { color:var(--blue); font-weight:700; }
        .l-toc a.on .n, .toc-m a.on .n { color:var(--blue); }
        .toc-m a.on { background:var(--ice); }

        .l-doc { max-width:760px; padding:6px 40px 34px; background:rgba(255,255,255,.93); border:1px solid #fff; border-radius:28px; box-shadow:0 24px 60px rgba(30,64,175,.16), inset 0 1px 0 #fff; }

        .l-intro { position:relative; padding:22px 26px; font-size:16px; line-height:1.75; color:var(--navy); background:#EEF4FF; border-radius:18px; overflow:hidden; }
        .l-intro::before { content:'Ringkasan'; display:block; margin-bottom:8px; font-size:11.5px; font-weight:800; letter-spacing:1.3px; text-transform:uppercase; color:var(--blue); }
        .l-intro::after { content:''; position:absolute; right:-40px; top:-40px; width:140px; height:140px; border-radius:50%; background:radial-gradient(circle,rgba(96,165,250,.35),transparent 70%); pointer-events:none; }

        .l-sec { scroll-margin-top:calc(var(--hh) + 24px); padding:38px 0; border-bottom:1px solid var(--line); }
        .l-sec:last-of-type { border-bottom:0; }
        .l-sec h2 { display:flex; align-items:center; gap:14px; margin-bottom:16px; font-size:clamp(22px,2.4vw,28px); font-weight:700; line-height:1.3; letter-spacing:-.4px; color:var(--ink); }
        .l-n { flex:none; width:34px; height:34px; display:grid; place-items:center; font-size:14px; font-weight:800; color:var(--blue); background:var(--ice); border-radius:50%; }
        .l-sec.in .l-n { animation:pop .65s var(--ease) .1s both; }
        @keyframes pop { 0% { transform:scale(.4); opacity:0; } 60% { transform:scale(1.15); opacity:1; } 100% { transform:none; } }
        .anchor { flex:none; width:30px; height:30px; display:grid; place-items:center; font-size:16px; color:var(--muted); background:none; border:0; border-radius:50%; cursor:pointer; opacity:0; transition:opacity .2s,background .2s,color .2s; }
        .l-sec h2:hover .anchor, .anchor:focus-visible { opacity:1; }
        .anchor:hover { background:var(--ice); color:var(--blue); }
        .l-sec p, .l-sec li { font-size:16px; line-height:1.8; }
        .l-sec p + p, .l-sec p + ul, .l-sec ul + p, .l-sec p + .l-box, .l-sec .l-box + p, .l-sec ul + .l-box { margin-top:14px; }
        .l-sec ul { list-style:none; display:grid; gap:10px; margin-top:14px; }
        .l-sec li { position:relative; padding-left:24px; }
        .l-sec li::before { content:''; position:absolute; left:4px; top:.78em; width:7px; height:7px; border-radius:50%; background:var(--blue); }
        .l-sec b { color:var(--ink); font-weight:700; }
        .l-sec a.lnk { color:var(--blue); font-weight:600; background:linear-gradient(currentColor,currentColor) 0 100% / 100% 1.5px no-repeat; transition:background-size .3s var(--ease),color .3s; }
        .l-sec a.lnk:hover { background-size:100% 100%; color:#fff; }
        .l-box { padding:16px 20px; font-size:15px; line-height:1.75; color:var(--navy); background:var(--soft); border:1px solid var(--line); border-left:4px solid var(--blue); border-radius:12px; }
        .l-contact { position:relative; overflow:hidden; display:grid; grid-template-columns:repeat(2,1fr); gap:14px; margin-top:20px; padding:22px; border:1px solid #CFE0FB; border-radius:24px; background:radial-gradient(420px 220px at 100% 0%,rgba(96,165,250,.38),transparent 70%),radial-gradient(360px 220px at 0% 100%,rgba(37,99,235,.16),transparent 70%),linear-gradient(135deg,#F3F8FF 0%,#E4EEFF 100%); box-shadow:0 18px 40px rgba(37,99,235,.10), inset 0 1px 0 #fff; }
        .l-contact::before { content:''; position:absolute; inset:0; pointer-events:none; background-image:radial-gradient(rgba(37,99,235,.20) 1.1px,transparent 1.5px); background-size:20px 20px; -webkit-mask-image:linear-gradient(135deg,#000,transparent 65%); mask-image:linear-gradient(135deg,#000,transparent 65%); }
        .l-contact::after { content:''; position:absolute; right:-60px; bottom:-80px; width:220px; height:220px; border-radius:46% 54% 58% 42% / 52% 40% 60% 48%; pointer-events:none; background:linear-gradient(145deg,rgba(96,165,250,.45),rgba(37,99,235,.12)); border:1.5px solid rgba(255,255,255,.8); animation:floaty 9s ease-in-out infinite alternate; }
        @keyframes floaty { from { transform:translateY(0) rotate(0deg); } to { transform:translateY(-14px) rotate(8deg); } }
        .l-contact > div:last-child:nth-child(odd) { grid-column:1 / -1; }
        .l-contact div { position:relative; z-index:1; display:flex; gap:14px; align-items:flex-start; padding:16px 18px; background:rgba(255,255,255,.88); -webkit-backdrop-filter:blur(8px); backdrop-filter:blur(8px); border:1px solid var(--line); border-radius:16px; transition:transform .3s var(--ease),box-shadow .3s,border-color .3s; }
        .l-contact div:hover { transform:translateY(-3px); border-color:#93B8F5; box-shadow:0 14px 30px rgba(37,99,235,.12); }
        .l-contact .ico { flex:none; width:38px; height:38px; padding:10px; color:var(--blue); background:var(--ice); border-radius:50%; transition:background .3s,color .3s,transform .35s var(--ease); }
        .l-contact div:hover .ico { color:#fff; background:var(--blue); transform:rotate(-8deg); }
        .l-contact p { margin:0 !important; font-size:14.5px !important; line-height:1.5 !important; }
        .l-contact b { display:block; font-size:12.5px; color:var(--muted); font-weight:700; }
        .l-contact span { word-break:break-word; color:var(--ink); font-weight:600; }
        .l-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:12px; padding-top:30px; border-top:1px solid var(--line); }

        /* ---------- Animasi muncul ---------- */
        .js .reveal { opacity:0; translate:0 26px; transition:opacity .7s ease,translate .8s var(--ease); }
        .js .reveal.in { opacity:1; translate:0 0; }
        .js .l-sec.in li { animation:liIn .55s var(--ease) both; animation-delay:calc(var(--i,0) * 70ms + 160ms); }
        .js .l-sec.in .l-contact div { animation:liIn .55s var(--ease) both; animation-delay:calc(var(--i,0) * 90ms + 160ms); }
        @keyframes liIn { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:none; } }

        /* ---------- Footer ---------- */
        footer { margin-top:auto; color:var(--muted); font-size:13.5px; background:var(--soft); border-top:1px solid var(--line); }
        .f-row { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px 24px; padding:26px 0 14px; }
        footer .brand b { font-size:18px; }
        footer .brand-icon { width:32px; height:32px; font-size:17px; border-radius:10px; }
        .f-links, .f-me { display:flex; flex-wrap:wrap; align-items:center; gap:6px 20px; }
        .f-links a, .f-me a { font-weight:600; color:var(--text); transition:color .2s; }
        .f-links a:hover, .f-me a:hover { color:var(--blue); }
        .f-links a.on { color:var(--blue); }
        .f-soc { display:inline-flex; align-items:center; gap:8px; }
        .f-soc .ico { width:18px; height:18px; }
        .f-sub { display:flex; flex-wrap:wrap; gap:6px 22px; padding:14px 0 24px; border-top:1px solid var(--line); font-size:12.5px; }
        .f-sub span { display:inline-flex; align-items:center; gap:7px; }
        .f-sub .ico { font-size:15px; color:var(--blue); }

        /* ---------- Tombol atas + toast ---------- */
        .to-top { position:fixed; right:max(22px,env(safe-area-inset-right)); bottom:max(22px,env(safe-area-inset-bottom)); z-index:50; width:46px; height:46px; display:grid; place-items:center; font-size:21px; color:#fff; border:0; border-radius:50%; cursor:pointer; background:linear-gradient(145deg,#3B82F6,#2563EB); box-shadow:0 12px 28px rgba(37,99,235,.45); opacity:0; transform:translateY(16px) scale(.85); pointer-events:none; transition:opacity .3s,transform .35s var(--ease); }
        .to-top.show { opacity:1; transform:none; pointer-events:auto; }
        .to-top:hover { transform:translateY(-4px); }
        .to-top .ico { stroke-width:2.6; }
        .toast { position:fixed; left:50%; bottom:28px; z-index:120; padding:11px 18px; font-size:13.5px; font-weight:600; color:#fff; background:#202124; border-radius:12px; box-shadow:0 14px 34px rgba(0,0,0,.28); opacity:0; transform:translate(-50%,20px); pointer-events:none; transition:opacity .25s,transform .35s var(--ease); }
        .toast.show { opacity:1; transform:translate(-50%,0); }

        /* ---------- Responsif ---------- */
        @media (max-width:960px) {
            .l-main { grid-template-columns:1fr; gap:0; padding-top:0; }
            .l-toc { display:none; }
            .toc-m { display:block; margin-bottom:6px; }
            .l-doc { margin-top:18px; padding:6px 28px 28px; }
            .gh-name, .gh-sep { display:none; }
        }
        @media (max-width:640px) {
            :root { --hh:100px; }
            .container { padding:0 18px; }
            .toc-m { margin:0 -18px; padding:0 18px; }
            .gh-top { height:56px; }
            .gh-tabs { height:44px; }
            .gh-tabs a { padding:0 14px; }
            .gh-r > a:not(.btn) { display:none; }
            .hero-in { padding:28px 0 28px; }
            .hero p { font-size:15.5px; }
            .l-doc { padding:2px 18px 22px; border-radius:22px; }
            .l-sec { padding:28px 0; }
            .l-sec p, .l-sec li { font-size:15.5px; }
            .l-intro { padding:18px 18px; font-size:15px; }
            .l-contact { grid-template-columns:1fr; }
            .l-actions .btn { width:100%; }
            .anchor { display:none; }
            .f-row { flex-direction:column; align-items:flex-start; }
        }
        @media (prefers-reduced-motion:reduce) {
            html { scroll-behavior:auto; }
            *,*::before,*::after { animation:none !important; transition-duration:.01ms !important; }
            .js .reveal { opacity:1; translate:0 0; }
        }

        /* ---------- Cetak / simpan PDF ---------- */
        @media print {
            .gh, .rp, .l-toc, .toc-m, footer, .to-top, .toast, .anchor, .l-actions, .hero::before, .hero::after, .hero-meta .btn { display:none !important; }
            body { font-size:12pt; color:#000; background:#fff !important; }
            .bg-deco, body::before { display:none !important; }
            .l-doc { padding:0; border:0; box-shadow:none; background:none; }
            .hero { background:none; border:0; }
            .hero-in { padding:0 0 12px; }
            .l-main { display:block; padding:0; }
            .js .reveal, .reveal { opacity:1 !important; translate:none !important; }
            .l-sec { break-inside:avoid; padding:16px 0; }
            .js .l-sec.in li, .js .l-sec.in .l-contact div { animation:none; }
        }
    </style>
</head>
<body>
<div class="bg-deco" aria-hidden="true"><i></i><i></i><i></i></div>
<div class="rp" id="rp" aria-hidden="true"></div>

<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="i-back" viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></symbol>
    <symbol id="i-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
    <symbol id="i-chev" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
    <symbol id="i-link" viewBox="0 0 24 24"><path d="M10 14a4.5 4.5 0 006.4 0l3-3a4.5 4.5 0 00-6.4-6.4l-1 1"/><path d="M14 10a4.5 4.5 0 00-6.4 0l-3 3a4.5 4.5 0 006.4 6.4l1-1"/></symbol>
    <symbol id="i-print" viewBox="0 0 24 24"><path d="M7 9V3h10v6"/><rect x="4" y="9" width="16" height="9" rx="2"/><path d="M7 14h10v7H7z"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5A7 7 0 005 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
    <symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 7l8.5 6 8.5-6"/></symbol>
    <symbol id="i-ig" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5.2"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r=".9" fill="currentColor" stroke="none"/></symbol>
    <symbol id="i-gh" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></symbol>
</defs></svg>

<header class="gh">
    <div class="container">
        <div class="gh-top">
            <div class="gh-l">
                <a href="{{ url('/') }}" class="brand" aria-label="MediaRent, ke beranda"><span class="brand-icon" aria-hidden="true">M</span><b>Media<em>Rent</em></b></a>
                <span class="gh-sep" aria-hidden="true"></span>
                <span class="gh-name">Privasi &amp; Ketentuan</span>
            </div>
            <div class="gh-r">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('login') }}" class="btn">Masuk</a>
            </div>
        </div>
        <nav class="gh-tabs" aria-label="Dokumen legal">
            <a href="{{ route('privacy') }}" class="{{ request()->routeIs('privacy') ? 'on' : '' }}" @if(request()->routeIs('privacy')) aria-current="page" @endif>Kebijakan Privasi</a>
            <a href="{{ route('terms') }}" class="{{ request()->routeIs('terms') ? 'on' : '' }}" @if(request()->routeIs('terms')) aria-current="page" @endif>Syarat &amp; Ketentuan</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container">
        <div class="hero-in">
            <div class="crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Beranda</a><span aria-hidden="true">&rsaquo;</span><b>@yield('crumb')</b></div>
            <h1>@yield('heading')</h1>
            <p>@yield('lead')</p>
            <div class="hero-meta">
                <span class="chip"><svg class="ico"><use href="#i-clock"/></svg> Terakhir diperbarui: @yield('updated', '27 Oktober 2026')</span>
                <button type="button" class="btn btn-ghost" id="printBtn"><svg class="ico"><use href="#i-print"/></svg> Cetak / Simpan PDF</button>
            </div>
        </div>
    </div>
</section>

<div class="container" style="flex:none">
    <div class="toc-m" id="tocBar">
        <button type="button" id="tocBtn" aria-expanded="false" aria-controls="tocPanel">
            <span class="lbl">Daftar isi</span><span class="cur" id="tocCur">&nbsp;</span><svg class="ico chev"><use href="#i-chev"/></svg>
        </button>
        <div class="panel" id="tocPanel"><ol id="tocM"></ol></div>
    </div>

    <div class="l-main">
        <aside class="l-toc" aria-label="Daftar isi">
            <h2>Daftar isi</h2>
            <div class="toc-wrap"><span class="toc-ind" id="tocInd"></span><ol id="toc"></ol></div>
        </aside>

        <article class="l-doc" id="doc">
            @yield('content')

            <div class="l-actions">
                <a href="{{ url('/') }}" class="btn"><svg class="ico"><use href="#i-back"/></svg> Kembali ke Beranda</a>
                @if (request()->routeIs('privacy'))
                    <a href="{{ route('terms') }}" class="btn btn-ghost">Baca Syarat &amp; Ketentuan <svg class="ico"><use href="#i-arrow"/></svg></a>
                @else
                    <a href="{{ route('privacy') }}" class="btn btn-ghost">Baca Kebijakan Privasi <svg class="ico"><use href="#i-arrow"/></svg></a>
                @endif
            </div>
        </article>
    </div>
</div>

<footer>
    <div class="container">
        <div class="f-row">
            <a href="{{ url('/') }}" class="brand" aria-label="MediaRent, ke beranda"><span class="brand-icon" aria-hidden="true">M</span><b>Media<em>Rent</em></b></a>
            <div class="f-links">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('privacy') }}" class="{{ request()->routeIs('privacy') ? 'on' : '' }}">Kebijakan Privasi</a>
                <a href="{{ route('terms') }}" class="{{ request()->routeIs('terms') ? 'on' : '' }}">Syarat &amp; Ketentuan</a>
                <a href="{{ route('tentang-saya') }}">Tentang Saya</a>
            </div>
            <div class="f-me">
                <a href="https://instagram.com/ri4nnnnnnn_" class="f-soc" target="_blank" rel="noopener noreferrer" aria-label="Instagram ri4nnnnnnn_"><svg class="ico"><use href="#i-ig"/></svg><span>ri4nnnnnnn_</span></a>
                <a href="https://github.com/alf4ridd" class="f-soc" target="_blank" rel="noopener noreferrer" aria-label="GitHub alf4ridd"><svg class="ico"><use href="#i-gh"/></svg><span>alf4ridd</span></a>
            </div>
        </div>
        <div class="f-sub">
            <span>&copy; {{ date('Y') }} MediaRent.</span>
            <span><svg class="ico"><use href="#i-pin"/></svg>Jl. Sarilamak Muaro Ketinggian</span>
            <span><svg class="ico"><use href="#i-mail"/></svg>wwindah@gmail.com</span>
            <span><svg class="ico"><use href="#i-clock"/></svg>Senin - Jumat, 08.00 - 16.00</span>
        </div>
    </div>
</footer>

<button type="button" class="to-top" id="toTop" aria-label="Kembali ke atas"><svg class="ico"><use href="#i-up"/></svg></button>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>
(function () {
    var d = document, w = window, root = d.documentElement;
    var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var secs = [].slice.call(d.querySelectorAll('.l-sec'));
    var toc = d.getElementById('toc'), tocM = d.getElementById('tocM'), ind = d.getElementById('tocInd');
    var tocBar = d.getElementById('tocBar'), tocBtn = d.getElementById('tocBtn'), tocCur = d.getElementById('tocCur');
    var rp = d.getElementById('rp'), toTop = d.getElementById('toTop'), toast = d.getElementById('toast');
    var links = [], mlinks = [], labels = [], active = -1, tt;

    function showToast(msg) {
        toast.textContent = msg; toast.classList.add('show');
        clearTimeout(tt); tt = setTimeout(function () { toast.classList.remove('show'); }, 1800);
    }
    function copy(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) { return navigator.clipboard.writeText(text); }
        return new Promise(function (ok) {
            var t = d.createElement('textarea'); t.value = text; t.style.cssText = 'position:fixed;opacity:0';
            d.body.appendChild(t); t.select(); try { d.execCommand('copy'); } catch (e) {} d.body.removeChild(t); ok();
        });
    }

    // Susun daftar isi + tombol salin tautan
    secs.forEach(function (s, i) {
        s.id = s.id || 'bagian-' + (i + 1);
        var h = s.querySelector('h2');
        var t = h ? (h.getAttribute('data-short') || h.textContent.replace(/^\s*\d+\s*/, '').trim()) : 'Bagian ' + (i + 1);
        labels.push(t);
        [toc, tocM].forEach(function (list, k) {
            var li = d.createElement('li'), a = d.createElement('a');
            a.href = '#' + s.id;
            a.innerHTML = '<span class="n">' + (i + 1) + '</span><span></span>';
            a.lastChild.textContent = t;
            li.appendChild(a); list.appendChild(li);
            (k ? mlinks : links).push(a);
        });
        if (h) {
            var b = d.createElement('button');
            b.type = 'button'; b.className = 'anchor'; b.setAttribute('aria-label', 'Salin tautan bagian ini');
            b.innerHTML = '<svg class="ico"><use href="#i-link"/></svg>';
            b.addEventListener('click', function () {
                var url = location.origin + location.pathname + '#' + s.id;
                copy(url).then(function () { showToast('Tautan bagian disalin'); });
                if (history.replaceState) history.replaceState(null, '', '#' + s.id);
            });
            h.appendChild(b);
        }
        [].forEach.call(s.querySelectorAll('li'), function (li, j) { li.style.setProperty('--i', j); });
        [].forEach.call(s.querySelectorAll('.l-contact > div'), function (c, j) { c.style.setProperty('--i', j); });
    });

    function moveInd() {
        var a = links[active];
        if (!a || !ind) return;
        ind.style.transform = 'translateY(' + a.offsetTop + 'px)';
        ind.style.height = a.offsetHeight + 'px';
        var box = toc.closest('.l-toc');
        if (box && box.scrollHeight > box.clientHeight) {
            var top = a.offsetTop, bottom = top + a.offsetHeight;
            if (top < box.scrollTop + 8) box.scrollTop = top - 40;
            else if (bottom > box.scrollTop + box.clientHeight - 8) box.scrollTop = bottom - box.clientHeight + 40;
        }
    }
    function setActive(i) {
        if (i === active) return;
        active = i;
        links.forEach(function (a, k) { a.classList.toggle('on', k === i); if (k === i) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current'); });
        mlinks.forEach(function (a, k) { a.classList.toggle('on', k === i); });
        if (tocCur) tocCur.textContent = (i + 1) + '. ' + labels[i];
        moveInd();
    }

    function hh() { return parseInt(getComputedStyle(root).getPropertyValue('--hh')) || 108; }
    function onScroll() {
        var y = w.pageYOffset, h = root.scrollHeight - w.innerHeight;
        rp.style.setProperty('--p', h > 0 ? Math.min(1, y / h).toFixed(4) : 0);
        toTop.classList.toggle('show', y > 600);
        if (!secs.length) return;
        var cur = 0, line = hh() + 90;
        secs.forEach(function (s, i) { if (s.getBoundingClientRect().top <= line) cur = i; });
        if (w.innerHeight + y >= root.scrollHeight - 4) cur = secs.length - 1;
        setActive(cur);
    }
    w.addEventListener('scroll', onScroll, { passive: true });
    w.addEventListener('resize', function () { moveInd(); onScroll(); });
    onScroll();

    toTop.addEventListener('click', function () { w.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });
    var pb = d.getElementById('printBtn');
    if (pb) pb.addEventListener('click', function () { w.print(); });

    // Daftar isi ponsel: buka/tutup
    function setTocOpen(o) { tocBar.classList.toggle('open', o); tocBtn.setAttribute('aria-expanded', o ? 'true' : 'false'); }
    tocBtn.addEventListener('click', function (e) { e.stopPropagation(); setTocOpen(!tocBar.classList.contains('open')); });
    mlinks.forEach(function (a) { a.addEventListener('click', function () { setTocOpen(false); }); });
    d.addEventListener('click', function (e) { if (!tocBar.contains(e.target)) setTocOpen(false); });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape') setTocOpen(false); });

    // Animasi muncul saat digulir
    var targets = [].slice.call(d.querySelectorAll('.l-intro, .l-sec, .l-actions'));
    targets.forEach(function (el) { el.classList.add('reveal'); });
    if ('IntersectionObserver' in w && !reduce) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        targets.forEach(function (el) { io.observe(el); });
    } else {
        targets.forEach(function (el) { el.classList.add('in'); });
    }
})();
</script>
</body>
</html>