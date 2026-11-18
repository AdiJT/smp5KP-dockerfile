<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->nullable()->unique()->after('name');
            $table->json('peran')->nullable()->after('password'); // daftar role, mis. ["berita","galeri"]
            $table->boolean('aktif')->default(true)->after('peran');
        });

        // Akun yang sudah ada tetap berakses penuh seperti sebelumnya (operator).
        // Akun pertama mendapat username "operator"; operator bisa mengubahnya di Kelola Akun.
        foreach (DB::table('users')->orderBy('id')->pluck('id') as $i => $id) {
            DB::table('users')->where('id', $id)->update([
                'username' => $i === 0 ? 'operator' : 'operator'.$id,
                'peran' => json_encode(['operator']),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'peran', 'aktif']);
        });
    }
};
