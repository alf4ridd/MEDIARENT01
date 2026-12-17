@extends('layouts.auth')

@section('title', 'Masuk')

@section('form')
@php
    // Gagal login (email/sandi salah atau terlalu banyak percobaan) memakai kunci 'credentials'
    $gagal = $errors->has('credentials');
    $googleAktif = config('services.google.client_id') && Route::has('google.redirect');
@endphp

<span class="form-eyebrow">Selamat datang kembali</span>
<h2 class="auth-title">Masuk ke akunmu</h2>
<p class="auth-lead">
    Siap untuk berkarya? Masuk untuk mengajukan dan mengelola peminjaman alatmu.
</p>

@if (session('status'))
    <div class="alert alert-ok" role="status">
        <span>{{ session('status') }}</span>
    </div>
@endif

{{-- Gagal login --}}
@if ($gagal)
    <div class="alert alert-err" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/>
        </svg>
        <span>{{ $errors->first('credentials') }}</span>
    </div>
@endif

<form id="login-form" method="POST" action="{{ route('login.attempt') }}" class="auth-form" novalidate>
    @csrf

    <div>
        <label for="login" class="field-label">Email atau nama pengguna</label>
        {{-- autofocus dilakukan lewat script di bawah, hanya untuk desktop (di HP akan langsung membuka keyboard) --}}
        <input type="text"
               id="login"
               name="login"
               value="{{ old('login') }}"
               placeholder="Masukkan email atau nama pengguna"
               autocomplete="username"
               autocapitalize="none"
               spellcheck="false"
               required
               class="input {{ ($errors->has('login') || $gagal) ? 'is-error' : '' }}"
               @if ($errors->has('login') || $gagal) aria-invalid="true" @endif
               @error('login') aria-describedby="login-error" @enderror>
        @error('login')
            <p id="login-error" class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="field-label">Kata sandi</label>
        <div class="pw-wrap">
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Masukkan kata sandi"
                   autocomplete="current-password"
                   required
                   class="input {{ ($errors->has('password') || $gagal) ? 'is-error' : '' }}"
                   @if ($errors->has('password') || $gagal) aria-invalid="true" @endif
                   @error('password') aria-describedby="password-error" @enderror>

            <button type="button"
                    id="toggle-password"
                    class="pw-toggle"
                    aria-label="Tampilkan kata sandi"
                    aria-pressed="false"
                    aria-controls="password">
                <svg id="icon-hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9.9 4.24A9.1 9.1 0 0 1 12 4c7 0 10 8 10 8a13.2 13.2 0 0 1-1.67 2.68M6.61 6.61A13.5 13.5 0 0 0 2 12s3 8 10 8a9.7 9.7 0 0 0 5.39-1.61M2 2l20 20"/>
                    <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                </svg>
                <svg id="icon-visible" class="is-hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3-8 10-8 10 8 10 8-3 8-10 8-10-8-10-8Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
        <p id="caps-warning" class="caps-warn" role="status">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
            Caps Lock sedang aktif
        </p>
        @error('password')
            <p id="password-error" class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="row-between">
        <label for="remember" class="check">
            <input type="checkbox"
                   id="remember"
                   name="remember"
                   value="1"
                   {{ old('remember') ? 'checked' : '' }}>
            <span>Ingat saya</span>
        </label>

        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="link">Lupa kata sandi?</a>
        @endif
    </div>

    <button type="submit" id="submit-button" class="btn-primary">Masuk</button>
</form>

{{-- Masuk dengan Google: tampil hanya bila GOOGLE_CLIENT_ID sudah diisi di .env --}}
@if ($googleAktif)
    <div class="divider" role="separator">atau</div>

    <a href="{{ route('google.redirect') }}" class="btn-google">
        <svg viewBox="0 0 48 48" aria-hidden="true">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        Masuk dengan Google
    </a>
@endif

<div class="auth-switch">
    Belum punya akun?
    <a href="{{ route('register') }}" class="link">Register</a>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        'use strict';

        var loginInput    = document.getElementById('login');
        var passwordInput = document.getElementById('password');
        var toggleButton  = document.getElementById('toggle-password');
        var iconHidden    = document.getElementById('icon-hidden');
        var iconVisible   = document.getElementById('icon-visible');
        var capsWarning   = document.getElementById('caps-warning');
        var form          = document.getElementById('login-form');
        var submitButton  = document.getElementById('submit-button');

        // Fokus otomatis hanya di perangkat dengan mouse (desktop). Di HP keyboard tidak langsung terbuka.
        if (window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            loginInput.focus();
        }

        // Tampil / sembunyikan kata sandi
        toggleButton.addEventListener('click', function () {
            var isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            iconHidden.classList.toggle('is-hidden', isHidden);
            iconVisible.classList.toggle('is-hidden', !isHidden);

            toggleButton.setAttribute('aria-pressed', String(isHidden));
            toggleButton.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            passwordInput.focus();
        });

        // Peringatan Caps Lock
        function cekCaps(e) {
            if (!e.getModifierState) return;
            capsWarning.classList.toggle('show', e.getModifierState('CapsLock'));
        }
        passwordInput.addEventListener('keydown', cekCaps);
        passwordInput.addEventListener('keyup', cekCaps);
        passwordInput.addEventListener('blur', function () {
            capsWarning.classList.remove('show');
        });

        // Cegah klik ganda saat kirim
        form.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.textContent = 'Memproses...';
        });

        // Aktifkan tombol lagi bila halaman kembali dari cache browser
        window.addEventListener('pageshow', function () {
            submitButton.disabled = false;
            submitButton.textContent = 'Masuk';
        });
    })();
</script>
@endpush