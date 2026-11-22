<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Satu tautan per baris, maksimal 3 video.
    public function up(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            $table->text('youtube_url')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            $table->string('youtube_url', 500)->nullable()->change();
        });
    }
};
