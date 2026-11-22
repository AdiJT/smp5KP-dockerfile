<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\GuruStaf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuruGaleriTest extends TestCase
{
    use RefreshDatabase;

    /** PNG 1x1 asli (tanpa ekstensi GD). */
    private function png(string $nama, int $tambahan = 0): UploadedFile
    {
        $isi = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4nGP4z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($nama, $isi.str_repeat("\0", $tambahan));
    }

    private function guru(array $ubah = []): array
    {
        return array_merge(['nama_guru' => 'Andreas K. Bau, S.Pd.', 'kategori' => 'guru', 'jabatan' => 'Guru Matematika', 'nip' => '19770909 200312 1 003', 'aktif' => '1'], $ubah);
    }

    public function test_admin_wajib_login(): void
    {
        $this->get('/admin/guru')->assertRedirect('/login');
        $this->post('/admin/guru', $this->guru())->assertRedirect('/login');
        $this->get('/admin/galeri')->assertRedirect('/login');
        $this->post('/admin/galeri', ['judul' => 'x', 'kategori' => 'Kegiatan', 'foto' => $this->png('a.png')])->assertRedirect('/login');
        $this->assertDatabaseCount('guru_staf', 0);
        $this->assertDatabaseCount('galeri', 0);
    }

    public function test_admin_menambah_guru_dengan_foto(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post('/admin/guru', $this->guru(['foto' => $this->png('guru.png')]))
            ->assertRedirect('/admin/guru');

        $g = GuruStaf::firstOrFail();
        $this->assertTrue($g->aktif);
        Storage::disk('public')->assertExists($g->foto);
    }

    public function test_foto_guru_selain_gambar_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/guru', $this->guru(['foto' => UploadedFile::fake()->create('x.php', 5, 'text/x-php')]))
            ->assertSessionHasErrors('foto');
    }

    public function test_publik_hanya_menampilkan_guru_aktif_tanpa_nip(): void
    {
        GuruStaf::create($this->guru(['nama_guru' => 'Guru Tampil']));
        GuruStaf::create($this->guru(['nama_guru' => 'Guru Nonaktif', 'aktif' => false]));

        $this->get('/guru-staf')->assertOk()
            ->assertSee('Guru Tampil')->assertDontSee('Guru Nonaktif')
            ->assertDontSee('19770909'); // NIP hanya untuk admin
    }

    public function test_urutan_publik_pimpinan_lalu_guru_lalu_staf(): void
    {
        GuruStaf::create($this->guru(['nama_guru' => 'Aaa Staf', 'kategori' => 'staf']));
        GuruStaf::create($this->guru(['nama_guru' => 'Bbb Pimpinan', 'kategori' => 'pimpinan']));
        GuruStaf::create($this->guru(['nama_guru' => 'Ccc Guru', 'kategori' => 'guru']));

        $this->get('/guru-staf')->assertSeeInOrder(['Bbb Pimpinan', 'Ccc Guru', 'Aaa Staf']);
    }

    public function test_hapus_guru_membersihkan_foto(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $this->actingAs($admin)->post('/admin/guru', $this->guru(['foto' => $this->png('guru.png')]));
        $g = GuruStaf::firstOrFail();

        $this->actingAs($admin)->delete("/admin/guru/{$g->id}");

        Storage::disk('public')->assertMissing($g->foto);
        $this->assertDatabaseCount('guru_staf', 0);
    }

    public function test_galeri_wajib_foto_saat_unggah_baru(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/galeri', ['judul' => 'Tanpa foto', 'kategori' => 'Fasilitas'])
            ->assertSessionHasErrors('foto');
    }

    public function test_galeri_kategori_tidak_dikenal_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/galeri', ['judul' => 'x', 'kategori' => 'Lain', 'foto' => $this->png('a.png')])
            ->assertSessionHasErrors('kategori');
    }

    public function test_galeri_unggah_filter_edit_dan_hapus(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/galeri', ['judul' => 'Perpustakaan', 'kategori' => 'Fasilitas', 'foto' => $this->png('a.png')])
            ->assertRedirect('/admin/galeri');
        $this->actingAs($admin)->post('/admin/galeri', ['judul' => 'Upacara', 'kategori' => 'Kegiatan', 'foto' => $this->png('b.png')]);

        $this->get('/galeri')->assertSee('Perpustakaan')->assertSee('Upacara');
        $this->get('/galeri?kategori=Fasilitas')->assertSee('Perpustakaan')->assertDontSee('Upacara');

        $g = Galeri::where('judul', 'Perpustakaan')->firstOrFail();
        $lama = $g->foto;
        $this->actingAs($admin)->put("/admin/galeri/{$g->id}", ['judul' => 'Perpustakaan Baru', 'kategori' => 'Fasilitas', 'foto' => $this->png('c.png', 10)]);
        $g->refresh();
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($g->foto);

        $this->actingAs($admin)->delete("/admin/galeri/{$g->id}");
        Storage::disk('public')->assertMissing($g->foto);
    }

    public function test_halaman_admin_tampil(): void
    {
        $admin = User::factory()->create();
        $g = GuruStaf::create($this->guru());

        $this->actingAs($admin)->get('/admin/guru')->assertOk()->assertSee($g->nama_guru);
        $this->actingAs($admin)->get('/admin/guru/create')->assertOk();
        $this->actingAs($admin)->get("/admin/guru/{$g->id}/edit")->assertOk();
        $this->actingAs($admin)->get('/admin/galeri')->assertOk();
        $this->actingAs($admin)->get('/admin/galeri/create')->assertOk();
    }

    public function test_foto_berita_dan_prestasi_yang_dicentang_masuk_galeri_dan_tertaut_ke_sumbernya(): void
    {
        $berita = fn (array $u) => \App\Models\Berita::create($u + ['judul' => 'Berita Uji', 'slug' => 'berita-uji-'.uniqid(), 'kategori' => 'Kegiatan', 'isi' => 'Isi', 'tanggal' => '2026-11-10', 'status' => 'terbit', 'gambar' => 'berita/a.png', 'tampil_galeri' => true]);
        $kegiatan = $berita(['judul' => 'Pramuka Uji']);
        $juara = $berita(['judul' => 'Juara Berita Uji', 'kategori' => 'Prestasi']);
        $berita(['judul' => 'Tidak Dicentang', 'tampil_galeri' => false]);
        $berita(['judul' => 'Masih Draf', 'status' => 'draf']);
        $berita(['judul' => 'Tanpa Gambar', 'gambar' => null]);
        $berita(['judul' => 'Pengumuman Uji', 'kategori' => 'Pengumuman']);
        $prestasi = \App\Models\Prestasi::create(['nama_prestasi' => 'Juara Lomba Uji', 'peraih' => 'Tim', 'tingkat' => 'kota', 'tahun' => 2026, 'foto' => 'prestasi/b.png', 'tampil_galeri' => true]);
        \App\Models\Prestasi::create(['nama_prestasi' => 'Prestasi Tanpa Foto', 'peraih' => 'Tim', 'tingkat' => 'kota', 'tahun' => 2026, 'tampil_galeri' => true]);
        \App\Models\Prestasi::create(['nama_prestasi' => 'Prestasi Tidak Dicentang', 'peraih' => 'Tim', 'tingkat' => 'kota', 'tahun' => 2026, 'foto' => 'prestasi/c.png']);

        $semua = $this->get('/galeri')->assertOk()
            ->assertSee('Pramuka Uji')->assertSee('Juara Berita Uji')->assertSee('Juara Lomba Uji')->assertSee('Pengumuman Uji')
            ->assertDontSee('Tidak Dicentang')->assertDontSee('Masih Draf')->assertDontSee('Tanpa Gambar')->assertDontSee('Prestasi Tanpa Foto')->assertDontSee('Prestasi Tidak Dicentang');
        // klik foto = ke sumbernya
        $semua->assertSee('href="'.route('berita.show', $kegiatan).'"', false)->assertSee('href="'.route('prestasi.show', $prestasi).'"', false);

        // kategori: berita Prestasi dan prestasi di Prestasi; berita Kegiatan dan Pengumuman di Kegiatan
        $this->get('/galeri?kategori=Prestasi')->assertSee('Juara Berita Uji')->assertSee('Juara Lomba Uji')->assertDontSee('Pramuka Uji')->assertDontSee('Pengumuman Uji');
        $this->get('/galeri?kategori=Kegiatan')->assertSee('Pramuka Uji')->assertSee('Pengumuman Uji')->assertDontSee('Juara Berita Uji')->assertDontSee('Juara Lomba Uji');
        $this->get('/galeri?kategori=Fasilitas')->assertSee('Belum ada foto');
    }

    public function test_kotak_centang_galeri_tersimpan_dari_form_berita_dan_prestasi(): void
    {
        $op = \App\Models\User::factory()->create(['peran' => ['berita']]);
        $this->actingAs($op)->post('/admin/berita', ['judul' => 'B', 'kategori' => 'Kegiatan', 'isi' => 'i', 'tanggal' => '2026-11-10', 'status' => 'terbit', 'tampil_galeri' => '1'])->assertSessionHasNoErrors();
        $this->assertTrue(\App\Models\Berita::firstOrFail()->tampil_galeri);
        $this->actingAs($op)->post('/admin/prestasi', ['nama_prestasi' => 'P', 'peraih' => 'T', 'tingkat' => 'kota', 'tahun' => 2026])->assertSessionHasNoErrors();
        $this->assertFalse(\App\Models\Prestasi::firstOrFail()->tampil_galeri);
        $this->actingAs($op)->get('/admin/berita/create')->assertSee('Tampilkan <strong>fotonya</strong> di Galeri', false);
    }
}
