@extends('layouts.peminjam-sidebar')
@section('title', 'Dashboard')
@section('content')
@php
    // Garis kecil halus + area di bawahnya untuk kartu statistik
    $spark = function (array $v, string $c, string $id) {
        $w = 140; $h = 56; $n = count($v); $m = max(max($v), 1); $p = [];
        foreach ($v as $i => $x) { $p[] = [round($i * $w / ($n - 1), 1), round($h - 6 - ($x / $m) * ($h - 16), 1)]; }
        $d = 'M' . $p[0][0] . ',' . $p[0][1];
        for ($i = 1; $i < $n; $i++) {
            $d .= ' Q' . $p[$i - 1][0] . ',' . $p[$i - 1][1] . ' ' . round(($p[$i - 1][0] + $p[$i][0]) / 2, 1) . ',' . round(($p[$i - 1][1] + $p[$i][1]) / 2, 1);
        }
        $d .= ' L' . end($p)[0] . ',' . end($p)[1];
        return '<svg class="mr-spark" viewBox="0 0 140 56" aria-hidden="true"><defs><linearGradient id="sp' . $id . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $c . '" stop-opacity=".22"/><stop offset="1" stop-color="' . $c . '" stop-opacity="0"/></linearGradient></defs><path d="' . $d . ' L' . $w . ',' . $h . ' L0,' . $h . ' Z" fill="url(#sp' . $id . ')"/><path d="' . $d . '" fill="none" stroke="' . $c . '" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    };
    $ikon = [
        'cal'   => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'hour'  => '<path d="M6 3h12M6 21h12M8 3c0 5 8 5 8 9s-8 4-8 9M16 3c0 5-8 5-8 9s8 4 8 9"/>',
        'ok'    => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/>',
        'undo'  => '<path d="M3 12a9 9 0 1 0 3-6.7M3 4v5h5"/>',
        'x'     => '<circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/>',
        'bell'  => '<path d="M6 8a6 6 0 0112 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 004 0"/>',
        'box'   => '<path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/>',
        'clip'  => '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5h6M9 12h6M9 16h4"/>',
    ];
    $svg = fn ($k, $w = '') => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">' . $ikon[$k] . '</svg>';

    // Aktivitas terbaru: peminjaman yang paling baru berubah
    $aktivitas = $terbaruPinjam->sortByDesc('updated_at')->take(4)->map(function ($p) {
        if ($p->terlambat)                 return ['Pengingat pengembalian', 'bell', '#7c3aed', '#efe6ff', $p];
        return match ($p->status) {
            'disetujui'    => ['Peminjaman disetujui', 'ok', '#16a34a', '#dcf5e6', $p],
            'dikembalikan' => ['Pengembalian diterima', 'undo', '#2f5fd0', '#e3ecff', $p],
            'ditolak'      => ['Pengajuan ditolak', 'x', '#dc2626', '#fde4e2', $p],
            default        => ['Pengajuan baru', 'hour', '#f59e0b', '#fff1d6', $p],
        };
    });
@endphp

{{-- Latar halaman diatur di layouts/peminjam-sidebar.blade.php. Di sini hanya gaya kartu. --}}
<style>
/* Kartu kaca buram (lebih putih supaya jelas terpisah dari latar biru) */
.mr-card {
    background: rgba(255,255,255,.90) !important;
    -webkit-backdrop-filter: blur(14px) saturate(1.2); backdrop-filter: blur(14px) saturate(1.2);
    border: 1px solid #fff !important;
    box-shadow: 0 16px 40px rgba(30,64,175,.16), inset 0 1px 0 #fff !important;
    transition: transform .3s cubic-bezier(.2,.7,.2,1), box-shadow .3s, border-color .3s;
}
.mr-stat:hover { transform: translateY(-4px); box-shadow: 0 22px 48px rgba(30,64,175,.26), inset 0 1px 0 #fff !important; border-color: #93C5FD !important; }
.mr-banner { box-shadow: 0 26px 60px rgba(37,99,235,.28), 0 0 0 1px rgba(255,255,255,.8) !important; }
.mr-tool { background: #fff; border: 1px solid #C7DAF7; transition: transform .3s cubic-bezier(.2,.7,.2,1), box-shadow .3s, border-color .3s; }
.mr-tool:hover { transform: translateY(-6px); border-color: #93B8F5; box-shadow: 0 18px 38px rgba(37,99,235,.18); }
.mr-filter input, .mr-filter select { background: #fff; border-color: #C7DAF7; }
</style>

<section class="mr-banner" id="mrBanner" aria-roledescription="carousel" aria-label="Banner">
    <div class="mr-track" id="mrTrack">
        <div class="mr-slide">
            <img src="{{ asset('images/banner-1.jpg') }}" alt="Semua kebutuhan multimedia, lebih mudah">
            <a class="mr-hit" href="{{ route('peminjam.alat') }}" aria-label="Jelajahi Katalog"></a>
        </div>
        <div class="mr-slide alt">
            <img class="bg" src="{{ asset('images/banner-2.jpg') }}" alt="" aria-hidden="true">
            <img class="fg" src="{{ asset('images/banner-2.jpg') }}" alt="Media Rent, solusi penyewaan alat media terpercaya">
            <a class="mr-hit all" href="{{ route('peminjam.alat') }}" aria-label="Buka katalog alat"></a>
        </div>
    </div>
    <button type="button" class="mr-arrow prev" id="mrPrev" aria-label="Sebelumnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg></button>
    <button type="button" class="mr-arrow next" id="mrNext" aria-label="Berikutnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg></button>
    <div class="mr-bdots" id="mrDots"><button type="button" class="on" aria-label="Banner 1"></button><button type="button" aria-label="Banner 2"></button></div>
</section>

@if ($terlambat > 0)
    <div class="mr-late">{{ $terlambat }} peminjaman Anda melewati jatuh tempo. Segera kembalikan ke petugas.</div>
@endif

<section class="mr-stats">
    @foreach ($stat as $i => $s)
        <div class="mr-card mr-stat">
            <span class="mr-ico lg" style="--c:{{ $s['warna'] }};--s:{{ $s['lembut'] }}">{!! $svg($s['ikon']) !!}</span>
            <div class="t">
                <small>{{ $s['label'] }}</small>
                <div class="nr"><strong>{{ $s['nilai'] }}</strong>{!! $spark($s['seri'], $s['warna'], $i) !!}</div>
                <span class="mr-delta">
                    @if ($s['persen'] === null)
                        {{ $s['bulanIni'] }} bulan ini
                    @else
                        <b class="{{ $s['persen'] < 0 ? 'dn' : '' }}">{{ $s['persen'] >= 0 ? '↑' : '↓' }} {{ abs($s['persen']) }}%</b> dari bulan lalu
                    @endif
                </span>
            </div>
        </div>
    @endforeach
</section>

<section class="mr-card mr-sec">
    <div class="mr-sec-h">
        <span class="mr-ico" style="--c:#2f5fd0;--s:#e8eefc">{!! $svg('cal') !!}</span>
        <div><h2>Alat Multimedia Pilihan</h2><p>Temukan alat multimedia yang Anda butuhkan dengan kualitas terbaik.</p></div>
        <a class="more" href="{{ route('peminjam.alat') }}">Lihat Semua →</a>
    </div>

    <form class="mr-filter" method="GET" action="{{ route('peminjam.alat') }}">
        <input type="search" name="q" placeholder="Cari alat multimedia..." aria-label="Cari alat">
        <select name="kategori" aria-label="Kategori">
            <option value="">Semua Kategori</option>
            @foreach ($kategori as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach
        </select>
        <select id="fStatus" aria-label="Status stok">
            <option value="">Semua Status</option><option value="tersedia">Tersedia</option><option value="terbatas">Stok Terbatas</option>
        </select>
        <select id="fUrut" aria-label="Urutkan">
            <option value="terbaru">Urutkan: Terbaru</option><option value="nama">Urutkan: Nama A–Z</option><option value="stok">Urutkan: Stok terbanyak</option>
        </select>
        <button type="submit">Cari</button>
    </form>

    @if ($terbaru->isEmpty())
        <div class="mr-empty">Belum ada alat yang tersedia saat ini.</div>
    @else
        <div class="mr-tools" id="mrTools">
            @foreach ($terbaru as $n => $a)
                @php $sedikit = $a->tersedia <= 2; $kode = array_key_exists('kode', $a->getAttributes()) ? $a->getAttribute('kode') : null; @endphp
                <div class="mr-tool" data-low="{{ $sedikit ? 1 : 0 }}" data-nama="{{ $a->nama }}" data-stok="{{ $a->tersedia }}" data-i="{{ $n }}">
                    <div class="mr-tool-img">
                        @if ($a->foto_url)<img src="{{ $a->foto_url }}" alt="{{ $a->nama }}" loading="lazy">
                        @else {!! $svg('box') !!}@endif
                        <span class="mr-tag {{ $sedikit ? 'low' : '' }}">{{ $sedikit ? 'Stok Terbatas' : 'Tersedia' }}</span>
                    </div>
                    <b>{{ $a->nama }}</b>
                    <small class="kat">{{ $a->kategori->nama ?? '-' }}</small>
                    @if ($kode)<small>Kode Inventaris : {{ $kode }}</small>@endif
                    <small class="stok">{!! $svg('box') !!} Stok : {{ $a->tersedia }} unit</small>
                    <a class="btn out" href="{{ route('peminjam.alat', ['q' => $a->nama]) }}">Lihat Detail</a>
                    <a class="btn" href="{{ route('peminjam.ajukan', ['alat' => $a->id]) }}">Ajukan Peminjaman</a>
                </div>
            @endforeach
        </div>
        <div class="mr-empty" id="mrKosong" hidden>Tidak ada alat yang cocok dengan filter ini.</div>
    @endif
</section>

<section class="mr-bottom b3">
    <div class="mr-card">
        <div class="mr-sec-h">
            <span class="mr-ico" style="--c:#2f5fd0;--s:#e8eefc">{!! $svg('clock') !!}</span>
            <h2>Peminjaman Terbaru</h2>
            <a class="more" href="{{ route('peminjam.riwayat') }}">Lihat Semua →</a>
        </div>
        @if ($terbaruPinjam->isEmpty())
            <div class="mr-empty">Belum ada peminjaman. Mulai dari katalog alat.</div>
        @else
            <div class="mr-tbl-wrap">
                <table class="mr-tbl">
                    <thead><tr><th>No.</th><th>Nama Alat</th><th>Tgl Pengajuan</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($terbaruPinjam as $i => $p)
                            @php [$lbl, $cls] = $p->badge; @endphp
                            <tr>
                                <td>{{ $i + 1 }}.</td>
                                <td>{{ $p->alat->nama ?? '-' }}</td>
                                <td>{{ $p->created_at->translatedFormat('j M Y') }}</td>
                                <td>{{ $p->tanggal_pinjam->translatedFormat('j M Y') }}</td>
                                <td>{{ $p->jatuh_tempo->translatedFormat('j M Y') }}</td>
                                <td><span class="mr-pill {{ $cls }}">{{ $lbl }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mr-card">
        <div class="mr-sec-h">
            <h2>Aktivitas Terbaru</h2>
            <a class="more" href="{{ route('peminjam.riwayat') }}">Lihat Semua →</a>
        </div>
        <div class="mr-act">
            @forelse ($aktivitas as [$judul, $ik, $warna, $lembut, $p])
                <div class="mr-act-i">
                    <span class="mr-ico sm" style="--c:{{ $warna }};--s:{{ $lembut }}">{!! $svg($ik) !!}</span>
                    <div class="d">
                        <b>{{ $judul }}</b>
                        <small>{{ $p->alat->nama ?? '-' }}</small>
                    </div>
                    <div class="r">
                        <small>{{ $p->updated_at->translatedFormat('j M Y, H:i') }}</small>
                        @if ($p->status === 'menunggu')
                            <form method="POST" action="{{ route('peminjam.batal', $p) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">@csrf @method('DELETE')<button type="submit">Batalkan</button></form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="mr-empty">Belum ada aktivitas.</div>
            @endforelse
        </div>
    </div>

    <div class="mr-help">
        <span class="mr-chip">Bantuan</span>
        <h2>Butuh Bantuan?</h2>
        <p>Pengajuan diperiksa oleh petugas lab. Kalau ada kendala, tanyakan langsung ke petugas.</p>
        <a class="mr-cta sm" href="{{ route('peminjam.ajukan') }}">Ajukan Peminjaman <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <div class="mr-help-i">
            <a href="{{ route('peminjam.riwayat') }}"><span>{!! $svg('clip') !!}</span><b>Riwayat</b><small>Pantau status</small></a>
            <a href="{{ route('peminjam.alat') }}"><span>{!! $svg('box') !!}</span><b>Katalog</b><small>Lihat semua alat</small></a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const box = document.getElementById('mrBanner');
    if (!box) return;
    const track = document.getElementById('mrTrack');
    const dots = [...document.querySelectorAll('#mrDots button')];
    const n = dots.length;
    let i = 0, timer = null;
    const tampil = k => {
        i = (k + n) % n;
        track.style.transform = 'translateX(' + (-100 * i) + '%)';
        dots.forEach((d, x) => d.classList.toggle('on', x === i));
        [...track.children].forEach((sl, x) => sl.classList.toggle('act', x === i));
    };
    const mulai = () => {
        clearInterval(timer);
        timer = setInterval(() => tampil(i + 1), 4500);
    };
    const henti = () => clearInterval(timer);
    document.getElementById('mrPrev').addEventListener('click', () => { tampil(i - 1); mulai(); });
    document.getElementById('mrNext').addEventListener('click', () => { tampil(i + 1); mulai(); });
    dots.forEach((d, x) => d.addEventListener('click', () => { tampil(x); mulai(); }));
    // Geser dengan jari di layar sentuh
    let x0 = null;
    box.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    box.addEventListener('touchend', e => {
        if (x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 40) { tampil(i + (dx < 0 ? 1 : -1)); mulai(); }
        x0 = null;
    }, { passive: true });
    document.addEventListener('visibilitychange', () => document.hidden ? henti() : mulai());
    tampil(0);
    mulai();
})();
</script>
<script>
(() => {
    const grid = document.getElementById('mrTools');
    if (!grid) return;
    const st = document.getElementById('fStatus'), ur = document.getElementById('fUrut'), kosong = document.getElementById('mrKosong');
    const kartu = [...grid.children];
    const terapkan = () => {
        const s = st.value, u = ur.value;
        const urut = [...kartu].sort((a, b) =>
            u === 'nama' ? a.dataset.nama.localeCompare(b.dataset.nama)
            : u === 'stok' ? b.dataset.stok - a.dataset.stok
            : a.dataset.i - b.dataset.i);
        let tampil = 0;
        urut.forEach(c => {
            const cocok = !s || (s === 'terbatas') === (c.dataset.low === '1');
            c.hidden = !cocok;
            if (cocok) tampil++;
            grid.appendChild(c);
            if (cocok) { c.classList.remove('pop'); void c.offsetWidth; c.classList.add('pop'); }
        });
        kosong.hidden = tampil > 0;
    };
    st.addEventListener('change', terapkan);
    ur.addEventListener('change', terapkan);
})();
</script>

<script>
// Animasi saat halaman dibuka dan saat di-scroll
(() => {
    const kurang = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (kurang || !('IntersectionObserver' in window)) return;

    const els = [...document.querySelectorAll('.mr-banner, .mr-late, .mr-stat, .mr-sec, .mr-bottom > *')];

    // Garis kecil digambar dari kiri ke kanan
    document.querySelectorAll('.mr-stat .mr-spark').forEach(svg => {
        const [area, garis] = svg.querySelectorAll('path');
        const len = garis.getTotalLength ? garis.getTotalLength() : 0;
        garis.style.strokeDasharray = len; garis.style.strokeDashoffset = len;
        area.style.opacity = 0;
    });

    const hitung = el => {
        const n = parseInt(el.textContent, 10);
        if (!n) return;
        const t0 = performance.now(), dur = 900;
        const f = t => {
            const p = Math.min((t - t0) / dur, 1);
            el.textContent = Math.round(n * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(f);
        };
        el.textContent = '0';
        requestAnimationFrame(f);
    };

    const tampil = el => {
        if (el.classList.contains('mr-stat')) {
            const angka = el.querySelector('strong'); if (angka) hitung(angka);
            const [area, garis] = el.querySelectorAll('.mr-spark path');
            if (garis) { garis.style.transition = 'stroke-dashoffset 1.1s ease .25s'; garis.style.strokeDashoffset = 0; }
            if (area) { area.style.transition = 'opacity 1s ease .6s'; area.style.opacity = 1; }
        }
    };

    els.forEach(el => {
        const d = Math.min([...el.parentElement.children].indexOf(el) * 90, 450);
        el.style.setProperty('--d', d + 'ms');
        el.classList.add('mr-rv');
    });

    const io = new IntersectionObserver(entri => {
        entri.forEach(e => {
            if (!e.isIntersecting) return;
            const el = e.target;
            io.unobserve(el);
            el.classList.add('in');
            tampil(el);
            // setelah selesai, lepas kelas agar efek hover normal kembali
            setTimeout(() => { el.classList.remove('mr-rv', 'in'); el.style.removeProperty('--d'); }, 1000 + (parseInt(el.style.getPropertyValue('--d'), 10) || 0));
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    els.forEach(el => io.observe(el));
})();
</script>
@endpush