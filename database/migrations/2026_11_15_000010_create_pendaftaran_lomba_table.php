<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_lomba', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->unique();
            $table->foreignId("lomba_id")->constrained("lomba")->cascadeOnDelete();
            $table->string("nama_peserta");
            $table->string("asal_sekolah")->nullable();
            $table->string("no_hp");
            $table->string("berkas_path"); // storage/app/private, nama acak
            $table->string("berkas_nama_asli");
            $table->string("status")->default("menunggu"); // menunggu, diterima, revisi, ditolak
            $table->string("juara")->nullable(); // input manual
            $table->text("catatan_admin")->nullable();
            $table->boolean("setuju_data_pribadi");
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_lomba');
    }
};
