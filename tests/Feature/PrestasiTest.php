<?php

namespace Tests\Feature;

use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrestasiTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $ubah = []): array
    {
        return array_merge([
            'nama_prestasi' => 'Juara 1 Lomba Cerdas Cermat',
            'peraih' => 'Tim LCC',
            'tingkat' => 'kota',
            'tahun' => 2026,
            'deskripsi' => "Paragraf satu.\n\nParagraf dua.",
        ], $ubah);
    }

    public function test_admin_wajib_login(): void
    {
        $this->get('/admin/prestasi')->assertRedirect('/login');
        $this->post('/admin/prestasi', $this->data())->assertRedirect('/login');
        $this->assertDatabaseCount('prestasi', 0);
    }

    public function test_admin_menambah_mengubah_dan_menghapus_dengan_foto(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4nGP4z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg==');

        $this->actingAs($admin)->post('/admin/prestasi', $this->data(['foto' => UploadedFile::fake()->createWithContent('a.png', $png)]))
            ->assertRedirect('/admin/prestasi');
        $p = Prestasi::firstOrFail();
        Storage::disk('public')->assertExists($p->foto);

        $this->actingAs($admin)->put("/admin/prestasi/{$p->id}", $this->data(['peraih' => 'Tim Baru']));
        $this->assertSame('Tim Baru', $p->fresh()->peraih);

        $this->actingAs($admin)->delete("/admin/prestasi/{$p->id}");
        Storage::disk('public')->assertMissing($p->foto);
        $this->assertDatabaseCount('prestasi', 0);
    }

    public function test_validasi_tingkat_tahun_dan_file(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/prestasi', $this->data(['tingkat' => 'dunia', 'tahun' => 1800, 'foto' => UploadedFile::fake()->create('x.php', 5, 'text/x-php')]))
            ->assertSessionHasErrors(['tingkat', 'tahun', 'foto']);
    }

    public function test_publik_menampilkan_daftar_dan_detail(): void
    {
        $lama = Prestasi::create($this->data(['nama_prestasi' => 'Prestasi Lama', 'tahun' => 2024]));
        $baru = Prestasi::create($this->data(['nama_prestasi' => 'Prestasi Baru', 'tahun' => 2026]));

        $this->get('/berita')->assertOk()->assertSeeInOrder(['Prestasi Baru', 'Prestasi Lama']);
        $this->get("/prestasi/{$baru->id}")->assertOk()->assertSee('Prestasi Baru')->assertSee('Paragraf dua.')->assertSee('Prestasi Lama');
        $this->get('/prestasi/9999')->assertNotFound();
    }

    public function test_deskripsi_tidak_menjalankan_html(): void
    {
        $p = Prestasi::create($this->data(['deskripsi' => '<script>alert(1)</script>']));

        $this->get("/prestasi/{$p->id}")->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_halaman_admin_tampil(): void
    {
        $admin = User::factory()->create();
        $p = Prestasi::create($this->data());

        $this->actingAs($admin)->get('/admin/prestasi')->assertOk()->assertSee($p->nama_prestasi);
        $this->actingAs($admin)->get('/admin/prestasi/create')->assertOk();
        $this->actingAs($admin)->get("/admin/prestasi/{$p->id}/edit")->assertOk();
    }

    public function test_daftar_prestasi_menampilkan_foto_masing_masing_di_kanan(): void
    {
        \App\Models\Prestasi::create(['nama_prestasi' => 'Dengan Foto', 'peraih' => 'A', 'tingkat' => 'kota', 'tahun' => 2026, 'foto' => 'prestasi/a.png']);
        \App\Models\Prestasi::create(['nama_prestasi' => 'Tanpa Foto', 'peraih' => 'B', 'tingkat' => 'kota', 'tahun' => 2026]);

        $html = $this->get('/berita')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'class="prestasi-foto"'));
        $this->assertStringContainsString('prestasi/a.png', $html);
    }
}
