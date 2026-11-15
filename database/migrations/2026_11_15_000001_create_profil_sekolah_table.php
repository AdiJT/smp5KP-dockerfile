<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_sekolah', function (Blueprint $table) {
            $table->id();
            $table->string("nama_sekolah")->default("SMPN 5 Kota Kupang");
            $table->longText("sejarah")->nullable();
            $table->text("visi")->nullable();
            $table->longText("misi")->nullable();
            $table->string("struktur_organisasi")->nullable(); // path gambar
            $table->string("nama_kepala_sekolah")->nullable();
            $table->string("foto_kepala_sekolah")->nullable();
            $table->text("sambutan_kepala_sekolah")->nullable();
            $table->string("alamat")->nullable();
            $table->string("telepon")->nullable();
            $table->string("email")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_sekolah');
    }
};
