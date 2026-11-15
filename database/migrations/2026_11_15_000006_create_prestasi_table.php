<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->string("judul");
            $table->string("nama_siswa")->nullable();
            $table->string("tingkat")->nullable(); // kota, provinsi, nasional
            $table->year("tahun")->nullable();
            $table->text("deskripsi")->nullable();
            $table->string("foto")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasi');
    }
};
