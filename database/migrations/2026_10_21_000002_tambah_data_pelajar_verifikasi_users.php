<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jalur verifikasi pelajar: cukup NIS + data diri + asal sekolah (tanpa foto).
 * verifikasi_jenis: umum (KTP + selfie memegang KTP) | siswa
 */
return new class extends Migration
{
    private array $kolom = [
        'verifikasi_jenis' => 10,
        'verifikasi_nis' => 30,
        'verifikasi_nama_lengkap' => 120,
        'verifikasi_kelas' => 40,
        'verifikasi_asal_sekolah' => 150,
        'verifikasi_no_hp' => 20,
        'verifikasi_alamat' => 255,
    ];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach ($this->kolom as $nama => $panjang) {
                if (! Schema::hasColumn('users', $nama)) {
                    $kolom = $table->string($nama, $panjang)->nullable();
                    if ($nama === 'verifikasi_nis') {
                        $kolom->index();
                    }
                }
            }
        });
    }

    public function down(): void
    {
        $ada = array_values(array_filter(array_keys($this->kolom), fn ($k) => Schema::hasColumn('users', $k)));

        if ($ada) {
            Schema::table('users', function (Blueprint $table) use ($ada) {
                if (in_array('verifikasi_nis', $ada, true)) {
                    $table->dropIndex(['verifikasi_nis']);
                }
                $table->dropColumn($ada);
            });
        }
    }
};