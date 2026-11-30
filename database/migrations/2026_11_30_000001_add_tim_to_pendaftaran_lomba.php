<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pendaftaran lomba boleh berupa peserta tunggal atau tim. Pendaftar (ketua) tetap di tabel pendaftaran_lomba;
// anggota tim dicatat satu per satu dengan kelas masing-masing (boleh berbeda kelas).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran_lomba', function (Blueprint $table) {
            $table->string('jenis_peserta', 10)->default('tunggal')->after('lomba_id'); // tunggal, tim
            $table->string('nama_tim', 150)->nullable()->after('jenis_peserta');
        });

        Schema::create('anggota_lomba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_lomba_id')->constrained('pendaftaran_lomba')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('kelas', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_lomba');
        Schema::table('pendaftaran_lomba', function (Blueprint $table) {
            $table->dropColumn(['jenis_peserta', 'nama_tim']);
        });
    }
};
