<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_unik')->unique();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->restrictOnDelete(); // tidak bisa dihapus selama ada pendaftar
            $table->string('nama');
            $table->string('asal_instansi')->nullable();
            $table->string('no_hp', 20);
            $table->boolean('setuju_data');
            $table->string('status')->default('menunggu'); // menunggu, dikonfirmasi, ditolak
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete(); // relasi Memverifikasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_kegiatan');
    }
};
