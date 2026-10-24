@extends('layouts.peminjam-sidebar')

@section('title', 'Verifikasi akun')

@push('styles')
<style>
    .vx { --b1:#0b1a5c; --b2:#1a3bb8; --b3:#2a57e6; --pri:#2f6bff; --pri-d:#255ae0; --ink:#141b34; --mut:#6b7694; --ln:#e6eaf4; --soft:#f4f7fe; --ok:#16a34a; --bad:#dc2626; color:var(--ink); }
    .vx *, .vx *::before, .vx *::after { box-sizing:border-box; }
    .vx h1, .vx h2, .vx h3, .vx p { margin:0; }

    @keyframes vxUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:none; } }
    @keyframes vxPop { 0% { transform:scale(.5); opacity:0; } 60% { transform:scale(1.12); } 100% { transform:scale(1); opacity:1; } }
    @keyframes vxPulse { 0%,100% { box-shadow:0 0 0 0 rgba(245,158,11,.45); } 50% { box-shadow:0 0 0 8px rgba(245,158,11,0); } }

    /* ===== Hero ===== */
    .vx-hero { position:relative; overflow:hidden; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px 28px; padding:26px 30px; border-radius:18px; color:#fff;
        background:radial-gradient(circle at 88% 15%, rgba(56,189,248,.35), transparent 45%), radial-gradient(circle at 8% 115%, rgba(124,58,237,.35), transparent 45%), linear-gradient(110deg,var(--b1) 0%,var(--b2) 60%,var(--b3) 100%);
        box-shadow:0 16px 34px rgba(26,59,184,.24); }
    .vx-hero::after { content:""; position:absolute; right:-70px; bottom:-100px; width:260px; height:260px; border-radius:50%; border:34px solid rgba(255,255,255,.06); pointer-events:none; }
    .vx-hero > * { position:relative; z-index:1; }
    .vx-chip { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; background:rgba(255,255,255,.16); font-size:.74rem; font-weight:700; margin-bottom:10px; }
    .vx-chip svg { width:14px; height:14px; }
    .vx-hero h1 { font-size:1.65rem; font-weight:800; letter-spacing:-.01em; line-height:1.2; }
    .vx-hero p { margin-top:6px; max-width:470px; font-size:.9rem; line-height:1.55; color:rgba(255,255,255,.86); }

    .vx-steps { display:flex; align-items:center; gap:8px; list-style:none; margin:0; padding:0; }
    .vx-st { display:flex; align-items:center; gap:8px; font-size:.8rem; font-weight:700; color:rgba(255,255,255,.65); transition:color .3s; }
    .vx-st i { width:30px; height:30px; border-radius:50%; display:grid; place-items:center; font-style:normal; font-size:.8rem; background:rgba(255,255,255,.14); border:1.5px solid rgba(255,255,255,.3); transition:all .3s; }
    .vx-st.on { color:#fff; } .vx-st.on i { background:#fff; color:var(--b2); border-color:#fff; }
    .vx-st.done { color:rgba(255,255,255,.9); } .vx-st.done i { background:#22c55e; border-color:#22c55e; color:#fff; }
    .vx-st.done i span { display:none; } .vx-st.done i::before { content:"✓"; }
    .vx-bar { width:30px; height:2px; border-radius:2px; background:rgba(255,255,255,.25); }

    .vx-pill { display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border-radius:999px; font-size:.84rem; font-weight:800; background:rgba(255,255,255,.16); }
    .vx-pill i { width:9px; height:9px; border-radius:50%; background:#fbbf24; }
    .vx-pill.ok i { background:#4ade80; }

    /* ===== Pesan ===== */
    .vx-note { margin-top:16px; padding:12px 16px; border-radius:12px; background:#fde8e6; color:#b3261e; font-size:.88rem; line-height:1.5; animation:vxUp .4s both; }
    .vx-note b { display:block; }
    .vx-note ul { margin:0; padding-left:18px; }

    /* ===== Tata letak ===== */
    .vx-grid { display:grid; grid-template-columns:minmax(0,1fr) 320px; gap:18px; margin-top:18px; align-items:start; }
    .vx-card { background:#fff; border:1px solid var(--ln); border-radius:16px; box-shadow:0 1px 2px rgba(20,27,52,.04); padding:26px; animation:vxUp .5s .05s cubic-bezier(.2,.7,.2,1) both; }
    .vx-side { position:sticky; top:84px; display:grid; gap:14px; animation:vxUp .5s .12s cubic-bezier(.2,.7,.2,1) both; }
    .vx-box { background:#fff; border:1px solid var(--ln); border-radius:16px; padding:18px 20px; }
    .vx-box h3 { display:flex; align-items:center; gap:10px; font-size:.95rem; font-weight:800; margin-bottom:12px; }
    .vx-box h3 .ic { width:32px; height:32px; border-radius:10px; display:grid; place-items:center; background:#e8eefc; color:#2f5fd0; flex:none; }
    .vx-box h3 .ic svg { width:17px; height:17px; }
    .vx-box ul { list-style:none; margin:0; padding:0; display:grid; gap:10px; }
    .vx-box li { display:flex; gap:10px; font-size:.84rem; line-height:1.5; color:#3d4766; }
    .vx-box li svg { width:17px; height:17px; flex:none; margin-top:2px; color:var(--ok); fill:none; stroke:currentColor; stroke-width:2.4; stroke-linecap:round; stroke-linejoin:round; }
    .vx-box.dark { border:0; color:#fff; background:radial-gradient(circle at 90% 10%, rgba(124,58,237,.5), transparent 50%), linear-gradient(135deg,var(--b1),#1b2f8f); }
    .vx-box.dark h3 .ic { background:rgba(255,255,255,.16); color:#fff; }
    .vx-box.dark p { font-size:.82rem; line-height:1.55; color:rgba(255,255,255,.86); }

    .vx-h { display:flex; align-items:center; gap:12px; margin-bottom:18px; }
    .vx-num { width:32px; height:32px; border-radius:10px; display:grid; place-items:center; flex:none; background:#e8eefc; color:#2f5fd0; font-weight:800; font-size:.9rem; }
    .vx-h h2 { font-size:1.12rem; font-weight:800; }
    .vx-h p { margin-top:2px; font-size:.84rem; color:var(--mut); }

    .vx-step[hidden] { display:none; }
    .vx-step.in { animation:vxUp .4s cubic-bezier(.2,.7,.2,1) both; }

    /* ===== Pilihan jalur ===== */
    .vx-opts { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .vx-opt { position:relative; display:block; cursor:pointer; }
    .vx-opt input { position:absolute; opacity:0; pointer-events:none; }
    .vx-opt-b { height:100%; display:grid; gap:10px; padding:18px; border:1.5px solid var(--ln); border-radius:14px; background:#fff; transition:transform .2s, box-shadow .2s, border-color .2s; }
    .vx-opt:hover .vx-opt-b { transform:translateY(-2px); border-color:#bccdf3; box-shadow:0 10px 22px rgba(30,50,120,.1); }
    .vx-opt input:focus-visible + .vx-opt-b { outline:3px solid rgba(47,107,255,.45); outline-offset:2px; }
    .vx-opt input:checked + .vx-opt-b { border-color:var(--pri); background:linear-gradient(180deg,#f5f8ff,#fff); box-shadow:0 0 0 3px rgba(47,107,255,.16); }
    .vx-opt-ic { width:46px; height:46px; border-radius:13px; display:grid; place-items:center; background:#e8eefc; color:#2f5fd0; transition:background .2s, color .2s; }
    .vx-opt-ic svg { width:24px; height:24px; fill:none; stroke:currentColor; stroke-width:1.9; stroke-linecap:round; stroke-linejoin:round; }
    .vx-opt input:checked + .vx-opt-b .vx-opt-ic { background:var(--pri); color:#fff; }
    .vx-opt b { font-size:1rem; display:block; }
    .vx-opt small { display:block; margin-top:3px; font-size:.82rem; line-height:1.45; color:var(--mut); }
    .vx-meta { display:flex; flex-wrap:wrap; gap:6px; }
    .vx-meta span { padding:3px 10px; border-radius:999px; background:var(--soft); color:#2450b8; font-size:.72rem; font-weight:700; }
    .vx-tick { position:absolute; top:12px; right:12px; width:22px; height:22px; border-radius:50%; background:var(--pri); color:#fff; display:grid; place-items:center; transform:scale(0); box-shadow:0 3px 8px rgba(47,107,255,.5); }
    .vx-tick svg { width:12px; height:12px; fill:none; stroke:currentColor; stroke-width:3.2; stroke-linecap:round; stroke-linejoin:round; }
    .vx-opt input:checked ~ .vx-tick { animation:vxPop .35s ease forwards; }

    /* ===== Foto ===== */
    .vx-panel { border:0; padding:0; margin:0; min-width:0; display:grid; gap:20px; }
    .vx-panel[hidden] { display:none; }
    .vx-t { font-weight:700; font-size:.92rem; display:flex; align-items:center; gap:8px; }
    .vx-t em { font-style:normal; font-size:.68rem; font-weight:800; padding:2px 8px; border-radius:999px; background:#fdf0d5; color:#a15c07; }
    .vx-hint { display:block; color:var(--mut); font-size:.82rem; margin:3px 0 10px; }
    .vx-ph { position:relative; display:grid; place-items:center; min-height:200px; border:1.5px dashed #aebbd8; border-radius:14px; background:#f8fafe; overflow:hidden; color:var(--mut); text-align:center; transition:border-color .2s, background .2s; }
    .vx-ph.has { border-style:solid; border-color:#bfe8d6; background:#fff; }
    .vx-ph img { width:100%; max-height:340px; object-fit:contain; display:block; }
    .vx-ph img[hidden], .vx-empty[hidden] { display:none; }
    .vx-empty { display:grid; justify-items:center; gap:8px; padding:20px; font-size:.86rem; }
    .vx-empty svg { width:34px; height:34px; color:#b6c1dc; fill:none; stroke:currentColor; stroke-width:1.6; stroke-linecap:round; stroke-linejoin:round; }
    .vx-acts { display:flex; gap:8px; flex-wrap:wrap; margin-top:10px; }

    .vx-btn { position:relative; display:inline-flex; align-items:center; justify-content:center; gap:8px; border:1px solid transparent; border-radius:11px; padding:11px 18px; font:inherit; font-weight:700; font-size:.88rem; cursor:pointer; text-decoration:none; transition:transform .15s, background .2s, box-shadow .2s; }
    .vx-btn svg { width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; flex:none; }
    .vx-btn.pri { background:var(--pri); color:#fff; box-shadow:0 8px 18px rgba(47,107,255,.34); }
    .vx-btn.pri:hover { background:var(--pri-d); transform:translateY(-2px); }
    .vx-btn.ghost { background:#fff; border-color:#dfe5f2; color:#33415f; }
    .vx-btn.ghost:hover { background:var(--soft); border-color:#b7c6ec; }
    .vx-btn.bad { background:#fdecec; color:#b3261e; }
    .vx-btn.bad:hover { background:#fbd5d2; }
    .vx-btn:active { transform:scale(.97); }
    .vx-btn:focus-visible { outline:3px solid rgba(47,107,255,.45); outline-offset:2px; }
    .vx-btn[disabled] { opacity:.6; cursor:wait; transform:none; }
    .vx-btn[hidden] { display:none; }
    .vx-file { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; font-size:0; }

    /* ===== Isian pelajar ===== */
    .vx-grid2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .vx-grid2 .wide { grid-column:1 / -1; }
    .vx-f label { display:block; font-weight:700; font-size:.82rem; margin-bottom:5px; color:#33415f; }
    .vx-f input, .vx-f textarea { width:100%; border:1px solid #dfe5f2; border-radius:11px; padding:11px 13px; font:inherit; font-size:.9rem; color:var(--ink); background:#fff; transition:border-color .2s, box-shadow .2s; }
    .vx-f input:focus { outline:0; border-color:#2f5fd0; box-shadow:0 0 0 3px rgba(47,95,208,.14); }
    .vx-f input.bad { border-color:var(--bad); }
    .vx-err { color:#b3261e; font-size:.82rem; font-weight:600; margin-top:6px; }
    .vx-err:empty { display:none; }

    /* ===== Periksa & kirim ===== */
    .vx-rev { display:grid; gap:12px; }
    .vx-rev-jenis { display:flex; align-items:center; gap:10px; padding:12px 14px; border-radius:12px; background:var(--soft); font-size:.88rem; }
    .vx-rev-jenis b { color:#2450b8; }
    .vx-figs { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .vx-figs figure { margin:0; }
    .vx-figs img { width:100%; height:170px; object-fit:cover; border-radius:12px; border:1px solid var(--ln); background:#f8fafe; }
    .vx-figs figcaption { margin-top:6px; font-size:.8rem; color:var(--mut); }
    .vx-dl { display:grid; grid-template-columns:130px 1fr; gap:0; margin:0; border:1px solid var(--ln); border-radius:12px; overflow:hidden; font-size:.88rem; }
    .vx-dl dt, .vx-dl dd { margin:0; padding:10px 14px; border-bottom:1px solid #eef2fa; }
    .vx-dl dt { color:var(--mut); background:#fafbff; }
    .vx-dl dd { word-break:break-word; font-weight:600; }
    .vx-dl dt:nth-last-of-type(1), .vx-dl dd:last-of-type { border-bottom:0; }
    .vx-ack { display:flex; gap:10px; align-items:flex-start; margin-top:16px; padding:12px 14px; border-radius:12px; background:#f4f7fe; font-size:.84rem; line-height:1.5; color:#33415f; cursor:pointer; }
    .vx-ack input { width:18px; height:18px; margin-top:1px; accent-color:var(--pri); flex:none; }

    .vx-foot { display:flex; gap:10px; justify-content:space-between; align-items:center; flex-wrap:wrap; margin-top:24px; padding-top:18px; border-top:1px solid var(--ln); }
    .vx-foot .r { display:flex; gap:10px; margin-left:auto; }
    .vx-priv { margin-top:14px; font-size:.78rem; color:var(--mut); text-align:center; }

    /* ===== Status ===== */
    .vx-track { display:grid; grid-template-columns:repeat(3,1fr); gap:0; margin:4px 0 22px; }
    .vx-tk { position:relative; text-align:center; padding:0 6px; }
    .vx-tk::before { content:""; position:absolute; top:19px; left:-50%; width:100%; height:3px; border-radius:3px; background:#e3e9f6; }
    .vx-tk:first-child::before { display:none; }
    .vx-tk.done::before, .vx-tk.cur::before { background:#22c55e; }
    .vx-tk i { position:relative; z-index:1; width:40px; height:40px; margin:0 auto 8px; border-radius:50%; display:grid; place-items:center; font-style:normal; font-weight:800; background:#eef1f8; color:#8a96b4; border:3px solid #fff; box-shadow:0 0 0 1px #e3e9f6; }
    .vx-tk.done i { background:#22c55e; color:#fff; box-shadow:0 0 0 1px #22c55e; }
    .vx-tk.cur i { background:#f59e0b; color:#fff; box-shadow:0 0 0 1px #f59e0b; animation:vxPulse 2s infinite; }
    .vx-tk.cur.ok i { background:#22c55e; box-shadow:0 0 0 1px #22c55e; animation:none; }
    .vx-tk b { display:block; font-size:.84rem; }
    .vx-tk small { display:block; margin-top:2px; font-size:.74rem; color:var(--mut); }

    .vx-stat { display:flex; gap:14px; align-items:flex-start; padding:16px; border-radius:14px; }
    .vx-stat.wait { background:#fff8e8; } .vx-stat.okk { background:#e9f8ef; }
    .vx-stat-ic { width:44px; height:44px; border-radius:50%; display:grid; place-items:center; flex:none; font-weight:800; font-size:1.2rem; color:#fff; }
    .vx-stat.wait .vx-stat-ic { background:#f59e0b; } .vx-stat.okk .vx-stat-ic { background:#22c55e; }
    .vx-stat h2 { font-size:1.05rem; font-weight:800; }
    .vx-stat p { margin-top:3px; font-size:.88rem; line-height:1.5; color:#4a5775; }
    .vx-end { display:flex; gap:10px; flex-wrap:wrap; margin-top:20px; }
    .vx-end form { margin:0; }
    .vx-sec { margin-top:20px; padding-top:18px; border-top:1px solid var(--ln); }
    .vx-sec > h3 { font-size:.92rem; font-weight:800; margin-bottom:12px; }

    /* ===== Kamera ===== */
    .vx-cam { border:0; border-radius:18px; padding:20px; width:calc(100% - 24px); max-width:560px; box-shadow:0 24px 60px rgba(15,25,50,.3); color:var(--ink); font-family:inherit; }
    .vx-cam::backdrop { background:rgba(15,25,50,.6); backdrop-filter:blur(4px); }
    .vx-cam h2 { font-size:1.05rem; font-weight:800; margin-bottom:12px; }
    .vx-cam-box { background:#0f1932; border-radius:14px; overflow:hidden; aspect-ratio:4/3; display:grid; place-items:center; }
    .vx-cam-box video { width:100%; height:100%; object-fit:cover; }
    .vx-cam-box video.mirror { transform:scaleX(-1); }
    .vx-cam-msg { min-height:1.4em; margin:10px 0 0; font-size:.86rem; color:#b3261e; }
    .vx-cam .vx-acts { justify-content:flex-end; }

    @media (max-width:1040px) { .vx-grid { grid-template-columns:1fr; } .vx-side { position:static; } }
    @media (max-width:700px) {
        .vx-hero { padding:20px; } .vx-hero h1 { font-size:1.35rem; }
        .vx-st b { display:none; } .vx-bar { width:20px; }
        .vx-card { padding:18px; }
        .vx-opts, .vx-grid2, .vx-figs { grid-template-columns:1fr; }
        .vx-dl { grid-template-columns:110px 1fr; }
        .vx-foot .r { width:100%; } .vx-foot .r .vx-btn { flex:1; }
    }
    @media (prefers-reduced-motion:reduce) {
        .vx-card, .vx-side, .vx-note, .vx-step.in, .vx-tk.cur i { animation:none; }
        .vx-opt input:checked ~ .vx-tick { animation:none; transform:scale(1); }
    }
</style>
@endpush

@section('content')
@php
    $status = $user->verifikasi_status ?? 'belum';
    $jenis = $user->verifikasi_jenis;
    $form = in_array($status, ['belum', 'ditolak'], true);
    $pilih = old('jenis', $jenis ?: 'umum');
    $mulai = $errors->any() ? 2 : 1;

    $i = fn ($d) => '<svg viewBox="0 0 24 24" aria-hidden="true">' . $d . '</svg>';
    $ikonKamera = $i('<path d="M4 8h3l2-3h6l2 3h3a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13" r="4"/>');
    $ikonFile = $i('<path d="M12 16V4"/><path d="m7 9 5-5 5 5"/><path d="M5 20h14"/>');
    $ikonHapus = $i('<path d="M4 7h16"/><path d="M9 7V4h6v3"/><path d="M6 7l1 13h10l1-13"/>');
    $ikonKartu = $i('<rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.5-1.6 1.7-2.4 3-2.4s2.5.8 3 2.4M14.5 10h4M14.5 13h3"/>');
    $ikonTopi = $i('<path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/><path d="M22 9v6"/>');
    $ikonShield = $i('<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>');
    $ikonBulb = $i('<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>');
    $ikonList = $i('<path d="M9 6h11M9 12h11M9 18h11"/><path d="m3.5 6 1 1 2-2M3.5 12l1 1 2-2M3.5 18l1 1 2-2"/>');
    $ikonCek = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>';
@endphp

<div class="vx">
    {{-- ===== Hero ===== --}}
    <header class="vx-hero">
        <div>
            <span class="vx-chip">{!! $ikonShield !!} Verifikasi akun</span>
            @if ($form)
                <h1>Verifikasi akun Anda</h1>
                <p>Cukup sekali. Katalog dan riwayat tetap bisa Anda buka tanpa verifikasi, tetapi pengajuan peminjaman baru terbuka setelah admin menyetujui.</p>
            @elseif ($status === 'disetujui')
                <h1>Akun Anda sudah terverifikasi</h1>
                <p>Anda sudah bisa mengajukan peminjaman alat kapan saja.</p>
            @else
                <h1>Verifikasi sedang diperiksa</h1>
                <p>Admin akan memeriksa data Anda. Status terbaru selalu tampil di halaman ini dan di menu samping.</p>
            @endif
        </div>

        @if ($form)
            <ol class="vx-steps" id="vxSteps" aria-label="Langkah verifikasi">
                <li class="vx-st on" data-s="1"><i><span>1</span></i><b>Pilih jalur</b></li>
                <li class="vx-bar" aria-hidden="true"></li>
                <li class="vx-st" data-s="2"><i><span>2</span></i><b>Isi data</b></li>
                <li class="vx-bar" aria-hidden="true"></li>
                <li class="vx-st" data-s="3"><i><span>3</span></i><b>Periksa dan kirim</b></li>
            </ol>
        @else
            <span class="vx-pill {{ $status === 'disetujui' ? 'ok' : '' }}"><i></i>{{ $status === 'disetujui' ? 'Aktif' : 'Menunggu pemeriksaan' }}</span>
        @endif
    </header>

    {{-- ===== Pesan ===== --}}
    @if ($status === 'ditolak')
        <div class="vx-note" role="alert">
            <b>Verifikasi sebelumnya ditolak.</b>
            @if ($user->verifikasi_alasan) Alasan admin: {{ $user->verifikasi_alasan }}. @endif
            Perbaiki lalu kirim ulang di bawah ini.
        </div>
    @endif

    @if ($errors->any())
        <div class="vx-note" role="alert">
            <b>Verifikasi belum bisa dikirim, mohon periksa:</b>
            <ul>@foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul>
            @if (old('jenis', 'umum') === 'umum' && ! $errors->has('jenis'))
                <div style="margin-top:6px">Foto perlu dipilih ulang karena tidak bisa disimpan di formulir.</div>
            @endif
        </div>
    @endif

    <div class="vx-grid">
        <div class="vx-card">
        @if ($form)
            {{-- ================= FORM 3 LANGKAH ================= --}}
            <form method="POST" action="{{ route('peminjam.verifikasi.simpan') }}" enctype="multipart/form-data" id="vForm" data-start="{{ $mulai }}" novalidate>
                @csrf

                {{-- Langkah 1 --}}
                <section class="vx-step" data-step="1">
                    <div class="vx-h">
                        <span class="vx-num">1</span>
                        <div><h2>Pilih jalur verifikasi</h2><p>Pilih yang sesuai dengan status Anda.</p></div>
                    </div>
                    <div class="vx-opts" role="radiogroup" aria-label="Jenis verifikasi">
                        <label class="vx-opt">
                            <input type="radio" name="jenis" value="umum" @checked($pilih === 'umum')>
                            <div class="vx-opt-b">
                                <span class="vx-opt-ic">{!! $ikonKartu !!}</span>
                                <div><b>Umum</b><small>Foto KTP dan foto selfie sambil memegang KTP.</small></div>
                                <div class="vx-meta"><span>2 foto</span><span>Sekitar 2 menit</span></div>
                            </div>
                            <span class="vx-tick">{!! $ikonCek !!}</span>
                        </label>
                        <label class="vx-opt">
                            <input type="radio" name="jenis" value="siswa" @checked($pilih === 'siswa')>
                            <div class="vx-opt-b">
                                <span class="vx-opt-ic">{!! $ikonTopi !!}</span>
                                <div><b>Pelajar / siswa</b><small>Cukup NIS, data diri, dan asal sekolah. Tanpa foto.</small></div>
                                <div class="vx-meta"><span>Tanpa foto</span><span>Sekitar 1 menit</span></div>
                            </div>
                            <span class="vx-tick">{!! $ikonCek !!}</span>
                        </label>
                    </div>
                    <div class="vx-foot">
                        <span></span>
                        <div class="r"><button type="button" class="vx-btn pri" data-next>Lanjut</button></div>
                    </div>
                </section>

                {{-- Langkah 2 --}}
                <section class="vx-step" data-step="2" hidden>
                    <div class="vx-h">
                        <span class="vx-num">2</span>
                        <div><h2 id="vxJudul2">Unggah foto</h2><p id="vxSub2">Ambil dengan kamera atau pilih file dari perangkat.</p></div>
                    </div>

                    {{-- Jalur umum --}}
                    <fieldset class="vx-panel" id="panelUmum">
                        @foreach ([
                            ['ktp', 'Foto KTP', 'Seluruh kartu terlihat, tulisan terbaca jelas, tanpa pantulan cahaya.', 'environment'],
                            ['selfie', 'Foto selfie sambil memegang KTP', 'Wajah dan KTP terlihat jelas dalam satu foto.', 'user'],
                        ] as [$nama, $label, $tip, $kamera])
                            <div data-foto="{{ $nama }}" data-label="{{ $label }}">
                                <div class="vx-t">{{ $label }} <em>Wajib</em></div>
                                <span class="vx-hint">{{ $tip }}</span>
                                <div class="vx-ph">
                                    <img alt="Pratinjau {{ $label }}" hidden>
                                    <div class="vx-empty">{!! $ikonKamera !!}<span>Belum ada foto</span></div>
                                </div>
                                <div class="vx-acts">
                                    <button type="button" class="vx-btn pri" data-cam data-facing="{{ $kamera }}">{!! $ikonKamera !!} Buka kamera</button>
                                    <span class="vx-btn ghost">{!! $ikonFile !!} Pilih file
                                        <input class="vx-file" type="file" name="{{ $nama }}" accept="image/jpeg,image/png,image/webp" aria-label="Pilih file {{ $label }}">
                                    </span>
                                    <button type="button" class="vx-btn bad" data-hapus hidden>{!! $ikonHapus !!} Hapus foto</button>
                                </div>
                                @error($nama)<div class="vx-err">{{ $message }}</div>@enderror
                            </div>
                        @endforeach
                    </fieldset>

                    {{-- Jalur pelajar --}}
                    <fieldset class="vx-panel" id="panelSiswa" hidden disabled>
                        <div class="vx-grid2">
                            <div class="vx-f">
                                <label for="nis">Nomor Induk Siswa (NIS)</label>
                                <input id="nis" name="nis" value="{{ old('nis', $user->verifikasi_nis) }}" maxlength="30" autocomplete="off">
                                @error('nis')<div class="vx-err">{{ $message }}</div>@enderror
                            </div>
                            <div class="vx-f">
                                <label for="kelas">Kelas / jurusan</label>
                                <input id="kelas" name="kelas" value="{{ old('kelas', $user->verifikasi_kelas) }}" maxlength="40" placeholder="Contoh: XI Multimedia 2">
                                @error('kelas')<div class="vx-err">{{ $message }}</div>@enderror
                            </div>
                            <div class="vx-f wide">
                                <label for="nama_lengkap">Nama lengkap (sesuai data sekolah)</label>
                                <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $user->verifikasi_nama_lengkap ?: $user->name) }}" maxlength="120">
                                @error('nama_lengkap')<div class="vx-err">{{ $message }}</div>@enderror
                            </div>
                            <div class="vx-f wide">
                                <label for="asal_sekolah">Asal sekolah</label>
                                <input id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah', $user->verifikasi_asal_sekolah) }}" maxlength="150">
                                @error('asal_sekolah')<div class="vx-err">{{ $message }}</div>@enderror
                            </div>
                            <div class="vx-f">
                                <label for="no_hp">Nomor HP</label>
                                <input id="no_hp" name="no_hp" type="tel" value="{{ old('no_hp', $user->verifikasi_no_hp) }}" maxlength="20" placeholder="081234567890">
                                @error('no_hp')<div class="vx-err">{{ $message }}</div>@enderror
                            </div>
                            <div class="vx-f">
                                <label for="alamat">Alamat</label>
                                <input id="alamat" name="alamat" value="{{ old('alamat', $user->verifikasi_alamat) }}" maxlength="255">
                                @error('alamat')<div class="vx-err">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </fieldset>

                    <div class="vx-err" id="vxErr2" role="alert"></div>
                    <div class="vx-foot">
                        <button type="button" class="vx-btn ghost" data-prev>Kembali</button>
                        <div class="r"><button type="button" class="vx-btn pri" data-next>Lanjut</button></div>
                    </div>
                </section>

                {{-- Langkah 3 --}}
                <section class="vx-step" data-step="3" hidden>
                    <div class="vx-h">
                        <span class="vx-num">3</span>
                        <div><h2>Periksa dan kirim</h2><p>Pastikan data sudah benar sebelum dikirim ke admin.</p></div>
                    </div>
                    <div class="vx-rev" id="vxRev"></div>
                    <label class="vx-ack">
                        <input type="checkbox" id="vxAck">
                        <span>Saya menyatakan data dan foto ini benar milik saya, dan setuju datanya diperiksa oleh admin.</span>
                    </label>
                    <div class="vx-err" id="vxErr3" role="alert"></div>
                    <div class="vx-foot">
                        <button type="button" class="vx-btn ghost" data-prev>Kembali</button>
                        <div class="r"><button class="vx-btn pri" type="submit" id="vKirim">Kirim verifikasi</button></div>
                    </div>
                    <p class="vx-priv">Data hanya bisa dilihat oleh Anda dan admin. Foto disimpan privat dan bisa Anda hapus kapan saja.</p>
                </section>
            </form>

        @else
            {{-- ================= STATUS ================= --}}
            <div class="vx-track" aria-label="Tahap verifikasi">
                <div class="vx-tk done">
                    <i>✓</i><b>Terkirim</b>
                    <small>{{ $user->verifikasi_dikirim_at?->translatedFormat('j M Y, H:i') ?? '-' }}</small>
                </div>
                <div class="vx-tk {{ $status === 'disetujui' ? 'done' : 'cur' }}">
                    <i>{{ $status === 'disetujui' ? '✓' : '2' }}</i><b>Diperiksa admin</b>
                    <small>{{ $status === 'disetujui' ? 'Selesai' : 'Sedang berjalan' }}</small>
                </div>
                <div class="vx-tk {{ $status === 'disetujui' ? 'cur ok' : '' }}">
                    <i>{{ $status === 'disetujui' ? '✓' : '3' }}</i><b>Disetujui</b>
                    <small>{{ $status === 'disetujui' && $user->verifikasi_diproses_at ? $user->verifikasi_diproses_at->translatedFormat('j M Y') : 'Menunggu' }}</small>
                </div>
            </div>

            @if ($status === 'disetujui')
                <div class="vx-stat okk">
                    <div class="vx-stat-ic" aria-hidden="true">✓</div>
                    <div>
                        <h2>Akun terverifikasi</h2>
                        <p>Disetujui{{ $user->verifikasi_diproses_at ? ' pada ' . $user->verifikasi_diproses_at->translatedFormat('j F Y') : '' }}. Anda sudah bisa mengajukan peminjaman.</p>
                    </div>
                </div>
            @else
                <div class="vx-stat wait">
                    <div class="vx-stat-ic" aria-hidden="true">…</div>
                    <div>
                        <h2>Menunggu pemeriksaan admin</h2>
                        <p>Dikirim {{ $user->verifikasi_dikirim_at?->translatedFormat('j F Y, H:i') ?? 'baru saja' }}. Pengajuan peminjaman terbuka setelah admin menyetujui.</p>
                    </div>
                </div>
            @endif

            @if ($jenis === 'siswa')
                <div class="vx-sec">
                    <h3>Data yang Anda kirim</h3>
                    <dl class="vx-dl">
                        <dt>NIS</dt><dd>{{ $user->verifikasi_nis }}</dd>
                        <dt>Nama lengkap</dt><dd>{{ $user->verifikasi_nama_lengkap }}</dd>
                        <dt>Kelas / jurusan</dt><dd>{{ $user->verifikasi_kelas }}</dd>
                        <dt>Asal sekolah</dt><dd>{{ $user->verifikasi_asal_sekolah }}</dd>
                        <dt>Nomor HP</dt><dd>{{ $user->verifikasi_no_hp }}</dd>
                        <dt>Alamat</dt><dd>{{ $user->verifikasi_alamat }}</dd>
                    </dl>
                </div>
            @elseif ($user->verifikasi_ktp && $user->verifikasi_selfie)
                <div class="vx-sec">
                    <h3>Foto yang Anda kirim</h3>
                    <div class="vx-figs">
                        <figure>
                            <img src="{{ route('verifikasi.foto', [$user, 'ktp']) }}" alt="Foto KTP Anda">
                            <figcaption>Foto KTP</figcaption>
                        </figure>
                        <figure>
                            <img src="{{ route('verifikasi.foto', [$user, 'selfie']) }}" alt="Foto selfie Anda sambil memegang KTP">
                            <figcaption>Selfie sambil memegang KTP</figcaption>
                        </figure>
                    </div>
                </div>
            @endif

            <div class="vx-end">
                @if ($status === 'disetujui')
                    <a class="vx-btn pri" href="{{ route('peminjam.ajukan') }}">Ajukan peminjaman</a>
                @endif
                <form method="POST" action="{{ route('peminjam.verifikasi.hapus') }}"
                      onsubmit="return confirm('{{ $status === 'disetujui' ? 'Hapus data verifikasi? Foto akan dihapus dari server dan Anda harus verifikasi ulang sebelum bisa mengajukan peminjaman.' : 'Batalkan dan hapus data verifikasi ini? Foto akan dihapus dari server.' }}')">
                    @csrf
                    @method('DELETE')
                    <button class="vx-btn bad" type="submit">{!! $ikonHapus !!} {{ $jenis === 'siswa' ? 'Hapus data' : 'Hapus foto dan data' }}</button>
                </form>
            </div>
        @endif
        </div>

        {{-- ===== Panel samping ===== --}}
        <aside class="vx-side">
            @if ($form)
                <div class="vx-box">
                    <h3><span class="ic">{!! $ikonBulb !!}</span> Tips foto yang diterima</h3>
                    <ul>
                        <li>{!! $ikonCek !!} Ambil di tempat terang, hindari bayangan di wajah dan kartu.</li>
                        <li>{!! $ikonCek !!} Seluruh KTP terlihat, empat sudutnya tidak terpotong.</li>
                        <li>{!! $ikonCek !!} Tulisan terbaca jelas, tanpa pantulan cahaya atau buram.</li>
                        <li>{!! $ikonCek !!} Pada selfie, wajah dan KTP ada dalam satu foto.</li>
                    </ul>
                </div>
            @endif
            <div class="vx-box">
                <h3><span class="ic">{!! $ikonList !!}</span> Setelah dikirim</h3>
                <ul>
                    <li>{!! $ikonCek !!} Admin memeriksa data Anda.</li>
                    <li>{!! $ikonCek !!} Status tampil di halaman ini dan di menu Verifikasi akun.</li>
                    <li>{!! $ikonCek !!} Bila disetujui, menu Ajukan peminjaman terbuka.</li>
                    <li>{!! $ikonCek !!} Bila ditolak, alasannya ditampilkan agar Anda bisa memperbaiki.</li>
                </ul>
            </div>
            <div class="vx-box dark">
                <h3><span class="ic">{!! $ikonShield !!}</span> Data Anda aman</h3>
                <p>Foto disimpan privat di server dan hanya bisa dibuka oleh Anda dan admin. Anda bisa menghapusnya kapan saja.</p>
            </div>
        </aside>
    </div>
</div>

@if ($form)
    {{-- Kamera --}}
    <dialog class="vx-cam" id="camDlg" aria-labelledby="camJudul">
        <h2 id="camJudul">Ambil foto dengan kamera</h2>
        <div class="vx-cam-box"><video id="camVideo" playsinline muted></video></div>
        <p class="vx-cam-msg" id="camMsg" role="alert"></p>
        <div class="vx-acts">
            <button type="button" class="vx-btn ghost" id="camGanti">Ganti kamera</button>
            <button type="button" class="vx-btn ghost" id="camTutup">Tutup</button>
            <button type="button" class="vx-btn pri" id="camAmbil">{!! $ikonKamera !!} Ambil foto</button>
        </div>
    </dialog>
@endif
@endsection

@push('scripts')
@if ($form)
<script>
(() => {
    const form = document.getElementById('vForm');
    const panelUmum = document.getElementById('panelUmum');
    const panelSiswa = document.getElementById('panelSiswa');
    const stepEls = [...form.querySelectorAll('.vx-step')];
    const indikator = [...document.querySelectorAll('#vxSteps .vx-st')];
    const err2 = document.getElementById('vxErr2'), err3 = document.getElementById('vxErr3');
    const MAKS = 5 * 1024 * 1024;
    let langkah = 1;

    const jalur = () => form.querySelector('[name=jenis]:checked').value;

    /* ---------- Langkah ---------- */
    const aturPanel = () => {
        const umum = jalur() === 'umum';
        panelUmum.hidden = !umum;  panelUmum.disabled = !umum;
        panelSiswa.hidden = umum;  panelSiswa.disabled = umum;
        document.getElementById('vxJudul2').textContent = umum ? 'Unggah foto' : 'Isi data pelajar';
        document.getElementById('vxSub2').textContent = umum
            ? 'Ambil dengan kamera atau pilih file dari perangkat.'
            : 'Isi sesuai data di sekolah Anda.';
    };

    const tampil = n => {
        langkah = n;
        stepEls.forEach(s => {
            const aktif = +s.dataset.step === n;
            s.hidden = !aktif;
            s.classList.toggle('in', aktif);
        });
        indikator.forEach(el => {
            const s = +el.dataset.s;
            el.classList.toggle('on', s === n);
            el.classList.toggle('done', s < n);
        });
        if (n === 3) susunRingkasan();
        const atas = document.querySelector('.vx-hero');
        if (atas) atas.scrollIntoView({ block: 'start', behavior: 'smooth' });
    };

    form.querySelectorAll('[name=jenis]').forEach(r => r.addEventListener('change', () => { aturPanel(); err2.textContent = ''; }));

    /* ---------- Validasi langkah 2 ---------- */
    const aturan = [
        ['nis', 'NIS', v => v.length >= 1 && /^[A-Za-z0-9.\-\/]+$/.test(v), 'NIS hanya boleh berisi huruf, angka, titik, strip, atau garis miring.'],
        ['nama_lengkap', 'Nama lengkap', v => v.length >= 3, 'Nama lengkap terlalu singkat.'],
        ['kelas', 'Kelas atau jurusan', v => v.length >= 1, 'Isi kelas atau jurusan.'],
        ['asal_sekolah', 'Asal sekolah', v => v.length >= 3, 'Nama sekolah terlalu singkat.'],
        ['no_hp', 'Nomor HP', v => /^(\+62|62|0)8[0-9]{7,12}$/.test(v), 'Nomor HP tidak valid. Contoh: 081234567890.'],
        ['alamat', 'Alamat', v => v.length >= 5, 'Alamat terlalu singkat.'],
    ];

    const cekLangkah2 = () => {
        err2.textContent = '';
        form.querySelectorAll('.vx-f input').forEach(x => x.classList.remove('bad'));

        if (jalur() === 'umum') {
            const kurang = ['ktp', 'selfie'].filter(n => !form.querySelector('[name=' + n + ']').files.length);
            if (kurang.length) {
                err2.textContent = kurang.length === 2
                    ? 'Foto KTP dan foto selfie sambil memegang KTP belum ada.'
                    : (kurang[0] === 'ktp' ? 'Foto KTP belum ada.' : 'Foto selfie sambil memegang KTP belum ada.');
                return false;
            }
            return true;
        }

        for (const [nama, label, ok, pesan] of aturan) {
            const el = form.querySelector('[name=' + nama + ']');
            const v = el.value.trim();
            if (!v) { el.classList.add('bad'); el.focus(); err2.textContent = label + ' belum diisi.'; return false; }
            if (!ok(v)) { el.classList.add('bad'); el.focus(); err2.textContent = pesan; return false; }
        }
        return true;
    };

    /* ---------- Ringkasan ---------- */
    const susunRingkasan = () => {
        const box = document.getElementById('vxRev');
        box.replaceChildren();
        err3.textContent = '';

        const info = document.createElement('div');
        info.className = 'vx-rev-jenis';
        info.append('Jalur verifikasi: ');
        const b = document.createElement('b');
        b.textContent = jalur() === 'umum' ? 'Umum (KTP dan selfie)' : 'Pelajar / siswa';
        info.append(b);
        box.append(info);

        if (jalur() === 'umum') {
            const figs = document.createElement('div');
            figs.className = 'vx-figs';
            document.querySelectorAll('[data-foto]').forEach(p => {
                const src = p.querySelector('img').getAttribute('src');
                if (!src) return;
                const fig = document.createElement('figure');
                const im = document.createElement('img'); im.src = src; im.alt = p.dataset.label;
                const cap = document.createElement('figcaption'); cap.textContent = p.dataset.label;
                fig.append(im, cap); figs.append(fig);
            });
            box.append(figs);
        } else {
            const dl = document.createElement('dl');
            dl.className = 'vx-dl';
            aturan.forEach(([nama, label]) => {
                const dt = document.createElement('dt'); dt.textContent = label;
                const dd = document.createElement('dd'); dd.textContent = form.querySelector('[name=' + nama + ']').value.trim() || '-';
                dl.append(dt, dd);
            });
            box.append(dl);
        }
    };

    form.querySelectorAll('[data-next]').forEach(b => b.addEventListener('click', () => {
        if (langkah === 2 && !cekLangkah2()) return;
        tampil(Math.min(3, langkah + 1));
    }));
    form.querySelectorAll('[data-prev]').forEach(b => b.addEventListener('click', () => tampil(Math.max(1, langkah - 1))));

    /* ---------- Pratinjau dan hapus foto ---------- */
    const setFoto = (box, file) => {
        const ph = box.querySelector('.vx-ph');
        const img = box.querySelector('img'), kosong = box.querySelector('.vx-empty');
        const hapus = box.querySelector('[data-hapus]'), input = box.querySelector('input[type=file]');
        if (img.dataset.url) URL.revokeObjectURL(img.dataset.url);
        if (file) {
            const url = URL.createObjectURL(file);
            img.src = url; img.dataset.url = url;
            img.hidden = false; kosong.hidden = true; hapus.hidden = false; ph.classList.add('has');
        } else {
            img.removeAttribute('src'); delete img.dataset.url;
            img.hidden = true; kosong.hidden = false; hapus.hidden = true; ph.classList.remove('has');
            input.value = '';
        }
    };

    document.querySelectorAll('[data-foto]').forEach(box => {
        box.querySelector('input[type=file]').addEventListener('change', e => {
            const f = e.target.files[0] || null;
            if (f && f.size > MAKS) {
                err2.textContent = 'Ukuran gambar maksimal 5 MB. Pilih foto yang lebih kecil.';
                setFoto(box, null);
                return;
            }
            err2.textContent = '';
            setFoto(box, f);
        });
        box.querySelector('[data-hapus]').addEventListener('click', () => { setFoto(box, null); err2.textContent = ''; });
    });

    /* ---------- Kamera (getUserMedia: butuh https atau 127.0.0.1) ---------- */
    const dlg = document.getElementById('camDlg');
    const vid = document.getElementById('camVideo');
    const pesan = document.getElementById('camMsg');
    let stream = null, target = null, facing = 'user';

    const stop = () => {
        if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
        vid.srcObject = null;
    };

    const nyala = async () => {
        stop();
        pesan.textContent = '';
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            pesan.textContent = 'Kamera tidak bisa dipakai di alamat ini. Buka lewat https atau 127.0.0.1, atau pakai tombol "Pilih file".';
            return;
        }
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: facing }, width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: false,
            });
            vid.srcObject = stream;
            await vid.play();
            vid.classList.toggle('mirror', facing === 'user');
        } catch (e) {
            pesan.textContent =
                e.name === 'NotAllowedError' ? 'Izin kamera ditolak. Klik ikon gembok di address bar, izinkan Kamera, lalu coba lagi.'
                : e.name === 'NotFoundError' ? 'Kamera tidak ditemukan di perangkat ini. Pakai tombol "Pilih file".'
                : e.name === 'NotReadableError' ? 'Kamera sedang dipakai aplikasi lain. Tutup aplikasi itu lalu coba lagi.'
                : 'Kamera tidak bisa dibuka (' + e.name + '). Pakai tombol "Pilih file".';
        }
    };

    document.querySelectorAll('[data-cam]').forEach(b => b.addEventListener('click', () => {
        target = b.closest('[data-foto]');
        facing = b.dataset.facing;
        dlg.showModal();
        nyala();
    }));

    document.getElementById('camGanti').addEventListener('click', () => {
        facing = facing === 'user' ? 'environment' : 'user';
        nyala();
    });

    document.getElementById('camAmbil').addEventListener('click', () => {
        if (!stream || !vid.videoWidth || !target) return;
        const c = document.createElement('canvas');
        c.width = vid.videoWidth; c.height = vid.videoHeight;
        c.getContext('2d').drawImage(vid, 0, 0);
        c.toBlob(blob => {
            if (!blob) { pesan.textContent = 'Gagal mengambil foto. Coba lagi.'; return; }
            const file = new File([blob], target.dataset.foto + '-' + Date.now() + '.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(file);
            target.querySelector('input[type=file]').files = dt.files;
            setFoto(target, file);
            err2.textContent = '';
            dlg.close();
        }, 'image/jpeg', 0.9);
    });

    document.getElementById('camTutup').addEventListener('click', () => dlg.close());
    dlg.addEventListener('close', stop);

    /* ---------- Kirim ---------- */
    form.addEventListener('submit', e => {
        if (!cekLangkah2()) { e.preventDefault(); tampil(2); return; }
        if (!document.getElementById('vxAck').checked) {
            e.preventDefault();
            err3.textContent = 'Centang pernyataan di atas sebelum mengirim.';
            return;
        }
        const b = document.getElementById('vKirim');
        b.disabled = true; b.textContent = 'Mengirim...';
    });

    aturPanel();
    tampil(+form.dataset.start || 1);
    window.scrollTo(0, 0);
})();
</script>
@endif
@endpush