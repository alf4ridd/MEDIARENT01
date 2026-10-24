@extends('admin.layout')
@section('title', 'Informasi')
@section('crumb', 'Informasi')

@section('content')
@php
    $info = [
        'Nama sistem'  => 'Sistem Peminjaman Alat Multimedia',
        'Versi'        => '1.0',
        'Framework'    => 'Laravel ' . app()->version(),
        'Bahasa'       => 'PHP ' . PHP_VERSION,
        'Basis data'   => strtoupper(config('database.default')),
        'Tampilan'     => 'Blade, Tailwind CSS, dan Vite',
        'Zona waktu'   => config('app.timezone'),
        'Lingkungan'   => app()->environment(),
    ];

    $fitur = [
        'Manajemen data alat dan kategori',
        'Pengajuan, persetujuan, dan penolakan peminjaman',
        'Pemrosesan pengembalian, ubah status, dan pengingat jatuh tempo',
        'Laporan peminjaman dengan unduhan Excel',
        'Pencatatan keuangan (uang masuk dan uang keluar) dengan grafik',
        'Pembaruan data otomatis (real-time) di panel admin',
        'Manajemen pengguna dengan tiga peran: Admin, Petugas, dan Peminjam',
        'Login dengan akun lokal atau akun Google',
    ];

    $panduan = [
        [
            'judul' => 'Mengelola data alat',
            'langkah' => [
                'Buka menu <b>Inventaris</b> di sidebar, lalu pilih <b>Data alat</b>.',
                'Klik tombol tambah untuk mendaftarkan alat baru, lalu isi nama, kategori, dan jumlah unit.',
                'Gunakan tombol <b>Ubah</b> untuk memperbarui data atau status alat, misalnya saat alat masuk perawatan.',
                'Alat yang sedang rusak atau dirawat tidak bisa dipinjam dan dihitung terpisah di dashboard.',
            ],
        ],
        [
            'judul' => 'Mengelola kategori',
            'langkah' => [
                'Buka menu <b>Inventaris</b>, lalu pilih <b>Kategori</b>.',
                'Klik <b>Tambah kategori</b>, isi namanya (misalnya Kamera &amp; video atau Perangkat audio), lalu simpan.',
                'Gunakan tombol <b>Edit</b> untuk mengganti nama kategori.',
                'Kategori yang masih dipakai alat tidak bisa dihapus. Pindahkan atau hapus alatnya terlebih dahulu.',
                'Kategori dipakai untuk mengelompokkan alat dan menampilkan ketersediaan per kategori di dashboard.',
            ],
        ],
        [
            'judul' => 'Memproses pengajuan peminjaman',
            'langkah' => [
                'Buka menu <b>Transaksi</b>, lalu pilih <b>Peminjaman</b>. Tab <b>Menunggu</b> berisi pengajuan yang belum diproses.',
                'Periksa peminjam, alat, jumlah, dan periode pinjam.',
                'Klik <b>Setujui</b> agar alat resmi dipinjam, atau <b>Tolak</b> bila pengajuan tidak bisa dipenuhi.',
                'Untuk mencatat peminjaman langsung dari admin, klik <b>Tambah peminjaman</b>.',
                'Pengajuan baru muncul otomatis lewat pemberitahuan di pojok kanan atas dan angka merah pada menu Transaksi.',
            ],
        ],
        [
            'judul' => 'Memproses dan mengubah status pengembalian',
            'langkah' => [
                'Buka menu <b>Transaksi</b>, lalu pilih <b>Pengembalian</b>. Tab <b>Dipinjam</b> berisi alat yang belum kembali, diurutkan dari jatuh tempo terdekat.',
                'Klik <b>Tandai dikembalikan</b>, pilih kondisi alat, isi denda kerusakan bila ada, lalu simpan. Denda keterlambatan dihitung otomatis.',
                'Alat yang sudah kembali ada di tab <b>Dikembalikan</b>. Klik <b>Ubah status</b> untuk mengoreksi kondisi, denda kerusakan, atau catatannya.',
                'Bila salah klik, buka halaman yang sama, ubah Status menjadi <b>Dipinjam</b>, lalu simpan. Catatan pengembalian dan dendanya akan dihapus.',
                'Peminjaman yang melewati jatuh tempo ditandai di dashboard sebagai peringatan.',
            ],
        ],
        [
            'judul' => 'Membuat laporan',
            'langkah' => [
                'Buka menu <b>Laporan &amp; Keuangan</b>, lalu pilih <b>Laporan</b>.',
                'Pilih periode dan status, lalu klik <b>Terapkan</b>.',
                'Klik <b>Cetak</b> untuk mencetak, atau <b>Unduh Excel</b> untuk menyimpan data sesuai filter yang sedang dipilih.',
            ],
        ],
        [
            'judul' => 'Mencatat keuangan',
            'langkah' => [
                'Buka menu <b>Laporan &amp; Keuangan</b>, lalu pilih <b>Keuangan</b>.',
                'Klik <b>Tambah transaksi</b>, pilih jenis (uang masuk atau uang keluar), isi tanggal, nominal, dan kategori.',
                'Grafik menampilkan uang masuk (hijau) dan uang keluar (merah). Ganti periode lewat tombol cepat atau filter tanggal.',
                'Gunakan tombol <b>Ubah</b> atau <b>Hapus</b> pada tabel untuk mengoreksi transaksi.',
            ],
        ],
        [
            'judul' => 'Mengelola pengguna',
            'langkah' => [
                'Buka menu <b>Pengguna</b>, lalu klik <b>Tambah pengguna</b>.',
                'Isi nama, username, email, peran, dan kata sandi (minimal 8 karakter).',
                'Pilih peran sesuai kebutuhan: <b>Admin</b>, <b>Petugas</b>, atau <b>Peminjam</b>.',
                'Kamu tidak bisa menghapus akunmu sendiri atau menurunkan peran akunmu sendiri.',
            ],
        ],
        [
            'judul' => 'Mengubah profil dan kata sandi',
            'langkah' => [
                'Buka menu <b>Pengaturan</b>.',
                'Di kartu <b>Profil admin</b>, ubah nama, username, atau email lalu klik <b>Simpan profil</b>.',
                'Di kartu <b>Ubah kata sandi</b>, isi kata sandi saat ini, kata sandi baru, dan konfirmasinya.',
                'Gunakan kata sandi yang kuat dan jangan dibagikan ke orang lain.',
            ],
        ],
        [
            'judul' => 'Pembaruan otomatis dan keluar dari akun',
            'langkah' => [
                'Lencana <b>Live</b> di bilah atas menandakan data diperbarui otomatis setiap beberapa detik. Bila berubah menjadi <b>Offline</b>, koneksi sedang terputus dan akan dicoba lagi sendiri.',
                'Saat kamu sedang mengetik atau membuka kotak dialog, halaman tidak diganti. Muncul pemberitahuan <b>Muat ulang</b> bila ada data baru.',
                'Untuk keluar, klik <b>Keluar</b> di bagian bawah sidebar, lalu konfirmasi dengan <b>Ya, keluar</b>.',
            ],
        ],
    ];
@endphp

<div class="head">
    <div>
        <h1>Informasi</h1>
        <p>Informasi sistem dan panduan penggunaan untuk administrator.</p>
    </div>
</div>

<div class="grid lg:grid-cols-5 gap-5 items-start">

    {{-- Informasi sistem --}}
    <div class="lg:col-span-2 grid gap-5">
        <div class="card p-6">
            <h2 style="font-size:1.05rem;font-weight:700;margin:0 0 4px">Informasi sistem</h2>
            <p class="hint" style="margin:0 0 16px">Data teknis aplikasi yang sedang berjalan.</p>

            <dl style="margin:0">
                @foreach ($info as $label => $nilai)
                    <div class="flex justify-between gap-4 py-2.5" style="border-top:1px solid var(--line)">
                        <dt style="color:var(--muted)">{{ $label }}</dt>
                        <dd style="margin:0;font-weight:600;text-align:right">{{ $nilai }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="card p-6">
            <h2 style="font-size:1.05rem;font-weight:700;margin:0 0 12px">Fitur utama</h2>
            <ul style="margin:0;padding-left:18px;line-height:1.7">
                @foreach ($fitur as $f)
                    <li>{{ $f }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Panduan admin --}}
    <div class="lg:col-span-3 grid gap-5">
        <div class="card p-6">
            <h2 style="font-size:1.05rem;font-weight:700;margin:0 0 12px">Alur peminjaman</h2>
            <ol style="margin:0;padding-left:20px;line-height:1.8">
                <li>Peminjam atau admin membuat pengajuan peminjaman.</li>
                <li>Admin memeriksa pengajuan di tab <b>Menunggu</b>, lalu menyetujui atau menolaknya.</li>
                <li>Pengajuan yang disetujui berstatus <b>Dipinjam</b>, dan stok alat berkurang.</li>
                <li>Saat alat kembali, admin memproses di menu <b>Pengembalian</b> sehingga status menjadi <b>Dikembalikan</b>.</li>
            </ol>
        </div>

        <div class="card p-6">
            <h2 style="font-size:1.05rem;font-weight:700;margin:0 0 4px">Panduan admin</h2>
            <p class="hint" style="margin:0 0 12px">Klik judul untuk membuka langkah-langkahnya.</p>

            @foreach ($panduan as $i => $p)
                <details class="faq" @if ($i === 0) open @endif>
                    <summary>{{ $p['judul'] }}</summary>
                    <ol>
                        @foreach ($p['langkah'] as $l)
                            <li>{!! $l !!}</li>
                        @endforeach
                    </ol>
                </details>
            @endforeach
        </div>
    </div>
</div>

<style>
    .faq { border-top:1px solid var(--line); }
    .faq summary { cursor:pointer; padding:14px 0; font-weight:600; list-style:none; display:flex; justify-content:space-between; align-items:center; gap:12px; }
    .faq summary::-webkit-details-marker { display:none; }
    .faq summary::after { content:'+'; font-size:1.2rem; color:var(--muted); line-height:1; }
    .faq[open] summary::after { content:'\2212'; }
    .faq summary:focus-visible { outline:2px solid var(--blue); outline-offset:2px; border-radius:6px; }
    .faq ol { margin:0 0 16px; padding-left:20px; line-height:1.75; color:#33415F; }
</style>
@endsection