<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->unique();
            $table->string("jenis_kunjungan")->default("tamu"); // tamu, perpustakaan, dll
            $table->string("nama");
            $table->string("instansi")->nullable();
            $table->string("no_hp");
            $table->date("tanggal_kunjungan");
            $table->text("keperluan");
            $table->dateTime("jadwal_konfirmasi")->nullable();
            $table->string("status")->default("menunggu"); // menunggu, disetujui, ditolak
            $table->text("catatan_admin")->nullable();
            $table->boolean("setuju_data_pribadi");
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
