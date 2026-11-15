<?php

namespace Tests\Feature;

use App\Models\JadwalSpmb;
use App\Models\Pengumuman;
use App\Models\Spmb;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpmbPengumumanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_wajib_login(): void
    {
        $this->get('/admin/spmb')->assertRedirect('/login');
        $this->put('/admin/spmb/banner', ['teks' => 'x'])->assertRedirect('/login');
        $this->put('/admin/spmb/info', ['tahun_ajaran' => '2027/2028', 'status' => 'segera'])->assertRedirect('/login');
        $this->assertDatabaseCount('pengumuman', 0);
        $this->assertDatabaseCount('spmb', 0);
    }

    public function test_banner_tampil_di_semua_halaman_dan_satu_baris(): void
    {
        $a = $this->admin();
        $this->actingAs($a)->put('/admin/spmb/banner', ['teks' => 'Libur semester', 'tautan' => '/spmb', 'aktif' => '1'])->assertRedirect('/admin/spmb');
        $this->actingAs($a)->put('/admin/spmb/banner', ['teks' => 'Libur diperpanjang', 'aktif' => '1']);

        $this->assertDatabaseCount('pengumuman', 1);
        $this->get('/')->assertSee('Libur diperpanjang');
        $this->get('/guru-staf')->assertSee('Libur diperpanjang');
    }

    public function test_banner_nonaktif_atau_kedaluwarsa_tidak_tampil(): void
    {
        $p = Pengumuman::create(['teks' => 'Banner Lama', 'aktif' => false]);
        $this->get('/')->assertDontSee('Banner Lama');

        $p->update(['aktif' => true, 'tampil_sampai' => today()->subDay()]);
        $this->get('/')->assertDontSee('Banner Lama');

        $p->update(['tampil_sampai' => today()]); // hari terakhir masih tampil
        $this->get('/')->assertSee('Banner Lama');
    }

    public function test_tautan_banner_berbahaya_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->put('/admin/spmb/banner', ['teks' => 'x', 'tautan' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('tautan');
    }

    public function test_simpan_info_spmb_dan_jadwal_tampil_di_publik(): void
    {
        $a = $this->admin();
        $this->actingAs($a)->put('/admin/spmb/info', [
            'tahun_ajaran' => '2027/2028', 'status' => 'dibuka', 'kuota' => 256,
            'link_portal' => 'https://spmb.example.go.id', "persyaratan" => "Akta kelahiran.\nKartu Keluarga.",
        ])->assertRedirect('/admin/spmb');
        $this->actingAs($a)->post('/admin/spmb/jadwal', ['tahap' => 'Pendaftaran daring', 'tanggal_mulai' => '2027-06-01', 'tanggal_selesai' => '2027-06-12'])->assertRedirect('/admin/spmb');
        $this->actingAs($a)->post('/admin/spmb/jadwal', ['tahap' => 'Pengumuman hasil', 'tanggal_mulai' => '2027-06-25']);

        $this->get('/spmb')->assertOk()->assertSee('2027/2028')->assertSee('Pendaftaran dibuka')
            ->assertSee('Kuota 256')->assertSee('https://spmb.example.go.id')
            ->assertSeeInOrder(['Akta kelahiran.', 'Kartu Keluarga.'])
            ->assertSeeInOrder(['1–12 Juni 2027', '25 Juni 2027']);
    }

    public function test_simpan_ulang_tidak_menambah_baris_dan_jadwal_bisa_dihapus(): void
    {
        $a = $this->admin();
        $data = ['tahun_ajaran' => '2027/2028', 'status' => 'segera'];
        $this->actingAs($a)->put('/admin/spmb/info', $data);
        $this->actingAs($a)->put('/admin/spmb/info', $data + ['kuota' => 100]); // tahun sama tidak dianggap duplikat
        $this->assertDatabaseCount('spmb', 1);

        $this->actingAs($a)->post('/admin/spmb/jadwal', ['tahap' => 'Sosialisasi', 'tanggal_mulai' => '2027-05-20']);
        $j = JadwalSpmb::firstOrFail();
        $this->actingAs($a)->delete("/admin/spmb/jadwal/{$j->id}");
        $this->assertDatabaseCount('jadwal_spmb', 0);
    }

    public function test_jadwal_tanpa_info_spmb_ditolak_dengan_pesan(): void
    {
        $this->actingAs($this->admin())->post('/admin/spmb/jadwal', ['tahap' => 'X', 'tanggal_mulai' => '2027-05-20'])
            ->assertSessionHasErrors('jadwal');
        $this->assertDatabaseCount('jadwal_spmb', 0);
    }

    public function test_validasi_spmb(): void
    {
        $this->actingAs($this->admin())->put('/admin/spmb/info', [
            'tahun_ajaran' => '2027', 'status' => 'rahasia', 'link_portal' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['tahun_ajaran', 'status', 'link_portal']);

        $this->actingAs($this->admin())->post('/admin/spmb/jadwal', ['tahap' => 'X', 'tanggal_mulai' => '2027-06-10', 'tanggal_selesai' => '2027-06-01'])
            ->assertSessionHasErrors('tanggal_selesai');
    }

    public function test_halaman_publik_dan_admin_tampil_saat_data_kosong(): void
    {
        $this->get('/spmb')->assertOk()->assertSee('belum tersedia');
        $this->actingAs($this->admin())->get('/admin/spmb')->assertOk();
    }

    public function test_rentang_tanggal_lintas_bulan(): void
    {
        $spmb = Spmb::create(['tahun_ajaran' => '2027/2028', 'status' => 'segera']);
        $j = $spmb->jadwal()->create(['tahap' => 'X', 'tanggal_mulai' => '2027-05-28', 'tanggal_selesai' => '2027-06-03']);

        $this->assertSame('28 Mei – 3 Juni 2027', $j->rentang());
    }
}
