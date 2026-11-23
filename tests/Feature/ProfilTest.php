<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\ProfilSekolah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $ubah = []): array
    {
        return array_merge([
            'nama_sekolah' => 'SMP Negeri 5 Kota Kupang',
            'npsn' => '50300001',
            'akreditasi' => 'A',
            'nama_kepala_sekolah' => 'Ibu Kepala, M.Pd.',
            'sambutan' => 'Selamat datang di sekolah kami.',
            'sejarah' => "Berdiri tahun 1985.\n\nTerus berkembang.",
            'visi' => 'Unggul dan berakhlak.',
            'misi' => "Disiplin.\nBerprestasi.\n\nBerakhlak.",
            'alamat' => 'Jl. Contoh No. 1',
            'email' => 'sekolah@example.com',
        ], $ubah);
    }

    public function test_admin_wajib_login(): void
    {
        $this->get('/admin/profil')->assertRedirect('/login');
        $this->put('/admin/profil', $this->data())->assertRedirect('/login');
        $this->assertDatabaseCount('profil_sekolah', 0);
    }

    public function test_admin_menyimpan_profil_dan_tampil_di_publik(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put('/admin/profil', $this->data())->assertRedirect('/admin/profil');
        $this->actingAs($admin)->put('/admin/profil', $this->data(['visi' => 'Visi baru.'])); // simpan lagi = tetap satu baris

        $this->assertDatabaseCount('profil_sekolah', 1);

        $this->get('/profil')->assertOk()->assertSee('Berdiri tahun 1985.')->assertSee('Visi baru.')
            ->assertSeeInOrder(['Disiplin.', 'Berprestasi.', 'Berakhlak.']);
        $this->get('/')->assertOk()->assertSee('Akreditasi A')->assertSee('NPSN 50300001')->assertSee('Selamat datang di sekolah kami.');
        $this->get('/galeri')->assertSee('Jl. Contoh No. 1')->assertSee('sekolah@example.com'); // footer
    }

    public function test_halaman_publik_tidak_error_saat_profil_kosong(): void
    {
        $this->get('/profil')->assertOk()->assertSee('belum diisi', false);
        $this->get('/')->assertOk();
    }

    public function test_isi_profil_tidak_menjalankan_html(): void
    {
        ProfilSekolah::create($this->data(['sejarah' => '<script>alert(1)</script>', 'visi' => '<b>x</b>']));

        $this->get('/profil')->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('<b>x</b>', false);
    }

    public function test_email_tidak_valid_dan_gambar_salah_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->put('/admin/profil', $this->data(['email' => 'bukan-email', 'struktur_organisasi' => UploadedFile::fake()->create('x.php', 5, 'text/x-php')]))
            ->assertSessionHasErrors(['email', 'struktur_organisasi']);
    }

    public function test_upload_struktur_dan_fasilitas_tampil(): void
    {
        Storage::fake('public');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4nGP4z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg==');
        Galeri::create(['judul' => 'Perpustakaan Sekolah', 'kategori' => 'Fasilitas', 'foto' => 'galeri/a.png']);
        Galeri::create(['judul' => 'Upacara Bendera', 'kategori' => 'Kegiatan', 'foto' => 'galeri/b.png']);

        $this->actingAs(User::factory()->create())
            ->put('/admin/profil', $this->data(['struktur_organisasi' => UploadedFile::fake()->createWithContent('bagan.png', $png)]));

        $profil = ProfilSekolah::firstOrFail();
        Storage::disk('public')->assertExists($profil->struktur_organisasi);
        $this->get('/profil')->assertSee('Perpustakaan Sekolah')->assertDontSee('Upacara Bendera');
    }

    public function test_hapus_foto_profil_menghapus_file_dan_kolom(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $this->actingAs($op)->put('/admin/profil', $this->data(['foto_kepala_sekolah' => UploadedFile::fake()->createWithContent('k.png', $png)]));
        $path = ProfilSekolah::first()->foto_kepala_sekolah;
        Storage::disk('public')->assertExists($path);

        // Tanpa centang: foto tetap.
        $this->actingAs($op)->put('/admin/profil', $this->data());
        $this->assertSame($path, ProfilSekolah::first()->foto_kepala_sekolah);

        // Dicentang hapus: file dan kolom hilang, data lain tidak berubah.
        $this->actingAs($op)->put('/admin/profil', $this->data(['hapus' => ['foto_kepala_sekolah']]))->assertSessionHasNoErrors();
        $this->assertNull(ProfilSekolah::first()->foto_kepala_sekolah);
        Storage::disk('public')->assertMissing($path);
        $this->assertSame('SMP Negeri 5 Kota Kupang', ProfilSekolah::first()->nama_sekolah);

        // Kolom lain tidak boleh dihapus lewat parameter ini.
        $this->actingAs($op)->put('/admin/profil', $this->data(['hapus' => ['nama_sekolah']]))->assertSessionHasErrors('hapus.0');
    }

    public function test_foto_gedung_tampil_di_beranda_dan_bisa_dihapus(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        $this->get('/')->assertOk()->assertSee('Foto: Gedung sekolah');

        $this->actingAs($op)->put('/admin/profil', $this->data(['foto_gedung' => UploadedFile::fake()->createWithContent('gedung.png', $png)]))->assertSessionHasNoErrors();
        $path = ProfilSekolah::first()->foto_gedung;
        Storage::disk('public')->assertExists($path);
        $this->get('/')->assertOk()->assertSee($path)->assertDontSee('Foto: Gedung sekolah');

        $this->actingAs($op)->put('/admin/profil', $this->data(['hapus' => ['foto_gedung']]));
        $this->assertNull(ProfilSekolah::first()->foto_gedung);
        Storage::disk('public')->assertMissing($path);
        $this->get('/')->assertSee('Foto: Gedung sekolah');
    }

    public function test_foto_latar_beranda_dipakai_dengan_penggelap_dan_bisa_dihapus(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        $this->get('/')->assertOk()->assertDontSee('hero-foto');

        $this->actingAs($op)->put('/admin/profil', $this->data(['foto_latar' => UploadedFile::fake()->createWithContent('latar.png', $png)]))->assertSessionHasNoErrors();
        $path = ProfilSekolah::first()->foto_latar;
        $this->get('/')->assertOk()->assertSee('hero-foto')->assertSee($path);

        $this->actingAs($op)->put('/admin/profil', $this->data(['hapus' => ['foto_latar']]));
        $this->assertNull(ProfilSekolah::first()->foto_latar);
        Storage::disk('public')->assertMissing($path);
        $this->get('/')->assertDontSee('hero-foto');
    }

    public function test_foto_latar_juga_dipakai_di_halaman_lain(): void
    {
        $this->get('/profil')->assertOk()->assertDontSee('punya-latar');

        ProfilSekolah::firstOrCreate([])->update(['foto_latar' => 'profil/latar.png']);

        foreach (['/profil', '/berita', '/galeri', '/spmb', '/guru-staf', '/dokumen', '/kunjungan', '/reservasi', '/cek-status'] as $url) {
            $this->get($url)->assertOk()->assertSee('punya-latar')->assertSee('profil/latar.png');
        }
    }

    public function test_judul_dan_kalimat_beranda_bisa_diubah_dan_kosong_kembali_ke_bawaan(): void
    {
        $op = User::factory()->create();
        $this->get('/')->assertOk()->assertSee(ProfilSekolah::JUDUL_BERANDA_BAWAAN)->assertSee(ProfilSekolah::TEKS_BERANDA_BAWAAN);

        $this->actingAs($op)->put('/admin/profil', $this->data(['judul_beranda' => 'Unggul dan Berakhlak', 'teks_beranda' => 'Selamat datang <b>di</b> sekolah kami.']))->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Unggul dan Berakhlak')->assertDontSee(ProfilSekolah::JUDUL_BERANDA_BAWAAN)
            ->assertSee('Selamat datang &lt;b&gt;di&lt;/b&gt; sekolah kami.', false);

        $this->actingAs($op)->put('/admin/profil', $this->data(['judul_beranda' => '', 'teks_beranda' => '']));
        $this->get('/')->assertSee(ProfilSekolah::JUDUL_BERANDA_BAWAAN);

        $this->actingAs($op)->put('/admin/profil', $this->data(['judul_beranda' => str_repeat('a', 151)]))->assertSessionHasErrors('judul_beranda');
    }

    public function test_peta_tampil_di_beranda_dan_profil_dengan_pencarian_bawaan(): void
    {
        ProfilSekolah::create(['nama_sekolah' => 'SMP Negeri 5 Kota Kupang', 'alamat' => 'Jl. Frans Seda, Kelapa Lima']);

        foreach (['/', '/profil'] as $url) {
            $this->get($url)->assertOk()->assertSee('id="lokasi"', false)->assertSee('Buka di Google Maps')
                ->assertSee('https://www.google.com/maps?q=SMP%20Negeri%205%20Kota%20Kupang%20Jl.%20Frans%20Seda%2C%20Kelapa%20Lima&amp;output=embed', false)
                ->assertSee('maps/search/?api=1&amp;query=SMP%20Negeri%205', false);
        }
    }

    public function test_tautan_peta_dari_admin_dipakai_dan_kode_iframe_diambil_src_nya(): void
    {
        $op = User::factory()->create();
        $src = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3000!2d123.6!3d-10.15';

        $this->actingAs($op)->put('/admin/profil', $this->data(['peta_embed' => '<iframe src="'.$src.'" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>']))->assertSessionHasNoErrors();
        $this->assertSame($src, ProfilSekolah::first()->peta_embed);
        $this->get('/')->assertSee($src, false);
        $this->get('/profil')->assertSee($src, false);

        $this->actingAs($op)->put('/admin/profil', $this->data(['peta_embed' => '']));
        $this->assertNull(ProfilSekolah::first()->peta_embed);
    }

    public function test_tautan_peta_selain_google_maps_ditolak(): void
    {
        $op = User::factory()->create();

        foreach (['http://www.google.com/maps/embed?pb=1', 'https://evil.example/maps/embed', 'javascript:alert(1)', 'https://www.google.com.evil.example/maps/', 'https://www.google.com/search?q=x'] as $salah) {
            $this->actingAs($op)->put('/admin/profil', $this->data(['peta_embed' => $salah]))->assertSessionHasErrors('peta_embed');
        }
        $this->assertNull(ProfilSekolah::first()?->peta_embed);
    }

    /** Berkas nyata di disk: tipe diperiksa dari ISI berkas (fake() hanya menebak dari nama).
     */
    private function berkasNyata(string $nama, string $isi): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($path, $isi);

        return new UploadedFile($path, $nama, null, null, true);
    }

    public function test_video_youtube_dan_mars_tampil_di_beranda_dan_bisa_dihapus(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();

        // Belum diisi: video terbaru kanal sekolah, tanpa tombol Mars.
        $this->actingAs($op)->put('/admin/profil', $this->data())->assertSessionHasNoErrors();
        $this->get('/')->assertSee('youtube-nocookie.com/embed/videoseries?list=UUqFI5MzB6pjWHWjmUjy6tvw', false)->assertDontSee('marsTombol');

        // Tautan video biasa dan tautan pendek diubah menjadi alamat embed; playlist dikenali dari list=.
        $this->actingAs($op)->put('/admin/profil', $this->data(['youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=5']))->assertSessionHasNoErrors();
        $this->get('/')->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ"', false);
        $this->actingAs($op)->put('/admin/profil', $this->data(['youtube_url' => 'https://youtu.be/dQw4w9WgXcQ']));
        $this->get('/')->assertSee('embed/dQw4w9WgXcQ"', false);
        $this->actingAs($op)->put('/admin/profil', $this->data(['youtube_url' => 'https://www.youtube.com/playlist?list=PLabc123_-x']));
        $this->get('/')->assertSee('videoseries?list=PLabc123_-x', false);

        // Sampai 3 video, satu tautan per baris, tampil berurutan; baris ke-4 ditolak.
        $tiga = "https://youtu.be/aaaaaaaaaaa\nhttps://www.youtube.com/watch?v=bbbbbbbbbbb\nhttps://youtu.be/ccccccccccc";
        $this->actingAs($op)->put('/admin/profil', $this->data(['youtube_url' => $tiga]))->assertSessionHasNoErrors();
        $this->get('/')->assertSeeInOrder(['embed/aaaaaaaaaaa"', 'embed/bbbbbbbbbbb"', 'embed/ccccccccccc"'], false)->assertDontSee('videoseries?list=UU');
        $this->actingAs($op)->put('/admin/profil', $this->data(['youtube_url' => $tiga."\nhttps://youtu.be/ddddddddddd"]))->assertSessionHasErrors('youtube_url');
        $this->actingAs($op)->put('/admin/profil', $this->data(['youtube_url' => "https://youtu.be/aaaaaaaaaaa\nhttps://contoh.com/x"]))->assertSessionHasErrors('youtube_url');
        $this->flushSession();

        // Hanya tautan YouTube yang diterima.
        $this->actingAs($op)->put('/admin/profil', $this->data(['youtube_url' => 'https://contoh.com/video']))->assertSessionHasErrors('youtube_url');
        $this->actingAs($op)->put('/admin/profil', $this->data(['youtube_url' => 'javascript:alert(1)']))->assertSessionHasErrors('youtube_url');

        // Unggah Mars MP3: tombol tampil. Berkas bukan MP3 ditolak.
        $mp3 = hex2bin('494433030000000000').str_repeat(hex2bin('fffb9000'), 200); // penanda ID3 + bingkai MP3
        $this->actingAs($op)->put('/admin/profil', $this->data(['mars_audio' => $this->berkasNyata('mars.mp3', $mp3)]))->assertSessionHasNoErrors();
        $path = ProfilSekolah::first()->mars_audio;
        Storage::disk('public')->assertExists($path);
        $this->get('/')->assertSee('id="marsTombol"', false);
        // Elemen audio hanya satu, ada di layout (permanen) sehingga juga ada di halaman lain dan Mars tetap berbunyi saat pindah menu.
        $beranda = $this->get('/')->getContent();
        $this->assertSame(1, substr_count($beranda, 'id="marsAudio"'));
        $this->get('/berita')->assertSee('id="marsAudio"', false)->assertSee('id="marsMengambang"', false)->assertSee('data-pjax', false);
        $this->actingAs($op)->put('/admin/profil', $this->data(['mars_audio' => $this->berkasNyata('mars.mp3', '<?php echo 1;')]))->assertSessionHasErrors('mars_audio');

        $this->flushSession(); // buang pesan galat dari permintaan sebelumnya
        // Dicentang hapus: berkas dan tombol hilang.
        $this->actingAs($op)->put('/admin/profil', $this->data(['hapus' => ['mars_audio']]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($path);
        $this->get('/')->assertDontSee('marsTombol');
    }

    public function test_nomor_whatsapp_operator_tampil_di_cek_status_bila_diisi(): void
    {
        $op = User::factory()->create();
        $this->get('/cek-status')->assertOk()->assertDontSee('Lupa kode pengajuan?');

        $this->actingAs($op)->put('/admin/profil', $this->data(['wa_operator' => '0812-3456 7890']))->assertSessionHasNoErrors();
        $this->assertSame('081234567890', ProfilSekolah::first()->wa_operator);
        $this->get('/cek-status')->assertOk()->assertSee('Lupa kode pengajuan?')->assertSee('081234567890')
            ->assertSee('https://wa.me/6281234567890?text=', false);

        // Tidak valid ditolak; dikosongkan = hilang lagi.
        $this->flushSession();
        $this->actingAs($op)->put('/admin/profil', $this->data(['wa_operator' => 'abc']))->assertSessionHasErrors('wa_operator');
        $this->flushSession();
        $this->actingAs($op)->put('/admin/profil', $this->data(['wa_operator' => '']))->assertSessionHasNoErrors();
        $this->assertNull(ProfilSekolah::first()->wa_operator);
        $this->get('/cek-status')->assertDontSee('Lupa kode pengajuan?');
    }
}
