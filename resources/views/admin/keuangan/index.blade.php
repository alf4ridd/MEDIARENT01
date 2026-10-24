@extends('admin.layout')
@section('title', 'Keuangan')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $singkat = function ($n) {
        if ($n >= 1000000000) return rtrim(rtrim(number_format($n / 1000000000, 1, ',', '.'), '0'), ',') . ' M';
        if ($n >= 1000000)    return rtrim(rtrim(number_format($n / 1000000, 1, ',', '.'), '0'), ',') . ' jt';
        if ($n >= 1000)       return rtrim(rtrim(number_format($n / 1000, 1, ',', '.'), '0'), ',') . ' rb';
        return (string) $n;
    };
    $selisih = $totalMasuk - $totalKeluar;

    $preset = [
        ['Bulan ini', now()->startOfMonth(), now()->endOfMonth()],
        ['30 hari', now()->subDays(29), now()],
        ['3 bulan', now()->subMonths(2)->startOfMonth(), now()->endOfMonth()],
        ['Tahun ini', now()->startOfYear(), now()->endOfYear()],
    ];

    // Warna grafik: hijau = uang masuk, merah = uang keluar
    $HIJAU = '#16A34A'; $MERAH = '#DC2626';

    // Geometri grafik garis
    $W = 900; $H = 340; $L = 70; $R = 24; $T = 20; $B = 44;
    $w = $W - $L - $R; $h = $H - $T - $B;
    $n = count($titik);
    $x = fn ($i) => $n > 1 ? $L + $i * ($w / ($n - 1)) : $L + $w / 2;
    $y = fn ($v) => $T + $h - ($maks > 0 ? $v / $maks * $h : 0);
    $lompat = max(1, (int) ceil($n / 9));
    $lebarKolom = $n > 1 ? $w / ($n - 1) : $w;
    $kosong = $totalMasuk === 0 && $totalKeluar === 0;

    // Kurva halus (interpolasi monoton: tidak melewati nol ke bawah atau melonjak berlebihan)
    $titikSvg = fn ($k) => collect($titik)->map(fn ($t, $i) => [$x($i), $y($t[$k])])->all();
    $kurva = function (array $p) use ($L, $w) {
        $c = count($p);
        if ($c === 0) return '';
        if ($c === 1) return 'M' . round($L, 1) . ',' . round($p[0][1], 1) . ' L' . round($L + $w, 1) . ',' . round($p[0][1], 1);
        $dx = $dy = $m = [];
        for ($i = 0; $i < $c - 1; $i++) {
            $dx[$i] = $p[$i + 1][0] - $p[$i][0];
            $dy[$i] = $p[$i + 1][1] - $p[$i][1];
            $m[$i]  = $dx[$i] != 0 ? $dy[$i] / $dx[$i] : 0;
        }
        $t = [$m[0]];
        for ($i = 1; $i < $c - 1; $i++) {
            $t[$i] = ($m[$i - 1] * $m[$i] <= 0) ? 0 : ($m[$i - 1] + $m[$i]) / 2;
        }
        $t[$c - 1] = $m[$c - 2];
        for ($i = 0; $i < $c - 1; $i++) {
            if ($m[$i] == 0) { $t[$i] = 0; $t[$i + 1] = 0; continue; }
            $a = $t[$i] / $m[$i]; $b = $t[$i + 1] / $m[$i]; $s = $a * $a + $b * $b;
            if ($s > 9) { $tau = 3 / sqrt($s); $t[$i] = $tau * $a * $m[$i]; $t[$i + 1] = $tau * $b * $m[$i]; }
        }
        $d = 'M' . round($p[0][0], 1) . ',' . round($p[0][1], 1);
        for ($i = 0; $i < $c - 1; $i++) {
            $d .= ' C' . round($p[$i][0] + $dx[$i] / 3, 1) . ',' . round($p[$i][1] + $t[$i] * $dx[$i] / 3, 1)
                . ' ' . round($p[$i + 1][0] - $dx[$i] / 3, 1) . ',' . round($p[$i + 1][1] - $t[$i + 1] * $dx[$i] / 3, 1)
                . ' ' . round($p[$i + 1][0], 1) . ',' . round($p[$i + 1][1], 1);
        }
        return $d;
    };

    // Nilai awal form (dipulihkan bila validasi gagal)
    $editId = old('_id');
    $aksiForm = $editId ? route('admin.keuangan.update', $editId) : route('admin.keuangan.store');
    $bukaForm = $errors->any() && old('_form') === 'kn';
@endphp

<style>
    .kn-stats { display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:16px; }
    .kn-stat small { display:block; font-size:.8rem; color:var(--muted); }
    .kn-stat b { display:block; margin-top:4px; font-size:1.45rem; font-weight:700; letter-spacing:-.01em; }
    .kn-in { color:#15803d; } .kn-out { color:#DC2626; }
    .kn-filter { display:flex; flex-wrap:wrap; gap:12px; align-items:center; }
    .kn-filter .input { width:auto; flex:1 1 140px; }
    .kn-filter .kn-q { flex:2 1 220px; }
    .kn-chips { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px; }
    .kn-chart { display:block; width:100%; height:auto; }
    .kn-chart text { font-family:inherit; font-size:12px; fill:#374151; }
    .kn-hit { fill:transparent; }
    .kn-hit:hover { fill:rgba(55,65,81,.07); }
    .kn-nominal { font-weight:700; white-space:nowrap; text-align:right; }
    .kn-dlg { margin:auto; width:min(520px, calc(100% - 32px)); max-height:calc(100vh - 32px); overflow:auto; border:0; border-radius:22px; padding:0; background:#fff; color:var(--ink); box-shadow:0 30px 80px rgba(15,25,50,.35), 0 0 0 1px rgba(255,255,255,.6) inset; }
    .kn-dlg[open] { animation:knPop .22s cubic-bezier(.2,.8,.2,1); }
    .kn-dlg::backdrop { background:rgba(15,25,50,.38); -webkit-backdrop-filter:blur(8px) saturate(140%); backdrop-filter:blur(8px) saturate(140%); }
    .kn-dlg[open]::backdrop { animation:knFade .22s ease-out; }
    @keyframes knPop { from { opacity:0; transform:translateY(14px) scale(.96); } to { opacity:1; transform:none; } }
    @keyframes knFade { from { opacity:0; } to { opacity:1; } }
    body:has(.kn-dlg[open]) { overflow:hidden; }
    @media (prefers-reduced-motion:reduce) { .kn-dlg[open], .kn-dlg[open]::backdrop { animation:none; } }
    .kn-dlg form { padding:24px; display:grid; gap:16px; }
    .kn-dlg h2 { margin:0; font-size:1.1rem; font-weight:700; }
    .kn-seg { display:grid; grid-template-columns:1fr 1fr; gap:8px; }
    .kn-seg label { display:flex; align-items:center; justify-content:center; gap:8px; padding:11px; border:1px solid #D9E0EE; border-radius:12px; font-weight:600; font-size:.9rem; cursor:pointer; margin:0; }
    .kn-seg input { position:absolute; opacity:0; pointer-events:none; }
    .kn-seg label:has(input[value=masuk]:checked) { background:#e3f6ee; border-color:#16A34A; color:#15803d; }
    .kn-seg label:has(input[value=keluar]:checked) { background:#fdeceb; border-color:#DC2626; color:#DC2626; }
    .kn-two { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .kn-foot { display:flex; justify-content:flex-end; gap:10px; }
    @media (max-width:900px) { .kn-stats { grid-template-columns:repeat(2, 1fr); } }
    @media (max-width:520px) { .kn-stats, .kn-two { grid-template-columns:1fr; } }
</style>

<div class="head">
    <div>
        <h1>Keuangan</h1>
        <p>Catat uang masuk dan uang keluar, lalu pantau perkembangannya lewat grafik.</p>
    </div>
    <div class="tools">
        <button type="button" class="btn btn-primary" id="knTambah">@include('admin.partials.icon', ['name' => 'plus', 'class' => 'sm']) Tambah transaksi</button>
    </div>
</div>

{{-- Ringkasan --}}
<div class="kn-stats">
    <div class="card p-5 kn-stat"><small>Uang masuk</small><b class="kn-in">{{ $rp($totalMasuk) }}</b></div>
    <div class="card p-5 kn-stat"><small>Uang keluar</small><b class="kn-out">{{ $rp($totalKeluar) }}</b></div>
    <div class="card p-5 kn-stat"><small>Selisih periode</small><b class="{{ $selisih >= 0 ? 'kn-in' : 'kn-out' }}">{{ $selisih < 0 ? '− ' : '' }}{{ $rp(abs($selisih)) }}</b></div>
    <div class="card p-5 kn-stat"><small>Saldo keseluruhan</small><b>{{ $saldo < 0 ? '− ' : '' }}{{ $rp(abs($saldo)) }}</b></div>
</div>

{{-- Periode --}}
<div class="kn-chips" aria-label="Periode cepat">
    @foreach ($preset as [$label, $a, $b])
        @php $aktif = $a->toDateString() === $dari->toDateString() && $b->toDateString() === $sampai->toDateString(); @endphp
        <a class="btn btn-sm {{ $aktif ? 'btn-primary' : 'btn-ghost' }}"
           href="{{ route('admin.keuangan.index', ['dari' => $a->toDateString(), 'sampai' => $b->toDateString()]) }}">{{ $label }}</a>
    @endforeach
</div>

{{-- Grafik garis --}}
<div class="card p-5 mb-4">
    <div class="mb-3">
        <div class="font-semibold">Grafik uang masuk dan uang keluar</div>
        <div class="text-xs" style="color:var(--muted)">
            {{ $dari->translatedFormat('j M Y') }} – {{ $sampai->translatedFormat('j M Y') }} · per {{ $harian ? 'hari' : 'bulan' }}
        </div>
    </div>

    <svg class="kn-chart" viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="Grafik garis uang masuk (hijau) dan uang keluar (merah)">
        {{-- Garis bantu horizontal + label sumbu Y --}}
        @for ($i = 0; $i <= 4; $i++)
            @php $nilai = $maks * $i / 4; $gy = round($y($nilai), 1); @endphp
            <line x1="{{ $L }}" y1="{{ $gy }}" x2="{{ $W - $R }}" y2="{{ $gy }}" stroke="#D5DAE5" stroke-width="1" />
            <line x1="{{ $L - 5 }}" y1="{{ $gy }}" x2="{{ $L }}" y2="{{ $gy }}" stroke="#6B7280" stroke-width="1" />
            <text x="{{ $L - 10 }}" y="{{ $gy + 4 }}" text-anchor="end">{{ $singkat($nilai) }}</text>
        @endfor

        {{-- Garis bantu vertikal + label sumbu X --}}
        @foreach ($titik as $i => $t)
            @if ($i % $lompat === 0)
                @php $gx = round($x($i), 1); @endphp
                <line x1="{{ $gx }}" y1="{{ $T }}" x2="{{ $gx }}" y2="{{ $T + $h }}" stroke="#E3E7F0" stroke-width="1" />
                <line x1="{{ $gx }}" y1="{{ $T + $h }}" x2="{{ $gx }}" y2="{{ $T + $h + 5 }}" stroke="#6B7280" stroke-width="1" />
                <text x="{{ $gx }}" y="{{ $H - 14 }}" text-anchor="middle">{{ $t['label'] }}</text>
            @endif
        @endforeach

        {{-- Bingkai plot + garis nol yang lebih tegas --}}
        <rect x="{{ $L }}" y="{{ $T }}" width="{{ $w }}" height="{{ $h }}" fill="none" stroke="#9AA3B5" stroke-width="1" />
        <line x1="{{ $L }}" y1="{{ round($y(0), 1) }}" x2="{{ $W - $R }}" y2="{{ round($y(0), 1) }}" stroke="#4B5563" stroke-width="1.4" />

        {{-- Kurva halus: merah = uang keluar, hijau = uang masuk --}}
        <path d="{{ $kurva($titikSvg('keluar')) }}" fill="none" stroke="{{ $MERAH }}" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" />
        <path d="{{ $kurva($titikSvg('masuk')) }}" fill="none" stroke="{{ $HIJAU }}" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" />

        {{-- Keterangan di pojok kanan atas --}}
        <g>
            <rect x="{{ $W - $R - 190 }}" y="{{ $T + 10 }}" width="180" height="58" rx="3" fill="#fff" fill-opacity=".94" stroke="#C9D0DF" />
            <text x="{{ $W - $R - 176 }}" y="{{ $T + 33 }}">Uang masuk</text>
            <line x1="{{ $W - $R - 86 }}" y1="{{ $T + 29 }}" x2="{{ $W - $R - 22 }}" y2="{{ $T + 29 }}" stroke="{{ $HIJAU }}" stroke-width="2.5" stroke-linecap="round" />
            <text x="{{ $W - $R - 176 }}" y="{{ $T + 56 }}">Uang keluar</text>
            <line x1="{{ $W - $R - 86 }}" y1="{{ $T + 52 }}" x2="{{ $W - $R - 22 }}" y2="{{ $T + 52 }}" stroke="{{ $MERAH }}" stroke-width="2.5" stroke-linecap="round" />
        </g>

        {{-- Area sentuh: arahkan kursor untuk melihat nilai --}}
        @foreach ($titik as $i => $t)
            <rect class="kn-hit" x="{{ round($x($i) - $lebarKolom / 2, 1) }}" y="{{ $T }}" width="{{ round($lebarKolom, 1) }}" height="{{ $h }}">
                <title>{{ $t['label'] }}&#10;Masuk: {{ $rp($t['masuk']) }}&#10;Keluar: {{ $rp($t['keluar']) }}</title>
            </rect>
        @endforeach
    </svg>

    @if ($kosong)
        <p class="text-center text-sm mt-2" style="color:var(--muted)">Belum ada transaksi pada periode ini.</p>
    @endif
</div>

{{-- Filter tabel --}}
<form method="GET" class="card p-4 mb-4 kn-filter">
    <input type="date" name="dari" value="{{ $dari->toDateString() }}" class="input" aria-label="Dari tanggal">
    <input type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="input" aria-label="Sampai tanggal">
    <select name="tipe" class="input" aria-label="Jenis transaksi">
        <option value="">Semua jenis</option>
        <option value="masuk" @selected($tipe === 'masuk')>Uang masuk</option>
        <option value="keluar" @selected($tipe === 'keluar')>Uang keluar</option>
    </select>
    <input type="search" name="q" value="{{ $q }}" class="input kn-q" placeholder="Cari kategori atau keterangan" aria-label="Cari transaksi">
    <button class="btn btn-ghost">Terapkan</button>
</form>

{{-- Tabel transaksi --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th class="text-right">Nominal</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($transaksi as $t)
                <tr>
                    <td class="whitespace-nowrap">{{ $t->tanggal->translatedFormat('j M Y') }}</td>
                    <td class="font-semibold">{{ $t->kategori }}</td>
                    <td style="color:var(--muted)">
                        {{ $t->keterangan ?: '-' }}
                        @if ($t->pencatat)<div class="text-xs">Dicatat oleh {{ $t->pencatat->name }}</div>@endif
                    </td>
                    <td><span class="badge {{ $t->tipe === 'masuk' ? 'b-green' : 'b-red' }}">{{ $t->tipe === 'masuk' ? 'Masuk' : 'Keluar' }}</span></td>
                    <td class="kn-nominal {{ $t->tipe === 'masuk' ? 'kn-in' : 'kn-out' }}">{{ $t->tipe === 'masuk' ? '+' : '−' }} {{ $rp($t->nominal) }}</td>
                    <td>
                        <div class="flex justify-end gap-2">
                            <button type="button" class="btn btn-ghost btn-sm kn-ubah"
                                    data-url="{{ route('admin.keuangan.update', $t) }}"
                                    data-id="{{ $t->id }}"
                                    data-tipe="{{ $t->tipe }}"
                                    data-tanggal="{{ $t->tanggal->toDateString() }}"
                                    data-nominal="{{ $t->nominal }}"
                                    data-kategori="{{ $t->kategori }}"
                                    data-keterangan="{{ $t->keterangan }}">Ubah</button>
                            <form method="POST" action="{{ route('admin.keuangan.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi {{ $t->kategori }} sebesar {{ $rp($t->nominal) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-10" style="color:var(--muted)">
                        Belum ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $transaksi->links() }}</div>

{{-- Form tambah / ubah transaksi --}}
<dialog class="kn-dlg" id="knDlg" aria-labelledby="knJudul">
    <form method="POST" id="knForm" action="{{ $aksiForm }}">
        @csrf
        <input type="hidden" name="_form" value="kn">
        <input type="hidden" name="_id" id="knId" value="{{ $editId }}">
        <input type="hidden" name="_method" id="knMethod" value="PUT" @if (! $editId) disabled @endif>

        <h2 id="knJudul">{{ $editId ? 'Ubah transaksi' : 'Tambah transaksi' }}</h2>

        <div>
            <span class="label">Jenis transaksi</span>
            <div class="kn-seg">
                <label><input type="radio" name="tipe" value="masuk" @checked(old('tipe', 'masuk') === 'masuk')> Uang masuk</label>
                <label><input type="radio" name="tipe" value="keluar" @checked(old('tipe', 'masuk') === 'keluar')> Uang keluar</label>
            </div>
            @error('tipe')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="kn-two">
            <div>
                <label class="label" for="knTanggal">Tanggal</label>
                <input class="input @error('tanggal') is-invalid @enderror" type="date" id="knTanggal" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required>
                @error('tanggal')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="label" for="knNominal">Nominal (Rp)</label>
                <input class="input @error('nominal') is-invalid @enderror" type="number" id="knNominal" name="nominal" min="1" step="1" inputmode="numeric" value="{{ old('nominal') }}" placeholder="0" required>
                @error('nominal')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div>
            <label class="label" for="knKategori">Kategori</label>
            <input class="input @error('kategori') is-invalid @enderror" type="text" id="knKategori" name="kategori" list="knKategoriList" maxlength="60" value="{{ old('kategori') }}" placeholder="Contoh: Denda keterlambatan" required>
            <datalist id="knKategoriList">
                @foreach ($kategori as $k)<option value="{{ $k }}">@endforeach
            </datalist>
            @error('kategori')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="label" for="knKet">Keterangan <span style="font-weight:400;color:var(--muted)">(opsional)</span></label>
            <input class="input @error('keterangan') is-invalid @enderror" type="text" id="knKet" name="keterangan" maxlength="255" value="{{ old('keterangan') }}">
            @error('keterangan')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="kn-foot">
            <button type="button" class="btn btn-ghost" id="knBatal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
(() => {
    const dlg = document.getElementById('knDlg');
    const form = document.getElementById('knForm');
    const method = document.getElementById('knMethod');
    const idEl = document.getElementById('knId');
    const judul = document.getElementById('knJudul');
    const urlTambah = @json(route('admin.keuangan.store'));
    const f = n => form.elements[n];

    const isi = (d) => {
        form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
        form.querySelectorAll('.err').forEach(e => e.remove());
        form.querySelector('input[name=tipe][value=' + d.tipe + ']').checked = true;
        f('tanggal').value = d.tanggal;
        f('nominal').value = d.nominal;
        f('kategori').value = d.kategori;
        f('keterangan').value = d.keterangan;
        idEl.value = d.id;
    };

    document.getElementById('knTambah').addEventListener('click', () => {
        isi({ id: '', tipe: 'masuk', tanggal: new Date().toLocaleDateString('en-CA'), nominal: '', kategori: '', keterangan: '' });
        form.action = urlTambah;
        method.disabled = true;
        judul.textContent = 'Tambah transaksi';
        dlg.showModal();
    });

    document.querySelectorAll('.kn-ubah').forEach(btn => btn.addEventListener('click', () => {
        const d = btn.dataset;
        isi({ id: d.id, tipe: d.tipe, tanggal: d.tanggal, nominal: d.nominal, kategori: d.kategori, keterangan: d.keterangan || '' });
        form.action = d.url;
        method.disabled = false;
        judul.textContent = 'Ubah transaksi';
        dlg.showModal();
    }));

    document.getElementById('knBatal').addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', e => {
        const r = dlg.getBoundingClientRect();
        if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dlg.close();
    });

    @if ($bukaForm)
        dlg.showModal(); // buka kembali bila validasi gagal
    @endif
})();
</script>
@endpush