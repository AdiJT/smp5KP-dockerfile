<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\GuruStaf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrototipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_layanan_ditandai_prototipe_dan_halaman_cms_tidak(): void
    {
        foreach (['/kunjungan', '/lomba', '/reservasi', '/kegiatan', '/cek-status'] as $uri) {
            $this->get($uri)->assertOk()->assertSee('Prototipe tampilan');
        }
        foreach (['/', '/berita', '/profil', '/spmb', '/dokumen', '/guru-staf', '/galeri'] as $uri) {
            $this->get($uri)->assertOk()->assertDontSee('Prototipe tampilan');
        }

        $admin = User::factory()->create();
        foreach (['/admin/kunjungan', '/admin/lomba', '/admin/reservasi', '/admin/sarana', '/admin/kegiatan', '/admin/akun'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk()->assertSee('Prototipe tampilan');
        }
        foreach (['/admin', '/admin/berita', '/admin/guru', '/admin/profil'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk()->assertDontSee('Prototipe tampilan');
        }
    }

    public function test_dashboard_memakai_data_asli_bukan_angka_contoh(): void
    {
        $kosong = $this->actingAs(User::factory()->create())->get('/admin');
        $kosong->assertOk()->assertDontSee('Kunjungan Menunggu')->assertSee('Belum ada berita.');

        Berita::create(['judul' => 'Berita Uji Dashboard', 'slug' => 'uji', 'kategori' => 'Kegiatan', 'isi' => 'x', 'tanggal' => today(), 'status' => 'terbit']);
        GuruStaf::create(['nama_guru' => 'A', 'kategori' => 'guru', 'jabatan' => 'Guru', 'aktif' => true]);
        GuruStaf::create(['nama_guru' => 'B', 'kategori' => 'guru', 'jabatan' => 'Guru', 'aktif' => false]);

        $this->get('/admin')->assertSee('Berita Uji Dashboard')
            ->assertSeeInOrder(['stat-num">1<', 'Berita Terbit'])
            ->assertSeeInOrder(['stat-num">1<', 'Guru &amp; Staf Aktif'], false);
    }

    public function test_beranda_tidak_menampilkan_kalender_fiktif(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Class Meeting')->assertDontSee('Hari Guru');
    }
}
