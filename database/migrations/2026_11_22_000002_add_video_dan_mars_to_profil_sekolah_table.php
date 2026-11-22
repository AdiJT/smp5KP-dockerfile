<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            $table->string('youtube_url', 500)->nullable(); // video/playlist YouTube; kosong = video terbaru kanal sekolah
            $table->string('mars_audio')->nullable();       // berkas MP3 Mars sekolah (disk public)
        });
    }

    public function down(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            $table->dropColumn(['youtube_url', 'mars_audio']);
        });
    }
};
