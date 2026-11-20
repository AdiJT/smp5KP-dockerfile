<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Prestasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAksesibilitasTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_publik_punya_tautan_lewati_ke_konten_dan_penanda_main(): void
    {
        foreach (['/', '/profil', '/guru-staf', '/berita', '/galeri', '/spmb', '/dokumen', '/kunjungan', '/lomba', '/kegiatan', '/reservasi', '/cek-status'] as $url) {
            $this->get($url)->assertOk()->assertSee('href="#konten"', false)->assertSee('<main id="konten">', false)
                ->assertSee('<html lang="id">', false)->assertSee('rel="canonical"', false)->assertSee('property="og:title"', false);
        }
    }

    public function test_deskripsi_berita_dan_prestasi_khusus_dan_halaman_privat_tidak_diindeks(): void
    {
        $b = Berita::create(['judul' => 'Juara Pramuka', 'slug' => 'juara-pramuka', 'kategori' => 'Kegiatan', 'ringkasan' => 'Regu putra juara satu tingkat kota.', 'isi' => 'Isi panjang', 'tanggal' => today(), 'status' => 'terbit']);
        $p = Prestasi::create(['nama_prestasi' => 'Olimpiade IPA', 'peraih' => 'Maria', 'tingkat' => 'kota', 'tahun' => 2026, 'deskripsi' => 'Medali emas bidang IPA.']);

        $this->get(route('berita.show', $b))->assertOk()->assertSee('<meta name="description" content="Regu putra juara satu tingkat kota.">', false);
        $this->get(route('prestasi.show', $p))->assertOk()->assertSee('content="Medali emas bidang IPA."', false);
        $this->get('/')->assertDontSee('name="robots"', false);
        $this->get('/cek-status')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get('/login')->assertSee('noindex', false);
    }

    public function test_robots_txt_menutup_area_privat_dan_menunjuk_sitemap(): void
    {
        $r = $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')->getContent();

        foreach (['Disallow: /admin', 'Disallow: /login', 'Disallow: /cek-status', 'Disallow: /pengajuan', 'Disallow: /reservasi/surat'] as $baris) {
            $this->assertStringContainsString($baris, $r);
        }
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $r);
    }

    public function test_sitemap_memuat_halaman_dan_berita_terbit_tanpa_draf(): void
    {
        $terbit = Berita::create(['judul' => 'Terbit', 'slug' => 'terbit', 'kategori' => 'Kegiatan', 'isi' => 'x', 'tanggal' => today(), 'status' => 'terbit']);
        Berita::create(['judul' => 'Draf Rahasia', 'slug' => 'draf-rahasia', 'kategori' => 'Kegiatan', 'isi' => 'x', 'tanggal' => today(), 'status' => 'draf']);

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();

        $this->assertTrue((new \DOMDocument)->loadXML($xml), 'sitemap bukan XML yang valid');
        $this->assertStringContainsString(route('beranda'), $xml);
        $this->assertStringContainsString(route('spmb'), $xml);
        $this->assertStringContainsString(route('berita.show', $terbit), $xml);
        $this->assertStringNotContainsString('draf-rahasia', $xml);
        $this->assertStringNotContainsString('/admin', $xml);
        $this->assertStringNotContainsString('cek-status', $xml);
    }

    public function test_tidak_ada_lagi_sisa_vite_tailwind(): void
    {
        foreach (['package.json', 'vite.config.js', 'tailwind.config.js', 'postcss.config.js', 'resources/css/app.css', 'resources/js/app.js'] as $f) {
            $this->assertFileDoesNotExist(base_path($f));
        }
    }
}
