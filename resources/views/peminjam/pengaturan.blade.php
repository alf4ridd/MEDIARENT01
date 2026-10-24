@extends('layouts.peminjam-sidebar')

@section('title', 'Pengaturan akun')

@php
    $mata = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
@endphp

@push('styles')
<style>
    .pa-info-wrap { margin-bottom: 4px; }
    .pa-tips { margin: 0 0 18px; padding: 14px 16px; border-radius: 13px; background: var(--soft); color: var(--mut); font-size: .85rem; line-height: 1.6; }
    .pa-tips b { color: var(--pg-ink); }
</style>
@endpush

@section('content')
<div class="pg">

    <header class="pg-hero">
        <div>
            <h1>Pengaturan akun</h1>
            <p>Kelola informasi dan keamanan akun Anda.</p>
        </div>

        <a class="pg-btn white" href="{{ route('peminjam.profil') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            Kembali ke profil
        </a>
    </header>

    @if (session('success'))
        <div class="pg-alert ok" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="pg-alert bad" role="alert">Periksa kembali isian formulir Anda.</div>
    @endif

    <div class="pg-grid">
        <div class="pg-col">

            {{-- Informasi akun --}}
            <section class="pg-card">
                <div class="pg-h">
                    <span class="pg-ic">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/><path d="M4 20c1-4 4-6 8-6s7 2 8 6"/>
                        </svg>
                    </span>
                    <div>
                        <h2>Informasi akun</h2>
                        <p>Informasi akun yang sedang digunakan.</p>
                    </div>
                </div>

                <div class="pg-info">
                    <div class="pg-item">
                        <small>Nama lengkap</small>
                        <strong>{{ $user->name }}</strong>
                    </div>
                    <div class="pg-item">
                        <small>Email akun</small>
                        <strong>{{ $user->email }}</strong>
                    </div>
                    <div class="pg-item">
                        <small>Status kata sandi</small>
                        <strong>{{ $punyaSandi ? 'Sudah diatur' : 'Belum diatur' }}</strong>
                    </div>
                    <div class="pg-item">
                        <small>Tanggal bergabung</small>
                        <strong>{{ $user->created_at?->translatedFormat('j F Y') ?? '-' }}</strong>
                    </div>
                </div>
            </section>

            {{-- Kata sandi --}}
            <section class="pg-card">
                <div class="pg-h">
                    <span class="pg-ic">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="5" y="10" width="14" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            <path d="M12 14v3"/>
                        </svg>
                    </span>
                    <div>
                        <h2>{{ $punyaSandi ? 'Ubah kata sandi' : 'Buat kata sandi' }}</h2>
                        <p>Gunakan minimal 8 karakter, termasuk huruf dan angka.</p>
                    </div>
                </div>

                @unless ($punyaSandi)
                    <div class="pa-tips">
                        <b>Akun Anda belum memiliki kata sandi.</b>
                        Buat kata sandi agar dapat digunakan untuk masuk dengan metode yang mendukungnya.
                    </div>
                @endunless

                <form method="POST" action="{{ route('peminjam.pengaturan.password') }}" style="max-width:520px">
                    @csrf
                    @method('PUT')

                    @if ($punyaSandi)
                        <div class="pg-f @error('current_password') has-err @enderror">
                            <label for="current_password">Kata sandi saat ini</label>
                            <div class="pg-pw">
                                <input type="password" id="current_password" name="current_password"
                                       autocomplete="current-password" required>
                                <button type="button" data-toggle="current_password" aria-label="Tampilkan kata sandi">{!! $mata !!}</button>
                            </div>
                            @error('current_password')
                                <div class="err">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="pg-f @error('password') has-err @enderror">
                        <label for="password">Kata sandi baru</label>
                        <div class="pg-pw">
                            <input type="password" id="password" name="password"
                                   autocomplete="new-password" minlength="8" required>
                            <button type="button" data-toggle="password" aria-label="Tampilkan kata sandi">{!! $mata !!}</button>
                        </div>
                        @error('password')
                            <div class="err">{{ $message }}</div>
                        @else
                            <div class="hint">Minimal 8 karakter, memuat huruf dan angka.</div>
                        @enderror
                    </div>

                    <div class="pg-f">
                        <label for="password_confirmation">Konfirmasi kata sandi baru</label>
                        <div class="pg-pw">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   autocomplete="new-password" minlength="8" required>
                            <button type="button" data-toggle="password_confirmation" aria-label="Tampilkan kata sandi">{!! $mata !!}</button>
                        </div>
                    </div>

                    <div class="pg-actions">
                        <button type="submit" class="pg-btn pri">Simpan kata sandi</button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.toggle);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });
</script>
@endpush