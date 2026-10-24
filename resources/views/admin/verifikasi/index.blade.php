@extends('admin.layout')
 
@section('title', 'Verifikasi peminjam')
 
@section('content')
@php
    $q = (string) ($q ?? '');
 
    // [label, latar badge, teks badge, warna tab aktif]
    $tabs = [
        'menunggu'  => ['Menunggu',  '#FDF0D5', '#A15C07', '#E8960B'],
        'disetujui' => ['Disetujui', '#DFF5E9', '#0D7A45', '#16A05B'],
        'ditolak'   => ['Ditolak',   '#FDE4E1', '#B42318', '#E5372B'],
    ];
 
    $palet = ['#2760E0', '#7C3AED', '#059669', '#D97706', '#DB2777', '#0284C7', '#EA580C', '#4F46E5'];
 
    $users->withQueryString();
@endphp
 
<style>
    .vf { --spring: cubic-bezier(.34, 1.56, .64, 1); --ink: #1B2A4B; --mut: #5F6E8C; --ln: #D9E0EE; --soft: #F1F5FD; max-width: 1200px; margin: 0 auto; color: var(--ink); }
    .vf *, .vf *::before, .vf *::after { box-sizing: border-box; }
    .vf h1, .vf h2, .vf p { margin: 0; }
 
    /* ----- Hero ----- */
    .vf-hero { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 18px; padding: 28px 30px; margin-bottom: 20px; border-radius: 20px; color: #fff; background: linear-gradient(120deg, #2760E0 0%, #1B43AE 60%, #16358C 100%); box-shadow: 0 16px 32px -14px rgba(27, 67, 174, .6); }
    .vf-hero::before, .vf-hero::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255, 255, 255, .08); pointer-events: none; }
    .vf-hero::before { width: 230px; height: 230px; right: -60px; top: -100px; }
    .vf-hero::after { width: 140px; height: 140px; right: 150px; bottom: -80px; }
    .vf-hero > * { position: relative; z-index: 1; }
    .vf-hero h1 { font-size: 1.6rem; font-weight: 800; letter-spacing: -.01em; margin-bottom: 5px; }
    .vf-hero p { max-width: 560px; color: rgba(255, 255, 255, .85); font-size: .93rem; line-height: 1.6; }
 
    .vf-search { display: flex; gap: 8px; }
    .vf-search-box { position: relative; }
    .vf-search-box svg { position: absolute; left: 12px; top: 50%; width: 18px; height: 18px; transform: translateY(-50%); fill: none; stroke: #7A88A8; stroke-width: 2; stroke-linecap: round; pointer-events: none; }
    .vf-input { width: 260px; max-width: 100%; padding: 11px 14px 11px 38px; border: 1px solid transparent; border-radius: 12px; font: inherit; font-size: .9rem; color: var(--ink); background: #fff; transition: box-shadow .18s, border-color .18s; }
    .vf-input:focus { outline: 0; box-shadow: 0 0 0 4px rgba(255, 255, 255, .35); }
 
    /* ----- Tombol ----- */
    .vf-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 15px; border: 1px solid transparent; border-radius: 11px; font: inherit; font-weight: 700; font-size: .85rem; line-height: 1.2; text-decoration: none; cursor: pointer; white-space: nowrap; }
    .vf-btn svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .vf-btn:focus-visible { outline: 2px solid #2760E0; outline-offset: 2px; }
    .vf-btn.white { background: #fff; color: #1B43AE; }
    .vf-btn.white:hover { background: #F1F5FD; }
    .vf-btn.ghost { background: #fff; color: #33415F; border-color: var(--ln); }
    .vf-btn.ghost:hover { background: var(--soft); border-color: #B9C6E6; }
    .vf-btn.ok { background: #16A05B; color: #fff; box-shadow: 0 8px 16px -8px rgba(22, 160, 91, .9); }
    .vf-btn.ok:hover { background: #118049; }
    .vf-btn.bad { background: #E5372B; color: #fff; box-shadow: 0 8px 16px -8px rgba(229, 55, 43, .9); }
    .vf-btn.bad:hover { background: #C42A1F; }
    .vf-btn.pri { background: #2760E0; color: #fff; box-shadow: 0 8px 16px -8px rgba(39, 96, 224, .9); }
    .vf-btn.pri:hover { background: #1B43AE; }
 
    /* ----- Tab status ----- */
    .vf-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px; }
    .vf-tab { display: inline-flex; align-items: center; gap: 9px; padding: 9px 16px; border: 1px solid var(--ln); border-radius: 999px; background: #fff; color: #33415F; font-size: .88rem; font-weight: 700; text-decoration: none; transition: background-color .18s, color .18s, border-color .18s, transform .18s, box-shadow .18s; }
    .vf-tab i { width: 8px; height: 8px; border-radius: 50%; background: var(--c); }
    .vf-tab small { min-width: 24px; padding: 1px 8px; border-radius: 999px; background: var(--bg); color: var(--fg); font-size: .75rem; font-weight: 800; text-align: center; }
    .vf-tab:hover { transform: translateY(-1px); border-color: var(--c); }
    .vf-tab.on { background: var(--c); border-color: var(--c); color: #fff; box-shadow: 0 10px 20px -10px var(--c); }
    .vf-tab.on i { background: #fff; }
    .vf-tab.on small { background: rgba(255, 255, 255, .25); color: #fff; }
 
    /* ----- Kartu tabel ----- */
    .vf-card { overflow: hidden; background: #fff; border: 1px solid var(--ln); border-radius: 18px; box-shadow: 0 10px 26px -18px rgba(27, 42, 75, .35); }
    .vf-scroll { overflow-x: auto; }
    .vf-tbl { width: 100%; border-collapse: collapse; }
    .vf-tbl th { padding: 14px 18px; background: var(--soft); color: var(--mut); font-size: .74rem; font-weight: 800; letter-spacing: .06em; text-align: left; text-transform: uppercase; white-space: nowrap; }
    .vf-tbl td { padding: 16px 18px; border-top: 1px solid #E8EDF7; vertical-align: middle; font-size: .9rem; }
    .vf-tbl tbody tr { transition: background-color .15s; }
    .vf-tbl tbody tr:hover { background: #F8FAFF; }
    .vf-tbl .r { text-align: right; }
 
    .vf-who { display: flex; align-items: center; gap: 12px; min-width: 220px; }
    .vf-ava { width: 42px; height: 42px; flex: none; display: grid; place-items: center; border-radius: 13px; color: #fff; font-weight: 800; font-size: 1.05rem; }
    .vf-who b { display: block; font-weight: 700; overflow-wrap: anywhere; }
    .vf-who div span { display: block; color: var(--mut); font-size: .8rem; overflow-wrap: anywhere; }
 
    .vf-sub { margin-top: 2px; color: var(--mut); font-size: .78rem; }
    .vf-acts { display: flex; gap: 8px; flex-wrap: wrap; }
    .vf-r { justify-content: flex-end; }
 
    .vf-pill { display: inline-flex; align-items: center; gap: 7px; padding: 4px 12px; border-radius: 999px; font-size: .78rem; font-weight: 800; }
    .vf-pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .vf-alasan { max-width: 260px; margin-top: 6px; padding: 7px 10px; border-radius: 10px; background: #FDE4E1; color: #B42318; font-size: .8rem; line-height: 1.5; }
 
    .vf-empty { padding: 56px 20px; text-align: center; color: var(--mut); }
    .vf-empty-ic { width: 70px; height: 70px; margin: 0 auto 14px; display: grid; place-items: center; border-radius: 50%; background: #E8EEFC; color: #1B43AE; }
    .vf-empty-ic svg { width: 32px; height: 32px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .vf-empty b { display: block; margin-bottom: 4px; color: var(--ink); font-size: 1.02rem; }
 
    /* ----- Halaman ----- */
    .vf-pager { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 16px; color: var(--mut); font-size: .86rem; }
    .vf-pages { display: flex; gap: 6px; flex-wrap: wrap; }
    .vf-pg { min-width: 38px; height: 38px; padding: 0 12px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--ln); border-radius: 11px; background: #fff; color: #33415F; font-weight: 700; font-size: .86rem; text-decoration: none; transition: background-color .15s, transform .15s; }
    .vf-pg:hover { background: var(--soft); transform: translateY(-1px); }
    .vf-pg.on { background: #2760E0; border-color: #2760E0; color: #fff; }
    .vf-pg.off { opacity: .45; pointer-events: none; }
 
    .vf-alert { margin-bottom: 16px; padding: 12px 16px; border-radius: 12px; background: #FDE4E1; color: #B42318; font-size: .9rem; font-weight: 600; }
 
    /* ----- Dialog (margin:auto wajib: reset Tailwind menghapus margin bawaan dialog) ----- */
    .vf-dlg { width: min(680px, calc(100% - 24px)); max-height: calc(100vh - 32px); margin: auto; padding: 0; border: 0; border-radius: 22px; background: #fff; color: var(--ink); overflow: hidden; box-shadow: 0 30px 70px -20px rgba(8, 22, 70, .65); }
    .vf-dlg.sm { width: min(460px, calc(100% - 24px)); }
    .vf-dlg::backdrop { background: rgba(12, 22, 48, .55); backdrop-filter: blur(5px); }
    .vf-dlg[open] { animation: vfIn .34s var(--spring); }
    .vf-dlg[open]::backdrop { animation: vfFade .25s ease; }
    .vf-dlg.closing { animation: vfOut .16s ease forwards; }
    .vf-dlg.closing::backdrop { animation: vfFadeOut .16s ease forwards; }
    @keyframes vfIn { from { opacity: 0; transform: translateY(24px) scale(.94); } to { opacity: 1; transform: none; } }
    @keyframes vfOut { to { opacity: 0; transform: translateY(12px) scale(.97); } }
    @keyframes vfFade { from { opacity: 0; } to { opacity: 1; } }
    @keyframes vfFadeOut { to { opacity: 0; } }
    @keyframes vfSpin { to { transform: rotate(360deg); } }
 
    .vf-dh { display: flex; align-items: center; gap: 12px; padding: 18px 22px; border-bottom: 1px solid #E8EDF7; }
    .vf-dh h2 { flex: 1; min-width: 0; font-size: 1.08rem; font-weight: 800; overflow-wrap: anywhere; }
    .vf-dic { width: 40px; height: 40px; flex: none; display: grid; place-items: center; border-radius: 12px; background: #E8EEFC; color: #1B43AE; }
    .vf-dic.bad { background: #FDE4E1; color: #E5372B; }
    .vf-dic svg { width: 21px; height: 21px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .vf-x { width: 36px; height: 36px; flex: none; display: grid; place-items: center; border: 0; border-radius: 10px; background: transparent; color: var(--mut); cursor: pointer; }
    .vf-x:hover { background: var(--soft); color: var(--ink); }
    .vf-x svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
    .vf-db { padding: 20px 22px; overflow-y: auto; max-height: calc(100vh - 190px); }
    .vf-df { display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; padding: 14px 22px 20px; }
 
    .vf-imgbox { position: relative; min-height: 180px; display: grid; place-items: center; border-radius: 14px; background: var(--soft); overflow: hidden; }
    .vf-imgbox img { display: block; max-width: 100%; max-height: 62vh; object-fit: contain; border-radius: 10px; }
    .vf-load { position: absolute; width: 34px; height: 34px; border: 3px solid #C3D1F2; border-top-color: #2760E0; border-radius: 50%; animation: vfSpin .8s linear infinite; }
    .vf-imgbox.done .vf-load { display: none; }
    .vf-imgerr { display: none; padding: 20px; color: #B42318; font-weight: 600; text-align: center; }
    .vf-imgbox.err .vf-imgerr { display: block; }
    .vf-imgbox.err img, .vf-imgbox.err .vf-load { display: none; }
 
    .vf-dl { display: grid; grid-template-columns: 120px 1fr; gap: 0; margin: 0; font-size: .92rem; }
    .vf-dl dt, .vf-dl dd { margin: 0; padding: 11px 0; border-bottom: 1px solid #E8EDF7; }
    .vf-dl dt { color: var(--mut); font-weight: 600; }
    .vf-dl dd { font-weight: 600; overflow-wrap: anywhere; }
    .vf-dl dt:last-of-type, .vf-dl dd:last-of-type { border-bottom: 0; }
 
    .vf-lbl { display: block; margin-bottom: 7px; font-size: .88rem; font-weight: 700; }
    .vf-ta { width: 100%; min-height: 110px; padding: 12px 14px; border: 1px solid var(--ln); border-radius: 12px; background: #fff; font: inherit; font-size: .92rem; color: var(--ink); resize: vertical; transition: border-color .18s, box-shadow .18s; }
    .vf-ta:focus { outline: 0; border-color: #2760E0; box-shadow: 0 0 0 4px rgba(39, 96, 224, .18); }
    .vf-meta { display: flex; justify-content: space-between; gap: 10px; margin-top: 6px; color: var(--mut); font-size: .78rem; }
    .vf-chips { display: flex; gap: 7px; flex-wrap: wrap; margin: 0 0 12px; }
    .vf-chip { padding: 6px 12px; border: 1px solid var(--ln); border-radius: 999px; background: #fff; color: #33415F; font: inherit; font-size: .78rem; font-weight: 600; cursor: pointer; transition: background-color .15s, border-color .15s, transform .15s; }
    .vf-chip:hover { background: var(--soft); border-color: #2760E0; transform: translateY(-1px); }
 
    /* ----- Responsif: baris tabel menjadi kartu di ponsel ----- */
    @media (max-width: 820px) {
        .vf-hero { padding: 22px 20px; }
        .vf-hero h1 { font-size: 1.35rem; }
        .vf-search { width: 100%; }
        .vf-search-box { flex: 1; }
        .vf-input { width: 100%; }
        .vf-tbl, .vf-tbl tbody, .vf-tbl tr, .vf-tbl td { display: block; }
        .vf-tbl thead { display: none; }
        .vf-tbl tr { margin: 12px; padding: 6px 0; border: 1px solid var(--ln); border-radius: 16px; }
        .vf-tbl tbody tr:hover { background: #fff; }
        .vf-tbl td { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; padding: 10px 16px; border-top: 0; text-align: right; }
        .vf-tbl td::before { content: attr(data-label); flex: none; padding-top: 2px; color: var(--mut); font-size: .72rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
        .vf-tbl td.first { display: block; padding-top: 14px; text-align: left; }
        .vf-tbl td.first::before { display: none; }
        .vf-who { min-width: 0; }
        .vf-acts { justify-content: flex-end; }
        .vf-alasan { margin-left: auto; text-align: left; }
        .vf-pager { justify-content: center; }
        .vf-dl { grid-template-columns: 96px 1fr; }
    }
    @media (max-width: 520px) {
        .vf-dlg { width: calc(100% - 16px); }
        .vf-df .vf-btn { flex: 1; }
    }
    @media (prefers-reduced-motion: reduce) {
        .vf-dlg[open], .vf-dlg.closing, .vf-dlg[open]::backdrop { animation: none; }
    }
</style>
 
<div class="vf">
 
    {{-- Judul + pencarian --}}
    <header class="vf-hero">
        <div>
            <h1>Verifikasi peminjam</h1>
            <p>Periksa foto KTP dan selfie (jalur umum) atau data NIS (jalur pelajar) sebelum peminjam boleh mengajukan peminjaman.</p>
        </div>
 
        <form class="vf-search" method="GET" action="{{ route('admin.verifikasi.index') }}" role="search">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="vf-search-box">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input class="vf-input" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email" aria-label="Cari peminjam">
            </div>
            <button class="vf-btn white" type="submit">Cari</button>
            @if ($q !== '')
                <a class="vf-btn white" href="{{ route('admin.verifikasi.index', ['tab' => $tab]) }}" title="Hapus pencarian">Reset</a>
            @endif
        </form>
    </header>
 
    @if ($errors->any())
        <div class="vf-alert" role="alert">{{ $errors->first() }}</div>
    @endif
 
    {{-- Tab status --}}
    <nav class="vf-tabs" aria-label="Status verifikasi">
        @foreach ($tabs as $kunci => [$label, $bgT, $fgT, $cT])
            <a class="vf-tab {{ $tab === $kunci ? 'on' : '' }}"
               style="--c:{{ $cT }};--bg:{{ $bgT }};--fg:{{ $fgT }}"
               href="{{ route('admin.verifikasi.index', array_filter(['tab' => $kunci, 'q' => $q])) }}"
               @if ($tab === $kunci) aria-current="page" @endif>
                <i aria-hidden="true"></i>{{ $label }} <small>{{ $hitung[$kunci] ?? 0 }}</small>
            </a>
        @endforeach
    </nav>
 
    {{-- Tabel --}}
    <section class="vf-card">
        <div class="vf-scroll">
        <table class="vf-tbl">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Dikirim</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th class="r">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    @php
                        [$lbl, $bg, $fg] = $tabs[$u->verifikasi_status] ?? [ucfirst($u->verifikasi_status), '#EEF2FA', '#5a6a8c'];
                        $warnaAva = $palet[crc32($u->name) % count($palet)];
                        // Tanda kutip dibuang agar aman dipakai di dalam confirm('...')
                        $namaAman = str_replace(["'", '"', '\\'], '', $u->name);
                    @endphp
                    <tr>
                        <td class="first" data-label="Peminjam">
                            <div class="vf-who">
                                <span class="vf-ava" style="background:{{ $warnaAva }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                                <div>
                                    <b>{{ $u->name }}</b>
                                    <span>{{ $u->email }}</span>
                                </div>
                            </div>
                        </td>
 
                        <td data-label="Dikirim">
                            <div>
                                @if ($u->verifikasi_dikirim_at)
                                    {{ $u->verifikasi_dikirim_at->translatedFormat('j M Y, H:i') }}
                                    <div class="vf-sub">{{ $u->verifikasi_dikirim_at->diffForHumans() }}</div>
                                @else
                                    <span class="vf-sub">-</span>
                                @endif
                            </div>
                        </td>
 
                        <td data-label="Data">
                            <div>
                                @if ($u->verifikasi_jenis === 'siswa')
                                    <button type="button" class="vf-btn ghost" data-siswa="{{ json_encode([
                                        'Nama' => $u->verifikasi_nama_lengkap,
                                        'NIS' => $u->verifikasi_nis,
                                        'Kelas' => $u->verifikasi_kelas,
                                        'Asal sekolah' => $u->verifikasi_asal_sekolah,
                                        'Nomor HP' => $u->verifikasi_no_hp,
                                        'Alamat' => $u->verifikasi_alamat,
                                    ], JSON_UNESCAPED_UNICODE) }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 10h8M8 14h5"/></svg>
                                        Data pelajar
                                    </button>
                                    <div class="vf-sub">NIS {{ $u->verifikasi_nis }}</div>
                                @elseif ($u->verifikasi_ktp && $u->verifikasi_selfie)
                                    <div class="vf-acts">
                                        <button type="button" class="vf-btn ghost" data-foto="{{ route('verifikasi.foto', [$u, 'ktp']) }}" data-judul="KTP · {{ $u->name }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M14 10h4M14 14h4M6 16c.6-1.4 1.6-2 3-2s2.4.6 3 2"/></svg>
                                            KTP
                                        </button>
                                        <button type="button" class="vf-btn ghost" data-foto="{{ route('verifikasi.foto', [$u, 'selfie']) }}" data-judul="Selfie · {{ $u->name }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c1-4 4-6 8-6s7 2 8 6"/></svg>
                                            Selfie
                                        </button>
                                    </div>
                                @else
                                    <span class="vf-sub">Belum ada foto</span>
                                @endif
                            </div>
                        </td>
 
                        <td data-label="Status">
                            <div>
                                <span class="vf-pill" style="background:{{ $bg }};color:{{ $fg }}">{{ $lbl }}</span>
                                @if ($u->verifikasi_status === 'ditolak' && $u->verifikasi_alasan)
                                    <div class="vf-alasan">{{ $u->verifikasi_alasan }}</div>
                                @endif
                                @if ($u->verifikasi_diproses_at && $u->verifikasi_status !== 'menunggu')
                                    <div class="vf-sub">{{ $u->verifikasi_diproses_at->translatedFormat('j M Y') }}</div>
                                @endif
                            </div>
                        </td>
 
                        <td class="r" data-label="Aksi">
                            @if ($u->verifikasi_status === 'menunggu')
                                <div class="vf-acts vf-r">
                                    {{-- onsubmit confirm(...) otomatis diubah admin.layout menjadi modal --}}
                                    <form method="POST" action="{{ route('admin.verifikasi.setujui', $u) }}"
                                          onsubmit="return confirm('Peminjam {{ $namaAman }} akan bisa mengajukan peminjaman setelah disetujui.')"
                                          data-cf-title="Setujui verifikasi?" data-cf-yes="Ya, setujui">
                                        @csrf
                                        <button class="vf-btn ok" type="submit">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                                            Setujui
                                        </button>
                                    </form>
                                    <button type="button" class="vf-btn bad" data-tolak="{{ route('admin.verifikasi.tolak', $u) }}" data-nama="{{ $u->name }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                                        Tolak
                                    </button>
                                </div>
                            @else
                                <span class="vf-sub">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:0;display:table-cell">
                            <div class="vf-empty">
                                <div class="vf-empty-ic">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>
                                    </svg>
                                </div>
                                @if ($q !== '')
                                    <b>Tidak ada hasil</b>
                                    Tidak ada peminjam yang cocok dengan "{{ $q }}" di tab ini.
                                @else
                                    <b>Belum ada data</b>
                                    Belum ada verifikasi berstatus {{ strtolower($tabs[$tab][0] ?? $tab) }}.
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </section>
 
    {{-- Halaman --}}
    @if ($users->total() > 0)
        <div class="vf-pager">
            <span>Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} peminjam</span>
 
            @if ($users->hasPages())
                <nav class="vf-pages" aria-label="Halaman">
                    <a class="vf-pg {{ $users->onFirstPage() ? 'off' : '' }}" href="{{ $users->previousPageUrl() ?? '#' }}" aria-label="Sebelumnya">‹</a>
                    @foreach (range(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $p)
                        <a class="vf-pg {{ $p === $users->currentPage() ? 'on' : '' }}" href="{{ $users->url($p) }}"
                           @if ($p === $users->currentPage()) aria-current="page" @endif>{{ $p }}</a>
                    @endforeach
                    <a class="vf-pg {{ $users->hasMorePages() ? '' : 'off' }}" href="{{ $users->nextPageUrl() ?? '#' }}" aria-label="Berikutnya">›</a>
                </nav>
            @endif
        </div>
    @endif
</div>
 
{{-- Pratinjau foto --}}
<dialog class="vf-dlg" id="fotoDlg" aria-labelledby="fotoJudul">
    <div class="vf-dh">
        <span class="vf-dic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="m21 16-5-5-8 8"/></svg></span>
        <h2 id="fotoJudul">Foto</h2>
        <button type="button" class="vf-x" data-tutup aria-label="Tutup"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </div>
    <div class="vf-db">
        <div class="vf-imgbox" id="fotoBox">
            <span class="vf-load" aria-hidden="true"></span>
            <img id="fotoImg" alt="Foto verifikasi">
            <div class="vf-imgerr">Foto tidak dapat dimuat.</div>
        </div>
    </div>
    <div class="vf-df">
        <a class="vf-btn ghost" id="fotoBuka" href="#" target="_blank" rel="noopener">Buka di tab baru</a>
        <button type="button" class="vf-btn pri" data-tutup>Tutup</button>
    </div>
</dialog>
 
{{-- Data pelajar --}}
<dialog class="vf-dlg sm" id="siswaDlg" aria-labelledby="siswaJudul">
    <div class="vf-dh">
        <span class="vf-dic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 10h8M8 14h5"/></svg></span>
        <h2 id="siswaJudul">Data pelajar</h2>
        <button type="button" class="vf-x" data-tutup aria-label="Tutup"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </div>
    <div class="vf-db"><dl class="vf-dl" id="siswaList"></dl></div>
    <div class="vf-df"><button type="button" class="vf-btn pri" data-tutup>Tutup</button></div>
</dialog>
 
{{-- Alasan penolakan --}}
<dialog class="vf-dlg sm" id="tolakDlg" aria-labelledby="tolakJudul">
    <form method="POST" id="tolakForm">
        @csrf
        <div class="vf-dh">
            <span class="vf-dic bad"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/></svg></span>
            <h2 id="tolakJudul">Tolak verifikasi</h2>
            <button type="button" class="vf-x" data-tutup aria-label="Tutup"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="vf-db">
            <label class="vf-lbl" for="tolakAlasan">Alasan penolakan untuk <span id="tolakNama"></span></label>
 
            <div class="vf-chips" aria-label="Alasan cepat">
                <button type="button" class="vf-chip" data-alasan="Foto KTP buram atau tidak terbaca. Mohon unggah ulang dengan pencahayaan lebih terang.">Foto buram</button>
                <button type="button" class="vf-chip" data-alasan="Foto selfie tidak sesuai. Pastikan wajah terlihat jelas sambil memegang KTP.">Selfie tidak sesuai</button>
                <button type="button" class="vf-chip" data-alasan="Data yang diisi tidak lengkap atau tidak sesuai. Mohon periksa dan kirim ulang.">Data tidak lengkap</button>
            </div>
 
            <textarea class="vf-ta" id="tolakAlasan" name="alasan" required minlength="5" maxlength="255"
                      placeholder="Contoh: foto KTP buram, mohon unggah ulang dengan pencahayaan lebih terang."></textarea>
            <div class="vf-meta">
                <span>Alasan ini ditampilkan ke peminjam agar ia tahu apa yang harus diperbaiki.</span>
                <span id="tolakHitung">0/255</span>
            </div>
        </div>
        <div class="vf-df">
            <button type="button" class="vf-btn ghost" data-tutup>Batal</button>
            <button type="submit" class="vf-btn bad">Tolak verifikasi</button>
        </div>
    </form>
</dialog>
@endsection
 
@push('scripts')
<script>
(() => {
    const $ = id => document.getElementById(id);
    const fotoDlg = $('fotoDlg'), siswaDlg = $('siswaDlg'), tolakDlg = $('tolakDlg');
    const alasan = $('tolakAlasan');
 
    // class "lock" milik admin.layout: mengunci scroll halaman saat dialog terbuka
    const buka = dlg => { document.body.classList.add('lock'); dlg.showModal(); };
    const tutup = dlg => {
        if (!dlg.open || dlg.classList.contains('closing')) return;
        dlg.classList.add('closing');
        setTimeout(() => { dlg.close(); dlg.classList.remove('closing'); }, 160);
    };
    const luar = (dlg, e) => {
        const r = dlg.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
 
    [fotoDlg, siswaDlg, tolakDlg].forEach(dlg => {
        dlg.addEventListener('cancel', e => { e.preventDefault(); tutup(dlg); });          // tombol Esc
        dlg.addEventListener('click', e => { if (e.target === dlg && luar(dlg, e)) tutup(dlg); });
        dlg.addEventListener('close', () => document.body.classList.remove('lock'));
        dlg.querySelectorAll('[data-tutup]').forEach(b => b.addEventListener('click', () => tutup(dlg)));
    });
 
    // Pratinjau foto
    const box = $('fotoBox'), img = $('fotoImg');
    img.addEventListener('load', () => box.classList.add('done'));
    img.addEventListener('error', () => { if (img.getAttribute('src')) box.classList.add('done', 'err'); });
    fotoDlg.addEventListener('close', () => img.removeAttribute('src'));
 
    function hitung() { $('tolakHitung').textContent = alasan.value.length + '/255'; }
    alasan.addEventListener('input', hitung);
 
    document.addEventListener('click', e => {
        const foto = e.target.closest('[data-foto]');
        if (foto) {
            box.classList.remove('done', 'err');
            $('fotoJudul').textContent = foto.dataset.judul;
            $('fotoBuka').href = foto.dataset.foto;
            img.src = foto.dataset.foto;
            buka(fotoDlg);
            return;
        }
 
        const siswa = e.target.closest('[data-siswa]');
        if (siswa) {
            const list = $('siswaList');
            list.replaceChildren();
            Object.entries(JSON.parse(siswa.dataset.siswa)).forEach(([k, v]) => {
                const dt = document.createElement('dt'); dt.textContent = k;
                const dd = document.createElement('dd'); dd.textContent = v || '-';
                list.append(dt, dd);
            });
            buka(siswaDlg);
            return;
        }
 
        const tolak = e.target.closest('[data-tolak]');
        if (tolak) {
            $('tolakForm').action = tolak.dataset.tolak;
            $('tolakNama').textContent = tolak.dataset.nama;
            alasan.value = '';
            hitung();
            buka(tolakDlg);
            setTimeout(() => alasan.focus(), 60);
            return;
        }
 
        const chip = e.target.closest('[data-alasan]');
        if (chip) {
            alasan.value = chip.dataset.alasan;
            hitung();
            alasan.focus();
        }
    });
})();
</script>
@endpush