@extends('layouts.petugas')
@section('title', 'Pusat Bantuan')

@section('content')
@php
    $nama = auth()->user()->name;
    $pesanWa = "Halo Admin, saya {$nama} (Petugas) mengalami kendala pada aplikasi Peminjaman Peralatan Multimedia:\n";
    $pesanEmail = "Halo Admin,\n\nSaya {$nama} (Petugas) mengalami kendala berikut:\n\n";

    $daftarKendala = collect($kendala);
    $hitung = [
        'semua'    => $daftarKendala->count(),
        'baru'     => $daftarKendala->where('status', 'baru')->count(),
        'diproses' => $daftarKendala->where('status', 'diproses')->count(),
        'selesai'  => $daftarKendala->where('status', 'selesai')->count(),
    ];

    $iconSalin = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 012-2h10"/></svg>';
    $iconCari = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>';

    $faq = [
        ['Bagaimana menyetujui atau menolak pengajuan?', 'Buka menu Persetujuan. Klik Setujui jika stok cukup; stok alat otomatis berkurang. Klik Tolak lalu isi alasan penolakan (wajib).'],
        ['Tombol Setujui tidak bisa diklik.', 'Artinya stok alat kurang dari jumlah yang diminta. Cek stok di halaman admin atau tolak pengajuan dengan alasan stok habis.'],
        ['Bagaimana memproses pengembalian dan denda?', 'Buka Peminjaman Aktif, klik Proses pengembalian, isi tanggal, jam, dan kondisi alat. Denda keterlambatan dan kerusakan dihitung otomatis, lalu stok bertambah.'],
        ['Pengajuan sudah diproses tetapi muncul pesan error.', 'Mungkin pengajuan sudah diproses petugas lain. Muat ulang halaman. Jika masih terjadi, laporkan lewat form di atas.'],
        ['Di mana saya melihat riwayat pekerjaan saya?', 'Buka menu Log Aktivitas. Semua persetujuan, penolakan, pengembalian, dan ekspor laporan Anda tercatat di sana.'],
    ];
@endphp

<section class="pt-hero pt-hero-rose">
    <div class="pt-hero-text">
        <span class="pt-hero-date">Pusat Bantuan Petugas</span>
        <h2>Ada kendala? Kami bantu.</h2>
        <p>Kirim laporan lewat form di bawah, atau hubungi admin langsung melalui WhatsApp dan email.</p>
        <a href="#form-kendala" class="pt-btn pt-hero-cta" data-scroll>Laporkan sekarang</a>
    </div>
    <div class="pt-hero-art" aria-hidden="true">
        <div class="pt-glass pt-glass-icon">@include('petugas.partials.icon', ['name' => 'life', 'sw' => 1.5])</div>
    </div>
</section>

{{-- Kontak langsung --}}
<div class="pt-grid pt-grid-eq pt-mt">
    <div class="pt-contact-row">
        @if ($wa)
            <a class="pt-contact wa" target="_blank" rel="noopener"
               href="https://wa.me/{{ $wa }}?text={{ rawurlencode($pesanWa) }}">
                <span class="pt-contact-ico">@include('petugas.partials.icon', ['name' => 'chat'])</span>
                <span><strong>WhatsApp Admin</strong><small>+{{ $wa }} · respon tercepat</small></span>
                <span class="pt-contact-go">@include('petugas.partials.icon', ['name' => 'arrow'])</span>
            </a>
            <button type="button" class="pt-copy" data-copy="+{{ $wa }}" title="Salin nomor WhatsApp" aria-label="Salin nomor WhatsApp">{!! $iconSalin !!}</button>
        @else
            <div class="pt-contact is-off">
                <span class="pt-contact-ico">@include('petugas.partials.icon', ['name' => 'chat'])</span>
                <span><strong>WhatsApp Admin</strong><small>Belum diatur (BANTUAN_WHATSAPP di .env)</small></span>
            </div>
        @endif
    </div>

    <div class="pt-contact-row">
        @if ($email)
            <a class="pt-contact mail"
               href="mailto:{{ $email }}?subject={{ rawurlencode('Kendala Panel Petugas') }}&body={{ rawurlencode($pesanEmail) }}">
                <span class="pt-contact-ico">@include('petugas.partials.icon', ['name' => 'mail'])</span>
                <span><strong>Email Admin</strong><small>{{ $email }}</small></span>
                <span class="pt-contact-go">@include('petugas.partials.icon', ['name' => 'arrow'])</span>
            </a>
            <button type="button" class="pt-copy" data-copy="{{ $email }}" title="Salin alamat email" aria-label="Salin alamat email">{!! $iconSalin !!}</button>
        @else
            <div class="pt-contact is-off">
                <span class="pt-contact-ico">@include('petugas.partials.icon', ['name' => 'mail'])</span>
                <span><strong>Email Admin</strong><small>Belum diatur (BANTUAN_EMAIL di .env)</small></span>
            </div>
        @endif
    </div>
</div>

<div class="pt-grid pt-grid-2 pt-mt">
    {{-- Form lapor kendala --}}
    <section class="pt-card" id="form-kendala">
        <div class="pt-card-head">
            <div>
                <h2 class="pt-card-title">Laporkan kendala ke admin</h2>
                <p class="pt-sub">Laporan tersimpan dan bisa ditindaklanjuti admin.</p>
            </div>
        </div>

        <div class="pt-chips" aria-label="Isi cepat">
            <span class="pt-chips-label">Isi cepat:</span>
            <button type="button" class="pt-chip"
                    data-judul="Tombol Setujui tidak bisa diklik"
                    data-isi="Tombol Setujui pada halaman Persetujuan tidak bisa diklik untuk pengajuan berikut: (sebutkan peminjam dan alat). Stok alat sudah saya cek. Sudah saya coba muat ulang halaman.">Tombol tidak bisa diklik</button>
            <button type="button" class="pt-chip"
                    data-judul="Stok alat tidak sesuai"
                    data-isi="Stok alat (sebutkan nama alat) tidak sesuai dengan kondisi di lapangan. Di sistem tertulis: ... sedangkan yang tersedia: ...">Stok tidak sesuai</button>
            <button type="button" class="pt-chip"
                    data-judul="Denda pengembalian salah hitung"
                    data-isi="Denda pada pengembalian (sebutkan kode atau peminjam) tampil Rp ..., seharusnya Rp .... Terlambat: ... hari. Kondisi alat: ...">Denda salah hitung</button>
            <button type="button" class="pt-chip"
                    data-judul="Halaman error saat dibuka"
                    data-isi="Halaman (sebutkan nama menu) menampilkan pesan error: ... Terjadi sejak: ... Langkah yang sudah dicoba: muat ulang halaman.">Halaman error</button>
        </div>

        <form method="POST" action="{{ route('petugas.bantuan.store') }}" id="formKendala">
            @csrf
            <div class="pt-form-grid">
                <div class="pt-field">
                    <label for="kategori">Kategori</label>
                    <select class="pt-select" id="kategori" name="kategori" required>
                        @foreach ($kategori as $k => $v)
                            <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
                <div class="pt-field">
                    <label for="prioritas">Prioritas</label>
                    <select class="pt-select" id="prioritas" name="prioritas" required>
                        @foreach (['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi (mengganggu kerja)'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('prioritas', 'sedang') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('prioritas') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
                <div class="pt-field is-full">
                    <label for="judul">Judul kendala</label>
                    <input class="pt-input" id="judul" name="judul" value="{{ old('judul') }}" maxlength="150" required placeholder="Contoh: Stok alat tidak berkurang setelah disetujui">
                    @error('judul') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
                <div class="pt-field is-full">
                    <label for="deskripsi">Penjelasan</label>
                    <textarea class="pt-textarea" id="deskripsi" name="deskripsi" maxlength="2000" required style="min-height:130px" placeholder="Jelaskan apa yang terjadi, halaman mana, dan langkah yang sudah dicoba.">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="pt-actions pt-form-actions">
                <button type="submit" class="pt-btn pt-btn-primary">@include('petugas.partials.icon', ['name' => 'send']) Kirim ke admin</button>
                <span class="pt-draft-note" id="draftNote" hidden>Draf tersimpan otomatis</span>
            </div>
        </form>
    </section>

    {{-- Kendala saya --}}
    <section class="pt-card">
        <div class="pt-card-head">
            <div>
                <h2 class="pt-card-title">Kendala saya</h2>
                <p class="pt-sub">10 laporan terakhir</p>
            </div>
        </div>

        @if ($hitung['semua'] > 0)
            <div class="pt-tabs" id="ptTabs" role="tablist">
                <button type="button" class="pt-tab is-active" data-status="semua">Semua <em>{{ $hitung['semua'] }}</em></button>
                <button type="button" class="pt-tab" data-status="baru">Baru <em>{{ $hitung['baru'] }}</em></button>
                <button type="button" class="pt-tab" data-status="diproses">Diproses <em>{{ $hitung['diproses'] }}</em></button>
                <button type="button" class="pt-tab" data-status="selesai">Selesai <em>{{ $hitung['selesai'] }}</em></button>
            </div>
        @endif

        <div id="ptTickets">
            @forelse ($kendala as $k)
                <div class="pt-ticket pt-prio-{{ $k->prioritas }}" data-status="{{ $k->status }}">
                    <div class="pt-ticket-top">
                        <strong>{{ $k->judul }}</strong>
                        <span class="pt-pill pt-pill-{{ $k->status }}">{{ ucfirst($k->status) }}</span>
                    </div>
                    <div class="pt-muted">
                        {{ $kategori[$k->kategori] ?? $k->kategori }} · prioritas {{ $k->prioritas }}
                        · {{ \Carbon\Carbon::parse($k->created_at)->translatedFormat('d M Y, H:i') }}
                    </div>
                    @if ($k->tanggapan)
                        <div class="pt-reply"><strong>Tanggapan admin</strong> {{ $k->tanggapan }}</div>
                    @endif
                </div>
            @empty
                <p class="pt-empty" style="padding:30px 0">Belum ada kendala yang dilaporkan.</p>
            @endforelse
            <p class="pt-empty pt-empty-filter" id="ptTicketsKosong" hidden>Tidak ada kendala dengan status ini.</p>
        </div>
    </section>
</div>

{{-- FAQ --}}
<section class="pt-card pt-mt">
    <div class="pt-card-head">
        <h2 class="pt-card-title">Pertanyaan yang sering muncul</h2>
        <label class="pt-search">
            {!! $iconCari !!}
            <input type="search" class="pt-input" id="faqCari" placeholder="Cari pertanyaan..." aria-label="Cari pertanyaan">
        </label>
    </div>
    <div class="pt-faq" id="faqList">
        @foreach ($faq as [$tanya, $jawab])
            <details>
                <summary>{{ $tanya }} <span class="pt-chev">@include('petugas.partials.icon', ['name' => 'chevron'])</span></summary>
                <p>{{ $jawab }}</p>
            </details>
        @endforeach
        <p class="pt-empty pt-empty-filter" id="faqKosong" hidden>Tidak ada pertanyaan yang cocok. Coba kata lain atau laporkan lewat form.</p>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var q = function (s, r) { return (r || document).querySelector(s); };
    var qa = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    var judul = q('#judul'), isi = q('#deskripsi'), form = q('#formKendala'), note = q('#draftNote');

    /* Scroll halus ke form */
    qa('[data-scroll]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            var t = q(a.getAttribute('href'));
            if (t) { t.scrollIntoView({ behavior: 'smooth', block: 'start' }); setTimeout(function () { if (judul) judul.focus({ preventScroll: true }); }, 450); }
        });
    });

    /* Isi cepat */
    function picu(el) { el.dispatchEvent(new Event('input', { bubbles: true })); }
    qa('.pt-chip').forEach(function (c) {
        c.addEventListener('click', function () {
            judul.value = c.dataset.judul; isi.value = c.dataset.isi;
            picu(judul); picu(isi);
            qa('.pt-chip').forEach(function (x) { x.classList.remove('is-on'); });
            c.classList.add('is-on');
            isi.focus();
        });
    });

    /* Draf otomatis (disimpan di browser) */
    var KUNCI = 'pt-draft-bantuan';
    try {
        if (judul && isi && !judul.value && !isi.value) {
            var d = JSON.parse(localStorage.getItem(KUNCI) || 'null');
            if (d) { judul.value = d.j || ''; isi.value = d.i || ''; picu(judul); picu(isi); }
        }
        var simpan = function () {
            if (!judul.value && !isi.value) { localStorage.removeItem(KUNCI); if (note) note.hidden = true; return; }
            localStorage.setItem(KUNCI, JSON.stringify({ j: judul.value, i: isi.value }));
            if (note) note.hidden = false;
        };
        [judul, isi].forEach(function (el) { el && el.addEventListener('input', simpan); });
        if (form) form.addEventListener('submit', function () { localStorage.removeItem(KUNCI); });
    } catch (e) { /* penyimpanan browser tidak tersedia */ }

    /* Filter status kendala */
    var tabs = qa('#ptTabs .pt-tab'), tiket = qa('#ptTickets .pt-ticket'), kosong = q('#ptTicketsKosong');
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            tabs.forEach(function (x) { x.classList.remove('is-active'); });
            t.classList.add('is-active');
            var s = t.dataset.status, n = 0;
            tiket.forEach(function (k) {
                var cocok = s === 'semua' || k.dataset.status === s;
                k.classList.toggle('is-hidden', !cocok);
                if (cocok) { n++; k.style.animation = 'none'; void k.offsetWidth; k.style.animation = ''; }
            });
            if (kosong) kosong.hidden = n > 0;
        });
    });

    /* Cari FAQ */
    var cari = q('#faqCari'), faq = qa('#faqList details'), faqKosong = q('#faqKosong');
    if (cari) cari.addEventListener('input', function () {
        var kata = cari.value.toLowerCase().trim(), n = 0;
        faq.forEach(function (d) {
            var cocok = d.textContent.toLowerCase().indexOf(kata) > -1;
            d.style.display = cocok ? '' : 'none';
            if (cocok) n++;
        });
        if (faqKosong) faqKosong.hidden = n > 0;
    });

    /* Tombol salin: beri tanda centang sebentar */
    qa('.pt-copy').forEach(function (b) {
        b.addEventListener('click', function () {
            b.classList.add('is-done');
            setTimeout(function () { b.classList.remove('is-done'); }, 1400);
        });
    });

    @if ($errors->any())
    /* Ada kesalahan validasi: arahkan ke form */
    var kartu = q('#form-kendala');
    if (kartu) { kartu.scrollIntoView({ behavior: 'smooth', block: 'center' }); kartu.classList.add('pt-shake'); }
    @endif
});
</script>
@endpush