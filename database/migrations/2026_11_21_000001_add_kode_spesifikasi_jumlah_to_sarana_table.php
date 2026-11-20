<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sarana', function (Blueprint $table) {
            $table->string('kode_barang', 50)->nullable()->unique()->after('nama_sarana'); // dicetak di surat peminjaman
            $table->string('spesifikasi')->nullable()->after('kategori');
            $table->unsignedInteger('jumlah')->default(1)->after('kapasitas'); // stok yang bisa dipinjam
        });
    }

    public function down(): void
    {
        Schema::table('sarana', function (Blueprint $table) {
            $table->dropUnique(['kode_barang']);
            $table->dropColumn(['kode_barang', 'spesifikasi', 'jumlah']);
        });
    }
};
