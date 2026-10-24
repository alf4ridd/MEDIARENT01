@extends('layouts.peminjam-sidebar')

@section('title', 'Profil saya')

@php
    $vs = $user->verifikasi_status ?? 'belum';

    // [label, latar, teks]
    $badge = [
        'belum'     => ['Belum diverifikasi', '#FFE1DE', '#B42318'],
        'menunggu'  => ['Sedang diperiksa',   '#FDF0D5', '#A15C07'],
        'ditolak'   => ['Verifikasi ditolak', '#FFE1DE', '#B42318'],
        'disetujui' => ['Terverifikasi',      '#DFF5E9', '#0D7A45'],
    ][$vs] ?? ['Belum diverifikasi', '#FFE1DE', '#B42318'];

    $stat = [
        ['Total pengajuan',  $hitung->sum(),                    '#E8EEFC', '#1B43AE'],
        ['Menunggu',         $hitung->get('menunggu', 0),       '#FDF0D5', '#A15C07'],
        ['Sedang dipinjam',  $hitung->get('dipinjam', 0),       '#EFE6FD', '#6B3FC4'],
        ['Dikembalikan',     $hitung->get('dikembalikan', 0),   '#DFF5E9', '#0D7A45'],
    ];
@endphp

@push('styles')
<style>
    .pf-id { text-align: center; }
    .pf-ava {
        width: 92px; height: 92px; margin: 4px auto 14px; border-radius: 50%;
        display: grid; place-items: center; font-size: 2.3rem; font-weight: 800; color: #fff;
        background: linear-gradient(135deg, #2760E0, #16358C);
        box-shadow: 0 0 0 6px #E8EEFC, 0 14px 26px -10px rgba(27, 67, 174, .6);
    }
    .pf-id h2 { font-size: 1.2rem; font-weight: 800; overflow-wrap: anywhere; }
    .pf-mail { margin: 3px 0 14px; color: var(--mut); font-size: .88rem; overflow-wrap: anywhere; }
    .pf-meta { margin-top: 20px; padding-top: 18px; border-top: 1px solid var(--ln); display: grid; gap: 12px; text-align: left; }
    .pf-meta div { display: flex; justify-content: space-between; gap: 10px; font-size: .86rem; }
    .pf-meta span { color: var(--mut); }
    .pf-meta strong { text-align: right; }
    .pf-verif { margin-top: 18px; width: 100%; }

    .pf-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
    .pf-stat { padding: 16px 14px; border-radius: 14px; }
    .pf-stat b { display: block; font-size: 1.7rem; font-weight: 800; line-height: 1.1; }
    .pf-stat small { display: block; margin-top: 4px; font-size: .78rem; font-weight: 600; opacity: .85; }

    @media (max-width: 1000px) { .pf-stats { grid-template-columns: repeat(2, 1fr); } }
</style>
@endpush

@section('content')
<div class="pg">

    <header class="pg-hero">
        <div>
            <h1>Profil saya</h1>
            <p>Lihat ringkasan akun dan perbarui nama Anda.</p>
        </div>

        <a class="pg-btn white" href="{{ route('peminjam.pengaturan') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
            </svg>
            Pengaturan akun
        </a>
    </header>

    @if (session('success'))
        <div class="pg-alert ok" role="status">{{ session('success') }}</div>
    @endif

    <div class="pg-grid pg-2">

        {{-- Kartu identitas --}}
        <div class="pg-col">
            <section class="pg-card pf-id">
                <div class="pf-ava" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <h2>{{ $user->name }}</h2>
                <p class="pf-mail">{{ $user->email }}</p>

                <span class="pg-badge" style="background:{{ $badge[1] }};color:{{ $badge[2] }}">{{ $badge[0] }}</span>

                <div class="pf-meta">
                    <div><span>Peran</span><strong>Peminjam</strong></div>
                    <div>
                        <span>Bergabung</span>
                        <strong>{{ $user->created_at?->translatedFormat('j F Y') ?? '-' }}</strong>
                    </div>
                </div>

                @if ($vs !== 'disetujui')
                    <a class="pg-btn pri pf-verif" href="{{ route('peminjam.verifikasi') }}">
                        {{ $vs === 'menunggu' ? 'Lihat status verifikasi' : 'Verifikasi akun' }}
                    </a>
                @endif
            </section>
        </div>

        <div class="pg-col">

            {{-- Ringkasan aktivitas --}}
            <section class="pg-card">
                <div class="pg-h">
                    <span class="pg-ic">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>
                        </svg>
                    </span>
                    <div>
                        <h2>Ringkasan peminjaman</h2>
                        <p>Aktivitas peminjaman alat Anda.</p>
                    </div>
                </div>

                <div class="pf-stats">
                    @foreach ($stat as [$label, $n, $bg, $fg])
                        <div class="pf-stat" style="background:{{ $bg }};color:{{ $fg }}">
                            <b data-count="{{ $n }}">{{ $n }}</b>
                            <small>{{ $label }}</small>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Ubah nama --}}
            <section class="pg-card">
                <div class="pg-h">
                    <span class="pg-ic">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/><path d="M4 20c1-4 4-6 8-6s7 2 8 6"/>
                        </svg>
                    </span>
                    <div>
                        <h2>Data profil</h2>
                        <p>Nama dapat diubah. Email tidak dapat diubah dari halaman ini.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('peminjam.profil.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="pg-f @error('name') has-err @enderror">
                        <label for="name">Nama lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               minlength="3" maxlength="100" autocomplete="name" required>
                        @error('name')
                            <div class="err">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="pg-f">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="{{ $user->email }}" readonly>
                    </div>

                    <div class="pg-actions">
                        <button type="submit" class="pg-btn pri">Simpan perubahan</button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</div>
@endsection