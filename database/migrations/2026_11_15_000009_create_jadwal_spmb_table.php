<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_spmb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spmb_id')->constrained('spmb')->cascadeOnDelete();
            $table->string('tahap');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable(); // kosong = satu hari
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_spmb');
    }
};
