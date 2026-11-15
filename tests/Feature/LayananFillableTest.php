<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\PendaftaranKegiatan;
use App\Models\PendaftaranLomba;
use App\Models\ReservasiSarana;
use Tests\TestCase;

class LayananFillableTest extends TestCase
{
    /** Pengunjung tidak boleh mengisi status/kode/juara lewat form (mass assignment). */
    public function test_kolom_admin_tidak_bisa_diisi_massal(): void
    {
        foreach ([Kunjungan::class, PendaftaranLomba::class, PendaftaranKegiatan::class, ReservasiSarana::class] as $model) {
            $m = new $model(['status' => 'disetujui', 'kode_unik' => 'X', 'juara' => '1', 'catatan_admin' => 'x', 'diverifikasi_oleh' => 1]);

            foreach (['status', 'kode_unik', 'juara', 'catatan_admin', 'diverifikasi_oleh'] as $kolom) {
                $this->assertNull($m->{$kolom}, "$model::$kolom bisa diisi massal");
            }
        }
    }
}
