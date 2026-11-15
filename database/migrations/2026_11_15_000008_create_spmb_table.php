<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spmb', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_ajaran', 9)->unique(); // 2027/2028
            $table->string('status')->default('segera'); // segera, dibuka, ditutup
            $table->unsignedInteger('kuota')->nullable();
            $table->string('link_portal')->nullable();
            $table->text('persyaratan')->nullable(); // satu baris satu syarat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spmb');
    }
};
