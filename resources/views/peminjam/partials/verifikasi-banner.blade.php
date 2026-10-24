@php
    $vs = auth()->user()->verifikasi_status ?? 'belum';
    $isi = [
        'belum'    => ['Verifikasi akun dulu untuk membuka katalog alat', 'Foto KTP dan selfie, atau cukup NIS bila Anda pelajar. Hanya sekali.', 'Verifikasi sekarang', '#EEF3FE', '#1B43AE', '#C9D8FA'],
        'menunggu' => ['Verifikasi Anda sedang diperiksa admin', 'Katalog alat terbuka setelah verifikasi disetujui.', 'Lihat status', '#FDF0D5', '#7A4505', '#F3D9A0'],
        'ditolak'  => ['Verifikasi Anda ditolak', 'Buka halaman verifikasi untuk melihat alasan dan mengirim ulang.', 'Kirim ulang', '#FDE4E1', '#B42318', '#F6C3BE'],
    ][$vs] ?? null;
@endphp

@if ($isi)
    <div role="status" style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:18px;padding:14px 16px;border-radius:14px;background:{{ $isi[3] }};color:{{ $isi[4] }};border:1px solid {{ $isi[5] }}">
        <div style="flex:1 1 260px">
            <b style="display:block;font-size:.95rem">{{ $isi[0] }}</b>
            <span style="font-size:.85rem;opacity:.9">{{ $isi[1] }}</span>
        </div>
        <a href="{{ route('peminjam.verifikasi') }}" style="flex:none;padding:9px 16px;border-radius:10px;background:{{ $isi[4] }};color:#fff;font-weight:600;font-size:.86rem;text-decoration:none">{{ $isi[2] }}</a>
    </div>
@endif