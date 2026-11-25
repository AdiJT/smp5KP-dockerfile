<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Verifikasi kunjungan kini hanya Terima/Tolak; tanggal kedatangan = tanggal yang diajukan pengunjung.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->dropColumn('jadwal_konfirmasi');
        });
    }

    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->dateTime('jadwal_konfirmasi')->nullable();
        });
    }
};
