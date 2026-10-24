@extends('auth.layout')
@section('title', 'Buat kata sandi baru')

@section('form')
    <p class="text-xs font-semibold tracking-[0.14em] text-blue-700">PEMULIHAN AKUN</p>
    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#172B4D]">Buat kata sandi baru</h2>
    <p class="mt-2 max-w-sm text-sm leading-relaxed text-slate-600">
        Kode 6 digit sudah dikirim ke <span class="font-semibold text-[#172B4D]">{{ $emailSamar }}</span>. Kode berlaku 10 menit. Kalau belum masuk, cek juga folder Spam.
    </p>

    @if (session('status'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @error('kode')
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/>
            </svg>
            <span>{{ $message }}</span>
        </div>
    @enderror

    <form id="reset-form" method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5" novalidate>
        @csrf

        <div>
            <label class="mb-2 block text-sm font-semibold text-[#172B4D]">Kode verifikasi</label>
            <div id="otp" class="flex justify-between gap-2 sm:gap-3">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]"
                           autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                           aria-label="Digit {{ $i + 1 }}"
                           {{ $i === 0 ? 'autofocus' : '' }}
                           class="h-14 w-full min-w-0 rounded-xl border border-slate-200 bg-white text-center text-xl font-bold text-[#172B4D] shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-100">
                @endfor
            </div>
            <input type="hidden" name="kode" id="kode" value="">
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-[#172B4D]">Kata sandi baru</label>
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Minimal 8 karakter"
                   autocomplete="new-password"
                   required
                   @class([
                       'block w-full rounded-xl border bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4',
                       'border-slate-200 focus:border-blue-500 focus:ring-blue-100' => ! $errors->has('password'),
                       'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('password'),
                   ])
                   @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif>
            @error('password')
                <p id="password-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#172B4D]">Ulangi kata sandi baru</label>
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Ketik ulang kata sandi baru"
                   autocomplete="new-password"
                   required
                   class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-100">
        </div>

        <label for="tampil" class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
            <input type="checkbox" id="tampil" class="h-[18px] w-[18px] cursor-pointer rounded border-slate-300 text-blue-600">
            Tampilkan kata sandi
        </label>

        <button type="submit"
                id="reset-submit"
                class="w-full rounded-xl bg-blue-600 px-4 py-3.5 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:opacity-70">
            Simpan kata sandi baru
        </button>
    </form>

    <form method="POST" action="{{ route('password.resend') }}" class="mt-4">
        @csrf
        <button type="submit" id="btn-ulang" disabled
                class="w-full text-center text-sm font-semibold text-blue-600 transition hover:text-blue-700 disabled:cursor-not-allowed disabled:text-slate-400">
            Kirim ulang kode (<span id="hitung">60</span>d)
        </button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-6 text-center text-sm text-slate-600">
        <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline">Ganti email / nama pengguna</a>
        <span class="mx-2 text-slate-300">|</span>
        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline">Kembali masuk</a>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        // --- Kotak kode 6 digit ---
        var kotak = document.querySelectorAll('#otp input');
        var kode = document.getElementById('kode');
        function sinkron() {
            var v = '';
            kotak.forEach(function (b) {
                v += b.value;
                b.classList.toggle('border-blue-500', b.value !== '');
                b.classList.toggle('bg-blue-50', b.value !== '');
            });
            kode.value = v;
        }
        kotak.forEach(function (b, i) {
            b.addEventListener('input', function () {
                b.value = b.value.replace(/\D/g, '').slice(-1);
                if (b.value && kotak[i + 1]) kotak[i + 1].focus();
                sinkron();
            });
            b.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !b.value && kotak[i - 1]) { kotak[i - 1].focus(); kotak[i - 1].value = ''; sinkron(); }
                if (e.key === 'ArrowLeft' && kotak[i - 1]) kotak[i - 1].focus();
                if (e.key === 'ArrowRight' && kotak[i + 1]) kotak[i + 1].focus();
            });
            b.addEventListener('paste', function (e) {
                e.preventDefault();
                var d = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6);
                d.split('').forEach(function (c, k) { kotak[k].value = c; });
                kotak[Math.min(d.length, 5)].focus();
                sinkron();
            });
        });

        // --- Tampilkan kata sandi ---
        var a = document.getElementById('password');
        var c = document.getElementById('password_confirmation');
        document.getElementById('tampil').addEventListener('change', function () {
            var tipe = this.checked ? 'text' : 'password';
            a.type = tipe; c.type = tipe;
        });

        // --- Kirim form ---
        var form = document.getElementById('reset-form');
        var tombol = document.getElementById('reset-submit');
        form.addEventListener('submit', function (e) {
            sinkron();
            if (kode.value.length < 6) {
                e.preventDefault();
                for (var i = 0; i < kotak.length; i++) { if (!kotak[i].value) { kotak[i].focus(); break; } }
                return;
            }
            tombol.disabled = true;
            tombol.textContent = 'Menyimpan...';
        });
        window.addEventListener('pageshow', function () {
            tombol.disabled = false;
            tombol.textContent = 'Simpan kata sandi baru';
        });

        // --- Hitung mundur kirim ulang ---
        var s = 60, b = document.getElementById('btn-ulang'), h = document.getElementById('hitung');
        var t = setInterval(function () {
            s--;
            if (s <= 0) { clearInterval(t); b.disabled = false; b.textContent = 'Kirim ulang kode'; }
            else { h.textContent = s; }
        }, 1000);
    })();
</script>
@endpush