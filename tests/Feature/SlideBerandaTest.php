<?php

namespace Tests\Feature;

use App\Models\SlideBeranda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SlideBerandaTest extends TestCase
{
    use RefreshDatabase;

    private function png(string $nama): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($nama, $png);
    }

    private function isi(int $jumlah): void
    {
        for ($i = 1; $i <= $jumlah; $i++) {
            SlideBeranda::create(['foto' => "slide/f$i.png", 'urutan' => $i]);
        }
    }

    public function test_hanya_operator_yang_mengelola_slide(): void
    {
        $this->get('/admin/slide')->assertRedirect('/login');
        $berita = User::factory()->create(['peran' => ['berita']]);
        $this->actingAs($berita)->get('/admin/slide')->assertForbidden();
        $this->actingAs($berita)->post('/admin/slide', ['foto' => [$this->png('a.png')]])->assertForbidden();
        $this->assertDatabaseCount('slide_beranda', 0);

        $op = User::factory()->create();
        $this->actingAs($op)->get('/admin/slide')->assertOk()->assertSee('Slide Beranda');
    }

    public function test_operator_mengunggah_beberapa_foto_sekaligus_dan_tampil_tepat_di_atas_berita_terbaru(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();

        $this->actingAs($op)->post('/admin/slide', ['foto' => [$this->png('a.png'), $this->png('b.png'), $this->png('c.png')]])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('slide_beranda', 3);
        $this->assertSame([1, 2, 3], SlideBeranda::orderBy('id')->pluck('urutan')->all());
        foreach (SlideBeranda::all() as $s) {
            Storage::disk('public')->assertExists($s->foto);
        }

        $this->get('/')->assertOk()->assertSeeInOrder(['id="slide"', 'data-slider', 'Berita Terbaru'], false)
            ->assertSee('slider-btn prev', false)->assertDontSee('slider-info', false);
    }

    public function test_tanpa_foto_bagian_slide_tidak_tampil_dan_satu_foto_tanpa_tombol(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-slider', false);

        SlideBeranda::create(['foto' => 'slide/satu.png', 'urutan' => 1]);
        $this->get('/')->assertSee('data-slider', false)->assertDontSee('slider-btn', false);
    }

    public function test_maksimal_20_foto(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $this->isi(19);

        $this->actingAs($op)->post('/admin/slide', ['foto' => [$this->png('a.png'), $this->png('b.png')]])->assertSessionHasErrors('foto');
        $this->assertDatabaseCount('slide_beranda', 19);

        $this->flushSession();
        $this->actingAs($op)->post('/admin/slide', ['foto' => [$this->png('c.png')]])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('slide_beranda', 20);

        $this->actingAs($op)->post('/admin/slide', ['foto' => [$this->png('d.png')]])->assertSessionHasErrors('foto');
        $this->assertDatabaseCount('slide_beranda', 20);
        $this->actingAs($op)->get('/admin/slide')->assertSee('20 dari 20');
    }

    public function test_hanya_jpg_png_dan_berkas_berisi_kode_ditolak(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $php = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($php, '<?php echo 1;');

        $this->actingAs($op)->post('/admin/slide', ['foto' => [new UploadedFile($php, 'a.png', null, null, true)]])->assertSessionHasErrors('foto.0');
        $this->assertDatabaseCount('slide_beranda', 0);
    }

    public function test_ubah_keterangan_urutan_dan_hapus_foto(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $this->actingAs($op)->post('/admin/slide', ['foto' => [$this->png('a.png'), $this->png('b.png')]]);
        [$a, $b] = SlideBeranda::orderBy('id')->get()->all();

        $this->actingAs($op)->put('/admin/slide', ['keterangan' => [$a->id => 'Upacara Bendera', $b->id => ''], 'urutan' => [$a->id => 5, $b->id => 2]])->assertSessionHasNoErrors();
        $this->assertSame('Upacara Bendera', $a->fresh()->keterangan);
        $this->assertNull($b->fresh()->keterangan);
        $this->assertSame(5, $a->fresh()->urutan);
        // tampil berurutan: b (2) lalu a (5), keterangan tampil sebagai teks gambar
        $this->get('/')->assertSee('<figcaption>Upacara Bendera</figcaption>', false);
        $this->assertSame([$b->id, $a->id], SlideBeranda::berurutan()->pluck('id')->all());

        $this->actingAs($op)->put('/admin/slide', ['urutan' => [$a->id => 0]])->assertSessionHasErrors('urutan.'.$a->id);

        $foto = $a->foto;
        $this->actingAs($op)->delete(route('admin.slide.hapus', $a))->assertRedirect(route('admin.slide'));
        $this->assertModelMissing($a);
        Storage::disk('public')->assertMissing($foto);
    }

    public function test_posisi_foto_di_bingkai_bawaan_tengah_dan_bisa_diatur_bebas(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $this->actingAs($op)->post('/admin/slide', ['foto' => [$this->png('a.png')]]);
        $s = SlideBeranda::firstOrFail();

        // Bawaan: tengah. Tidak ada pilihan menu, melainkan bingkai yang bisa digeser.
        $this->assertSame([50, 50], [$s->fokus_x, $s->fokus_y]);
        $this->get('/')->assertSee('style="--fx: 50%; --fy: 50%"', false);
        $this->actingAs($op)->get('/admin/slide')->assertSee('data-atur-fokus', false)->assertSee('Geser foto')->assertDontSee('Tampilan foto');

        $this->actingAs($op)->put('/admin/slide', ['fokus_x' => [$s->id => 20], 'fokus_y' => [$s->id => 85]])->assertSessionHasNoErrors();
        $this->assertSame([20, 85], [$s->fresh()->fokus_x, $s->fresh()->fokus_y]);
        $this->get('/')->assertSee('style="--fx: 20%; --fy: 85%"', false);

        foreach ([150, -1, 'abc'] as $salah) {
            $this->flushSession();
            $this->actingAs($op)->put('/admin/slide', ['fokus_x' => [$s->id => $salah]])->assertSessionHasErrors('fokus_x.'.$s->id);
        }
        $this->assertSame(20, $s->fresh()->fokus_x);
    }

    public function test_tulisan_di_atas_slide_bawaan_bisa_diubah_dan_dikosongkan(): void
    {
        SlideBeranda::create(['foto' => 'slide/satu.png', 'urutan' => 1]);
        $op = User::factory()->create();

        // Bawaan tampil tepat di atas slide.
        $this->get('/')->assertSeeInOrder(['Nikmati penjelajahan anda!', 'data-slider'], false);

        $this->actingAs($op)->put('/admin/slide/judul', ['judul_slide' => 'Galeri <b>Sekolah</b>'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Galeri &lt;b&gt;Sekolah&lt;/b&gt;', false)->assertDontSee('Nikmati penjelajahan anda!');

        $this->actingAs($op)->put('/admin/slide/judul', ['judul_slide' => ''])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('slide-judul', false)->assertSee('data-slider', false);

        $this->actingAs($op)->put('/admin/slide/judul', ['judul_slide' => str_repeat('a', 101)])->assertSessionHasErrors('judul_slide');
        $this->actingAs(User::factory()->create(['peran' => ['berita']]))->put('/admin/slide/judul', ['judul_slide' => 'x'])->assertForbidden();
    }
}
