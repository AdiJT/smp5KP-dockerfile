<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pengingat pengembalian lewat email dibatalkan: kolom email peminjam dan penanda pengingat tidak dipakai lagi.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->dropColumn(['email', 'diingatkan_pada']);
        });
        Schema::table('riwayat_peminjaman', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }

    public function down(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->string('email', 150)->nullable();
            $table->timestamp('diingatkan_pada')->nullable();
        });
        Schema::table('riwayat_peminjaman', function (Blueprint $table) {
            $table->string('email', 150)->nullable();
        });
    }
};
