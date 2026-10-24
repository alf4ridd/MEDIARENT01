<div style="font-family:Arial,sans-serif;max-width:480px;margin:auto;padding:24px;border:1px solid #dbe5f3;border-radius:16px">
    <h2 style="color:#0a2a5e;margin:0 0 12px">Reset kata sandi</h2>
    <p style="color:#334155;font-size:14px;line-height:1.6">Halo {{ $user->name ?? 'pengguna' }}, gunakan kode berikut untuk membuat kata sandi baru di Sistem Peminjaman Alat Multimedia:</p>
    <p style="font-size:34px;letter-spacing:10px;font-weight:700;color:#0a62ff;text-align:center;background:#e8f1ff;border-radius:12px;padding:16px;margin:20px 0">{{ $kode }}</p>
    <p style="color:#64748b;font-size:13px;line-height:1.6">Kode berlaku {{ $menit }} menit. Jangan bagikan kode ini ke siapa pun. Kalau kamu tidak meminta reset, abaikan email ini.</p>
</div>