<?php

use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KendalaPetugasController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LaporanExcelController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\LogPetugasController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\RealtimeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminVerifikasiController;
use App\Http\Controllers\Auth\LupaSandiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PengaturanAkunController;
use App\Http\Controllers\PengembalianPeminjamController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PesanKontakController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\VerifikasiEmailController;
use App\Http\Controllers\VerifikasiFotoController;
use App\Http\Middleware\PastikanTanpaTunggakan;
use App\Http\Middleware\PastikanTerverifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ---- Panel Petugas (alias dipakai karena nama sudah dipakai controller lain) ----
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\PengajuanController as PetugasPengajuanController;
use App\Http\Controllers\Petugas\PersetujuanController as PetugasPersetujuanController;
use App\Http\Controllers\Petugas\PeminjamanAktifController as PetugasAktifController;
use App\Http\Controllers\Petugas\PengembalianController as PetugasPengembalianController;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporanController;
use App\Http\Controllers\Petugas\LogAktivitasController as PetugasLogController;
use App\Http\Controllers\Petugas\BantuanController as PetugasBantuanController;
use App\Http\Controllers\Petugas\ProfilController as PetugasProfilController;
use App\Http\Middleware\EnsurePetugas;

/*
|--------------------------------------------------------------------------
| Halaman awal (landing page)
|--------------------------------------------------------------------------
| Tamu melihat landing page (resources/views/landing.blade.php).
| Pengguna yang sudah login langsung diarahkan ke dashboard sesuai perannya.
*/
Route::get('/', function () {
    if (! Auth::check()) {
        return view('landing');
    }

    return redirect(AuthController::homeFor(Auth::user()));
})->name('landing');

/*
|--------------------------------------------------------------------------
| Halaman khusus Tentang Saya (publik)
|--------------------------------------------------------------------------
*/
Route::view('/tentang-saya', 'tentang-saya')->name('tentang-saya');

/*
|--------------------------------------------------------------------------
| Halaman legal (publik): Kebijakan Privasi dan Syarat & Ketentuan
|--------------------------------------------------------------------------
| View: resources/views/privacy.blade.php dan resources/views/terms.blade.php
| Keduanya memakai layout resources/views/layouts/legal.blade.php
| Dapat dibuka siapa saja, termasuk tamu maupun yang sudah login.
*/
Route::view('/kebijakan-privasi', 'privacy')->name('privacy');
Route::view('/syarat-ketentuan', 'terms')->name('terms');

/*
|--------------------------------------------------------------------------
| Form Kontak di landing page (publik)
|--------------------------------------------------------------------------
| Maksimal 5 kiriman per menit per IP. Pesan masuk dibaca admin di
| /admin/pesan (route-nya ada di grup Panel Admin di bawah).
*/
Route::post('/kontak', [PesanKontakController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('kontak.kirim');

/*
|--------------------------------------------------------------------------
| Autentikasi (hanya untuk tamu)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.attempt');

    // Register
    Route::get('/register', [RegisterController::class, 'show'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('register.store');

    // Login dengan Google
    Route::get('/auth/google', [GoogleController::class, 'redirect'])
        ->name('google.redirect');

    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
        ->name('google.callback');

    /*
    |--------------------------------------------------------------------------
    | Lupa kata sandi (kode 6 digit dikirim ke email pemulihan)
    |--------------------------------------------------------------------------
    | Tanpa tautan, jadi bisa dipakai di localhost tanpa hosting.
    */
    // Langkah 1: isi email / nama pengguna
    Route::get('/lupa-sandi', [LupaSandiController::class, 'form'])
        ->name('password.request');

    Route::post('/lupa-sandi', [LupaSandiController::class, 'kirim'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    // Langkah 2: isi kode 6 digit + kata sandi baru
    Route::get('/lupa-sandi/kode', [LupaSandiController::class, 'kodeForm'])
        ->name('password.code');

    Route::post('/lupa-sandi/kode', [LupaSandiController::class, 'reset'])
        ->middleware('throttle:10,1')
        ->name('password.update');

    // Kirim ulang kode
    Route::post('/lupa-sandi/kirim-ulang', [LupaSandiController::class, 'kirimUlang'])
        ->middleware('throttle:3,1')
        ->name('password.resend');
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman setelah login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->role === 'peminjam') {
            return redirect()->route('peminjam.dashboard');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return 'Halo, ' . $user->name . '. Dashboard ' . $user->role . ' belum dibuat.';
    })->name('dashboard');

    // Foto verifikasi akun (KTP/selfie)
    Route::get('verifikasi/{user}/{jenis}', [
        VerifikasiController::class,
        'foto',
    ])
        ->whereIn('jenis', ['ktp', 'selfie'])
        ->name('verifikasi.foto');

    /*
    |--------------------------------------------------------------------------
    | Verifikasi email (kode 6 digit yang dikirim ke email)
    |--------------------------------------------------------------------------
    */
    // Halaman "cek email kamu" + kolom input kode
    Route::get('/email/verifikasi', [VerifikasiEmailController::class, 'notice'])
        ->name('verification.notice');

    // Kirim kode yang ditempel user untuk dicek
    Route::post('/email/verifikasi', [VerifikasiEmailController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('verification.confirm');

    // Kirim ulang kode baru
    Route::post('/email/verifikasi/kirim-ulang', [VerifikasiEmailController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Dashboard Peminjam
|--------------------------------------------------------------------------
| Middleware "verified": peminjam harus memverifikasi email dulu.
*/
Route::middleware(['auth', 'verified', 'role:peminjam'])
    ->prefix('peminjam')
    ->name('peminjam.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard, katalog, dan riwayat peminjaman
        |--------------------------------------------------------------------------
        */
        // Dashboard dan fitur peminjaman hanya terbuka setelah akun diverifikasi admin.
        // Peminjam yang belum terverifikasi otomatis dialihkan ke halaman Verifikasi akun.
        Route::middleware(PastikanTerverifikasi::class)->group(function () {
            Route::controller(PeminjamController::class)->group(function () {
                Route::get('/', 'dashboard')->name('dashboard');

                Route::get('alat', 'alat')->name('alat');

                Route::delete('peminjaman/{peminjaman}', 'batal')
                    ->name('batal');

                Route::get('riwayat', 'riwayat')->name('riwayat');

                // Pengajuan hanya boleh setelah verifikasi disetujui admin
                // dan setelah semua denda (alat terlambat / denda belum lunas) dilunasi
                Route::middleware([
                    PastikanTerverifikasi::class,
                    PastikanTanpaTunggakan::class,
                ])->group(function () {
                    Route::get('ajukan', 'ajukan')->name('ajukan');

                    Route::post('ajukan', 'simpan')
                        ->middleware('throttle:10,1')
                        ->name('simpan');
                });
            });

            /*
            |--------------------------------------------------------------------------
            | Pengembalian alat (kalender pengingat dan denda)
            |--------------------------------------------------------------------------
            */
            Route::get('pengembalian', [PengembalianPeminjamController::class, 'index'])
                ->name('pengembalian');
        });

        /*
        |--------------------------------------------------------------------------
        | Verifikasi identitas akun
        |--------------------------------------------------------------------------
        */
        Route::get('verifikasi', [VerifikasiController::class, 'show'])
            ->name('verifikasi');

        Route::post('verifikasi', [VerifikasiController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('verifikasi.simpan');

        Route::delete('verifikasi', [VerifikasiController::class, 'hapus'])
            ->name('verifikasi.hapus');

        // Foto verifikasi per pengajuan
        Route::get('peminjaman/{peminjaman}/foto/{jenis}', [
            VerifikasiFotoController::class,
            'peminjam',
        ])
            ->whereIn('jenis', ['ktp', 'selfie'])
            ->name('foto');

        /*
        |--------------------------------------------------------------------------
        | Profil Saya
        |--------------------------------------------------------------------------
        */
        Route::get('profil', [ProfilController::class, 'show'])
            ->name('profil');

        Route::put('profil', [ProfilController::class, 'update'])
            ->name('profil.update');

        /*
        |--------------------------------------------------------------------------
        | Pengaturan Akun
        |--------------------------------------------------------------------------
        */
        Route::get('pengaturan', [PengaturanAkunController::class, 'show'])
            ->name('pengaturan');

        Route::put('pengaturan/password', [
            PengaturanAkunController::class,
            'password',
        ])->name('pengaturan.password');

        /*
        |--------------------------------------------------------------------------
        | Pusat Bantuan
        |--------------------------------------------------------------------------
        */
        Route::get('bantuan', [BantuanController::class, 'index'])
            ->name('bantuan');
    });

/*
|--------------------------------------------------------------------------
| Panel Petugas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', EnsurePetugas::class])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // Dashboard petugas
        Route::get('/', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Pengajuan peminjaman
        |--------------------------------------------------------------------------
        */
        Route::get('pengajuan', [PetugasPengajuanController::class, 'index'])
            ->name('pengajuan.index');

        Route::get('pengajuan/{id}', [PetugasPengajuanController::class, 'show'])
            ->whereNumber('id')
            ->name('pengajuan.show');

        /*
        |--------------------------------------------------------------------------
        | Persetujuan
        |--------------------------------------------------------------------------
        */
        Route::get('persetujuan', [PetugasPersetujuanController::class, 'index'])
            ->name('persetujuan.index');

        Route::post('persetujuan/{id}/setujui', [
            PetugasPersetujuanController::class,
            'setujui',
        ])
            ->whereNumber('id')
            ->name('persetujuan.setujui');

        Route::post('persetujuan/{id}/tolak', [
            PetugasPersetujuanController::class,
            'tolak',
        ])
            ->whereNumber('id')
            ->name('persetujuan.tolak');

        /*
        |--------------------------------------------------------------------------
        | Peminjaman aktif
        |--------------------------------------------------------------------------
        */
        Route::get('aktif', [PetugasAktifController::class, 'index'])
            ->name('aktif.index');

        /*
        |--------------------------------------------------------------------------
        | Pengembalian (petugas hanya mencatat tanggal & kondisi; denda dikelola admin)
        |--------------------------------------------------------------------------
        */
        Route::get('pengembalian', [PetugasPengembalianController::class, 'index'])
            ->name('pengembalian.index');

        Route::get('pengembalian/{id}/proses', [
            PetugasPengembalianController::class,
            'create',
        ])
            ->whereNumber('id')
            ->name('pengembalian.create');

        Route::post('pengembalian/{id}/proses', [
            PetugasPengembalianController::class,
            'store',
        ])
            ->whereNumber('id')
            ->name('pengembalian.store');

        /*
        |--------------------------------------------------------------------------
        | Laporan
        |--------------------------------------------------------------------------
        */
        Route::get('laporan', [PetugasLaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('laporan/ekspor', [PetugasLaporanController::class, 'ekspor'])
            ->name('laporan.ekspor');

        /*
        |--------------------------------------------------------------------------
        | Log aktivitas petugas
        |--------------------------------------------------------------------------
        */
        Route::get('log-aktivitas', [PetugasLogController::class, 'index'])
            ->name('log.index');

        /*
        |--------------------------------------------------------------------------
        | Pusat bantuan (lapor kendala ke admin)
        |--------------------------------------------------------------------------
        */
        Route::get('bantuan', [PetugasBantuanController::class, 'index'])
            ->name('bantuan.index');

        Route::post('bantuan', [PetugasBantuanController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('bantuan.store');

        /*
        |--------------------------------------------------------------------------
        | Profil dan kata sandi
        |--------------------------------------------------------------------------
        */
        Route::get('profil', [PetugasProfilController::class, 'edit'])
            ->name('profil.edit');

        Route::put('profil', [PetugasProfilController::class, 'update'])
            ->name('profil.update');

        Route::put('profil/password', [
            PetugasProfilController::class,
            'updatePassword',
        ])->name('profil.password');
    });

/*
|--------------------------------------------------------------------------
| Panel Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/', DashboardController::class)
            ->name('dashboard');

        // Pembaruan real-time
        Route::get('realtime', RealtimeController::class)
            ->middleware('throttle:120,1')
            ->name('realtime');

        // Data pengguna
        Route::resource('users', UserController::class)
            ->except('show');

        /*
        |--------------------------------------------------------------------------
        | Verifikasi akun peminjam
        |--------------------------------------------------------------------------
        */
        Route::get('verifikasi', [
            AdminVerifikasiController::class,
            'index',
        ])->name('verifikasi.index');

        Route::post('verifikasi/{user}/setujui', [
            AdminVerifikasiController::class,
            'setujui',
        ])->name('verifikasi.setujui');

        Route::post('verifikasi/{user}/tolak', [
            AdminVerifikasiController::class,
            'tolak',
        ])->name('verifikasi.tolak');

        /*
        |--------------------------------------------------------------------------
        | Kategori dan alat
        |--------------------------------------------------------------------------
        */
        Route::resource('kategori', KategoriController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::resource('alat', AlatController::class)
            ->except('show');

        /*
        |--------------------------------------------------------------------------
        | Peminjaman
        |--------------------------------------------------------------------------
        */
        Route::get('peminjaman', [PeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        Route::get('peminjaman/buat', [PeminjamanController::class, 'create'])
            ->name('peminjaman.create');

        Route::post('peminjaman', [PeminjamanController::class, 'store'])
            ->name('peminjaman.store');

        Route::patch('peminjaman/{peminjaman}/setujui', [
            PeminjamanController::class,
            'setujui',
        ])->name('peminjaman.setujui');

        Route::patch('peminjaman/{peminjaman}/tolak', [
            PeminjamanController::class,
            'tolak',
        ])->name('peminjaman.tolak');

        Route::delete('peminjaman/{peminjaman}', [
            PeminjamanController::class,
            'destroy',
        ])->name('peminjaman.destroy');

        // Foto verifikasi per pengajuan
        Route::get('peminjaman/{peminjaman}/foto/{jenis}', [
            VerifikasiFotoController::class,
            'admin',
        ])
            ->whereIn('jenis', ['ktp', 'selfie'])
            ->name('peminjaman.foto');

        /*
        |--------------------------------------------------------------------------
        | Pengembalian dan denda (dikelola admin)
        |--------------------------------------------------------------------------
        */
        Route::get('pengembalian', [
            PengembalianController::class,
            'index',
        ])->name('pengembalian.index');

        Route::get('pengembalian/{peminjaman}', [
            PengembalianController::class,
            'show',
        ])->name('pengembalian.show');

        Route::post('pengembalian/{peminjaman}', [
            PengembalianController::class,
            'proses',
        ])->name('pengembalian.proses');

        Route::patch('pengembalian/{peminjaman}/batal', [
            PengembalianController::class,
            'batal',
        ])->name('pengembalian.batal');

        // Tandai denda sudah dibayar
        Route::patch('pengembalian/{peminjaman}/lunas', [
            PengembalianController::class,
            'lunas',
        ])->name('pengembalian.lunas');

        // Batalkan status lunas (denda kembali belum lunas)
        Route::patch('pengembalian/{peminjaman}/belum-lunas', [
            PengembalianController::class,
            'batalLunas',
        ])->name('pengembalian.belum-lunas');

        /*
        |--------------------------------------------------------------------------
        | Laporan
        |--------------------------------------------------------------------------
        */
        Route::get('laporan', [LaporanController::class, 'index'])
            ->name('laporan');

        Route::get('laporan/excel', LaporanExcelController::class)
            ->name('laporan.excel');

        /*
        |--------------------------------------------------------------------------
        | Keuangan
        |--------------------------------------------------------------------------
        */
        Route::resource('keuangan', KeuanganController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        /*
        |--------------------------------------------------------------------------
        | Log aktivitas
        |--------------------------------------------------------------------------
        */
        Route::get('log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log');

        /*
        |--------------------------------------------------------------------------
        | Petugas: kendala dari Pusat Bantuan dan log pekerjaan petugas
        |--------------------------------------------------------------------------
        */
        Route::get('kendala-petugas', [KendalaPetugasController::class, 'index'])
            ->name('kendala.index');

        Route::patch('kendala-petugas/{id}', [KendalaPetugasController::class, 'update'])
            ->whereNumber('id')
            ->name('kendala.update');

        Route::get('log-petugas', [LogPetugasController::class, 'index'])
            ->name('petugas-log');

        /*
        |--------------------------------------------------------------------------
        | Pesan masuk dari form Kontak di landing page
        |--------------------------------------------------------------------------
        | Nama lengkap route: admin.pesan.index, admin.pesan.baca, admin.pesan.destroy
        | (awalan "admin." otomatis dari grup ini).
        */
        Route::get('pesan', [PesanKontakController::class, 'index'])
            ->name('pesan.index');

        Route::patch('pesan/{pesan}/baca', [PesanKontakController::class, 'baca'])
            ->name('pesan.baca');

        Route::delete('pesan/{pesan}', [PesanKontakController::class, 'destroy'])
            ->name('pesan.destroy');

        /*
        |--------------------------------------------------------------------------
        | Pengaturan akun admin
        |--------------------------------------------------------------------------
        */
        Route::get('pengaturan', [PengaturanController::class, 'index'])
            ->name('pengaturan');

        Route::put('pengaturan/profil', [
            PengaturanController::class,
            'profil',
        ])->name('pengaturan.profil');

        Route::put('pengaturan/password', [
            PengaturanController::class,
            'password',
        ])->name('pengaturan.password');

        /*
        |--------------------------------------------------------------------------
        | Pusat bantuan admin
        |--------------------------------------------------------------------------
        */
        Route::view('bantuan', 'admin.bantuan.index')
            ->name('bantuan');
    });