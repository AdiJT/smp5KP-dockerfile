<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Arsip peminjaman yang disetujui. Berisi salinan data saat disetujui, jadi tetap ada walau pengajuannya dihapus.
// Dari tabel ini dibuat berkas spreadsheet (.xlsx) yang bisa dilihat dan diunduh pengelola.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->nullable()->constrained('reservasi_sarana')->nullOnDelete();
            $table->string('kode_unik', 20)->index();
            $table->dateTime('disetujui_pada');
            $table->string('disetujui_oleh', 150)->nullable();
            $table->string('status', 20)->default('disetujui'); // disetujui | dikembalikan | dibatalkan
            $table->dateTime('dikembalikan_pada')->nullable();
            $table->string('nama', 150);
            $table->string('jabatan', 100)->nullable();
            $table->string('unit', 150)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('jenis', 10); // Barang | Sarana
            $table->text('rincian');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->text('keperluan')->nullable();
            $table->string('nama_pemberi', 100)->nullable();
            $table->string('jabatan_pemberi', 100)->nullable();
            $table->string('nama_kepala_tu', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_peminjaman');
    }
};
