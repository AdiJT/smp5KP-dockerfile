<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Prestasi;
use App\Models\User;
use App\Support\Teks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TautanTest extends TestCase
{
    use RefreshDatabase;

    public function test_berita_dengan_tautan_tampil_sebagai_tombol_dan_skema_berbahaya_ditolak(): void
    {
        $op = User::factory()->create(['peran' => ['berita']]);
        $data = ['judul' => 'Berita Uji', 'kategori' => 'Prestasi', 'isi' => "Lihat videonya di https://youtu.be/abc12345678.\n\nTerima kasih.", 'tanggal' => '2026-11-10', 'status' => 'terbit'];

        $this->actingAs($op)->post('/admin/berita', $data + ['tautan' => 'javascript:alert(1)'])->assertSessionHasErrors('tautan');
        $this->actingAs($op)->post('/admin/berita', $data + ['tautan' => 'ftp://contoh.com/x'])->assertSessionHasErrors('tautan');
        $this->flushSession();
        $this->actingAs($op)->post('/admin/berita', $data + ['tautan' => 'https://contoh.com/sumber?a=1&b=2'])->assertSessionHasNoErrors();

        $berita = Berita::firstOrFail();
        $this->get('/berita/'.$berita->slug)->assertOk()
            ->assertSee('Buka tautan terkait')->assertSee('href="https://contoh.com/sumber?a=1&amp;b=2"', false)
            // alamat di dalam isi otomatis jadi tautan, titik di ujungnya tidak ikut
            ->assertSee('<a href="https://youtu.be/abc12345678" target="_blank" rel="noopener noreferrer nofollow">https://youtu.be/abc12345678</a>.', false);

        // Tanpa tautan: tombol tidak tampil.
        $berita->update(['tautan' => null]);
        $this->get('/berita/'.$berita->slug)->assertDontSee('Buka tautan terkait');
    }

    public function test_prestasi_dengan_tautan(): void
    {
        $op = User::factory()->create(['peran' => ['berita']]);
        $data = ['nama_prestasi' => 'Juara 1 LCC', 'peraih' => 'Tim LCC', 'tingkat' => 'kota', 'tahun' => 2026];

        $this->actingAs($op)->post('/admin/prestasi', $data + ['tautan' => 'bukan-url'])->assertSessionHasErrors('tautan');
        $this->flushSession();
        $this->actingAs($op)->post('/admin/prestasi', $data + ['tautan' => 'https://contoh.com/lcc'])->assertSessionHasNoErrors();

        $this->get('/prestasi/'.Prestasi::firstOrFail()->id)->assertOk()->assertSee('Buka tautan terkait')->assertSee('https://contoh.com/lcc');
    }

    public function test_teks_bertautan_aman_dari_html_dan_skema_lain(): void
    {
        $html = Teks::bertautan("<script>alert(1)</script> http://a.com/x?y=1&z=2, javascript:alert(2)\nbaris dua");

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringContainsString('<a href="http://a.com/x?y=1&amp;z=2" target="_blank" rel="noopener noreferrer nofollow">http://a.com/x?y=1&amp;z=2</a>,', $html);
        $this->assertStringNotContainsString('href="javascript', $html);
        $this->assertStringContainsString('<br', $html);
    }

    public function test_halaman_admin_yang_dikelompokkan_tampil(): void
    {
        $op = User::factory()->create();
        $this->actingAs($op)->get('/admin/profil')->assertOk()->assertSee('Identitas Sekolah')->assertSee('Tampilan Beranda')->assertSee('Loncat ke bagian');
        $this->actingAs($op)->get('/admin/berita/create')->assertOk()->assertSee('Gambar dan Tautan')->assertSee('Tautan Terkait');
        $this->actingAs($op)->get('/admin/prestasi/create')->assertOk()->assertSee('Data Prestasi')->assertSee('Tautan Terkait');
    }
}
