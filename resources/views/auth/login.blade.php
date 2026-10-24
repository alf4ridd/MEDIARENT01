@extends('layouts.auth')

@section('title', 'Masuk')

@section('form')
@php
    // Gagal login (email/sandi salah atau terlalu banyak percobaan) memakai kunci 'credentials'
    $gagal = $errors->has('credentials');
    $googleAktif = config('services.google.client_id') && Route::has('google.redirect');
@endphp

<span class="form-eyebrow">Selamat datang kembali</span>
<h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[#0F1E46]">Masuk ke akunmu</h2>
<p class="mt-2 max-w-sm text-sm leading-relaxed text-slate-600">
    Siap untuk berkarya? Masuk untuk mengajukan dan mengelola peminjaman alatmu.
</p>

@if (session('status'))
    <div class="mt-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700" role="status">
        {{ session('status') }}
    </div>
@endif

{{-- Gagal login --}}
@if ($gagal)
    <div class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/>
        </svg>
        <span>{{ $errors->first('credentials') }}</span>
    </div>
@endif

<form id="login-form" method="POST" action="{{ route('login.attempt') }}" class="mt-7 space-y-5" novalidate>
    @csrf

    <div>
        <label for="login" class="mb-2 block text-sm font-semibold text-[#172B4D]">Email atau nama pengguna</label>
        <input type="text"
               id="login"
               name="login"
               value="{{ old('login') }}"
               placeholder="Masukkan email atau nama pengguna"
               autocomplete="username"
               autocapitalize="none"
               spellcheck="false"
               autofocus
               required
               class="input {{ ($errors->has('login') || $gagal) ? 'is-error' : '' }}"
               @if ($errors->has('login') || $gagal) aria-invalid="true" @endif
               @error('login') aria-describedby="login-error" @enderror>
        @error('login')
            <p id="login-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="mb-2 block text-sm font-semibold text-[#172B4D]">Kata sandi</label>
        <div class="relative">
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Masukkan kata sandi"
                   autocomplete="current-password"
                   required
                   class="input pr-12 {{ ($errors->has('password') || $gagal) ? 'is-error' : '' }}"
                   @if ($errors->has('password') || $gagal) aria-invalid="true" @endif
                   @error('password') aria-describedby="password-error" @enderror>

            <button type="button"
                    id="toggle-password"
                    class="absolute inset-y-0 right-0 flex items-center rounded-r-xl px-4 text-slate-500 transition hover:text-blue-600"
                    aria-label="Tampilkan kata sandi"
                    aria-pressed="false"
                    aria-controls="password">
                <svg id="icon-hidden" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9.9 4.24A9.1 9.1 0 0 1 12 4c7 0 10 8 10 8a13.2 13.2 0 0 1-1.67 2.68M6.61 6.61A13.5 13.5 0 0 0 2 12s3 8 10 8a9.7 9.7 0 0 0 5.39-1.61M2 2l20 20"/>
                    <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                </svg>
                <svg id="icon-visible" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3-8 10-8 10 8 10 8-3 8-10 8-10-8-10-8Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
        <p id="caps-warning" class="mt-2 hidden items-center gap-1.5 text-xs font-medium text-amber-700" role="status">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
            Caps Lock sedang aktif
        </p>
        @error('password')
            <p id="password-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-between text-sm">
        <label for="remember" class="flex cursor-pointer items-center gap-2.5 text-slate-600">
            <span class="relative grid h-[18px] w-[18px] shrink-0 place-items-center">
                <input type="checkbox"
                       id="remember"
                       name="remember"
                       value="1"
                       {{ old('remember') ? 'checked' : '' }}
                       class="peer h-[18px] w-[18px] cursor-pointer appearance-none rounded-md border border-slate-300 bg-white transition checked:border-blue-600 checked:bg-blue-600">
                <svg class="pointer-events-none absolute h-3 w-3 text-white opacity-0 transition peer-checked:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
            </span>
            Ingat saya
        </label>

        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                Lupa kata sandi?
            </a>
        @endif
    </div>

    <button type="submit" id="submit-button" class="btn-primary">Masuk</button>
</form>

{{-- Masuk dengan Google: tampil hanya bila GOOGLE_CLIENT_ID sudah diisi di .env --}}
@if ($googleAktif)
    <div class="divider my-6" role="separator">atau</div>

    <a href="{{ route('google.redirect') }}" class="btn-google">
        <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        Masuk dengan Google
    </a>
@endif

<div class="mt-7 border-t border-slate-200/80 pt-6 text-center text-sm text-slate-600">
    Belum punya akun?
    <a href="{{ route('register') }}" class="ml-1 font-semibold text-blue-600 hover:text-blue-700 hover:underline">Register</a>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        'use strict';

        var passwordInput = document.getElementById('password');
        var toggleButton  = document.getElementById('toggle-password');
        var iconHidden    = document.getElementById('icon-hidden');
        var iconVisible   = document.getElementById('icon-visible');
        var capsWarning   = document.getElementById('caps-warning');
        var form          = document.getElementById('login-form');
        var submitButton  = document.getElementById('submit-button');

        toggleButton.addEventListener('click', function () {
            var isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            iconHidden.classList.toggle('hidden', isHidden);
            iconVisible.classList.toggle('hidden', !isHidden);

            toggleButton.setAttribute('aria-pressed', String(isHidden));
            toggleButton.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            passwordInput.focus();
        });

        // Peringatan Caps Lock
        function cekCaps(e) {
            if (!e.getModifierState) return;
            var aktif = e.getModifierState('CapsLock');
            capsWarning.classList.toggle('hidden', !aktif);
            capsWarning.classList.toggle('flex', aktif);
        }
        passwordInput.addEventListener('keydown', cekCaps);
        passwordInput.addEventListener('keyup', cekCaps);
        passwordInput.addEventListener('blur', function () {
            capsWarning.classList.add('hidden');
            capsWarning.classList.remove('flex');
        });

        form.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.textContent = 'Memproses...';
        });

        window.addEventListener('pageshow', function () {
            submitButton.disabled = false;
            submitButton.textContent = 'Masuk';
        });
    })();
</script>
@endpush