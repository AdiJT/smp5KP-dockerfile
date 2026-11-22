<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\Kunjungan;
use App\Models\Lomba;
use App\Models\PendaftaranKegiatan;
use App\Models\PendaftaranLomba;
use App\Models\ReservasiSarana;
use App\Models\Sarana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Admin hanya boleh menghapus pengajuan layanan yang statusnya sudah ditolak. */
class HapusDitolakTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['peran' => ['kunjungan', 'kegiatan', 'lomba', 'reservasi']]);
    }

    public function test_kunjungan_ditolak_terhapus_beserta_suratnya_yang_menunggu_tidak(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('surat/a.pdf', 'isi');
        $tolak = Kunjungan::create(['nama' => 'A', 'instansi' => 'X', 'no_hp' => '081200000000', 'jenis_kunjungan' => 'perpustakaan', 'tanggal' => today(), 'keperluan' => 'Uji', 'setuju_data' => true]);
        $tolak->forceFill(['status' => 'ditolak', 'file_surat' => 'surat/a.pdf'])->save();
        $tunggu = $tolak->replicate(['kode_unik']);
        $tunggu->forceFill(['status' => 'menunggu', 'file_surat' => null])->save();

        $admin = $this->admin();
        $this->actingAs($admin)->delete(route('admin.kunjungan.destroy', $tunggu))->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.kunjungan.destroy', $tolak))->assertRedirect(route('admin.kunjungan.index'));

        $this->assertModelMissing($tolak);
        $this->assertModelExists($tunggu);
        Storage::disk('local')->assertMissing('surat/a.pdf');
    }

    public function test_reservasi_ditolak_terhapus_beserta_itemnya(): void
    {
        $s = Sarana::create(['nama_sarana' => 'Aula', 'kategori' => 'ruang', 'kapasitas' => 100, 'status' => 'tersedia']);
        $r = ReservasiSarana::create(['nama' => 'B', 'jabatan' => 'Guru', 'unit' => 'X', 'no_hp' => '081200000000', 'tanggal' => today(), 'tanggal_kembali' => today(), 'keperluan' => 'Uji', 'setuju_data' => true]);
        $r->item()->create(['sarana_id' => $s->id, 'jumlah' => 1]);

        $admin = $this->admin();
        $this->actingAs($admin)->delete(route('admin.reservasi.destroy', $r))->assertForbidden();
        $r->forceFill(['status' => 'ditolak'])->save();
        $this->actingAs($admin)->delete(route('admin.reservasi.destroy', $r))->assertRedirect(route('admin.reservasi.index'));

        $this->assertModelMissing($r);
        $this->assertDatabaseCount('reservasi_item', 0);
    }

    public function test_pendaftaran_lomba_dan_kegiatan_ditolak_bisa_dihapus(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('karya/b.pdf', 'isi');
        $l = Lomba::create(['nama_lomba' => 'Poster', 'kategori' => 'non-akademik', 'tanggal_buka' => today(), 'deadline' => today()->addWeek()]);
        $pl = PendaftaranLomba::create(['lomba_id' => $l->id, 'nama' => 'C', 'asal_instansi' => 'X', 'no_hp' => '081200000000', 'setuju_data' => true]);
        $k = Kegiatan::create(['nama_kegiatan' => 'Hari Guru', 'tanggal' => today()->addWeek(), 'jam_mulai' => '08:00', 'jam_selesai' => '10:00', 'lokasi' => 'Aula', 'kuota' => 5]);
        $pk = PendaftaranKegiatan::create(['kegiatan_id' => $k->id, 'nama' => 'D', 'no_hp' => '081200000000', 'setuju_data' => true]);

        $admin = $this->admin();
        $this->actingAs($admin)->delete(route('admin.pendaftaran-lomba.hapus', $pl))->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.pendaftaran-kegiatan.hapus', $pk))->assertForbidden();

        $pl->forceFill(['status' => 'ditolak', 'file_karya' => 'karya/b.pdf'])->save();
        $pk->forceFill(['status' => 'ditolak'])->save();
        $this->actingAs($admin)->delete(route('admin.pendaftaran-lomba.hapus', $pl))->assertRedirect(route('admin.lomba.pendaftar', $l));
        $this->actingAs($admin)->delete(route('admin.pendaftaran-kegiatan.hapus', $pk))->assertRedirect(route('admin.kegiatan.peserta', $k));

        $this->assertModelMissing($pl);
        $this->assertModelMissing($pk);
        Storage::disk('local')->assertMissing('karya/b.pdf');
    }

    public function test_role_lain_tidak_bisa_menghapus(): void
    {
        $k = Kunjungan::create(['nama' => 'A', 'instansi' => 'X', 'no_hp' => '081200000000', 'jenis_kunjungan' => 'perpustakaan', 'tanggal' => today(), 'keperluan' => 'Uji', 'setuju_data' => true]);
        $k->forceFill(['status' => 'ditolak'])->save();

        $this->actingAs(User::factory()->create(['peran' => ['berita']]))->delete(route('admin.kunjungan.destroy', $k))->assertForbidden();
        $this->assertModelExists($k);
    }

    public function test_yang_disetujui_hanya_bisa_dihapus_operator_dan_menunggu_tidak_bisa(): void
    {
        $k = Kunjungan::create(['nama' => 'A', 'instansi' => 'X', 'no_hp' => '081200000000', 'jenis_kunjungan' => 'perpustakaan', 'tanggal' => today(), 'keperluan' => 'Uji', 'setuju_data' => true]);
        $operator = User::factory()->create(['peran' => ['operator']]);

        $this->actingAs($operator)->delete(route('admin.kunjungan.destroy', $k))->assertForbidden(); // masih menunggu

        $k->forceFill(['status' => 'disetujui'])->save();
        $this->actingAs($this->admin())->delete(route('admin.kunjungan.destroy', $k))->assertForbidden();
        $this->actingAs($operator)->get(route('admin.kunjungan.show', $k))->assertSee('Hapus Pengajuan');
        $this->actingAs($operator)->delete(route('admin.kunjungan.destroy', $k))->assertRedirect(route('admin.kunjungan.index'));
        $this->assertModelMissing($k);

        $kg = Kegiatan::create(['nama_kegiatan' => 'Hari Guru', 'tanggal' => today()->addWeek(), 'jam_mulai' => '08:00', 'jam_selesai' => '10:00', 'lokasi' => 'Aula', 'kuota' => 5]);
        $pk = PendaftaranKegiatan::create(['kegiatan_id' => $kg->id, 'nama' => 'D', 'no_hp' => '081200000000', 'setuju_data' => true]);
        $pk->forceFill(['status' => 'dikonfirmasi'])->save();
        $this->actingAs($operator)->delete(route('admin.pendaftaran-kegiatan.hapus', $pk))->assertRedirect();
        $this->assertModelMissing($pk);
    }
}
