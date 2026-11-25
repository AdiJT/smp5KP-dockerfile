<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->string('email', 150)->nullable(); // tujuan pengingat pengembalian (kosong pada pengajuan lama)
            $table->timestamp('diingatkan_pada')->nullable(); // kapan email pengingat terkirim; mencegah kirim dua kali
        });
    }

    public function down(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->dropColumn(['email', 'diingatkan_pada']);
        });
    }
};
