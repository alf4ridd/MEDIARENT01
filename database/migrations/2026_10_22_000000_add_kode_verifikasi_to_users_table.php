<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('kode_verifikasi')->nullable();          // disimpan dalam bentuk hash
            $table->timestamp('kode_verifikasi_expires_at')->nullable();
            $table->timestamp('kode_verifikasi_dikirim_at')->nullable();
            $table->unsignedTinyInteger('kode_verifikasi_percobaan')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'kode_verifikasi',
                'kode_verifikasi_expires_at',
                'kode_verifikasi_dikirim_at',
                'kode_verifikasi_percobaan',
            ]);
        });
    }
};