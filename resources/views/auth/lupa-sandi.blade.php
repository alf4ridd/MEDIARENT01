@extends('auth.layout')
@section('title', 'Lupa kata sandi')

@section('form')
    <p class="text-xs font-semibold tracking-[0.14em] text-blue-700">PEMULIHAN AKUN</p>
    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#172B4D]">Lupa kata sandi?</h2>
    <p class="mt-2 max-w-sm text-sm leading-relaxed text-slate-600">
        Masukkan email atau nama pengguna akunmu. Kami akan mengirim <span class="font-semibold text-[#172B4D]">kode 6 digit</span> ke Gmail pemulihan yang terdaftar. Kode itu kamu masukkan langsung di website ini.
    </p>

    @if (session('status'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form id="lupa-form" method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5" novalidate>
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
                   @class([
                       'block w-full rounded-xl border bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4',
                       'border-slate-200 focus:border-blue-500 focus:ring-blue-100' => ! $errors->has('login'),
                       'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('login'),
                   ])
                   @if ($errors->has('login')) aria-invalid="true" aria-describedby="login-error" @endif>
            @error('login')
                <p id="login-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                id="lupa-submit"
                class="w-full rounded-xl bg-blue-600 px-4 py-3.5 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:opacity-70">
            Kirim kode reset
        </button>
    </form>

    <div class="mt-8 border-t border-slate-200 pt-6 text-center text-sm text-slate-600">
        Ingat kata sandimu?
        <a href="{{ route('login') }}" class="ml-1 font-semibold text-blue-600 hover:text-blue-700 hover:underline">Kembali masuk</a>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('lupa-form');
        var tombol = document.getElementById('lupa-submit');
        form.addEventListener('submit', function () {
            tombol.disabled = true;
            tombol.textContent = 'Mengirim...';
        });
        window.addEventListener('pageshow', function () {
            tombol.disabled = false;
            tombol.textContent = 'Kirim kode reset';
        });
    })();
</script>
@endpush