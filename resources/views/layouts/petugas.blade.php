@php
    $ptAksen = match (true) {
        request()->routeIs('petugas.pengajuan.*')     => '#3b82f6',
        request()->routeIs('petugas.persetujuan.*')   => '#10b981',
        request()->routeIs('petugas.aktif.*')         => '#f59e0b',
        request()->routeIs('petugas.pengembalian.*')  => '#06b6d4',
        request()->routeIs('petugas.laporan.*')       => '#ec4899',
        request()->routeIs('petugas.log.*')           => '#6366f1',
        request()->routeIs('petugas.bantuan.*')       => '#14b8a6',
        request()->routeIs('petugas.profil.*')        => '#a78bfa',
        default                                       => '#8b5cf6',
    };
    $ptPesan = session('success') ?? session('status');
    $ptError = session('error');
    $ptCss    = public_path('css/petugas.css');
    $ptJs     = public_path('js/petugas.js');
    $ptMobCss = public_path('css/mobile-petugas.css');
    $ptMobJs  = public_path('js/petugas-mobile.js');

    // Peringatan hanya tampil saat APP_DEBUG=true, supaya tidak muncul di server produksi
    $ptHilang = config('app.debug')
        ? collect(['css/petugas.css', 'js/petugas.js', 'css/mobile-petugas.css', 'js/petugas-mobile.js'])
            ->reject(fn ($p) => file_exists(public_path($p)))->values()
        : collect();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#5b21b6">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Panel Petugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/petugas.css') }}?v={{ file_exists($ptCss) ? filemtime($ptCss) : 1 }}">
    @if (request()->routeIs('petugas.log.*'))
        {{-- Pengaman: SVG tanpa ukuran di halaman log jadi 20px. Aturan kelas yang lebih spesifik tetap menang. --}}
        <style>
            :where(.pt-content svg) { width: 20px; height: 20px; flex: none; }
        </style>
    @endif
    @if (request()->routeIs('petugas.laporan.*'))
        {{-- Warna tombol aksi laporan: Ekspor CSV = hijau, Cetak = biru --}}
        <style>
            .pt-filter a[href*="ekspor"],
            .pt-filter [onclick*="print"],
            .pt-filter > .pt-btn:last-child {
                display: inline-flex; align-items: center; justify-content: center; gap: 6px;
                color: #fff; border: 0; font-weight: 700; cursor: pointer;
                transition: transform .15s ease, box-shadow .2s ease, filter .2s ease;
            }
            .pt-filter a[href*="ekspor"] {
                background: linear-gradient(135deg, #10b981, #059669);
                box-shadow: 0 4px 12px rgba(5, 150, 105, .28);
            }
            .pt-filter [onclick*="print"],
            .pt-filter > .pt-btn:last-child:not([href*="ekspor"]) {
                background: linear-gradient(135deg, #3b82f6, #2563eb);
                box-shadow: 0 4px 12px rgba(37, 99, 235, .28);
            }
            .pt-filter a[href*="ekspor"]:hover,
            .pt-filter [onclick*="print"]:hover,
            .pt-filter > .pt-btn:last-child:hover { transform: translateY(-2px); filter: brightness(1.06); }
            .pt-filter a[href*="ekspor"]:active,
            .pt-filter [onclick*="print"]:active,
            .pt-filter > .pt-btn:last-child:active { transform: scale(.97); }
        </style>
    @endif
    {{-- Sidebar bisa dibuka-tutup: status diingat di browser, diterapkan sebelum render agar tidak berkedip --}}
    <script>
        try { if (localStorage.getItem('ptSidebarCollapsed') === '1') document.documentElement.classList.add('pt-collapsed'); } catch (e) {}
    </script>
    <style>
        .pt-main { transition: margin-left .3s ease, padding-left .3s ease; }
        #ptSidebar { transition: transform .3s ease, visibility .3s ease; }

        html.pt-collapsed #ptSidebar {
            position: fixed; top: 0; left: 0; height: 100vh;
            transform: translateX(-105%); visibility: hidden;
        }
        html.pt-collapsed #ptSidebar.is-open { transform: none; visibility: visible; }  /* mode HP tetap bisa dibuka */
        html.pt-collapsed .pt-main { margin-left: 0 !important; padding-left: 0 !important; width: 100% !important; max-width: none !important; }
        html.pt-collapsed body.pt-body { padding-left: 0 !important; grid-template-columns: 1fr !important; }

        .pt-collapse-btn {
            display: inline-flex; align-items: center; justify-content: center; flex: none;
            width: 36px; height: 36px; margin-right: 10px; padding: 0; cursor: pointer;
            color: #475569; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease, transform .15s ease;
        }
        .pt-collapse-btn:hover { color: var(--pt-accent, #8b5cf6); border-color: var(--pt-accent, #8b5cf6); background: #faf8ff; }
        .pt-collapse-btn:active { transform: scale(.92); }
        .pt-collapse-btn[hidden] { display: none; }
        .pt-collapse-btn svg { width: 18px; height: 18px; transition: transform .3s ease; }
        html.pt-collapsed .pt-collapse-btn svg { transform: rotate(180deg); }

        /* Tombol tutup laci: hanya muncul di HP (diaktifkan oleh mobile-petugas.css) */
        .pt-side-close { display: none; }

        /* Pengaman bila SVG belum diberi ukuran dan CSS panel gagal dimuat */
        :where(.pt-burger svg, .pt-side-close svg) { width: 22px; height: 22px; }

        .pt-warn-files {
            margin: 0 0 16px; padding: 12px 16px; border-radius: 12px;
            background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-weight: 600; font-size: 13px;
        }
        .pt-warn-files code { background: #fee2e2; padding: 1px 6px; border-radius: 6px; }
    </style>
    @stack('head')

    {{-- PERBAIKAN TAMPILAN HP/TABLET (dimuat paling akhir) --}}
    <link rel="stylesheet" href="{{ asset('css/mobile-petugas.css') }}?v={{ file_exists($ptMobCss) ? filemtime($ptMobCss) : 1 }}">
</head>
<body class="pt-body" style="--pt-accent: {{ $ptAksen }}">

    @include('layouts.petugas-sidebar')
    <div class="pt-backdrop" aria-hidden="true"></div>

    <div class="pt-main">
        <header class="pt-topbar">
            <button type="button" class="pt-burger" onclick="document.getElementById('ptSidebar').classList.toggle('is-open')" aria-label="Menu" aria-controls="ptSidebar" aria-expanded="false">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <button type="button" class="pt-collapse-btn" id="ptCollapse" aria-label="Buka atau tutup sidebar" title="Buka/tutup sidebar" aria-controls="ptSidebar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M9 4v16"/><path d="m15 9-3 3 3 3"/></svg>
            </button>
            <h1 class="pt-page-title">@yield('title', 'Dashboard')</h1>
            <div class="pt-user">
                <div class="pt-avatar">{{ strtoupper(mb_substr(auth()->user()->name ?? 'P', 0, 1)) }}</div>
                <div class="pt-user-text">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            </div>
        </header>

        <main class="pt-content">
            @if ($ptHilang->isNotEmpty())
                <div class="pt-warn-files" role="alert">
                    File berikut belum ada di folder <code>public</code>, jadi tampilan atau fungsi panel bisa tidak lengkap:
                    @foreach ($ptHilang as $f)<code>{{ $f }}</code>@if (! $loop->last), @endif @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Notifikasi modal dari flash session (success, status, error) --}}
    @if ($ptPesan || $ptError)
        <div class="pt-modal" id="ptModal" role="dialog" aria-modal="true" aria-live="polite">
            <div class="pt-modal-box">
                <div class="pt-modal-icon {{ $ptError ? 'is-error' : 'is-ok' }}">{{ $ptError ? '!' : '✓' }}</div>
                <p>{{ $ptError ?? $ptPesan }}</p>
                <button type="button" class="pt-btn pt-btn-primary" onclick="document.getElementById('ptModal').remove()">Tutup</button>
            </div>
        </div>
        <script>
            (function () {
                var m = document.getElementById('ptModal');
                if (!m) return;
                // Klik area gelap atau tekan Esc untuk menutup
                m.addEventListener('click', function (e) { if (e.target === m) m.remove(); });
                document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && document.getElementById('ptModal')) m.remove(); });
            })();
        </script>
    @endif

    <script src="{{ asset('js/petugas.js') }}?v={{ file_exists($ptJs) ? filemtime($ptJs) : 1 }}" defer></script>
    {{-- Penutup laci sidebar di HP (backdrop, Esc, klik menu, geser ke kiri) --}}
    <script src="{{ asset('js/petugas-mobile.js') }}?v={{ file_exists($ptMobJs) ? filemtime($ptMobJs) : 1 }}" defer></script>
    @stack('scripts')

    <script>
        (function () {
            var root = document.documentElement;
            var btn = document.getElementById('ptCollapse');
            var burger = document.querySelector('.pt-burger');
            if (!btn) return;

            // Tombol ini hanya untuk desktop; di HP tombol burger bawaan yang dipakai.
            function sync() {
                var mobile = burger && getComputedStyle(burger).display !== 'none';
                btn.hidden = mobile;
            }
            sync();
            window.addEventListener('resize', sync);

            btn.addEventListener('click', function () {
                var collapsed = root.classList.toggle('pt-collapsed');
                try { localStorage.setItem('ptSidebarCollapsed', collapsed ? '1' : '0'); } catch (e) {}
            });
        })();
    </script>

    {{-- Konfirmasi keluar (modal) --}}
    @include('petugas.partials.logout-modal')
</body>
</html>