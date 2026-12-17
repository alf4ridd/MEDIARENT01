@extends('layouts.legal')

@section('title', 'Syarat & Ketentuan')
@section('description', 'Syarat & Ketentuan MediaRent: aturan akun, peminjaman, pembatalan, pengembalian, denda, larangan, dan penanganan keluhan.')
@section('crumb', 'Syarat & Ketentuan')
@section('heading', 'Syarat & Ketentuan')
@section('lead', 'Halaman ini berisi aturan main memakai MediaRent: mulai dari akun, peminjaman, pengembalian, hingga denda. Urusan data pribadi dibahas di Kebijakan Privasi.')
@section('updated', '27 Oktober 2026')

@section('content')

<div class="l-intro">
    Dengan membuat akun atau meminjam alat lewat MediaRent, Anda setuju mengikuti aturan di bawah ini. Mohon dibaca sampai selesai sebelum mengajukan peminjaman.
</div>

<section class="l-sec" id="penerimaan">
    <h2><span class="l-n">1</span>Penerimaan ketentuan</h2>
    <p>Syarat &amp; Ketentuan ini berlaku bagi semua pengguna MediaRent. Jika Anda tidak setuju dengan salah satu bagiannya, mohon tidak memakai layanan ini.</p>
    <p>Cara kami menangani data pribadi Anda dijelaskan di <a class="lnk" href="{{ route('privacy') }}">Kebijakan Privasi</a>.</p>
</section>

<section class="l-sec" id="akun">
    <h2><span class="l-n">2</span>Akun pengguna</h2>
    <ul>
        <li>Satu orang hanya boleh memiliki satu akun.</li>
        <li>Data yang Anda isi harus benar, lengkap, dan milik Anda sendiri.</li>
        <li>Anda bertanggung jawab atas semua aktivitas yang terjadi lewat akun Anda, jadi jaga kerahasiaan kata sandi dan kode verifikasi.</li>
        <li>Anda dapat masuk dengan email dan kata sandi, atau dengan akun Google.</li>
        <li>Alamat email perlu diverifikasi dengan kode 6 digit yang dikirim ke email Anda.</li>
    </ul>
</section>

<section class="l-sec" id="verifikasi">
    <h2><span class="l-n">3</span>Verifikasi identitas</h2>
    <p>Sebelum dapat meminjam, Anda diminta mengunggah foto KTP dan foto selfie. Admin akan memeriksanya, dan pengajuan peminjaman baru dapat diproses setelah identitas Anda disetujui.</p>
    <p>Dokumen yang palsu, milik orang lain, atau tidak jelas dapat ditolak. Penggunaan data verifikasi dijelaskan di <a class="lnk" href="{{ route('privacy') }}#data-dikumpulkan">Kebijakan Privasi</a>.</p>
</section>

<section class="l-sec" id="pengajuan">
    <h2><span class="l-n">4</span>Mengajukan peminjaman</h2>
    <ul>
        <li>Pilih alat yang tersedia, lalu isi tanggal pinjam dan tanggal kembali.</li>
        <li>Pengajuan baru berlaku setelah disetujui oleh admin atau petugas.</li>
        <li>Ketersediaan alat dapat berubah. Pengajuan dapat ditolak bila alat tidak tersedia atau data Anda belum memenuhi syarat.</li>
        <li>Status pengajuan dapat Anda pantau di akun Anda.</li>
    </ul>
</section>

<section class="l-sec" id="pembatalan">
    <h2><span class="l-n">5</span>Pembatalan peminjaman</h2>
    <p>Anda dapat membatalkan pengajuan melalui aplikasi selama fitur pembatalan masih tersedia untuk pengajuan tersebut. Pengajuan yang sudah diambil atau sedang berjalan tidak dapat dibatalkan lewat aplikasi, dan perlu dikembalikan sesuai aturan pengembalian.</p>
    <p>Mohon batalkan sesegera mungkin agar alat dapat dipinjam orang lain.</p>
</section>

<section class="l-sec" id="pengambilan">
    <h2 data-short="Pengambilan &amp; pemakaian"><span class="l-n">6</span>Pengambilan dan pemakaian alat</h2>
    <ul>
        <li>Alat diambil sesuai jadwal dan lokasi yang ditentukan, pada jam layanan.</li>
        <li>Periksa kondisi alat saat menerimanya. Sampaikan segera jika ada kerusakan yang sudah ada sebelumnya.</li>
        <li>Pakai alat sesuai fungsinya, dengan hati-hati, dan hanya untuk keperluan yang Anda ajukan.</li>
        <li>Alat tidak boleh dipinjamkan atau dipindahtangankan kepada orang lain.</li>
    </ul>
</section>

<section class="l-sec" id="pengembalian">
    <h2><span class="l-n">7</span>Pengembalian alat</h2>
    <p>Kembalikan alat pada atau sebelum tanggal kembali yang disepakati, dalam keadaan lengkap beserta kelengkapannya. Petugas akan memeriksa alat dan mencatat pengembalian di sistem.</p>
    <p>Bila Anda butuh waktu lebih lama, hubungi petugas sebelum batas waktu berakhir.</p>
</section>

<section class="l-sec" id="denda">
    <h2><span class="l-n">8</span>Denda</h2>
    <p>Denda dapat dikenakan, misalnya bila alat terlambat dikembalikan. Besaran dan cara penghitungannya mengikuti ketentuan yang ditampilkan di aplikasi pada saat peminjaman.</p>
    <div class="l-box">Jika Anda keberatan dengan denda, sampaikan kepada admin <b>sebelum denda dilunasi</b> agar dapat diperiksa.</div>
</section>

<section class="l-sec" id="kerusakan">
    <h2 data-short="Kerusakan &amp; kehilangan"><span class="l-n">9</span>Kerusakan dan kehilangan</h2>
    <ul>
        <li>Selama alat ada pada Anda, Anda bertanggung jawab atas kondisinya.</li>
        <li>Jika alat rusak atau hilang karena kelalaian, Anda wajib melapor segera dan menyelesaikannya dengan admin, bisa berupa perbaikan atau penggantian.</li>
        <li>Kerusakan akibat pemakaian wajar akan dinilai oleh petugas secara adil.</li>
    </ul>
</section>

<section class="l-sec" id="larangan">
    <h2><span class="l-n">10</span>Larangan</h2>
    <p>Anda tidak diperkenankan untuk:</p>
    <ul>
        <li>memberikan data atau dokumen palsu, atau memakai identitas orang lain;</li>
        <li>membuat lebih dari satu akun;</li>
        <li>memakai alat untuk tujuan yang melanggar hukum;</li>
        <li>membongkar, mengubah, atau merusak alat dengan sengaja;</li>
        <li>mencoba membobol, mengganggu, atau menyalahgunakan sistem MediaRent.</li>
    </ul>
</section>

<section class="l-sec" id="peran">
    <h2 data-short="Peran pengguna"><span class="l-n">11</span>Peran peminjam, petugas, dan admin</h2>
    <ul>
        <li><b>Peminjam</b> mengajukan, mengambil, dan mengembalikan alat sesuai aturan ini.</li>
        <li><b>Petugas</b> membantu memproses peminjaman, serah terima, dan pemeriksaan alat.</li>
        <li><b>Admin</b> mengelola akun, verifikasi identitas, data alat, serta persetujuan dan denda.</li>
    </ul>
</section>

<section class="l-sec" id="penangguhan">
    <h2 data-short="Penangguhan akun"><span class="l-n">12</span>Penangguhan akun</h2>
    <p>Admin berhak menangguhkan atau menonaktifkan akun yang melanggar ketentuan ini, misalnya karena data palsu, penyalahgunaan alat, atau denda yang tidak diselesaikan. Bila memungkinkan, kami akan memberi tahu alasannya.</p>
</section>

<section class="l-sec" id="keluhan">
    <h2><span class="l-n">13</span>Keluhan dan penyelesaian masalah</h2>
    <p>Jika Anda punya keluhan tentang layanan, denda, atau keputusan admin, sampaikan lewat kontak di bagian terakhir halaman ini beserta penjelasan dan bukti yang ada. Kami akan menanggapi pada jam layanan dan mengutamakan penyelesaian secara musyawarah.</p>
</section>

<section class="l-sec" id="perubahan">
    <h2 data-short="Perubahan &amp; hukum"><span class="l-n">14</span>Perubahan ketentuan dan hukum yang berlaku</h2>
    <p>Ketentuan ini dapat diperbarui sewaktu-waktu. Tanggal pembaruan terakhir tercantum di bagian atas halaman, dan memakai layanan setelah pembaruan berarti Anda menerima versi terbaru.</p>
    <p>Ketentuan ini tunduk pada hukum yang berlaku di Republik Indonesia.</p>
</section>

<section class="l-sec" id="kontak">
    <h2><span class="l-n">15</span>Hubungi kami</h2>
    <p>Pertanyaan, keluhan, atau keberatan dapat disampaikan melalui:</p>
    <div class="l-contact">
        <div><svg class="ico"><use href="#i-mail"/></svg><p><b>Email</b><span>wwindah@gmail.com</span></p></div>
        <div><svg class="ico"><use href="#i-pin"/></svg><p><b>Alamat</b><span>Jl. Sarilamak Muaro Ketinggian</span></p></div>
        <div><svg class="ico"><use href="#i-clock"/></svg><p><b>Jam layanan</b><span>Senin - Jumat, 08.00 - 16.00</span></p></div>
    </div>
</section>

@endsection