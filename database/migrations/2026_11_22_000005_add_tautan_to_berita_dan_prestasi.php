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
                $table->string('tautan', 500)->nullable(); // tautan terkait (mis. video/sumber berita), tombol di halaman detail
            });
        }
    }

    public function down(): void
    {
        foreach (['berita', 'prestasi'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->dropColumn('tautan');
            });
        }
    }
};
