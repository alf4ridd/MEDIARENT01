<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: #fafafa; font-family: 'Inter', system-ui, sans-serif; color: #334155; padding: 16px;
        }
        .card {
            width: 100%; max-width: 360px; background: #fff; border: 1px solid #e5e7eb;
            border-radius: 16px; padding: 24px; box-shadow: 0 2px 8px rgba(15, 23, 42, .06);
        }
        .icon {
            width: 40px; height: 40px; border-radius: 10px; background: #eaf2ff; color: #0057ff;
            display: flex; align-items: center; justify-content: center; margin-bottom: 20px;
        }
        h1 { margin: 0 0 12px; font-size: 20px; color: #0b2545; }
        p { margin: 0 0 16px; font-size: 12.5px; line-height: 1.6; }
        .alert { border-radius: 8px; padding: 10px 14px; font-size: 12.5px; margin-bottom: 16px; }
        .alert-ok { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; }
        .alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        .kode {
            width: 100%; text-align: center; font-size: 26px; font-weight: 700; letter-spacing: 10px;
            padding: 12px 8px 12px 18px; border: 1.5px solid #cbd5e1; border-radius: 10px;
            font-family: 'Inter', monospace; color: #0b2545; outline: none;
        }
        .kode:focus { border-color: #0057ff; box-shadow: 0 0 0 3px rgba(0, 87, 255, .15); }
        .kode::placeholder { color: #cbd5e1; letter-spacing: 10px; }
        .btn {
            width: 100%; border: 0; border-radius: 8px; padding: 12px; font-size: 12.5px; font-weight: 700;
            cursor: pointer; font-family: inherit;
        }
        .btn-primary { background: #0057ff; color: #fff; margin-top: 14px; }
        .btn-primary:hover { background: #0049d6; }
        .btn-link {
            background: none; color: #0057ff; font-weight: 600; margin-top: 10px; padding: 8px;
        }
        .btn-link:disabled { color: #94a3b8; cursor: not-allowed; }
        .btn-keluar { background: none; color: #64748b; font-weight: 500; margin-top: 4px; }
        .btn-keluar:hover { color: #0b2545; }
        .center { text-align: center; }
    </style>
</head>
<body>
<div class="card">
    <div class="icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
        </svg>
    </div>

    <h1>Cek email kamu</h1>
    <p>
        Kami sudah mengirim kode verifikasi 6 digit ke <strong>{{ auth()->user()->email }}</strong>.
        Salin kode itu lalu tempel di bawah. Kode berlaku {{ \App\Models\User::KODE_BERLAKU_MENIT }} menit.
        Kalau belum masuk, cek juga folder Spam.
    </p>

    @if (session('status') === 'kode-dikirim')
        <div class="alert alert-ok">Kode verifikasi baru sudah dikirim.</div>
    @elseif (session('status'))
        <div class="alert alert-ok">{{ session('status') }}</div>
    @endif

    @error('kode')
        <div class="alert alert-err">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('verification.confirm') }}">
        @csrf
        <input
            type="text" name="kode" class="kode" placeholder="······"
            inputmode="numeric" autocomplete="one-time-code" maxlength="8"
            pattern="[0-9 ]*" autofocus required
            value="{{ old('kode') }}"
        >
        <button type="submit" class="btn btn-primary">Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('verification.send') }}" class="center">
        @csrf
        <button type="submit" class="btn btn-link" id="btn-kirim" {{ $sisaJeda > 0 ? 'disabled' : '' }}>
            Kirim ulang kode<span id="hitung">{{ $sisaJeda > 0 ? " ({$sisaJeda}d)" : '' }}</span>
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="center">
        @csrf
        <button type="submit" class="btn btn-keluar">Keluar</button>
    </form>
</div>

<script>
    // Hanya angka pada kolom kode, dan hitung mundur tombol kirim ulang.
    const input = document.querySelector('.kode');
    input.addEventListener('input', () => {
        input.value = input.value.replace(/\D/g, '').slice(0, 6);
    });

    let sisa = {{ (int) $sisaJeda }};
    const btn = document.getElementById('btn-kirim');
    const hitung = document.getElementById('hitung');
    if (sisa > 0) {
        const t = setInterval(() => {
            sisa--;
            if (sisa <= 0) {
                clearInterval(t);
                btn.disabled = false;
                hitung.textContent = '';
            } else {
                hitung.textContent = ` (${sisa}d)`;
            }
        }, 1000);
    }
</script>
</body>
</html>