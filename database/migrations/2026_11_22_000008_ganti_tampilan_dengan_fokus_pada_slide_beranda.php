<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Bingkai slide tetap 16:9. fokus_x/fokus_y (0-100, persen) = bagian foto yang tampil, diatur dengan menggeser foto di admin.
    public function up(): void
    {
        Schema::table('slide_beranda', function (Blueprint $table) {
            $table->dropColumn('tampilan');
            $table->unsignedTinyInteger('fokus_x')->default(50);
            $table->unsignedTinyInteger('fokus_y')->default(50);
        });
    }

    public function down(): void
    {
        Schema::table('slide_beranda', function (Blueprint $table) {
            $table->dropColumn(['fokus_x', 'fokus_y']);
            $table->string('tampilan', 10)->default('utuh');
        });
    }
};
