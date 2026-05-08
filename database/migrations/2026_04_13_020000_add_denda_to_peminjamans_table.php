<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->integer('durasi_pinjam')->default(7)->after('status'); // dalam hari
            $table->date('tenggat_kembali')->nullable()->after('durasi_pinjam');
            $table->integer('denda')->default(0)->after('tenggat_kembali'); // dalam rupiah
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['durasi_pinjam', 'tenggat_kembali', 'denda']);
        });
    }
};
