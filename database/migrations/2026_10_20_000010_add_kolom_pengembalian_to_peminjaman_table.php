<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (! Schema::hasColumn('peminjaman', 'tanggal_kembali')) {
                $table->dateTime('tanggal_kembali')->nullable();
            }
            if (! Schema::hasColumn('peminjaman', 'kondisi_kembali')) {
                $table->string('kondisi_kembali', 20)->nullable();
            }
            if (! Schema::hasColumn('peminjaman', 'catatan_pengembalian')) {
                $table->text('catatan_pengembalian')->nullable();
            }
            if (! Schema::hasColumn('peminjaman', 'hari_terlambat')) {
                $table->unsignedInteger('hari_terlambat')->default(0);
            }
            if (! Schema::hasColumn('peminjaman', 'denda')) {
                $table->unsignedBigInteger('denda')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            foreach (['tanggal_kembali', 'kondisi_kembali', 'catatan_pengembalian', 'hari_terlambat', 'denda'] as $col) {
                if (Schema::hasColumn('peminjaman', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};