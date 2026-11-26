<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Form peminjaman kini memisahkan Barang dan Sarana: jam wajib untuk semua sarana (ruang), tidak perlu penanda per sarana.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sarana', function (Blueprint $table) {
            $table->dropColumn('wajib_jam');
        });
    }

    public function down(): void
    {
        Schema::table('sarana', function (Blueprint $table) {
            $table->boolean('wajib_jam')->default(false);
        });
    }
};
