<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->string('asal_peminjam', 10)->nullable()->after('nama'); // internal / eksternal; kosong = data lama
            $table->dateTime('surat_diparaf_pada')->nullable();
        });

        // Yang sudah disetujui sebelum aturan ini dianggap sudah diparaf, supaya tidak ikut dibatalkan otomatis.
        DB::table('reservasi_sarana')->where('status', 'disetujui')->update(['surat_diparaf_pada' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->dropColumn(['asal_peminjam', 'surat_diparaf_pada']);
        });
    }
};
