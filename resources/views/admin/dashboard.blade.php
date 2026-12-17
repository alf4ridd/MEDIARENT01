@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
@php
    // ===== Grafik garis: ukuran dan skala =====
    $W = 640; $H = 260;
    $kiri = 40; $kanan = 16; $atas = 16; $bawah = 34;
    $lebar = $W - $kiri - $kanan;
    $tinggi = $H - $atas - $bawah;
    $n = count($tren);
    $f = fn ($v) => number_format($v, 1, '.', '');
    $px = fn ($i) => $kiri + ($n > 1 ? $i * $lebar / ($n - 1) : $lebar / 2);
    $py = fn ($v) => $atas + $tinggi * (1 - $v / $maxTren);

    // Kurva halus yang tidak melewati batas data (tidak menukik di bawah nol)
    $kurva = function (array $x, array $y) use ($f) {
        $m = count($x);
        if ($m < 2) return '';
        $dx = []; $sl = [];
        for ($i = 0; $i < $m - 1; $i++) {
            $dx[$i] = $x[$i + 1] - $x[$i];
            $sl[$i] = ($y[$i + 1] - $y[$i]) / $dx[$i];
        }
        $t = [$sl[0]];
        for ($i = 1; $i < $m - 1; $i++) {
            $t[$i] = ($sl[$i - 1] * $sl[$i] <= 0) ? 0 : ($sl[$i - 1] + $sl[$i]) / 2;
        }
        $t[$m - 1] = $sl[$m - 2];
        for ($i = 0; $i < $m - 1; $i++) {
            if ($sl[$i] == 0) { $t[$i] = 0; $t[$i + 1] = 0; continue; }
            $a = $t[$i] / $sl[$i]; $b = $t[$i + 1] / $sl[$i];
            $s = $a * $a + $b * $b;
            if ($s > 9) { $tau = 3 / sqrt($s); $t[$i] = $tau * $a * $sl[$i]; $t[$i + 1] = $tau * $b * $sl[$i]; }
        }
        $d = 'M' . $f($x[0]) . ',' . $f($y[0]);
        for ($i = 0; $i < $m - 1; $i++) {
            $h = $dx[$i] / 3;
            $d .= ' C' . $f($x[$i] + $h) . ',' . $f($y[$i] + $t[$i] * $h)
                . ' ' . $f($x[$i + 1] - $h) . ',' . $f($y[$i + 1] - $t[$i + 1] * $h)
                . ' ' . $f($x[$i + 1]) . ',' . $f($y[$i + 1]);
        }
        return $d;
    };

    $xs = []; $yp = []; $yk = [];
    foreach ($tren as $i => $t) {
        $xs[] = $px($i);
        $yp[] = $py($t['pinjam']);
        $yk[] = $py($t['kembali']);
    }
    $garisP = $kurva($xs, $yp);
    $garisK = $kurva($xs, $yk);
    $dasar = $atas + $tinggi;
    $areaP = $garisP . ' L' . $f(end($xs)) . ',' . $f($dasar) . ' L' . $f($xs[0]) . ',' . $f($dasar) . ' Z';
    $areaK = $garisK . ' L' . $f(end($xs)) . ',' . $f($dasar) . ' L' . $f($xs[0]) . ',' . $f($dasar) . ' Z';
    $langkah = $maxTren / 5;
@endphp

<div class="head">
    <div>
        <h1>{{ $sapaan }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
        <p>Ringkasan inventaris dan peminjaman alat hari ini.</p>
    </div>
    <div class="tools">
        <a class="btn btn-primary" href="{{ route('admin.peminjaman.create') }}">@include('admin.partials.icon', ['name' => 'plus', 'class' => 'sm']) Tambah peminjaman</a>
    </div>
</div>

@if ($terlambat > 0)
    <div class="alert-late">
        @include('admin.partials.icon', ['name' => 'bell'])
        <span>{{ $terlambat }} peminjaman melewati jatuh tempo.</span>
        <a href="{{ route('admin.pengembalian.index') }}" style="margin-left:auto;text-decoration:underline">Lihat pengembalian</a>
    </div>
@endif

@php
    $pesanBaru = \Illuminate\Support\Facades\Schema::hasTable('pesan_kontak')
        ? \App\Models\PesanKontak::where('dibaca', false)->count()
        : 0;
@endphp
@if ($pesanBaru > 0)
    <div class="alert-msg">
        @include('admin.partials.icon', ['name' => 'bell'])
        <span>{{ $pesanBaru }} pesan baru dari form Kontak.</span>
        <a href="{{ route('admin.pesan.index', ['filter' => 'baru']) }}">Lihat pesan</a>
    </div>
@endif

<div class="stats">
    <div class="card stat">
        <span class="ico blue">@include('admin.partials.icon', ['name' => 'camera'])</span>
        <div><small>Total alat</small><strong>{{ $total }}</strong><span>unit terdaftar</span></div>
    </div>
    <div class="card stat">
        <span class="ico green">@include('admin.partials.icon', ['name' => 'check'])</span>
        <div><small>Tersedia</small><strong>{{ $tersedia }}</strong><span>siap dipinjam</span></div>
    </div>
    <div class="card stat">
        <span class="ico amber">@include('admin.partials.icon', ['name' => 'swap'])</span>
        <div><small>Sedang dipinjam</small><strong>{{ $dipinjam }}</strong><span>{{ $pinjamanAktif }} peminjaman aktif</span></div>
    </div>
    <div class="card stat">
        <span class="ico red">@include('admin.partials.icon', ['name' => 'sliders'])</span>
        <div><small>Perawatan / rusak</small><strong>{{ $perawatan }}</strong><span>tidak bisa dipinjam</span></div>
    </div>
</div>

<div class="grid2 wide">
    <div class="card">
        <div class="card-head">
            <h2>Peminjaman 7 hari terakhir</h2>
            @if ($persen !== null)
                <span class="delta {{ $persen >= 0 ? 'up' : 'down' }}">{{ $persen >= 0 ? '+' : '' }}{{ $persen }}% dari minggu lalu</span>
            @else
                <span class="delta" style="color:var(--muted)">{{ $totalMinggu }} peminjaman</span>
            @endif
        </div>

        <div class="lc" id="lineChart">
            <svg viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="Grafik garis peminjaman dan pengembalian 7 hari terakhir">
                <defs>
                    <linearGradient id="lcGradP" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#2F63D8" stop-opacity=".18"/><stop offset="1" stop-color="#2F63D8" stop-opacity="0"/>
                    </linearGradient>
                    <linearGradient id="lcGradK" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#F5A524" stop-opacity=".18"/><stop offset="1" stop-color="#F5A524" stop-opacity="0"/>
                    </linearGradient>
                </defs>

                {{-- Garis bantu dan angka sumbu Y --}}
                @for ($k = 0; $k <= 5; $k++)
                    @php $yy = $py($k * $langkah); @endphp
                    <line class="lc-grid" x1="{{ $kiri }}" x2="{{ $W - $kanan }}" y1="{{ $f($yy) }}" y2="{{ $f($yy) }}" stroke="#E1E8F5" stroke-width="1" @if ($k > 0) stroke-dasharray="3 4" @endif/>
                    <text x="{{ $kiri - 8 }}" y="{{ $f($yy + 3.5) }}" text-anchor="end" class="lc-t">{{ $k * $langkah }}</text>
                @endfor

                {{-- Label tanggal --}}
                @foreach ($tren as $i => $t)
                    <text x="{{ $f($xs[$i]) }}" y="{{ $H - 10 }}" text-anchor="middle" class="lc-t {{ $t['today'] ? 'lc-today' : '' }}">{{ $t['label'] }}</text>
                @endforeach

                {{-- Area dan garis --}}
                <path class="lc-area" d="{{ $areaK }}" fill="url(#lcGradK)"/>
                <path class="lc-area" d="{{ $areaP }}" fill="url(#lcGradP)"/>
                <path class="lc-line" d="{{ $garisK }}" fill="none" stroke="#F5A524" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path class="lc-line" d="{{ $garisP }}" fill="none" stroke="#2F63D8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>

                {{-- Penanda saat kursor diarahkan --}}
                <line id="lcGuide" y1="{{ $atas }}" y2="{{ $dasar }}" stroke="#9FB0D3" stroke-width="1" stroke-dasharray="3 3" opacity="0"/>
                <circle id="lcDotK" r="4.5" fill="#fff" stroke="#F5A524" stroke-width="2.5" opacity="0"/>
                <circle id="lcDotP" r="4.5" fill="#fff" stroke="#2F63D8" stroke-width="2.5" opacity="0"/>
            </svg>
            <div class="lc-tip" id="lcTip" hidden></div>
        </div>

        <div class="lc-legend">
            <span><i style="background:#2F63D8"></i>Dipinjam</span>
            <span><i style="background:#F5A524"></i>Dikembalikan</span>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h2>Ketersediaan per kategori</h2></div>
        <div class="avail">
            @forelse ($kategori as $k)
                @php $pct = $k->total > 0 ? round($k->tersedia / $k->total * 100) : 0; @endphp
                <div>
                    <div class="row"><span>{{ $k->kategori }}</span><small>{{ $k->tersedia }} / {{ $k->total }} unit</small></div>
                    <div class="track"><i style="width:{{ $pct }}%"></i></div>
                </div>
            @empty
                <div class="empty"><b>Belum ada alat</b>Tambahkan alat agar ketersediaan tampil di sini.</div>
            @endforelse
        </div>
    </div>
</div>

<div class="grid2">
    <div class="card">
        <div class="card-head">
            <h2>Pengajuan menunggu @if ($jumlahMenunggu)<span class="badge b-blue" style="margin-left:6px">{{ $jumlahMenunggu }}</span>@endif</h2>
            <a href="{{ route('admin.peminjaman.index') }}">Lihat semua</a>
        </div>
        <div class="list">
            @forelse ($menunggu as $p)
                <div class="item">
                    <div class="who">
                        <span class="avatar">{{ \App\Support\Ui::initials($p->user->name ?? '?') }}</span>
                        <div>
                            <b>{{ $p->user->name ?? '-' }}</b>
                            <small>{{ $p->alat->nama ?? '-' }} · {{ $p->jumlah }} unit · {{ $p->alat->kategori->nama ?? '-' }}</small>
                        </div>
                    </div>
                    <small class="when" style="color:var(--muted)">{{ $p->periodeLabel() }}</small>
                    <div class="actions">
                        <form method="POST" action="{{ route('admin.peminjaman.setujui', $p) }}">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-ok" type="submit">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('admin.peminjaman.tolak', $p) }}">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-no" type="submit">Tolak</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty"><b>Tidak ada pengajuan</b>Pengajuan baru akan muncul di sini.</div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h2>Pengingat pengembalian</h2><a href="{{ route('admin.pengembalian.index') }}">Lihat semua</a></div>
        <div class="list">
            @forelse ($pengingat as $p)
                <div class="reminder {{ $p->terlambat ? 'late' : '' }}">
                    <span class="ico">@include('admin.partials.icon', ['name' => 'bell', 'class' => 'sm'])</span>
                    <div>
                        <b>{{ $p->alat->nama ?? '-' }}</b>
                        <small>{{ $p->user->name ?? '-' }} · {{ $p->terlambat ? 'terlambat sejak' : 'jatuh tempo' }} {{ $p->jatuh_tempo->translatedFormat('j M, H:i') }}</small>
                    </div>
                </div>
            @empty
                <div class="empty"><b>Tidak ada pengingat</b>Tidak ada peminjaman yang jatuh tempo hari ini.</div>
            @endforelse
        </div>
    </div>
</div>

<style>
    @layer admin {
        .grid2.wide { grid-template-columns:minmax(0,1.55fr) minmax(0,1fr); }
        @media (max-width:1000px) { .grid2.wide { grid-template-columns:minmax(0,1fr); } }

        .lc { position:relative; padding:4px 16px 0; }
        .lc svg { display:block; width:100%; height:auto; overflow:visible; }
        .lc-t { font-size:11px; fill:#6B7A99; font-family:inherit; }
        .lc-today { fill:#2F63D8; font-weight:700; }
        .lc-tip { position:absolute; top:8px; pointer-events:none; background:#fff; border:1px solid var(--line); border-radius:10px; padding:8px 12px; font-size:.78rem; box-shadow:0 8px 22px rgba(15,25,50,.14); white-space:nowrap; transform:translateX(-50%); z-index:5; transition:left .12s ease; }
        .lc-tip:not([hidden]) { animation:tipIn .18s var(--ease); }
        @keyframes tipIn { from { opacity:0; margin-top:6px; } to { opacity:1; margin-top:0; } }
        .lc-tip b { display:block; margin-bottom:4px; }
        .lc-tip span { display:flex; align-items:center; gap:6px; color:#33415F; }
        .lc-tip i { width:8px; height:8px; border-radius:50%; display:inline-block; }
        #lcGuide, #lcDotP, #lcDotK { transition:opacity .15s ease; }
        .lc-legend { display:flex; justify-content:center; gap:22px; padding:10px 0 16px; font-size:.78rem; color:var(--muted); flex-wrap:wrap; }
        .lc-legend span { display:inline-flex; align-items:center; gap:7px; transition:transform .2s var(--ease); }
        .lc-legend span:hover { transform:translateY(-2px); }
        .lc-legend i { width:9px; height:9px; border-radius:50%; display:inline-block; }
        .alert-msg { display:flex; align-items:center; gap:10px; padding:12px 16px; margin-bottom:16px; border-radius:12px; background:var(--blue-soft); color:var(--blue-dark); font-size:.9rem; font-weight:600; }
        .alert-msg svg { width:18px; height:18px; flex:none; }
        .alert-msg a { margin-left:auto; text-decoration:underline; }

        /* HP: gambar grafik diperkecil ~0,5x, jadi teks, garis, dan titik diperbesar agar tetap terbaca */
        @media (max-width:640px) {
            .lc { padding:4px 0 0; }
            .lc-t { font-size:21px; }
            .lc-line { stroke-width:4.5px; }
            .lc-grid { stroke-width:1.6px; }
            #lcGuide { stroke-width:2px; }
            #lcDotP, #lcDotK { r:8px; stroke-width:4px; }
            .lc-tip { font-size:.74rem; padding:6px 10px; }
            .avail .row { gap:8px; }
            .item .when { flex:1 1 100%; }
            .alert-late, .alert-msg { flex-wrap:wrap; }
            .alert-late a, .alert-msg a { margin-left:0 !important; }
        }
    }
</style>
@endsection

@push('scripts')
<script>
(() => {
    const box = document.getElementById('lineChart');
    if (!box) return;
    const svg = box.querySelector('svg');
    const tip = document.getElementById('lcTip');
    const guide = document.getElementById('lcGuide');
    const dotP = document.getElementById('lcDotP');
    const dotK = document.getElementById('lcDotK');

    const W = {{ $W }}, kiri = {{ $kiri }}, lebar = {{ $lebar }}, atas = {{ $atas }}, tinggi = {{ $tinggi }}, maks = {{ $maxTren }};
    const data = @json($tren);
    const n = data.length;
    const yOf = v => atas + tinggi * (1 - v / maks);

    const sembunyi = () => {
        [guide, dotP, dotK].forEach(e => e.setAttribute('opacity', '0'));
        tip.hidden = true;
    };

    const tampil = e => {
        const r = svg.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width * W;
        let i = Math.round((x - kiri) / (lebar / (n - 1)));
        i = Math.max(0, Math.min(n - 1, i));
        const d = data[i];
        const cx = kiri + i * lebar / (n - 1);

        guide.setAttribute('x1', cx); guide.setAttribute('x2', cx); guide.setAttribute('opacity', '1');
        dotP.setAttribute('cx', cx); dotP.setAttribute('cy', yOf(d.pinjam)); dotP.setAttribute('opacity', '1');
        dotK.setAttribute('cx', cx); dotK.setAttribute('cy', yOf(d.kembali)); dotK.setAttribute('opacity', '1');

        tip.innerHTML = '';
        const judul = document.createElement('b'); judul.textContent = d.label;
        const a = document.createElement('span'); a.innerHTML = '<i style="background:#2F63D8"></i>';
        a.append('Dipinjam: ' + d.pinjam);
        const c = document.createElement('span'); c.innerHTML = '<i style="background:#F5A524"></i>';
        c.append('Dikembalikan: ' + d.kembali);
        tip.append(judul, a, c);
        tip.hidden = false;

        const lebarKotak = box.clientWidth;
        const px = (cx / W) * r.width + (r.left - box.getBoundingClientRect().left);
        tip.style.left = Math.max(60, Math.min(lebarKotak - 60, px)) + 'px';
    };

    svg.addEventListener('pointermove', tampil);
    svg.addEventListener('pointerdown', tampil);
    svg.addEventListener('pointerleave', sembunyi);
})();
</script>

<script>
// Animasi dashboard: grafik digambar, angka berhitung naik, bar terisi
(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;

    // Grafik: garis digambar dari kiri ke kanan, area memudar masuk
    const chart = document.getElementById('lineChart');
    if (chart) {
        chart.querySelectorAll('.lc-line').forEach(p => {
            const len = p.getTotalLength ? Math.ceil(p.getTotalLength()) : 0;
            if (!len) return;
            p.style.strokeDasharray = len; p.style.strokeDashoffset = len;
        });
        chart.querySelectorAll('.lc-area').forEach(p => { p.style.opacity = 0; });
        const gambar = () => {
            chart.querySelectorAll('.lc-line').forEach((p, i) => {
                p.style.transition = 'stroke-dashoffset 1.4s cubic-bezier(.2,.7,.2,1) ' + (0.2 + i * 0.15) + 's';
                p.style.strokeDashoffset = 0;
            });
            chart.querySelectorAll('.lc-area').forEach(p => {
                p.style.transition = 'opacity 1.2s ease .6s';
                p.style.opacity = 1;
            });
        };
        const ioC = new IntersectionObserver(en => {
            if (en.some(e => e.isIntersecting)) { ioC.disconnect(); gambar(); }
        }, { threshold: 0.25 });
        ioC.observe(chart);
    }

    // Angka kartu statistik berhitung naik dari 0
    document.querySelectorAll('.stats .stat strong').forEach(el => {
        const target = parseInt(el.textContent, 10);
        if (!target) return;
        el.textContent = '0';
        const io = new IntersectionObserver(en => {
            if (!en.some(e => e.isIntersecting)) return;
            io.disconnect();
            const t0 = performance.now(), dur = 1000;
            const f = t => {
                const p = Math.min((t - t0) / dur, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(f);
            };
            requestAnimationFrame(f);
        }, { threshold: 0.3 });
        io.observe(el);
    });

    // Bar ketersediaan terisi dari kiri, berurutan
    const bars = [...document.querySelectorAll('.avail .track i')];
    if (bars.length) {
        const lebar = bars.map(b => b.style.width);
        bars.forEach(b => { b.style.width = '0'; });
        const ioB = new IntersectionObserver(en => {
            if (!en.some(e => e.isIntersecting)) return;
            ioB.disconnect();
            bars.forEach((b, i) => {
                b.style.transition = 'width 1.1s cubic-bezier(.2,.7,.2,1) ' + (0.15 + i * 0.1) + 's';
                b.style.width = lebar[i];
            });
        }, { threshold: 0.2 });
        ioB.observe(bars[0].closest('.avail'));
    }
})();
</script>
@endpush