<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            // Opsional: foto/scan surat resmi. Disimpan di storage/app/private dengan nama acak.
            $table->string('file_surat')->nullable()->after('keperluan');
            $table->string('nama_file_surat')->nullable()->after('file_surat');
        });
    }

    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->dropColumn(['file_surat', 'nama_file_surat']);
        });
    }
};
