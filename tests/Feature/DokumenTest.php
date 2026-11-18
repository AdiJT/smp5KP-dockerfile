<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DokumenTest extends TestCase
{
    use RefreshDatabase;

    private function pdf(string $nama = 'kurikulum.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nama, "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
    }

    public function test_admin_wajib_login(): void
    {
        $this->get('/admin/dokumen')->assertRedirect('/login');
        $this->post('/admin/dokumen', ['tipe' => 'tautan', 'judul' => 'x', 'kategori' => 'y', 'alamat' => 'https://a.id'])->assertRedirect('/login');
        $this->assertDatabaseCount('dokumen', 0);
    }

    public function test_unggah_dokumen_tampil_dan_terhapus_bersama_berkasnya(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/dokumen', ['tipe' => 'file', 'judul' => 'Kurikulum KOSP', 'kategori' => 'Kurikulum', 'berkas' => $this->pdf()])
            ->assertRedirect('/admin/dokumen');

        $d = Dokumen::firstOrFail();
        Storage::disk('public')->assertExists($d->file_url);
        $this->get('/dokumen')->assertOk()->assertSee('Kurikulum KOSP')->assertSee('PDF')->assertSee($d->alamat(), false);

        $this->actingAs($admin)->delete("/admin/dokumen/{$d->id}");
        Storage::disk('public')->assertMissing($d->file_url);
        $this->assertDatabaseCount('dokumen', 0);
    }

    /** File nyata di disk (bukan fake) supaya tipe diperiksa dari ISI file, bukan dari namanya. */
    private function berkasNyata(string $nama, string $isi): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($path, $isi);

        return new UploadedFile($path, $nama, null, null, true);
    }

    public function test_berkas_berbahaya_atau_terlalu_besar_ditolak(): void
    {
        $admin = User::factory()->create();
        $kirim = fn ($berkas) => $this->actingAs($admin)->post('/admin/dokumen', ['tipe' => 'file', 'judul' => 'x', 'kategori' => 'y', 'berkas' => $berkas]);
        $pdf = "%PDF-1.4
1 0 obj<<>>endobj
trailer<<>>
%%EOF";

        $kirim($this->berkasNyata('menyamar.pdf', '<?php echo 1;'))->assertSessionHasErrors('berkas'); // isi PHP, nama PDF
        $kirim($this->berkasNyata('skrip.php', '<?php echo 1;'))->assertSessionHasErrors('berkas');
        $kirim($this->berkasNyata('besar.pdf', $pdf.str_repeat(' ', 5 * 1024 * 1024)))->assertSessionHasErrors('berkas');
        $this->actingAs($admin)->post('/admin/dokumen', ['tipe' => 'file', 'judul' => 'x', 'kategori' => 'y'])->assertSessionHasErrors('berkas'); // wajib
        $this->assertDatabaseCount('dokumen', 0);

        $kirim($this->berkasNyata('asli.pdf', $pdf))->assertSessionHasNoErrors(); // kontrol: PDF asli lolos
        $this->assertDatabaseCount('dokumen', 1);
    }

    public function test_tautan_hanya_http_atau_https(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/dokumen', ['tipe' => 'tautan', 'judul' => 'Jahat', 'kategori' => 'x', 'alamat' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('alamat');
        $this->actingAs($admin)->post('/admin/dokumen', ['tipe' => 'tautan', 'judul' => 'Cetak Kwitansi', 'kategori' => 'Tata Usaha', 'alamat' => 'https://docs.google.com/forms/contoh'])
            ->assertRedirect('/admin/dokumen');

        $this->get('/dokumen')->assertSee('Cetak Kwitansi')->assertSee('https://docs.google.com/forms/contoh', false)->assertDontSee('Jahat');
    }

    public function test_edit_tautan_dan_ganti_berkas(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $t = Dokumen::create(['tipe' => 'tautan', 'judul' => 'Lama', 'kategori' => 'x', 'file_url' => 'https://lama.id']);

        $this->actingAs($admin)->put("/admin/dokumen/{$t->id}", ['judul' => 'Baru', 'kategori' => 'x', 'alamat' => 'https://baru.id']);
        $this->assertSame('https://baru.id', $t->fresh()->file_url);

        $this->actingAs($admin)->post('/admin/dokumen', ['tipe' => 'file', 'judul' => 'Doc', 'kategori' => 'x', 'berkas' => $this->pdf('a.pdf')]);
        $f = Dokumen::where('tipe', 'file')->firstOrFail();
        $lama = $f->file_url;
        $this->actingAs($admin)->put("/admin/dokumen/{$f->id}", ['judul' => 'Doc', 'kategori' => 'x', 'berkas' => $this->pdf('b.pdf')]);
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($f->fresh()->file_url);
    }

    public function test_halaman_admin_dan_publik_tampil(): void
    {
        $admin = User::factory()->create();

        $this->get('/dokumen')->assertOk()->assertSee('Belum ada dokumen');
        $this->actingAs($admin)->get('/admin/dokumen')->assertOk();
        $this->actingAs($admin)->get('/admin/dokumen/create?tipe=file')->assertOk();
        $this->actingAs($admin)->get('/admin/dokumen/create?tipe=tautan')->assertOk();
    }
}
