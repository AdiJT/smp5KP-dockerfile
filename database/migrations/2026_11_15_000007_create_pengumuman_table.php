<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string("judul");
            $table->string("slug")->unique();
            $table->longText("isi");
            $table->string("tautan")->nullable(); // mis. portal SPMB Dinas
            $table->boolean("is_spmb")->default(false);
            $table->timestamp("terbit_at")->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
