<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Konten publik (yang memang tampil di web) agar langsung muncul di server baru.
 * Repo ini publik: JANGAN menambah tabel akun, pengajuan, riwayat, atau log.
 * Perbarui data/konten-awal.json dari database laptop:
 *   php artisan tinker --execute="Database\Seeders\KontenAwalSeeder::ekspor()"
 */
class KontenAwalSeeder extends Seeder
{
    /** tabel => kolom yang TIDAK boleh keluar dari database. */
    private const TABEL = [
        'profil_sekolah' => [], 'guru_staf' => ['nip'], 'berita' => ['user_id'], 'prestasi' => [], 'galeri' => [],
        'dokumen' => [], 'pengumuman' => [], 'slide_beranda' => [], 'spmb' => [], 'jadwal_spmb' => [],
        'kegiatan' => [], 'lomba' => [], 'sarana' => [], 'pengaturan' => [],
    ];

    public function run(): void
    {
        $data = json_decode(File::get(self::berkas()), true, flags: JSON_THROW_ON_ERROR);

        foreach (array_keys(self::TABEL) as $tabel) {
            // Hanya mengisi tabel yang masih kosong, agar data di server tidak tertimpa atau berganda.
            if (DB::table($tabel)->doesntExist()) {
                foreach (array_chunk($data[$tabel] ?? [], 50) as $baris) {
                    DB::table($tabel)->insert($baris);
                }
            }
        }
    }

    public static function ekspor(): void
    {
        $data = [];
        foreach (self::TABEL as $tabel => $rahasia) {
            $q = DB::table($tabel);
            if ($tabel === 'pengaturan') {
                $q->where('kunci', 'teks_berjalan'); // pengaturan lain hanya urusan admin
            }
            $data[$tabel] = $q->get()->map(fn ($b) => array_diff_key((array) $b, array_flip($rahasia)))->all();
        }
        File::ensureDirectoryExists(dirname(self::berkas()));
        File::put(self::berkas(), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n");
    }

    private static function berkas(): string
    {
        return database_path('seeders/data/konten-awal.json');
    }
}
