<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaSorotanTest extends TestCase
{
    use RefreshDatabase;

    private function berita(array $ubah = []): array
    {
        return array_merge(['judul' => 'Berita Biasa', 'kategori' => 'Kegiatan', 'isi' => 'Isi', 'tanggal' => today()->toDateString(), 'status' => 'terbit'], $ubah);
    }

    public function test_beranda_tanpa_sorotan_tidak_menampilkan_bagian_sorotan(): void
    {
        $this->actingAs(User::factory()->peran('berita')->create())->post('/admin/berita', $this->berita());

        $this->get('/')->assertOk()->assertDontSee('id="sorotan"', false);
    }

    public function test_pengelola_berita_menandai_sorotan_dan_tampil_di_beranda(): void
    {
        $humas = User::factory()->peran('berita')->create();

        $this->actingAs($humas)->post('/admin/berita', $this->berita(['judul' => 'Penting Dibaca Dulu', 'sorotan' => '1']))->assertSessionHasNoErrors();
        $this->actingAs($humas)->post('/admin/berita', $this->berita(['judul' => 'Berita Lain']));

        $this->assertTrue(Berita::where('judul', 'Penting Dibaca Dulu')->first()->sorotan);
        $this->assertFalse(Berita::where('judul', 'Berita Lain')->first()->sorotan);
        $html = $this->get('/')->assertOk()->assertSee('id="sorotan"', false)->getContent();
        $this->assertLessThan(strpos($html, 'class="hero"'), strpos($html, 'Penting Dibaca Dulu'), 'sorotan harus di atas hero');
    }

    public function test_sorotan_draf_tidak_tampil_dan_maksimal_tiga(): void
    {
        $humas = User::factory()->peran('berita')->create();
        $this->actingAs($humas)->post('/admin/berita', $this->berita(['judul' => 'Sorotan Draf', 'status' => 'draf', 'sorotan' => '1']));
        foreach (['A', 'B', 'C', 'D'] as $i => $h) {
            $this->actingAs($humas)->post('/admin/berita', $this->berita(['judul' => "Sorotan $h", 'sorotan' => '1', 'tanggal' => today()->subDays($i)->toDateString()]));
        }

        $r = $this->get('/')->assertOk();
        $r->assertDontSee('Sorotan Draf');
        $r->assertSee('Sorotan A')->assertSee('Sorotan B')->assertSee('Sorotan C');
        $this->assertSame(3, substr_count(explode('class="hero"', $r->getContent())[0], 'news-card'));
    }

    public function test_role_lain_tidak_bisa_mengatur_sorotan(): void
    {
        $this->actingAs(User::factory()->peran('galeri')->create())->post('/admin/berita', $this->berita(['sorotan' => '1']))->assertForbidden();
    }

    public function test_logo_sekolah_hanya_ada_di_beranda(): void
    {
        $this->get('/')->assertOk()->assertSee('class="hero-logo"', false);
        $this->get('/profil')->assertOk()->assertDontSee('hero-logo');
    }

    public function test_footer_memuat_jejak_pengembang(): void
    {
        $this->get('/')->assertOk()->assertSee('Dikembangkan bersama Mahasiswa Program Studi Ilmu Komputer, Universitas Nusa Cendana')
            ->assertSee('name="author"', false)->assertSee('UPTD SMP Negeri 5 Kota Kupang');
    }

    public function test_berita_terbaru_tampil_di_atas_layanan_digital(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertLessThan(strpos($html, 'id="layanan"'), strpos($html, 'Berita Terbaru'));
        $this->assertLessThan(strpos($html, 'Berita Terbaru'), strpos($html, 'class="hero')); // judul/hero tetap paling atas
    }

    public function test_sambutan_panjang_diringkas_dengan_tombol_dan_yang_pendek_tidak(): void
    {
        $profil = \App\Models\ProfilSekolah::firstOrCreate([], ['nama_sekolah' => 'SMP Negeri 5 Kota Kupang']);

        $profil->update(['sambutan' => str_repeat('Selamat datang di sekolah kami. ', 12)]);
        $this->get('/')->assertSee('sambutan-ringkas', false)->assertSee('id="sambutanTombol"', false)->assertSee('Baca selengkapnya');

        $profil->update(['sambutan' => 'Selamat datang.']);
        $this->get('/')->assertDontSee('sambutan-ringkas', false)->assertDontSee('sambutanTombol');
    }

    public function test_prestasi_terbaru_tampil_di_beranda_setelah_berita_maksimal_tiga(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Prestasi Terbaru');

        foreach ([2024, 2025, 2026, 2023] as $i => $tahun) {
            \App\Models\Prestasi::create(['nama_prestasi' => "Juara Uji $tahun", 'peraih' => 'Tim '.$tahun, 'tingkat' => 'kota', 'tahun' => $tahun]);
        }

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['Berita Terbaru', 'Prestasi Terbaru', 'Juara Uji 2026', 'Juara Uji 2025', 'Juara Uji 2024'])
            ->assertDontSee('Juara Uji 2023')
            ->assertSee('Lihat semua prestasi');
    }

    public function test_layanan_di_beranda_berupa_empat_ubin_dengan_keterangan_tetap_tanpa_data_nyata(): void
    {
        // Keterangan tidak bergantung pada data: sama persis ada atau tidaknya lomba, kegiatan, dan sarana.
        $periksa = fn () => $this->get('/')->assertOk()
            ->assertSee('Ajukan layanan tanpa datang ke sekolah')
            ->assertSee('Pilih tanggal dan tujuan kunjungan ke sekolah.')
            ->assertSee('Daftarkan siswa untuk lomba yang dibuka sekolah.')
            ->assertSee('Pinjam aula, ruang, atau barang milik sekolah.')
            ->assertSee('Ikuti kegiatan sekolah, kuota peserta terbatas.')
            ->assertSee('href="'.route('kunjungan.create').'"', false)->assertSee('href="'.route('lomba.index').'"', false)
            ->assertSee('href="'.route('reservasi.index').'"', false)->assertSee('href="'.route('kegiatan.index').'"', false)
            ->assertSee('href="'.route('cek-status').'"', false)
            ->assertDontSee('icon-tile', false)->assertDontSee('service-card', false)->assertDontSee('Belum ada lomba yang dibuka');
        $periksa();

        \App\Models\Lomba::create(['nama_lomba' => 'Lomba Uji', 'kategori' => 'akademik', 'tanggal_buka' => today()->subDay(), 'deadline' => today()->addDays(3)]);
        \App\Models\Kegiatan::create(['nama_kegiatan' => 'Class Meeting Uji', 'tanggal' => today()->addDays(5), 'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'lokasi' => 'Aula', 'kuota' => 3]);
        \App\Models\Sarana::create(['nama_sarana' => 'Proyektor Uji', 'kategori' => 'alat', 'kapasitas' => 1, 'status' => 'tersedia']);
        $periksa()->assertDontSee('sedang dibuka')->assertDontSee('sisa 3 kuota')->assertDontSee('Proyektor Uji, ');
    }
}
