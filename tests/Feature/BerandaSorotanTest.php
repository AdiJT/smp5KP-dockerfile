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

    public function test_layanan_online_memakai_data_nyata_dan_keterangan_cadangan_bila_kosong(): void
    {
        // Kosong: keterangan cadangan, tautan tetap ada, tidak ada kartu berikon.
        $this->get('/')->assertOk()->assertSee('Urus keperluan sekolah dari HP, tanpa antre.')
            ->assertSee('Belum ada lomba yang dibuka.')->assertSee('Belum ada kegiatan terjadwal.')->assertSee('Pinjam ruang atau barang milik sekolah.')
            ->assertSee('href="'.route('kunjungan.create').'"', false)->assertSee('href="'.route('cek-status').'"', false)
            ->assertDontSee('icon-tile', false)->assertDontSee('service-card', false);

        \App\Models\Lomba::create(['nama_lomba' => 'Lomba Dekat', 'kategori' => 'akademik', 'tanggal_buka' => today()->subDay(), 'deadline' => today()->addDays(3)]);
        \App\Models\Lomba::create(['nama_lomba' => 'Lomba Jauh', 'kategori' => 'akademik', 'tanggal_buka' => today()->subDay(), 'deadline' => today()->addDays(30)]);
        \App\Models\Lomba::create(['nama_lomba' => 'Lomba Tutup', 'kategori' => 'akademik', 'tanggal_buka' => today()->subDays(9), 'deadline' => today()->subDay()]);
        \App\Models\Kegiatan::create(['nama_kegiatan' => 'Class Meeting Uji', 'tanggal' => today()->addDays(5), 'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'lokasi' => 'Aula', 'kuota' => 3]);
        \App\Models\Kegiatan::create(['nama_kegiatan' => 'Sudah Lewat', 'tanggal' => today()->subDay(), 'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'lokasi' => 'Aula', 'kuota' => 3]);
        foreach (['Proyektor Uji', 'Aula Uji', 'Kursi Uji', 'Mikrofon Uji'] as $nama) {
            \App\Models\Sarana::create(['nama_sarana' => $nama, 'kategori' => 'alat', 'kapasitas' => 1, 'status' => 'tersedia']);
        }
        \App\Models\Sarana::create(['nama_sarana' => 'Rusak Uji', 'kategori' => 'alat', 'kapasitas' => 1, 'status' => 'perbaikan']);

        $halaman = $this->get('/')->assertOk()
            ->assertSee('2 lomba sedang dibuka, terdekat tutup '.today()->addDays(3)->translatedFormat('j M'))
            ->assertSee('Class Meeting Uji, '.today()->addDays(5)->translatedFormat('j M'))->assertSee('sisa 3 kuota')
            ->assertSee('Pinjam Aula Uji, Kursi Uji, Mikrofon Uji, dan lainnya.')
            ->assertDontSee('Sudah Lewat')->assertDontSee('Rusak Uji')->assertDontSee('Belum ada lomba yang dibuka.');

        // Kuota penuh ditulis penuh.
        $kegiatan = \App\Models\Kegiatan::where('nama_kegiatan', 'Class Meeting Uji')->first();
        foreach (range(1, 3) as $n) {
            $p = \App\Models\PendaftaranKegiatan::create(['kegiatan_id' => $kegiatan->id, 'nama' => 'P'.$n, 'no_hp' => '0812000000'.$n, 'setuju_data' => true]);
            $p->forceFill(['status' => 'dikonfirmasi'])->save();
        }
        $this->get('/')->assertSee('kuota penuh')->assertDontSee('sisa 3 kuota');

        // Kalimat sarana: tanpa "dan lainnya" bila memang tidak lebih dari tiga.
        \App\Models\Sarana::whereIn('nama_sarana', ['Proyektor Uji', 'Mikrofon Uji'])->delete();
        $this->get('/')->assertSee('Pinjam Aula Uji dan Kursi Uji.')->assertDontSee('dan lainnya');
        \App\Models\Sarana::where('nama_sarana', 'Kursi Uji')->delete();
        $this->get('/')->assertSee('Pinjam Aula Uji.');
    }
}
