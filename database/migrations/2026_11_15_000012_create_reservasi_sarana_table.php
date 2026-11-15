<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi_sarana', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->unique();
            $table->foreignId("sarana_id")->constrained("sarana")->cascadeOnDelete();
            $table->string("nama_pemohon");
            $table->string("instansi")->nullable();
            $table->string("no_hp");
            $table->date("tanggal");
            $table->time("jam_mulai");
            $table->time("jam_selesai");
            $table->text("keperluan");
            $table->string("status")->default("menunggu"); // menunggu, disetujui, ditolak
            $table->text("catatan_admin")->nullable();
            $table->boolean("setuju_data_pribadi");
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi_sarana');
    }
};
