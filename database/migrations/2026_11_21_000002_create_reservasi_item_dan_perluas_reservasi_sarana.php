<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Satu pengajuan boleh meminjam beberapa sarana/barang (maks 5): sarana pindah dari kolom sarana_id
 * ke tabel reservasi_item. Tambah jabatan peminjam dan tanggal pengembalian (untuk surat peminjaman);
 * jam menjadi opsional karena peminjaman barang tidak selalu punya jam.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi_sarana')->cascadeOnDelete();
            $table->foreignId('sarana_id')->constrained('sarana')->restrictOnDelete(); // sarana tidak bisa dihapus selama pernah dipinjam
            $table->unsignedInteger('jumlah')->default(1);
        });

        // Data lama: satu pengajuan = satu sarana, jumlah 1.
        foreach (DB::table('reservasi_sarana')->get(['id', 'sarana_id']) as $r) {
            DB::table('reservasi_item')->insert(['reservasi_id' => $r->id, 'sarana_id' => $r->sarana_id, 'jumlah' => 1]);
        }

        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sarana_id');
        });

        Schema::table('reservasi_sarana', function (Blueprint $table) {
            $table->string('jabatan', 100)->nullable()->after('nama');
            $table->date('tanggal_kembali')->nullable()->after('tanggal');
            $table->time('jam_mulai')->nullable()->change();
            $table->time('jam_selesai')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Tidak dibalik: satu pengajuan kini bisa berisi beberapa sarana.
    }
};
