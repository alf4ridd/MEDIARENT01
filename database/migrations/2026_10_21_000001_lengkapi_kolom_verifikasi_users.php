<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom verifikasi akun peminjam (KTP + selfie, diperiksa admin).
 * Setiap kolom dicek dulu, jadi aman walau migrasi "add_verifikasi_to_users"
 * yang lama sudah pernah dijalankan.
 *
 * verifikasi_status: belum | menunggu | disetujui | ditolak
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'verifikasi_status')) {
                $table->string('verifikasi_status', 20)->default('belum')->index();
            }
            if (! Schema::hasColumn('users', 'verifikasi_ktp')) {
                $table->string('verifikasi_ktp')->nullable();
            }
            if (! Schema::hasColumn('users', 'verifikasi_selfie')) {
                $table->string('verifikasi_selfie')->nullable();
            }
            if (! Schema::hasColumn('users', 'verifikasi_alasan')) {
                $table->string('verifikasi_alasan')->nullable();
            }
            if (! Schema::hasColumn('users', 'verifikasi_dikirim_at')) {
                $table->timestamp('verifikasi_dikirim_at')->nullable();
            }
            if (! Schema::hasColumn('users', 'verifikasi_diproses_at')) {
                $table->timestamp('verifikasi_diproses_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        $kolom = array_values(array_filter([
            'verifikasi_status',
            'verifikasi_ktp',
            'verifikasi_selfie',
            'verifikasi_alasan',
            'verifikasi_dikirim_at',
            'verifikasi_diproses_at',
        ], fn ($k) => Schema::hasColumn('users', $k)));

        if ($kolom) {
            Schema::table('users', fn (Blueprint $table) => $table->dropColumn($kolom));
        }
    }
};