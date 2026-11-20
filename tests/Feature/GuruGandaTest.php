<?php

namespace Tests\Feature;

use App\Models\GuruStaf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruGandaTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $ubah = []): array
    {
        return array_merge(['nama_guru' => 'Maria Goreti, S.Pd.', 'kategori' => 'guru', 'jabatan' => 'Guru IPA', 'nip' => '1980', 'aktif' => '1'], $ubah);
    }

    public function test_nip_yang_sama_ditolak(): void
    {
        $op = User::factory()->create();
        GuruStaf::create(['nama_guru' => 'Orang Lain', 'kategori' => 'guru', 'jabatan' => 'Guru', 'nip' => '1980']);

        $this->actingAs($op)->post('/admin/guru', $this->data())->assertSessionHasErrors('nip');
        $this->assertDatabaseCount('guru_staf', 1);
    }

    public function test_nama_sama_walau_beda_huruf_dan_spasi_ditolak_kecuali_ditegaskan(): void
    {
        $op = User::factory()->create();
        GuruStaf::create(['nama_guru' => 'Maria Goreti, S.Pd.', 'kategori' => 'guru', 'jabatan' => 'Guru', 'nip' => '1111']);

        $this->actingAs($op)->post('/admin/guru', $this->data(['nama_guru' => '  maria   GORETI, s.pd. ', 'nip' => '2222']))->assertSessionHasErrors('nama_guru');
        $this->assertDatabaseCount('guru_staf', 1);

        $this->actingAs($op)->post('/admin/guru', $this->data(['nama_guru' => 'Maria Goreti, S.Pd.', 'nip' => '2222', 'tetap_simpan' => '1']))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('guru_staf', 2);
    }

    public function test_edit_diri_sendiri_tidak_dianggap_ganda(): void
    {
        $op = User::factory()->create();
        $g = GuruStaf::create(['nama_guru' => 'Maria Goreti, S.Pd.', 'kategori' => 'guru', 'jabatan' => 'Guru', 'nip' => '1111']);

        $this->actingAs($op)->put("/admin/guru/{$g->id}", $this->data(['nip' => '1111', 'jabatan' => 'Wali Kelas']))->assertSessionHasNoErrors();
        $this->assertSame('Wali Kelas', $g->fresh()->jabatan);
    }

    public function test_nip_kosong_tidak_dianggap_ganda(): void
    {
        $op = User::factory()->create();
        $this->actingAs($op)->post('/admin/guru', $this->data(['nama_guru' => 'A', 'nip' => '']))->assertSessionHasNoErrors();
        $this->actingAs($op)->post('/admin/guru', $this->data(['nama_guru' => 'B', 'nip' => '']))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('guru_staf', 2);
    }

    public function test_daftar_menandai_data_ganda_yang_sudah_ada(): void
    {
        $op = User::factory()->create();
        GuruStaf::create(['nama_guru' => 'Budi Santoso', 'kategori' => 'guru', 'jabatan' => 'Guru', 'nip' => '10']);
        GuruStaf::create(['nama_guru' => 'budi  santoso', 'kategori' => 'staf', 'jabatan' => 'TU', 'nip' => '11']);
        GuruStaf::create(['nama_guru' => 'Siti Unik', 'kategori' => 'guru', 'jabatan' => 'Guru', 'nip' => '12']);

        $this->assertCount(2, GuruStaf::idGanda());
        $this->actingAs($op)->get('/admin/guru')->assertOk()->assertSee('2 data kemungkinan ganda')->assertSee('Ganda');
        $this->actingAs($op)->get('/admin/guru?ganda=1')->assertOk()->assertSee('Budi Santoso')->assertDontSee('Siti Unik');
    }

    public function test_tanpa_data_ganda_tidak_ada_peringatan(): void
    {
        $op = User::factory()->create();
        GuruStaf::create(['nama_guru' => 'Siti Unik', 'kategori' => 'guru', 'jabatan' => 'Guru']);

        $this->actingAs($op)->get('/admin/guru')->assertOk()->assertDontSee('kemungkinan ganda');
    }
}
