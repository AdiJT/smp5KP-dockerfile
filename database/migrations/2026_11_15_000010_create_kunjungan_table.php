<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_unik')->unique();
            $table->string('nama');
            $table->string('instansi')->nullable();
            $table->string('no_hp', 20);
            $table->string('jenis_kunjungan'); // dinas, studi banding, perpustakaan, orang tua, lainnya
            $table->date('tanggal');
            $table->text('keperluan');
            $table->boolean('setuju_data');
            $table->string('status')->default('menunggu'); // menunggu, disetujui, ditolak
            $table->dateTime('jadwal_konfirmasi')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete(); // relasi Memverifikasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
