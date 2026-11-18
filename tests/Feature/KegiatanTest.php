<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\PendaftaranKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KegiatanTest extends TestCase
{
    use RefreshDatabase;

    private function kegiatan(array $ubah = []): Kegiatan
    {
        return Kegiatan::create(array_merge([
            'nama_kegiatan' => 'Peringatan Hari Guru', 'tanggal' => now()->addWeek()->toDateString(),
            'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'lokasi' => 'Aula Serbaguna', 'kuota' => 2,
        ], $ubah));
    }

    private function daftar(Kegiatan $k, array $ubah = []): array
    {
        return array_merge(['kegiatan_id' => $k->id, 'nama' => 'Maria Goreti', 'asal_instansi' => 'Orang tua', 'no_hp' => '081234567890',
            'setuju' => '1', 'setuju_data' => '1'], $ubah);
    }

    private function peserta(Kegiatan $k, string $status = 'menunggu'): PendaftaranKegiatan
    {
        $p = PendaftaranKegiatan::create(['kegiatan_id' => $k->id, 'nama' => 'Peserta', 'no_hp' => '081200000000', 'setuju_data' => true]);
        $p->forceFill(['status' => $status])->save();

        return $p;
    }

    public function test_pengunjung_mendaftar_dan_mendapat_kode(): void
    {
        $k = $this->kegiatan();

        $this->get('/kegiatan')->assertOk()->assertSee('Peringatan Hari Guru')->assertSee('08.00–12.00 WITA')->assertSee('0/2');
        $this->post('/kegiatan', $this->daftar($k))->assertRedirect('/pengajuan/sukses');

        $p = PendaftaranKegiatan::firstOrFail();
        $this->assertMatchesRegularExpression('/^KGT-[A-Z0-9]{8}$/', $p->kode_unik);
        $this->post('/cek-status', ['kode' => $p->kode_unik])->assertSee('Pendaftaran Kegiatan')->assertSee('Peringatan Hari Guru')->assertSee('Menunggu');
    }

    public function test_tidak_bisa_mendaftar_ke_kegiatan_penuh_atau_lewat(): void
    {
        $penuh = $this->kegiatan(['kuota' => 1]);
        $this->peserta($penuh, 'dikonfirmasi');
        $lewat = $this->kegiatan(['tanggal' => now()->subDay()->toDateString()]);

        $this->post('/kegiatan', $this->daftar($penuh))->assertSessionHasErrors(['kegiatan_id' => 'Kuota kegiatan ini sudah penuh.']);
        $this->post('/kegiatan', $this->daftar($lewat))->assertSessionHasErrors('kegiatan_id');
        $this->get('/kegiatan')->assertSee('Kuota penuh')->assertDontSee('Peringatan Hari Guru (' . $lewat->tanggal->translatedFormat('j M Y'));
        $this->assertSame(1, PendaftaranKegiatan::count());
    }

    public function test_validasi_dan_honeypot(): void
    {
        $k = $this->kegiatan();

        $this->post('/kegiatan', $this->daftar($k, ['nama' => '', 'no_hp' => 'abc', 'setuju_data' => null]))
            ->assertSessionHasErrors(['nama', 'no_hp', 'setuju_data']);
        $this->post('/kegiatan', $this->daftar($k, ['website' => 'spam']))->assertSessionHasErrors('website');
        $this->assertDatabaseCount('pendaftaran_kegiatan', 0);
    }

    public function test_konfirmasi_tidak_bisa_melebihi_kuota(): void
    {
        $admin = User::factory()->create();
        $k = $this->kegiatan(['kuota' => 2]);
        [$a, $b, $c] = [$this->peserta($k), $this->peserta($k), $this->peserta($k)];

        $this->actingAs($admin)->put("/admin/pendaftaran-kegiatan/{$a->id}", ['aksi' => 'konfirmasi']);
        $this->actingAs($admin)->put("/admin/pendaftaran-kegiatan/{$b->id}", ['aksi' => 'konfirmasi']);
        $this->actingAs($admin)->put("/admin/pendaftaran-kegiatan/{$c->id}", ['aksi' => 'konfirmasi'])->assertSessionHasErrors('kuota');

        $this->assertSame(2, $k->jumlahTerisi());
        $this->assertSame('menunggu', $c->fresh()->status);

        // Menolak peserta terkonfirmasi membebaskan satu kursi.
        $this->actingAs($admin)->put("/admin/pendaftaran-kegiatan/{$a->id}", ['aksi' => 'tolak']);
        $this->actingAs($admin)->put("/admin/pendaftaran-kegiatan/{$c->id}", ['aksi' => 'konfirmasi'])->assertSessionHasNoErrors();
        $this->assertSame(2, $k->jumlahTerisi());
        $this->assertSame($admin->id, $c->fresh()->diverifikasi_oleh);
    }

    public function test_konfirmasi_ulang_peserta_terkonfirmasi_tidak_dihitung_dua_kali(): void
    {
        $admin = User::factory()->create();
        $k = $this->kegiatan(['kuota' => 1]);
        $a = $this->peserta($k, 'dikonfirmasi');

        $this->actingAs($admin)->put("/admin/pendaftaran-kegiatan/{$a->id}", ['aksi' => 'konfirmasi'])->assertSessionHasNoErrors();
        $this->assertSame(1, $k->jumlahTerisi());
    }

    public function test_admin_membuat_mengubah_dan_menghapus_kegiatan(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/kegiatan', ['nama_kegiatan' => 'Class Meeting', 'tanggal' => now()->addMonth()->toDateString(),
            'jam_mulai' => '07:30', 'jam_selesai' => '14:00', 'lokasi' => 'Lapangan', 'kuota' => 80])->assertRedirect('/admin/kegiatan');
        $k = Kegiatan::firstOrFail();
        $this->get('/kegiatan')->assertSee('Class Meeting');

        // Jam selesai sebelum jam mulai ditolak.
        $this->actingAs($admin)->put("/admin/kegiatan/{$k->id}", ['nama_kegiatan' => 'x', 'tanggal' => $k->tanggal->toDateString(),
            'jam_mulai' => '10:00', 'jam_selesai' => '09:00', 'lokasi' => 'x', 'kuota' => 5])->assertSessionHasErrors('jam_selesai');

        $this->actingAs($admin)->delete("/admin/kegiatan/{$k->id}")->assertRedirect('/admin/kegiatan');
        $this->assertDatabaseCount('kegiatan', 0);
    }

    public function test_kuota_tidak_bisa_diturunkan_di_bawah_peserta_terkonfirmasi(): void
    {
        $admin = User::factory()->create();
        $k = $this->kegiatan(['kuota' => 5]);
        $this->peserta($k, 'dikonfirmasi');
        $this->peserta($k, 'dikonfirmasi');

        $this->actingAs($admin)->put("/admin/kegiatan/{$k->id}", ['nama_kegiatan' => 'x', 'tanggal' => $k->tanggal->toDateString(),
            'lokasi' => 'x', 'kuota' => 1])->assertSessionHasErrors('kuota');
        $this->assertSame(5, $k->fresh()->kuota);
    }

    public function test_kegiatan_dengan_pendaftar_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->create();
        $k = $this->kegiatan();
        $this->peserta($k);

        $this->actingAs($admin)->from('/admin/kegiatan')->delete("/admin/kegiatan/{$k->id}")->assertSessionHasErrors('hapus');
        $this->assertDatabaseCount('kegiatan', 1);
    }

    public function test_admin_wajib_login_dan_halaman_admin_tampil(): void
    {
        $k = $this->kegiatan();
        $p = $this->peserta($k);

        $this->get('/admin/kegiatan')->assertRedirect('/login');
        $this->put("/admin/pendaftaran-kegiatan/{$p->id}", ['aksi' => 'konfirmasi'])->assertRedirect('/login');
        $this->assertSame('menunggu', $p->fresh()->status);

        $admin = User::factory()->create();
        $this->actingAs($admin)->get('/admin/kegiatan')->assertOk()->assertSee('Peringatan Hari Guru')->assertSee('1 baru');
        $this->actingAs($admin)->get('/admin/kegiatan/create')->assertOk();
        $this->actingAs($admin)->get("/admin/kegiatan/{$k->id}/edit")->assertOk()->assertSee('value="08:00"', false);
        $this->actingAs($admin)->get("/admin/kegiatan/{$k->id}/peserta")->assertOk()->assertSee($p->kode_unik)->assertSee('081200000000');
    }
}
