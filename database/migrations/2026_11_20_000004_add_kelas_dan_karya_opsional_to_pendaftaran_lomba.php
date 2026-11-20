<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran_lomba', function (Blueprint $table) {
            $table->string('kelas', 20)->nullable()->after('asal_instansi');
            // Karya dimatikan lewat saklar config('smpn5.karya_lomba'), jadi berkas boleh kosong.
            $table->string('file_karya')->nullable()->change();
            $table->string('nama_file_asli')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran_lomba', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });
    }
};
