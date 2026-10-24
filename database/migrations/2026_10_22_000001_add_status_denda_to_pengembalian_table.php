<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengembalian', function (Blueprint $table) {
            // tidak_ada | belum_lunas | lunas
            $table->string('status_denda', 15)->default('tidak_ada')->after('total_denda');
            $table->dateTime('dilunasi_pada')->nullable()->after('status_denda');
            $table->foreignId('dilunasi_oleh')->nullable()->after('dilunasi_pada')->constrained('users')->nullOnDelete();
            $table->index('status_denda');
        });

        // Data lama yang punya denda dianggap sudah lunas, supaya peminjam lama
        // tidak mendadak terblokir. Ubah ke 'belum_lunas' bila ingin ditagih.
        DB::table('pengembalian')->where('total_denda', '>', 0)->update([
            'status_denda'  => 'lunas',
            'dilunasi_pada' => DB::raw('tanggal_kembali'),
        ]);
    }

    public function down(): void
    {
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->dropIndex(['status_denda']);
            $table->dropConstrainedForeignId('dilunasi_oleh');
            $table->dropColumn(['status_denda', 'dilunasi_pada']);
        });
    }
};