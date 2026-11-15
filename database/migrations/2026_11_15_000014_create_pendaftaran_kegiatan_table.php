<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->unique();
            $table->foreignId("kegiatan_id")->constrained("kegiatan")->cascadeOnDelete();
            $table->string("nama");
            $table->string("asal_instansi")->nullable();
            $table->string("no_hp");
            $table->string("status")->default("menunggu"); // menunggu, dikonfirmasi, ditolak
            $table->text("catatan_admin")->nullable();
            $table->boolean("setuju_data_pribadi");
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_kegiatan');
    }
};
