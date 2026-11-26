<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Nama pemberi pinjaman dan Kepala TU diisi admin pada saat menyetujui, lalu tercetak di surat pengajuan itu.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->string('nama_pemberi', 100)->nullable();
            $table->string('jabatan_pemberi', 100)->nullable();
            $table->string('nama_kepala_tu', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->dropColumn(['nama_pemberi', 'jabatan_pemberi', 'nama_kepala_tu']);
        });
    }
};
