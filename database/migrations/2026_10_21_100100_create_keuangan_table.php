<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangan', function (Blueprint $t) {
            $t->id();
            $t->string('tipe', 10)->index();          // masuk | keluar
            $t->date('tanggal')->index();
            $t->unsignedBigInteger('nominal');         // rupiah, tanpa desimal
            $t->string('kategori', 60);
            $t->string('keterangan')->nullable();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // pencatat
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan');
    }
};