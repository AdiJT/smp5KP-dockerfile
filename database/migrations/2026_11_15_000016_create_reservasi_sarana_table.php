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
            $table->string('kode_unik')->unique();
            $table->foreignId('sarana_id')->constrained('sarana')->restrictOnDelete(); // tidak bisa dihapus selama ada pendaftar
            $table->string('nama');
            $table->string('unit')->nullable(); // instansi / unit pemohon
            $table->string('no_hp', 20);
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->text('keperluan');
            $table->boolean('setuju_data');
            $table->string('status')->default('menunggu'); // menunggu, disetujui, ditolak
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete(); // relasi Memverifikasi
            $table->index(['status', 'tanggal']); // kalender publik
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi_sarana');
    }
};
