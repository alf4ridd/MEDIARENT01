@extends('layouts.legal')

@section('title', 'Kebijakan Privasi')
@section('description', 'Kebijakan Privasi MediaRent: data apa yang kami kumpulkan, untuk apa dipakai, siapa yang dapat melihatnya, dan bagaimana kami menjaganya.')
@section('crumb', 'Kebijakan Privasi')
@section('heading', 'Kebijakan Privasi')
@section('lead', 'Halaman ini menjelaskan data pribadi apa yang MediaRent kumpulkan, untuk apa dipakai, dan bagaimana kami menjaganya. Aturan peminjaman dan denda dibahas terpisah di Syarat & Ketentuan.')
@section('updated', '27 Oktober 2026')

@section('content')

<div class="l-intro">
    Kami hanya mengumpulkan data yang dibutuhkan untuk menjalankan layanan peminjaman alat. Data Anda tidak kami jual dan hanya dapat dilihat oleh pihak yang memang perlu mengurus peminjaman Anda.
</div>

<section class="l-sec" id="ruang-lingkup">
    <h2><span class="l-n">1</span>Ruang lingkup kebijakan</h2>
    <p>Kebijakan ini berlaku untuk semua orang yang membuat akun atau memakai aplikasi MediaRent, baik sebagai peminjam, petugas, maupun admin. Kebijakan ini hanya membahas data pribadi dan cara kami menanganinya.</p>
    <p>Aturan tentang cara meminjam, mengembalikan, denda, dan larangan ada di <a class="lnk" href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>.</p>
</section>

<section class="l-sec" id="data-dikumpulkan">
    <h2 data-short="Data yang dikumpulkan"><span class="l-n">2</span>Data yang kami kumpulkan</h2>
    <p>Data yang kami terima berasal dari Anda sendiri saat memakai aplikasi, dan sebagian dicatat otomatis oleh sistem.</p>
    <ul>
        <li><b>Data akun:</b> nama, alamat email, dan kata sandi. Kata sandi disimpan dalam bentuk acak (hash), bukan teks asli.</li>
        <li><b>Data verifikasi identitas:</b> foto KTP dan foto selfie yang Anda unggah pada proses verifikasi.</li>
        <li><b>Data peminjaman:</b> alat yang diajukan, tanggal pinjam dan kembali, status pengajuan, pembatalan, serta denda atau catatan kerusakan bila ada.</li>
        <li><b>Data dari akun Google:</b> nama dan alamat email, jika Anda memilih masuk dengan Google.</li>
        <li><b>Catatan aktivitas sistem:</b> riwayat tindakan penting di aplikasi, misalnya login, pengajuan, persetujuan, dan perubahan status.</li>
        <li><b>Data teknis dasar:</b> informasi yang otomatis tercatat saat Anda membuka aplikasi, seperti alamat IP dan jenis peramban, untuk keamanan dan perbaikan masalah.</li>
    </ul>
</section>

<section class="l-sec" id="google-email">
    <h2 data-short="Login Google &amp; kode email"><span class="l-n">3</span>Masuk dengan Google dan kode lewat email</h2>
    <p>Jika Anda masuk dengan Google, kami menerima nama dan alamat email dari akun Google Anda untuk membuat atau mencocokkan akun MediaRent. <b>Kami tidak menerima kata sandi Google Anda.</b></p>
    <p>Sistem juga mengirim kode 6 digit ke email Anda untuk dua keperluan: memverifikasi alamat email dan memulihkan kata sandi yang lupa. Kode ini bersifat rahasia, jangan dibagikan kepada siapa pun, termasuk yang mengaku sebagai pihak MediaRent.</p>
</section>

<section class="l-sec" id="tujuan">
    <h2 data-short="Tujuan penggunaan"><span class="l-n">4</span>Untuk apa data dipakai</h2>
    <ul>
        <li>Membuat dan mengamankan akun Anda.</li>
        <li>Memastikan peminjam adalah orang yang benar melalui verifikasi KTP dan selfie.</li>
        <li>Memproses pengajuan, pengambilan, pengembalian, dan pembatalan peminjaman.</li>
        <li>Mencatat dan menagih denda atau kerusakan sesuai Syarat &amp; Ketentuan.</li>
        <li>Mengirim kode verifikasi dan pemulihan kata sandi.</li>
        <li>Menjaga keamanan sistem, mencegah penyalahgunaan, dan menelusuri masalah.</li>
        <li>Menanggapi pertanyaan dan keluhan Anda.</li>
    </ul>
</section>

<section class="l-sec" id="siapa-melihat">
    <h2 data-short="Siapa yang dapat melihat"><span class="l-n">5</span>Siapa yang dapat melihat data Anda</h2>
    <p>Data Anda hanya dapat diakses oleh admin dan petugas MediaRent sebatas yang diperlukan untuk mengurus akun dan peminjaman. Foto KTP dan selfie hanya untuk keperluan verifikasi identitas.</p>
    <p>Kami tidak menjual atau menyewakan data pribadi Anda. Pihak luar yang terlibat hanya:</p>
    <ul>
        <li><b>Google</b>, sebagai penyedia fitur masuk dengan Google, dan sebagai penyedia font (Google Fonts) yang dimuat di halaman.</li>
        <li><b>Penyedia layanan email</b> yang dipakai untuk mengirim kode ke alamat email Anda.</li>
        <li><b>Pihak berwenang</b>, apabila kami diwajibkan oleh hukum yang berlaku.</li>
    </ul>
</section>

<section class="l-sec" id="keamanan">
    <h2><span class="l-n">6</span>Keamanan data</h2>
    <p>Kami menerapkan langkah wajar untuk melindungi data: kata sandi disimpan dalam bentuk hash, akses dibatasi menurut peran (peminjam, petugas, admin), dan tindakan penting dicatat dalam log aktivitas.</p>
    <div class="l-box">Tidak ada sistem yang sepenuhnya bebas risiko. Jaga kerahasiaan kata sandi dan kode verifikasi Anda, dan segera hubungi kami bila akun terasa disalahgunakan.</div>
</section>

<section class="l-sec" id="cookie">
    <h2><span class="l-n">7</span>Cookie dan sesi</h2>
    <p>Aplikasi memakai cookie yang dibutuhkan agar berfungsi, yaitu cookie sesi untuk menjaga Anda tetap masuk dan token keamanan untuk melindungi formulir dari penyalahgunaan.</p>
    <p>Halaman kami memuat font dari Google Fonts, sehingga peramban Anda dapat berkomunikasi dengan server Google saat halaman dibuka. Kami tidak memakai cookie untuk iklan.</p>
</section>

<section class="l-sec" id="hak-anda">
    <h2><span class="l-n">8</span>Hak Anda</h2>
    <p>Anda dapat meminta kepada kami untuk:</p>
    <ul>
        <li>mengetahui data pribadi apa yang kami simpan tentang Anda;</li>
        <li>memperbaiki data yang keliru atau sudah berubah;</li>
        <li>meminta penghapusan akun dan data Anda, sepanjang tidak ada peminjaman atau denda yang masih berjalan dan tidak ada kewajiban hukum untuk menyimpannya.</li>
    </ul>
    <p>Ajukan permintaan melalui kontak di bagian terakhir halaman ini. Kami mungkin perlu memastikan bahwa permintaan benar datang dari Anda.</p>
</section>

<section class="l-sec" id="masa-simpan">
    <h2><span class="l-n">9</span>Berapa lama data disimpan</h2>
    <p>Data akun dan verifikasi disimpan selama akun Anda aktif. Riwayat peminjaman dan denda disimpan selama masih diperlukan untuk pencatatan, penyelesaian sengketa, dan kewajiban hukum. Setelah tidak diperlukan, data dihapus atau dibuat tidak dapat dikaitkan dengan Anda.</p>
</section>

<section class="l-sec" id="perubahan">
    <h2><span class="l-n">10</span>Perubahan kebijakan</h2>
    <p>Kebijakan ini dapat kami perbarui, misalnya saat fitur baru ditambahkan. Tanggal pembaruan terakhir tercantum di bagian atas halaman. Dengan terus memakai MediaRent setelah pembaruan, Anda dianggap membaca versi terbaru.</p>
</section>

<section class="l-sec" id="kontak">
    <h2><span class="l-n">11</span>Hubungi kami</h2>
    <p>Pertanyaan tentang privasi atau permintaan terkait data Anda dapat disampaikan melalui:</p>
    <div class="l-contact">
        <div><svg class="ico"><use href="#i-mail"/></svg><p><b>Email</b><span>wwindah@gmail.com</span></p></div>
        <div><svg class="ico"><use href="#i-pin"/></svg><p><b>Alamat</b><span>Jl. Sarilamak Muaro Ketinggian</span></p></div>
        <div><svg class="ico"><use href="#i-clock"/></svg><p><b>Jam layanan</b><span>Senin - Jumat, 08.00 - 16.00</span></p></div>
    </div>
</section>

@endsection