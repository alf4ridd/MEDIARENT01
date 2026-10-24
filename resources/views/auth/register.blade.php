@extends('layouts.auth')

@section('title', 'Daftar')

@section('form')
<span class="form-eyebrow">Akun baru</span>
<h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[#0F1E46]">Buat akunmu</h2>
<p class="mt-2 max-w-sm text-sm leading-relaxed text-slate-600">
    Daftar untuk mulai mengajukan peminjaman alat multimedia.
</p>

{{-- Daftar dengan Google --}}
<a href="{{ route('google.redirect') }}" class="btn-google mt-6">
    <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true">
        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
    </svg>
    Daftar dengan Google
</a>

<div class="divider my-5" role="separator">atau daftar dengan email</div>

<form id="register-form" method="POST" action="{{ route('register.store') }}" class="space-y-4" novalidate>
    @csrf

    <div>
        <label for="name" class="mb-2 block text-sm font-semibold text-[#172B4D]">Nama lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required
               placeholder="Masukkan nama lengkap"
               class="input {{ $errors->has('name') ? 'is-error' : '' }}">
        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="username" class="mb-2 block text-sm font-semibold text-[#172B4D]">Nama pengguna</label>
        <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required
               placeholder="Contoh: budi_santoso"
               class="input {{ $errors->has('username') ? 'is-error' : '' }}">
        @error('username') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="mb-2 block text-sm font-semibold text-[#172B4D]">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required
               placeholder="Masukkan email"
               class="input {{ $errors->has('email') ? 'is-error' : '' }}">
        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-[#172B4D]">Kata sandi</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required
                   placeholder="Minimal 8 karakter"
                   class="input {{ $errors->has('password') ? 'is-error' : '' }}">
            @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#172B4D]">Ulangi kata sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required
                   placeholder="Ketik ulang"
                   class="input">
        </div>
    </div>

    <button type="submit" id="submit-button" class="btn-primary !mt-6">Buat akun</button>
</form>

<div class="mt-6 border-t border-slate-200/80 pt-5 text-center text-sm text-slate-600">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="ml-1 font-semibold text-blue-600 hover:text-blue-700 hover:underline">Masuk</a>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('register-form');
        var btn  = document.getElementById('submit-button');

        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.textContent = 'Memproses...';
        });

        window.addEventListener('pageshow', function () {
            btn.disabled = false;
            btn.textContent = 'Buat akun';
        });
    })();
</script>
@endpush