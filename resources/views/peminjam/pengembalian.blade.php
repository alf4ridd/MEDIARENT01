@extends('layouts.peminjam-sidebar')

@section('title', 'Pengembalian')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');

    // Peringatan paling mendesak (hanya satu yang ditampilkan)
    $hariIniItem = $dipinjam->firstWhere('fase', 'hari-ini');
    $segeraItem  = $dipinjam->firstWhere('fase', 'segera');

    $teksSisa = function ($p) {
        return match (true) {
            $p->sisa_hari < 0  => 'Terlambat ' . $p->telat_hari . ' hari',
            $p->sisa_hari === 0 => 'Jatuh tempo hari ini',
            $p->sisa_hari === 1 => 'Jatuh tempo besok',
            default => $p->sisa_hari . ' hari lagi',
        };
    };

    $labelDenda = match (true) {
        $totalTagihan > 0 && $dendaBerjalan > 0 => 'Total denda saat ini',
        $totalTagihan > 0                       => 'Denda belum dibayar',
        default                                 => 'Denda berjalan',
    };
@endphp

<style>
    .pg { --ink: #14234a; --mut: #5f6e8c; --ln: #dde4f2; --soft: #f1f5fd; --blue: #2f5fd0; --deep: #0d2b86; --red: #e5372b; --amber: #e8960b; --green: #16a05b; max-width: 1120px; margin: 0 auto; color: var(--ink); }
    .pg *, .pg *::before, .pg *::after { box-sizing: border-box; }
    .pg h1, .pg h2, .pg h3, .pg p { margin: 0; }
    .pg svg { fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    /* ----- Penanda real time ----- */
    .pg-live { display: flex; align-items: center; justify-content: flex-end; gap: 8px; margin: 0 4px 8px; color: var(--mut); font-size: .78rem; font-weight: 600; }
    .pg-live i { width: 8px; height: 8px; border-radius: 50%; background: var(--green); box-shadow: 0 0 0 0 rgba(22, 160, 91, .55); animation: pgPulse 2s infinite; }
    .pg-live.off i { background: var(--amber); animation: none; }
    .pg-live.stop i { background: var(--red); animation: none; }
    @keyframes pgPulse { 70% { box-shadow: 0 0 0 7px rgba(22, 160, 91, 0); } 100% { box-shadow: 0 0 0 0 rgba(22, 160, 91, 0); } }

    /* ----- Hero ----- */
    .pg-hero { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; padding: 30px 36px; margin-bottom: 18px; border-radius: 22px; color: #fff; background: linear-gradient(120deg, #0a2377 0%, #1b43ae 55%, #2f6cf0 100%); box-shadow: 0 18px 36px -18px rgba(13, 43, 134, .7); }
    .pg-hero::before { content: ""; position: absolute; right: -70px; top: -110px; width: 260px; height: 260px; border-radius: 50%; background: rgba(255, 255, 255, .08); pointer-events: none; }
    .pg-hero > * { position: relative; z-index: 1; }
    .pg-hero h1 { font-size: 2rem; font-weight: 800; letter-spacing: -.02em; margin-bottom: 6px; }
    .pg-hero p { max-width: 520px; color: rgba(255, 255, 255, .85); font-size: .95rem; line-height: 1.6; }
    .pg-fine { min-width: 210px; padding: 16px 20px; border-radius: 16px; background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .25); backdrop-filter: blur(6px); }
    .pg-fine small { display: block; color: rgba(255, 255, 255, .8); font-size: .8rem; font-weight: 600; }
    .pg-fine b { display: block; margin-top: 2px; font-size: 1.7rem; font-weight: 800; letter-spacing: -.02em; }
    .pg-fine.bad { background: rgba(229, 55, 43, .85); border-color: rgba(255, 255, 255, .35); }

    /* ----- Banner pengingat ----- */
    .pg-note { display: flex; align-items: flex-start; gap: 14px; padding: 14px 18px; margin-bottom: 18px; border-radius: 16px; border: 1px solid; font-size: .92rem; line-height: 1.55; }
    .pg-note svg { width: 22px; height: 22px; flex: none; margin-top: 1px; }
    .pg-note b { font-weight: 800; }
    .pg-note.bad { background: #fde4e1; border-color: #f6b9b3; color: #8f1d14; }
    .pg-note.warn { background: #fdf0d5; border-color: #f2d08c; color: #7a4504; }
    .pg-bill { list-style: none; margin: 8px 0 0; padding: 0; display: grid; gap: 4px; font-size: .86rem; }
    .pg-bill li { display: flex; justify-content: space-between; gap: 14px; padding-top: 4px; border-top: 1px solid rgba(143, 29, 20, .18); }
    .pg-bill span { color: #a8362d; }
    .pg-bill strong { white-space: nowrap; }

    /* ----- Ringkasan ----- */
    .pg-strip { display: grid; grid-template-columns: repeat(3, 1fr); margin-bottom: 18px; background: #fff; border: 1px solid var(--ln); border-radius: 18px; box-shadow: 0 10px 26px -20px rgba(20, 35, 74, .5); }
    .pg-strip > div { padding: 18px 22px; }
    .pg-strip > div + div { border-left: 1px solid var(--ln); }
    .pg-strip small { display: block; color: var(--mut); font-size: .82rem; font-weight: 600; }
    .pg-strip b { display: block; margin-top: 3px; font-size: 1.55rem; font-weight: 800; letter-spacing: -.02em; }
    .pg-strip .r { color: var(--red); }
    .pg-strip .g { color: var(--green); }

    /* ----- Kolom utama ----- */
    .pg-cols { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: 18px; align-items: start; margin-bottom: 18px; }
    .pg-card { background: #fff; border: 1px solid var(--ln); border-radius: 20px; box-shadow: 0 10px 26px -20px rgba(20, 35, 74, .5); }
    .pg-card > h2 { padding: 18px 22px 0; font-size: 1.05rem; font-weight: 800; }
    .pg-card > .sub { padding: 2px 22px 0; color: var(--mut); font-size: .85rem; }

    /* ----- Kalender ----- */
    .pg-cal { padding: 18px 22px 22px; }
    .pg-cal-top { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; }
    .pg-cal-top h2 { flex: 1; padding: 0; font-size: 1.15rem; font-weight: 800; }
    .pg-nav { width: 36px; height: 36px; display: grid; place-items: center; border: 1px solid var(--ln); border-radius: 11px; background: #fff; color: var(--ink); cursor: pointer; }
    .pg-nav:hover { background: var(--soft); }
    .pg-nav svg { width: 18px; height: 18px; }
    .pg-today { height: 36px; padding: 0 13px; border: 1px solid var(--ln); border-radius: 11px; background: #fff; color: var(--ink); font: inherit; font-size: .84rem; font-weight: 700; cursor: pointer; }
    .pg-today:hover { background: var(--soft); }
    .pg-nav:focus-visible, .pg-today:focus-visible, .pg-day:focus-visible, .pg-btn:focus-visible { outline: 2px solid var(--blue); outline-offset: 2px; }

    .pg-week, .pg-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; }
    .pg-week span { padding: 4px 0 8px; color: var(--mut); font-size: .8rem; font-weight: 700; text-align: center; }
    .pg-day { position: relative; aspect-ratio: 1; min-height: 40px; display: grid; place-items: center; border: 0; border-radius: 12px; background: transparent; color: var(--ink); font: inherit; font-size: .92rem; font-weight: 600; cursor: pointer; transition: background-color .15s; }
    .pg-day:hover { background: var(--soft); }
    .pg-day.today { box-shadow: inset 0 0 0 2px var(--blue); }
    .pg-day.sel { outline: 2px solid var(--ink); outline-offset: 2px; }
    .pg-day.has { font-weight: 800; }
    .pg-day.f-aman { background: #e4ecff; color: #1d47b3; }
    .pg-day.f-segera, .pg-day.f-hari-ini { background: #fdf0d5; color: #8a4f05; }
    .pg-day.f-telat { background: #fde4e1; color: #b42318; }
    .pg-day.run::after { content: ""; position: absolute; left: 22%; right: 22%; bottom: 6px; height: 3px; border-radius: 3px; background: var(--red); opacity: .55; }

    .pg-legend { display: flex; flex-wrap: wrap; gap: 8px 18px; margin: 14px 0 0; color: var(--mut); font-size: .8rem; }
    .pg-legend span { display: inline-flex; align-items: center; gap: 7px; }
    .pg-legend i { width: 12px; height: 12px; border-radius: 4px; }

    .pg-detail { margin-top: 16px; padding: 14px 16px; border-radius: 14px; background: var(--soft); }
    .pg-detail h3 { margin-bottom: 8px; font-size: .95rem; font-weight: 800; }
    .pg-detail p { color: var(--mut); font-size: .88rem; }
    .pg-ev { padding: 10px 12px; margin-top: 8px; border-radius: 11px; background: #fff; border-left: 4px solid var(--blue); font-size: .88rem; }
    .pg-ev.f-segera, .pg-ev.f-hari-ini { border-left-color: var(--amber); }
    .pg-ev.f-telat { border-left-color: var(--red); }
    .pg-ev b { display: block; font-weight: 800; }
    .pg-ev span { display: block; margin-top: 2px; color: var(--mut); }

    /* ----- Daftar alat ----- */
    .pg-list { padding: 14px 18px 20px; display: grid; gap: 12px; }
    .pg-item { padding: 16px 18px; border: 1px solid var(--ln); border-left-width: 5px; border-radius: 16px; background: #fff; }
    .pg-item.f-aman { border-left-color: var(--blue); }
    .pg-item.f-segera, .pg-item.f-hari-ini { border-left-color: var(--amber); }
    .pg-item.f-telat { border-left-color: var(--red); background: #fffafa; }
    .pg-item-top { display: flex; justify-content: space-between; gap: 12px; align-items: flex-start; }
    .pg-item h3 { font-size: 1rem; font-weight: 800; overflow-wrap: anywhere; }
    .pg-item .kode { margin-top: 2px; color: var(--mut); font-size: .8rem; }
    .pg-chip { flex: none; padding: 4px 11px; border-radius: 999px; font-size: .78rem; font-weight: 800; white-space: nowrap; }
    .f-aman .pg-chip { background: #e4ecff; color: #1d47b3; }
    .f-segera .pg-chip, .f-hari-ini .pg-chip { background: #fdf0d5; color: #8a4f05; }
    .f-telat .pg-chip { background: #fde4e1; color: #b42318; }

    .pg-bar { height: 8px; margin: 14px 0 8px; border-radius: 8px; background: #e8edf8; overflow: hidden; }
    .pg-bar i { display: block; height: 100%; border-radius: 8px; background: var(--blue); animation: pgFill .9s cubic-bezier(.2, .8, .2, 1) both; }
    .f-segera .pg-bar i, .f-hari-ini .pg-bar i { background: var(--amber); }
    .f-telat .pg-bar i { background: var(--red); }
    @keyframes pgFill { from { width: 0; } }

    .pg-meta { display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; color: var(--mut); font-size: .83rem; }
    .pg-denda { margin-top: 12px; padding: 10px 13px; border-radius: 11px; background: #fde4e1; color: #8f1d14; font-size: .88rem; font-weight: 700; }
    .pg-denda small { display: block; margin-top: 2px; font-weight: 500; font-size: .8rem; }
    .pg-acts { display: flex; margin-top: 12px; }
    .pg-btn { display: inline-flex; align-items: center; gap: 7px; padding: 8px 13px; border: 1px solid var(--ln); border-radius: 11px; background: #fff; color: #33415f; font: inherit; font-size: .82rem; font-weight: 700; text-decoration: none; }
    .pg-btn:hover { background: var(--soft); border-color: #b9c6e6; }
    .pg-btn svg { width: 16px; height: 16px; }
    .pg-btn.pri { background: var(--blue); border-color: var(--blue); color: #fff; }
    .pg-btn.pri:hover { background: var(--deep); }

    .pg-empty { padding: 34px 22px 38px; text-align: center; color: var(--mut); font-size: .9rem; }
    .pg-empty svg { width: 40px; height: 40px; margin-bottom: 10px; color: var(--blue); }
    .pg-empty b { display: block; margin-bottom: 4px; color: var(--ink); font-size: 1rem; }
    .pg-empty .pg-btn { margin-top: 14px; }

    /* ----- Aturan & riwayat ----- */
    .pg-rule { padding: 18px 22px; margin-bottom: 18px; display: flex; gap: 14px; align-items: flex-start; border-radius: 18px; background: var(--soft); border: 1px solid var(--ln); font-size: .9rem; line-height: 1.6; }
    .pg-rule svg { width: 22px; height: 22px; flex: none; margin-top: 2px; color: var(--blue); }
    .pg-rule b { font-weight: 800; }

    .pg-hist { margin-bottom: 8px; }
    .pg-hist-head { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 6px; padding-right: 22px; }
    .pg-scroll { overflow-x: auto; padding: 8px 8px 12px; }
    .pg-tbl { width: 100%; border-collapse: collapse; font-size: .88rem; }
    .pg-tbl th { padding: 10px 14px; color: var(--mut); font-size: .8rem; font-weight: 700; text-align: left; white-space: nowrap; }
    .pg-tbl td { padding: 13px 14px; border-top: 1px solid #e8edf7; white-space: nowrap; }
    .pg-tbl td.n { font-weight: 700; white-space: normal; }
    .pg-tbl .ok { color: var(--green); font-weight: 700; }
    .pg-tbl .no { color: #b42318; font-weight: 800; }
    .pg-tbl .st { display: block; margin-top: 2px; font-size: .75rem; font-weight: 700; }
    .pg-tbl .st.lunas { color: var(--green); }
    .pg-tbl .st.belum { color: var(--amber); }

    @media (max-width: 920px) {
        .pg-cols { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .pg-hero { padding: 24px 22px; }
        .pg-hero h1 { font-size: 1.55rem; }
        .pg-fine { width: 100%; }
        .pg-strip { grid-template-columns: 1fr; }
        .pg-strip > div + div { border-left: 0; border-top: 1px solid var(--ln); }
        .pg-cal { padding: 16px 14px 18px; }
        .pg-week, .pg-grid { gap: 4px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .pg-bar i { animation: none; }
        .pg-live i { animation: none; }
    }
</style>

<div class="pg">

    <div class="pg-live" id="pgLive" role="status" aria-live="polite">
        <i aria-hidden="true"></i><span id="pgLiveTeks">Memperbarui otomatis</span>
    </div>

    {{-- Bagian atas (diperbarui otomatis): hero, pengingat, ringkasan --}}
    <div id="pgTop">

        <header class="pg-hero">
            <div>
                <h1>Pengembalian alat</h1>
                <p>Pantau batas waktu setiap alat yang Anda pinjam. Kembalikan tepat waktu agar tidak kena denda {{ $rp($tarif) }} per hari.</p>
            </div>
            <div class="pg-fine {{ $totalDenda > 0 ? 'bad' : '' }}">
                @if ($totalDenda > 0)
                    <small>{{ $labelDenda }}</small>
                    <b>{{ $rp($totalDenda) }}</b>
                @else
                    <small>Denda saat ini</small>
                    <b>Tidak ada</b>
                @endif
            </div>
        </header>

        {{-- Tagihan denda yang belum dilunasi --}}
        @if ($tagihan->isNotEmpty())
            <div class="pg-note bad" role="alert">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2 20h20L12 3z"/><path d="M12 10v4M12 17.5v.01"/></svg>
                <div>
                    <b>Denda {{ $rp($totalTagihan) }} belum dibayar.</b>
                    Bayar langsung di tempat peminjaman alat. Setelah admin menandai lunas, status ini berubah otomatis dan Anda bisa mengajukan peminjaman lagi.
                    <ul class="pg-bill">
                        @foreach ($tagihan as $t)
                            <li>
                                <span>
                                    {{ $t['alat'] }} ({{ $t['kode'] }})
                                    @if ($t['hari'] > 0), terlambat {{ $t['hari'] }} hari @endif
                                    @if ($t['rusak'] > 0), kerusakan {{ $rp($t['rusak']) }} @endif
                                </span>
                                <strong>{{ $rp($t['denda']) }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Pengingat --}}
        @if ($jumlahTelat > 0)
            <div class="pg-note bad" role="alert">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2 20h20L12 3z"/><path d="M12 10v4M12 17.5v.01"/></svg>
                <div>
                    <b>{{ $jumlahTelat }} alat sudah melewati batas pengembalian.</b>
                    Denda bertambah {{ $rp($tarif) }} setiap hari. Segera serahkan alat ke petugas supaya denda berhenti bertambah.
                </div>
            </div>
        @elseif ($hariIniItem)
            <div class="pg-note warn" role="status">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                <div>
                    <b>{{ $hariIniItem->alat->nama ?? 'Alat' }} jatuh tempo hari ini.</b>
                    Kembalikan sebelum hari berganti agar tidak kena denda.
                </div>
            </div>
        @elseif ($segeraItem)
            <div class="pg-note warn" role="status">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                <div>
                    <b>{{ $segeraItem->alat->nama ?? 'Alat' }} jatuh tempo {{ $segeraItem->sisa_hari === 1 ? 'besok' : $segeraItem->sisa_hari . ' hari lagi' }}.</b>
                    Siapkan alatnya dan simpan pengingat ke kalender Anda.
                </div>
            </div>
        @endif

        {{-- Ringkasan --}}
        <section class="pg-strip" aria-label="Ringkasan">
            <div>
                <small>Sedang dipinjam</small>
                <b>{{ $dipinjam->count() }} alat</b>
            </div>
            <div>
                <small>Terlambat</small>
                <b class="{{ $jumlahTelat > 0 ? 'r' : 'g' }}">{{ $jumlahTelat > 0 ? $jumlahTelat . ' alat' : 'Tidak ada' }}</b>
            </div>
            <div>
                <small>Jatuh tempo berikutnya</small>
                <b>{{ $terdekat ? $terdekat->tempo_tgl->translatedFormat('j M Y') : '-' }}</b>
            </div>
        </section>
    </div>

    <div class="pg-cols">

        {{-- Kalender (digambar ulang oleh JavaScript saat data berubah) --}}
        <section class="pg-card" aria-label="Kalender pengembalian">
            <div class="pg-cal">
                <div class="pg-cal-top">
                    <h2 id="pgBulan" aria-live="polite">Kalender</h2>
                    <button type="button" class="pg-today" id="pgIni">Hari ini</button>
                    <button type="button" class="pg-nav" id="pgPrev" aria-label="Bulan sebelumnya"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg></button>
                    <button type="button" class="pg-nav" id="pgNext" aria-label="Bulan berikutnya"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button>
                </div>

                <div class="pg-week" aria-hidden="true">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>
                <div class="pg-grid" id="pgGrid"></div>

                <div class="pg-legend">
                    <span><i style="background:#e4ecff"></i>Jatuh tempo, masih lama</span>
                    <span><i style="background:#fdf0d5"></i>Hari ini sampai 2 hari lagi</span>
                    <span><i style="background:#fde4e1"></i>Terlambat</span>
                </div>

                <div class="pg-detail" id="pgHari" aria-live="polite"></div>
            </div>
        </section>

        {{-- Alat yang harus dikembalikan (diperbarui otomatis) --}}
        <section class="pg-card" id="pgList" aria-label="Alat yang harus dikembalikan">
            <h2>Alat yang harus dikembalikan</h2>
            <p class="sub">Urut dari batas waktu yang paling dekat.</p>

            @if ($dipinjam->isNotEmpty())
                <div class="pg-list">
                    @foreach ($dipinjam as $p)
                        <article class="pg-item f-{{ $p->fase }}">
                            <div class="pg-item-top">
                                <div>
                                    <h3>{{ $p->alat->nama ?? 'Alat dihapus' }}</h3>
                                    <div class="kode">{{ $p->kode }}, {{ $p->jumlah }} unit</div>
                                </div>
                                <span class="pg-chip">{{ $teksSisa($p) }}</span>
                            </div>

                            <div class="pg-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $p->persen }}" aria-label="Lama peminjaman yang sudah berjalan">
                                <i style="width:{{ $p->persen }}%"></i>
                            </div>
                            <div class="pg-meta">
                                <span>Dipinjam {{ $p->tanggal_pinjam->translatedFormat('j M Y') }}</span>
                                <span>Batas {{ $p->tempo_tgl->translatedFormat('l, j M Y') }}</span>
                            </div>

                            @if ($p->denda > 0)
                                <div class="pg-denda">
                                    Denda sementara {{ $rp($p->denda) }}
                                    <small>{{ $p->telat_hari }} hari x {{ $rp($tarif) }}. Bertambah sampai alat diserahkan ke petugas.</small>
                                </div>
                            @endif

                            <div class="pg-acts">
                                <a class="pg-btn" href="{{ $p->gcal }}" target="_blank" rel="noopener">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                                    Simpan ke Google Kalender
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="pg-empty">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
                    <b>Tidak ada alat yang sedang dipinjam</b>
                    Semua alat sudah dikembalikan. Butuh alat lagi? Lihat katalog.
                    <div><a class="pg-btn pri" href="{{ route('peminjam.alat') }}">Buka katalog alat</a></div>
                </div>
            @endif
        </section>
    </div>

    {{-- Aturan denda --}}
    <aside class="pg-rule">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8v.01"/></svg>
        <div>
            <b>Cara kerja denda.</b>
            Denda {{ $rp($tarif) }} dihitung untuk setiap hari setelah tanggal batas pengembalian. Petugas mencatat tanggal pengembalian, sedangkan denda diatur dan dikonfirmasi lunas oleh admin. Serahkan alat langsung agar denda berhenti bertambah.
        </div>
    </aside>

    {{-- Riwayat pengembalian (diperbarui otomatis) --}}
    <section class="pg-card pg-hist" id="pgHist">
        <div class="pg-hist-head">
            <h2>Riwayat pengembalian</h2>
            @if ($selesai->isNotEmpty())
                <span class="sub" style="padding:18px 0 0">Total denda yang pernah tercatat: <b>{{ $rp($totalDendaSelesai) }}</b></span>
            @endif
        </div>

        @if ($selesai->isNotEmpty())
            <div class="pg-scroll">
                <table class="pg-tbl">
                    <thead>
                        <tr><th>Kode</th><th>Alat</th><th>Dikembalikan</th><th>Ketepatan waktu</th><th>Denda</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($selesai as $p)
                            @php
                                $pg = $p->pengembalian;
                                $hariTelat = (int) ($pg->hari_terlambat ?? 0);
                                $denda = (int) ($pg->total_denda ?? 0);
                                $status = $pg->status_denda ?? null;
                            @endphp
                            <tr>
                                <td><b>{{ $p->kode }}</b></td>
                                <td class="n">{{ $p->alat->nama ?? 'Alat dihapus' }}</td>
                                <td>{{ $p->dikembalikan_pada ? $p->dikembalikan_pada->translatedFormat('j M Y') : '-' }}</td>
                                <td>
                                    @if ($hariTelat > 0)
                                        <span class="no">Terlambat {{ $hariTelat }} hari</span>
                                    @else
                                        <span class="ok">Tepat waktu</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($denda > 0)
                                        <span class="no">{{ $rp($denda) }}</span>
                                        @if ($status === 'lunas')
                                            <span class="st lunas">Lunas</span>
                                        @elseif ($status === 'belum_lunas')
                                            <span class="st belum">Belum lunas</span>
                                        @endif
                                    @else
                                        <span class="ok">Tanpa denda</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="pg-empty" style="padding-top:22px">
                <b>Belum ada pengembalian</b>
                Alat yang sudah Anda kembalikan akan tercatat di sini, lengkap dengan dendanya bila ada.
            </div>
        @endif
    </section>
</div>

{{-- Data kalender; dibaca ulang setiap kali halaman diambil otomatis --}}
<script type="application/json" id="pgData">@json(['hariIni' => $hariIni, 'kalender' => $kalender], JSON_HEX_TAG | JSON_HEX_AMP)</script>

<script>
(() => {
    const NAMA = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const JEDA = 10000;   // periksa pembaruan tiap 10 detik

    const grid = document.getElementById('pgGrid');
    const judul = document.getElementById('pgBulan');
    const panel = document.getElementById('pgHari');

    const kunci = (y, m, d) => y + '-' + String(m + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const bagi = k => k.split('-').map(Number);

    // ===== Data kalender =====
    let mentah = document.getElementById('pgData').textContent;
    let data = [], hariIni = '';
    const per = {};
    let telat = new Set();

    function susun() {
        const isi = JSON.parse(mentah);
        data = isi.kalender;
        hariIni = isi.hariIni;
        telat = new Set();
        Object.keys(per).forEach(k => delete per[k]);

        data.forEach(e => {
            (per[e.tgl] = per[e.tgl] || []).push(e);
            if (e.fase === 'telat') {
                const [y, m, d] = bagi(e.tgl);
                for (let i = 1; i <= e.telat; i++) {
                    const t = new Date(y, m - 1, d + i);
                    telat.add(kunci(t.getFullYear(), t.getMonth(), t.getDate()));
                }
            }
        });
    }

    susun();
    const berikut = data.find(e => e.tgl >= hariIni);
    let pilih = berikut ? berikut.tgl : hariIni;
    let [tahun, bulanNo] = bagi(pilih);
    let bulan = bulanNo - 1;

    const teks = e => {
        if (e.fase === 'telat') return 'Terlambat ' + e.telat + ' hari, denda sementara ' + rupiah(e.denda);
        if (e.sisa === 0) return 'Jatuh tempo hari ini';
        if (e.sisa === 1) return 'Jatuh tempo besok';
        return e.sisa + ' hari lagi';
    };

    function detail() {
        panel.replaceChildren();
        const [y, m, d] = bagi(pilih);
        const h = document.createElement('h3');
        h.textContent = d + ' ' + NAMA[m - 1] + ' ' + y;
        panel.append(h);

        const ev = per[pilih];
        if (!ev) {
            const p = document.createElement('p');
            p.textContent = telat.has(pilih)
                ? 'Tanggal ini termasuk hari keterlambatan yang dihitung denda.'
                : (pilih === hariIni ? 'Hari ini tidak ada alat yang jatuh tempo.' : 'Tidak ada alat yang jatuh tempo pada tanggal ini.');
            panel.append(p);
            return;
        }
        ev.forEach(e => {
            const box = document.createElement('div');
            box.className = 'pg-ev f-' + e.fase;
            const b = document.createElement('b');
            b.textContent = e.alat;
            const s1 = document.createElement('span');
            s1.textContent = e.kode + ', ' + e.jumlah + ' unit';
            const s2 = document.createElement('span');
            s2.textContent = teks(e);
            box.append(b, s1, s2);
            panel.append(box);
        });
    }

    function gambar() {
        judul.textContent = NAMA[bulan] + ' ' + tahun;
        grid.replaceChildren();

        const awal = (new Date(tahun, bulan, 1).getDay() + 6) % 7;   // minggu mulai Senin
        const jumlah = new Date(tahun, bulan + 1, 0).getDate();
        for (let i = 0; i < awal; i++) grid.append(document.createElement('span'));

        for (let d = 1; d <= jumlah; d++) {
            const k = kunci(tahun, bulan, d), ev = per[k];
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'pg-day';
            b.textContent = d;
            if (k === hariIni) b.classList.add('today');
            if (k === pilih) b.classList.add('sel');
            if (telat.has(k)) b.classList.add('run');
            if (ev) {
                b.classList.add('has', 'f-' + ev[0].fase);
                b.setAttribute('aria-label', d + ' ' + NAMA[bulan] + ', ' + ev.length + ' alat jatuh tempo');
            }
            b.addEventListener('click', () => {
                grid.querySelectorAll('.sel').forEach(x => x.classList.remove('sel'));
                b.classList.add('sel');
                pilih = k;
                detail();
            });
            grid.append(b);
        }
    }

    const geser = n => {
        bulan += n;
        if (bulan < 0) { bulan = 11; tahun--; }
        if (bulan > 11) { bulan = 0; tahun++; }
        gambar();
    };

    document.getElementById('pgPrev').addEventListener('click', () => geser(-1));
    document.getElementById('pgNext').addEventListener('click', () => geser(1));
    document.getElementById('pgIni').addEventListener('click', () => {
        [tahun, bulanNo] = bagi(hariIni);
        bulan = bulanNo - 1;
        pilih = hariIni;
        gambar();
        detail();
    });

    gambar();
    detail();

    // ===== Pembaruan real time =====
    const penanda = document.getElementById('pgLive');
    const penandaTeks = document.getElementById('pgLiveTeks');
    const wilayah = ['pgTop', 'pgList', 'pgHist'];
    let sibuk = false, berhenti = false, pewaktu = null;

    const jam = () => new Date().toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false }).replace(/\./g, ':');

    function status(kelas, pesan) {
        penanda.className = 'pg-live' + (kelas ? ' ' + kelas : '');
        penandaTeks.textContent = pesan;
    }

    async function segarkan() {
        if (sibuk || berhenti || document.hidden) return;
        sibuk = true;
        try {
            const res = await fetch(location.pathname + location.search, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            });

            // Dialihkan ke halaman lain (mis. sesi login habis): hentikan pembaruan.
            if (res.redirected) {
                berhenti = true;
                status('stop', 'Sesi berakhir. Muat ulang halaman.');
                return;
            }
            if (!res.ok) throw new Error('HTTP ' + res.status);

            const doc = new DOMParser().parseFromString(await res.text(), 'text/html');

            // Ganti hanya bagian yang isinya berubah, supaya tidak berkedip
            wilayah.forEach(id => {
                const lama = document.getElementById(id), baru = doc.getElementById(id);
                if (lama && baru && lama.innerHTML !== baru.innerHTML) lama.innerHTML = baru.innerHTML;
            });

            const kal = doc.getElementById('pgData');
            if (kal && kal.textContent !== mentah) {
                mentah = kal.textContent;
                susun();
                gambar();
                detail();
            }

            status('', 'Diperbarui otomatis, ' + jam() + ' WIB');
        } catch (e) {
            status('off', 'Gagal memperbarui, mencoba lagi...');
        } finally {
            sibuk = false;
        }
    }

    function jadwal() {
        clearTimeout(pewaktu);
        pewaktu = setTimeout(async () => { await segarkan(); jadwal(); }, JEDA);
    }

    // Segera perbarui saat tab dibuka kembali atau koneksi pulih
    document.addEventListener('visibilitychange', () => { if (!document.hidden) segarkan(); });
    window.addEventListener('online', segarkan);

    status('', 'Diperbarui otomatis, ' + jam() + ' WIB');
    jadwal();
})();
</script>
@endsection