<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['berita', 'prestasi'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->boolean('tampil_galeri')->default(false); // fotonya ikut tampil di halaman Galeri (tertaut ke berita/prestasi ini)
            });
        }
    }

    public function down(): void
    {
        foreach (['berita', 'prestasi'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->dropColumn('tampil_galeri');
            });
        }
    }
};
