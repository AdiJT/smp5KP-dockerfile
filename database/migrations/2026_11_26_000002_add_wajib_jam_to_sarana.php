<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sarana', function (Blueprint $table) {
            $table->boolean('wajib_jam')->default(false); // true = pemohon wajib mengisi jam pemakaian (biasanya ruang)
        });
    }

    public function down(): void
    {
        Schema::table('sarana', function (Blueprint $table) {
            $table->dropColumn('wajib_jam');
        });
    }
};
