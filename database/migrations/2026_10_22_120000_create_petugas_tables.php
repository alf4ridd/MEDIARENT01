<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas_log', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable()->index();
            $t->string('aksi', 40)->index();
            $t->string('deskripsi', 500);
            $t->string('subjek_tipe', 40)->nullable();
            $t->unsignedBigInteger('subjek_id')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('user_agent', 255)->nullable();
            $t->timestamp('created_at')->nullable()->index();
        });

        Schema::create('kendala_petugas', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->index();
            $t->string('kategori', 40);
            $t->string('prioritas', 10)->default('sedang');   // rendah | sedang | tinggi
            $t->string('judul', 150);
            $t->text('deskripsi');
            $t->string('status', 15)->default('baru');        // baru | diproses | selesai
            $t->text('tanggapan')->nullable();                // balasan dari admin
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendala_petugas');
        Schema::dropIfExists('petugas_log');
    }
};