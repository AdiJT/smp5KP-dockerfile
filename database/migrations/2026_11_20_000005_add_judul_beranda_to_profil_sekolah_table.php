<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            $table->string('judul_beranda', 150)->nullable(); // judul besar di bagian atas beranda
            $table->string('teks_beranda', 300)->nullable();  // kalimat di bawah judul
        });
    }

    public function down(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            $table->dropColumn(['judul_beranda', 'teks_beranda']);
        });
    }
};
