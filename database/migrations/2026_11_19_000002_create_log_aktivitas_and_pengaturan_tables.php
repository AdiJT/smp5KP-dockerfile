<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_akun', 100); // username saat kejadian, atau "Pengunjung"
            $table->string('peran', 100)->nullable(); // role yang dipakai saat kejadian (disimpan, bukan dihitung ulang)
            $table->string('aksi', 30); // tambah, ubah, hapus, verifikasi, login, login_gagal
            $table->string('modul', 60);
            $table->string('objek', 200)->nullable(); // kode atau judul data; BUKAN nama pengunjung
            $table->string('kolom', 255)->nullable(); // nama kolom yang berubah, tanpa isinya
            $table->string('ip', 45)->nullable(); // hanya untuk peristiwa login
            $table->timestamp('created_at')->nullable()->index();
        });

        // Pengaturan sederhana (kunci => nilai); saat ini hanya lama penyimpanan log.
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->string('kunci', 60)->primary();
            $table->string('nilai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('log_aktivitas');
    }
};
