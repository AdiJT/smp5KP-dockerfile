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
            $table->string('kode_unik')->unique();
            $table->foreignId('lomba_id')->constrained('lomba')->restrictOnDelete(); // tidak bisa dihapus selama ada pendaftar
            $table->string('nama');
            $table->string('asal_instansi');
            $table->string('no_hp', 20);
            $table->string('judul_karya')->nullable();
            $table->string('file_karya'); // storage/app/private, nama acak
            $table->string('nama_file_asli');
            $table->boolean('setuju_data');
            $table->string('status')->default('menunggu'); // menunggu, diterima, revisi, ditolak
            $table->text('catatan_panitia')->nullable();
            $table->string('juara')->nullable(); // diisi manual
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete(); // relasi Memverifikasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_lomba');
    }
};
