@extends('layouts.peminjam-sidebar')

@section('title', 'Pusat bantuan')

@php
    $faq = [
        [
            'Bagaimana cara mengajukan peminjaman?',
            'Masuk ke akun Anda, pastikan akun sudah terverifikasi, lalu buka halaman pengajuan peminjaman. Pilih alat, isi tanggal dan informasi yang diminta, kemudian kirim pengajuan untuk diperiksa admin.',
        ],
        [
            'Mengapa saya tidak bisa meminjam alat?',
            'Pastikan akun Anda sudah terverifikasi, semua data yang diperlukan sudah lengkap, dan alat tersedia. Jika masalah berlanjut, hubungi petugas melalui kontak di bawah.',
        ],
        [
            'Bagaimana cara mengetahui status pengajuan?',
            'Buka halaman riwayat peminjaman untuk melihat status pengajuan. Status yang tersedia mengikuti proses peminjaman yang diterapkan oleh sistem.',
        ],
        [
            'Bagaimana jika pengajuan ditolak?',
            'Periksa status dan alasan penolakan jika disediakan oleh sistem. Perbaiki data atau hubungi admin untuk mendapatkan penjelasan.',
        ],
        [
            'Bagaimana cara mengganti kata sandi?',
            'Buka halaman Pengaturan akun. Isi kata sandi saat ini jika diminta, kemudian isi kata sandi baru dan konfirmasinya.',
        ],
        [
            'Apa yang harus dilakukan jika lupa kata sandi?',
            'Gunakan fitur pemulihan kata sandi jika tersedia pada halaman login. Jika fitur tersebut belum tersedia, hubungi admin untuk meminta bantuan.',
        ],
    ];
@endphp

@push('styles')
<style>
    .pb-list { display: grid; gap: 10px; }

    .pb-faq { border: 1px solid var(--ln); border-radius: 14px; background: #fff; transition: border-color .15s, box-shadow .15s; }
    .pb-faq[open] { border-color: #B9CBF5; box-shadow: 0 10px 22px -16px rgba(39, 96, 224, .6); background: #FAFCFF; }
    .pb-faq summary {
        display: flex; align-items: center; gap: 12px; padding: 15px 18px;
        list-style: none; cursor: pointer; font-weight: 700; font-size: .95rem; line-height: 1.4;
    }
    .pb-faq summary::-webkit-details-marker { display: none; }
    .pb-faq summary:focus-visible { outline: 2px solid var(--pg-blue); outline-offset: 2px; border-radius: 14px; }
    .pb-no {
        width: 28px; height: 28px; flex: none; border-radius: 9px; display: grid; place-items: center;
        background: #E8EEFC; color: var(--pg-blue-d); font-size: .8rem; font-weight: 800;
    }
    .pb-q { flex: 1; min-width: 0; }
    .pb-chev { width: 20px; height: 20px; flex: none; fill: none; stroke: var(--mut); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; transition: transform .2s; }
    .pb-faq[open] .pb-chev { transform: rotate(180deg); }
    .pb-a { padding: 0 18px 18px 58px; color: var(--mut); font-size: .9rem; line-height: 1.7; }

    .pb-contact { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .pb-contact-item { padding: 18px; border-radius: 14px; background: var(--soft); min-width: 0; display: flex; flex-direction: column; align-items: flex-start; gap: 4px; }
    .pb-contact-ic { width: 38px; height: 38px; margin-bottom: 8px; border-radius: 11px; display: grid; place-items: center; background: #fff; box-shadow: 0 4px 10px -6px rgba(27, 42, 75, .4); }
    .pb-contact-ic svg { width: 20px; height: 20px; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .pb-contact-item h3 { font-size: 1rem; font-weight: 800; }
    .pb-contact-item p { font-size: .9rem; overflow-wrap: anywhere; }
    .pb-contact-item .pg-btn { margin-top: 12px; }

    .pb-hours { display: flex; align-items: center; gap: 12px; margin-top: 16px; padding: 14px 16px; border: 1px dashed var(--ln); border-radius: 14px; }
    .pb-hours svg { width: 22px; height: 22px; flex: none; fill: none; stroke: var(--pg-blue-d); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .pb-hours small { display: block; color: var(--mut); font-size: .78rem; }
    .pb-hours strong { font-size: .92rem; }

    @media (max-width: 640px) {
        .pb-contact { grid-template-columns: 1fr; }
        .pb-a { padding-left: 18px; }
    }
    @media (prefers-reduced-motion: reduce) { .pb-chev { transition: none; } }
</style>
@endpush

@section('content')
<div class="pg">

    <header class="pg-hero">
        <div>
            <h1>Pusat bantuan</h1>
            <p>Temukan panduan penggunaan sistem peminjaman alat.</p>
        </div>

        <a class="pg-btn white" href="{{ route('peminjam.profil') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            Kembali ke profil
        </a>
    </header>

    <div class="pg-grid">
        <div class="pg-col">

            {{-- FAQ --}}
            <section class="pg-card">
                <div class="pg-h">
                    <span class="pg-ic">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 2-2.5 2-2.5 4"/>
                            <path d="M12 16.5v.1"/>
                        </svg>
                    </span>
                    <div>
                        <h2>Pertanyaan yang sering diajukan</h2>
                        <p>Klik pertanyaan untuk melihat jawabannya.</p>
                    </div>
                </div>

                <div class="pb-list">
                    @foreach ($faq as $i => [$tanya, $jawab])
                        <details class="pb-faq" @if ($i === 0) open @endif>
                            <summary>
                                <span class="pb-no">{{ $i + 1 }}</span>
                                <span class="pb-q">{{ $tanya }}</span>
                                <svg class="pb-chev" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </summary>
                            <p class="pb-a">{{ $jawab }}</p>
                        </details>
                    @endforeach
                </div>
            </section>

            {{-- Kontak --}}
            <section class="pg-card">
                <div class="pg-h">
                    <span class="pg-ic">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/>
                        </svg>
                    </span>
                    <div>
                        <h2>Hubungi petugas</h2>
                        <p>Hubungi petugas jika kendala Anda belum teratasi melalui panduan di atas.</p>
                    </div>
                </div>

                <div class="pb-contact">

                    <div class="pb-contact-item">
                        <span class="pb-contact-ic" style="color:#1FA855">
                            <svg viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor">
                                <path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20.5l1.7-5.4A8.4 8.4 0 1 1 21 11.5z"/>
                            </svg>
                        </span>
                        <h3>WhatsApp</h3>

                        @if ($wa)
                            <p>+{{ $wa }}</p>
                            <a class="pg-btn wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener noreferrer">
                                Hubungi melalui WhatsApp
                            </a>
                        @else
                            <p class="pg-muted">Kontak WhatsApp belum tersedia. Silakan hubungi admin sekolah.</p>
                        @endif
                    </div>

                    <div class="pb-contact-item">
                        <span class="pb-contact-ic" style="color:#2760E0">
                            <svg viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor">
                                <path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/>
                            </svg>
                        </span>
                        <h3>Email</h3>

                        @if ($email)
                            <p>{{ $email }}</p>
                            <a class="pg-btn pri" href="mailto:{{ $email }}">Kirim email</a>
                        @else
                            <p class="pg-muted">Alamat email bantuan belum tersedia.</p>
                        @endif
                    </div>

                </div>

                <div class="pb-hours">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <div>
                        <small>Jam pelayanan</small>
                        <strong>{{ $jam }}</strong>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection