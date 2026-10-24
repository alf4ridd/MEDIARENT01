<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('alat', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama');
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->string('merek')->nullable();
            $table->string('kondisi', 20)->default('baik'); // baik | rusak_ringan | rusak_berat
            $table->unsignedInteger('stok')->default(1);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
        Schema::dropIfExists('kategori');
    }
};