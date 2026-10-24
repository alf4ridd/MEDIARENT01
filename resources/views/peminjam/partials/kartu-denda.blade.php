{{-- Kartu "Bayar denda" untuk halaman Pengembalian peminjam. Tidak butuh variabel dari controller. --}}
@php
    $t  = \App\Support\Denda::tunggakan(auth()->id());
    $rp = fn (int $n) => \App\Support\Denda::rupiah($n);
@endphp

@if ($t['ada'])
@once
<style>
    .dn-card { background:#fff7f6; border:1px solid #f5b5b0; border-radius:20px; padding:22px 24px; margin-bottom:20px; box-shadow:0 10px 30px rgba(180,35,24,.08); }
    .dn-head { display:flex; align-items:center; gap:16px; flex-wrap:wrap; }
    .dn-ico { flex:none; width:48px; height:48px; border-radius:14px; display:grid; place-items:center; color:#fff; background:linear-gradient(145deg,#ff7a8e,#e0344a); box-shadow:0 8px 18px rgba(224,52,74,.35); }
    .dn-ico svg { width:24px; height:24px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
    .dn-txt { flex:1 1 260px; min-width:0; }
    .dn-txt h2 { font-size:1.15rem; font-weight:800; color:#7a1a12; margin:0 0 2px; }
    .dn-txt p { font-size:.875rem; color:#8a3b34; line-height:1.55; margin:0; }
    .dn-total { text-align:right; }
    .dn-total small { display:block; font-size:.75rem; color:#8a3b34; }
    .dn-total b { font-size:1.9rem; font-weight:800; color:#b42318; line-height:1.1; }
    .dn-list { list-style:none; margin:18px 0 0; padding:0; display:grid; gap:10px; }
    .dn-item { display:flex; justify-content:space-between; gap:14px; flex-wrap:wrap; background:#fff; border:1px solid #f6d0cc; border-radius:14px; padding:12px 14px; }
    .dn-item b { font-size:.925rem; color:#1f2a44; }
    .dn-item small { display:block; font-size:.78rem; color:#6b7a99; margin-top:2px; }
    .dn-item .dn-nom { font-weight:800; color:#b42318; white-space:nowrap; align-self:center; }
    .dn-tag { display:inline-block; font-size:.7rem; font-weight:700; border-radius:999px; padding:2px 8px; margin-left:6px; background:#ffe4e1; color:#b42318; }
    .dn-how { margin-top:18px; padding:14px 16px; border-radius:14px; background:#fff; border:1px dashed #f0a9a2; font-size:.85rem; color:#5b3a37; line-height:1.65; }
    .dn-how ol { margin:6px 0 0 18px; padding:0; }
</style>
@endonce

<section class="dn-card" role="alert" aria-live="polite">
    <div class="dn-head">
        <div class="dn-ico" aria-hidden="true">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg>
        </div>
        <div class="dn-txt">
            <h2>Bayar denda</h2>
            <p>Anda punya denda yang belum lunas. Selama belum dibayar, pengajuan peminjaman baru dikunci.</p>
        </div>
        <div class="dn-total">
            <small>Total yang harus dibayar</small>
            <b>{{ $rp($t['total']) }}</b>
        </div>
    </div>

    <ul class="dn-list">
        @foreach ($t['telat'] as $r)
            <li class="dn-item">
                <div>
                    <b>{{ $r['alat'] }} <span class="dn-tag">Belum dikembalikan</span></b>
                    <small>{{ $r['kode'] }} · {{ $r['jumlah'] }} unit · terlambat {{ $r['hari'] }} hari × {{ $rp(\App\Support\Denda::PER_HARI) }}. Denda terus bertambah sampai alat dikembalikan.</small>
                </div>
                <div class="dn-nom">{{ $rp($r['denda']) }}</div>
            </li>
        @endforeach

        @foreach ($t['tagihan'] as $r)
            <li class="dn-item">
                <div>
                    <b>{{ $r['alat'] }}</b>
                    <small>
                        {{ $r['kode'] }}
                        @if ($r['hari'] > 0) · terlambat {{ $r['hari'] }} hari ({{ $rp($r['telat']) }}) @endif
                        @if ($r['rusak'] > 0) · kerusakan {{ $rp($r['rusak']) }} @endif
                    </small>
                </div>
                <div class="dn-nom">{{ $rp($r['denda']) }}</div>
            </li>
        @endforeach
    </ul>

    <div class="dn-how">
        <b>Cara membayar</b>
        <ol>
            <li>Datang ke tempat peminjaman alat{{ $t['telat']->isNotEmpty() ? ' dan serahkan alat yang terlambat' : '' }}.</li>
            <li>Bayar denda langsung ke petugas.</li>
            <li>Petugas menandai denda lunas di sistem. Setelah itu tombol "Ajukan pinjam" terbuka lagi.</li>
        </ol>
    </div>
</section>
@endif