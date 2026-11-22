<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->timestamp('dikembalikan_pada')->nullable(); // diisi admin saat barang/sarana sudah kembali
        });
    }

    public function down(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->dropColumn('dikembalikan_pada');
        });
    }
};
