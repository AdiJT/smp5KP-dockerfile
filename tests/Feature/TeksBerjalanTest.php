<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeksBerjalanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tanpa_teks_beranda_tidak_menampilkan_baris_berjalan(): void
    {
        $this->get('/')->assertOk()->assertDontSee('running-text');
    }

    public function test_pengelola_spmb_menyimpan_teks_dan_tampil_di_beranda_dengan_pemisah(): void
    {
        $pengelola = User::factory()->peran('spmb')->create(['username' => 'humas']);

        $this->actingAs($pengelola)->put('/admin/spmb/teks-berjalan', ['teks_berjalan' => "Pendaftaran dibuka 1 Juni\n\n  Libur semester 20 Desember  "])
            ->assertRedirect('/admin/spmb')->assertSessionHas('sukses');

        $this->get('/')->assertOk()->assertSee('running-text')->assertSee('Pendaftaran dibuka 1 Juni')->assertSee('Libur semester 20 Desember')->assertSee('•');
        $this->assertDatabaseHas('log_aktivitas', ['modul' => 'Teks Berjalan', 'nama_akun' => 'humas', 'peran' => 'spmb']);
    }

    public function test_dikosongkan_menyembunyikan_dan_html_tidak_dijalankan(): void
    {
        $op = User::factory()->create();
        $this->actingAs($op)->put('/admin/spmb/teks-berjalan', ['teks_berjalan' => '<script>alert(1)</script>']);
        $this->get('/')->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;', false);

        $this->actingAs($op)->put('/admin/spmb/teks-berjalan', ['teks_berjalan' => ''])->assertSessionHasNoErrors();
        $this->assertSame('', Pengaturan::ambil('teks_berjalan'));
        $this->get('/')->assertDontSee('running-text');
    }

    public function test_batas_500_karakter_dan_role_lain_ditolak(): void
    {
        $pengelola = User::factory()->peran('spmb')->create();
        $this->actingAs($pengelola)->put('/admin/spmb/teks-berjalan', ['teks_berjalan' => str_repeat('a', 501)])->assertSessionHasErrors('teks_berjalan');

        $this->actingAs(User::factory()->peran('galeri')->create())->put('/admin/spmb/teks-berjalan', ['teks_berjalan' => 'x'])->assertForbidden();
        $this->assertNull(Pengaturan::find('teks_berjalan'));
        $this->assertSame(0, LogAktivitas::where('modul', 'Teks Berjalan')->count());
    }

    public function test_halaman_admin_menampilkan_isi_tersimpan(): void
    {
        Pengaturan::simpan('teks_berjalan', 'Pesan lama');
        $this->actingAs(User::factory()->peran('spmb')->create())->get('/admin/spmb')->assertOk()->assertSee('Teks Berjalan Beranda')->assertSee('Pesan lama');
    }
}
