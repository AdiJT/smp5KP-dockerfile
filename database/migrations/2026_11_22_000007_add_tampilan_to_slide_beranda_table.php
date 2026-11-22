<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('slide_beranda', function (Blueprint $table) {
            $table->string('tampilan', 10)->default('utuh'); // utuh | tengah | atas | bawah | kiri | kanan
        });
    }

    public function down(): void
    {
        Schema::table('slide_beranda', function (Blueprint $table) {
            $table->dropColumn('tampilan');
        });
    }
};
