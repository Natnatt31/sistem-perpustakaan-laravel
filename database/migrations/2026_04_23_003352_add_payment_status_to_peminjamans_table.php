<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->integer('denda_terbayar')->default(0);
            $table->integer('sisa_denda')->default(0);
            $table->enum('status_denda', ['belum_bayar', 'cicilan', 'lunas'])->default('belum_bayar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['denda_terbayar', 'sisa_denda', 'status_denda']);
        });
    }
};
