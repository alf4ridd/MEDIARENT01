<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();

            // Satu peminjaman hanya boleh dikembalikan satu kali
            $table->foreignId('peminjaman_id')->unique()->constrained('peminjaman')->cascadeOnDelete();

            // Petugas atau admin yang memproses (boleh kosong jika akunnya dihapus)
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();

            $table->dateTime('tanggal_kembali');
            $table->string('kondisi_kembali', 20)->default('baik'); // baik | rusak_ringan | rusak_berat
            $table->text('catatan')->nullable();

            $table->unsignedInteger('hari_terlambat')->default(0);
            $table->unsignedBigInteger('denda_keterlambatan')->default(0);
            $table->unsignedBigInteger('denda_kerusakan')->default(0);
            $table->unsignedBigInteger('total_denda')->default(0);

            $table->timestamps();

            $table->index('tanggal_kembali');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};