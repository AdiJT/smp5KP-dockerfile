<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lomba', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lomba');
            $table->string('kategori'); // akademik, non-akademik
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_buka')->nullable();
            $table->date('deadline');
            $table->unsignedInteger('kuota')->nullable(); // kosong = tanpa batas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lomba');
    }
};
