<?php

namespace Tests\Feature;

use App\Models\Lomba;
use App\Models\PendaftaranLomba;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LombaTest extends TestCase
{
    use RefreshDatabase;

    private const PDF = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF";

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    /** Berkas nyata di disk, agar tipe diperiksa dari ISI berkas, bukan dari namanya. */
    private function berkas(string $nama, string $isi = self::PDF): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($path, $isi);

        return new UploadedFile($path, $nama, null, null, true);
    }

    private function lomba(array $ubah = []): Lomba
    {
        return Lomba::create(array_merge(['nama_lomba' => 'Lomba Poster Digital', 'kategori' => 'non-akademik',
            'tanggal_buka' => today()->subDay(), 'deadline' => today()->addWeek(), 'kuota' => null], $ubah));
    }

    private function daftar(Lomba $l, array $ubah = []): array
    {
        return array_merge(['lomba_id' => $l->id, 'nama' => 'Maria Goreti', 'asal_instansi' => 'SMPN 5 Kupang',
            'kelas' => 'VIII A', 'no_hp' => '0812 3456 7890', 'judul_karya' => 'Literasi Kita', 'berkas' => $this->berkas('poster.pdf'),
            'setuju' => '1', 'setuju_data' => '1'], $ubah);
    }

    public function test_peserta_mendaftar_dan_karya_disimpan_privat(): void
    {
        $l = $this->lomba();

        $this->get('/lomba')->assertOk()->assertSee('Lomba Poster Digital');
        $this->post('/lomba', $this->daftar($l))->assertRedirect('/pengajuan/sukses');

        $p = PendaftaranLomba::firstOrFail();
        $this->assertMatchesRegularExpression('/^LMB-[A-Z0-9]{8}$/', $p->kode_unik);
        $this->assertStringStartsWith('karya-lomba/', $p->file_karya);
        $this->assertStringNotContainsString('poster', $p->file_karya); // nama acak, bukan nama asli
        $this->assertSame('poster.pdf', $p->nama_file_asli);
        Storage::disk('local')->assertExists($p->file_karya);
        $this->assertFileDoesNotExist(public_path('storage/'.$p->file_karya)); // tidak di folder publik
    }

    public function test_berkas_berbahaya_atau_terlalu_besar_ditolak(): void
    {
        $l = $this->lomba();

        $this->post('/lomba', $this->daftar($l, ['berkas' => $this->berkas('poster.pdf', '<?php echo 1;')]))->assertSessionHasErrors('berkas');
        $this->post('/lomba', $this->daftar($l, ['berkas' => $this->berkas('skrip.php', '<?php echo 1;')]))->assertSessionHasErrors('berkas');
        $this->post('/lomba', $this->daftar($l, ['berkas' => $this->berkas('besar.pdf', self::PDF.str_repeat(' ', 5 * 1024 * 1024))]))
            ->assertSessionHasErrors(['berkas' => 'Berkas karya maksimal 5 MB.']);
        $this->assertDatabaseCount('pendaftaran_lomba', 0);
    }

    public function test_lomba_tutup_belum_buka_atau_penuh_ditolak(): void
    {
        $tutup = $this->lomba(['deadline' => today()->subDay(), 'tanggal_buka' => today()->subWeek()]);
        $belum = $this->lomba(['tanggal_buka' => today()->addDay()]);
        $penuh = $this->lomba(['kuota' => 1]);
        $this->post('/lomba', $this->daftar($penuh));

        $this->post('/lomba', $this->daftar($tutup))->assertSessionHasErrors('lomba_id');
        $this->post('/lomba', $this->daftar($belum))->assertSessionHasErrors('lomba_id');
        $this->post('/lomba', $this->daftar($penuh))->assertSessionHasErrors(['lomba_id' => 'Kuota lomba ini sudah penuh.']);
        $this->assertDatabaseCount('pendaftaran_lomba', 1);
    }

    public function test_admin_mengunduh_karya_dan_pengunjung_tidak_bisa(): void
    {
        $this->post('/lomba', $this->daftar($this->lomba()));
        $p = PendaftaranLomba::firstOrFail();

        $this->get("/admin/pendaftaran-lomba/{$p->id}/unduh")->assertRedirect('/login');

        $this->actingAs(User::factory()->create())->get("/admin/pendaftaran-lomba/{$p->id}/unduh")
            ->assertOk()->assertDownload($p->kode_unik.' - poster.pdf');
    }

    public function test_alur_revisi_unggah_ulang_dengan_verifikasi_nomor_hp(): void
    {
        $admin = User::factory()->create();
        $this->post('/lomba', $this->daftar($this->lomba()));
        $p = PendaftaranLomba::firstOrFail();
        $lama = $p->file_karya;

        // Panitia meminta revisi; catatan wajib.
        $this->actingAs($admin)->put("/admin/pendaftaran-lomba/{$p->id}", ['status' => 'revisi'])->assertSessionHasErrors('catatan_panitia');
        $this->actingAs($admin)->put("/admin/pendaftaran-lomba/{$p->id}", ['status' => 'revisi', 'catatan_panitia' => 'Resolusi poster terlalu kecil.']);
        auth()->logout();

        $this->post('/cek-status', ['kode' => $p->kode_unik])->assertSee('Revisi')->assertSee('Resolusi poster terlalu kecil.')->assertSee('Unggah Ulang Berkas');

        // 4 digit HP salah: ditolak, berkas lama tetap.
        $this->from('/cek-status')->post('/lomba/revisi', ['kode' => $p->kode_unik, 'hp4' => '0000', 'berkas' => $this->berkas('baru.pdf')])
            ->assertRedirect('/cek-status')->assertSessionHasErrors('hp4');
        $this->assertSame($lama, $p->fresh()->file_karya);

        // 4 digit benar: berkas diganti, status kembali menunggu, berkas lama dihapus.
        $this->from('/cek-status')->post('/lomba/revisi', ['kode' => $p->kode_unik, 'hp4' => '7890', 'berkas' => $this->berkas('baru.pdf')])
            ->assertRedirect('/cek-status')->assertSessionHasNoErrors();
        $p->refresh();
        $this->assertSame('menunggu', $p->status);
        $this->assertSame('baru.pdf', $p->nama_file_asli);
        Storage::disk('local')->assertMissing($lama);
        Storage::disk('local')->assertExists($p->file_karya);

        // Hasil kode yang sama tetap tampil setelah kembali ke Cek Status.
        $this->get('/cek-status')->assertSee($p->kode_unik)->assertSee('Berkas perbaikan terkirim');
    }

    public function test_unggah_ulang_ditolak_jika_tidak_sedang_revisi(): void
    {
        $this->post('/lomba', $this->daftar($this->lomba()));
        $p = PendaftaranLomba::firstOrFail();

        $this->from('/cek-status')->post('/lomba/revisi', ['kode' => $p->kode_unik, 'hp4' => '7890', 'berkas' => $this->berkas('baru.pdf')])
            ->assertSessionHasErrors(['hp4' => 'Pendaftaran ini tidak sedang diminta revisi.']);
    }

    public function test_admin_menerima_dan_mengisi_juara_tampil_di_cek_status(): void
    {
        $admin = User::factory()->create();
        $this->post('/lomba', $this->daftar($this->lomba()));
        $p = PendaftaranLomba::firstOrFail();

        $this->actingAs($admin)->put("/admin/pendaftaran-lomba/{$p->id}", ['status' => 'diterima', 'juara' => 'Juara 1'])
            ->assertRedirect("/admin/pendaftaran-lomba/{$p->id}");
        $this->assertSame($admin->id, $p->fresh()->diverifikasi_oleh);
        $this->post('/cek-status', ['kode' => $p->kode_unik])->assertSee('Diterima')->assertSee('Juara 1')->assertDontSee('7890');
    }

    public function test_pengunjung_tidak_bisa_mengisi_status_atau_juara_sendiri(): void
    {
        $this->post('/lomba', $this->daftar($this->lomba(), ['status' => 'diterima', 'juara' => 'Juara 1', 'file_karya' => '../../.env']));
        $p = PendaftaranLomba::firstOrFail()->fresh();

        $this->assertSame('menunggu', $p->status);
        $this->assertNull($p->juara);
        $this->assertStringStartsWith('karya-lomba/', $p->file_karya);
    }

    public function test_admin_kelola_lomba_dan_tidak_bisa_hapus_jika_ada_pendaftar(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin)->post('/admin/lomba', ['nama_lomba' => 'Lomba Puisi', 'kategori' => 'non-akademik', 'deadline' => today()->addWeek()->toDateString()])
            ->assertRedirect('/admin/lomba');
        $l = Lomba::firstOrFail();
        $this->assertNull($l->tanggal_buka);

        $this->actingAs($admin)->put("/admin/lomba/{$l->id}", ['nama_lomba' => 'x', 'kategori' => 'akademik',
            'tanggal_buka' => today()->addWeek()->toDateString(), 'deadline' => today()->toDateString()])->assertSessionHasErrors('deadline');

        auth()->logout();
        $this->post('/lomba', $this->daftar($l));
        $this->actingAs($admin)->from('/admin/lomba')->delete("/admin/lomba/{$l->id}")->assertSessionHasErrors('hapus');
        $this->assertDatabaseCount('lomba', 1);
    }

    public function test_halaman_admin_tampil_dan_wajib_login(): void
    {
        $l = $this->lomba();
        $this->post('/lomba', $this->daftar($l));
        $p = PendaftaranLomba::firstOrFail();

        $this->get('/admin/lomba')->assertRedirect('/login');
        $this->put("/admin/pendaftaran-lomba/{$p->id}", ['status' => 'diterima'])->assertRedirect('/login');

        $admin = User::factory()->create();
        $this->actingAs($admin)->get('/admin/lomba')->assertOk()->assertSee('Lomba Poster Digital')->assertSee('1 baru');
        $this->actingAs($admin)->get('/admin/lomba/create')->assertOk();
        $this->actingAs($admin)->get("/admin/lomba/{$l->id}/edit")->assertOk();
        $this->actingAs($admin)->get("/admin/lomba/{$l->id}/pendaftar")->assertOk()->assertSee($p->kode_unik);
        $this->actingAs($admin)->get("/admin/pendaftaran-lomba/{$p->id}")->assertOk()->assertSee('081234567890')->assertSee('poster.pdf');
    }

    public function test_karya_dimatikan_pendaftaran_tanpa_judul_dan_berkas_tapi_dengan_kelas(): void
    {
        config(['smpn5.karya_lomba' => false]);
        $l = $this->lomba();

        $this->get('/lomba')->assertOk()->assertSee('name="kelas"', false)->assertDontSee('name="berkas"', false)->assertDontSee('name="judul_karya"', false);

        $this->post('/lomba', ['lomba_id' => $l->id, 'nama' => 'Maria', 'asal_instansi' => 'SMPN 5', 'no_hp' => '081234567890', 'setuju_data' => '1'])
            ->assertSessionHasErrors('kelas');

        $this->post('/lomba', ['lomba_id' => $l->id, 'nama' => 'Maria', 'asal_instansi' => 'SMPN 5', 'kelas' => 'VII B', 'no_hp' => '081234567890', 'setuju_data' => '1'])
            ->assertSessionHasNoErrors()->assertRedirect('/pengajuan/sukses');

        $d = PendaftaranLomba::firstOrFail();
        $this->assertSame('VII B', $d->kelas);
        $this->assertNull($d->file_karya);

        $admin = User::factory()->peran('lomba')->create();
        $this->actingAs($admin)->get("/admin/pendaftaran-lomba/{$d->id}")->assertOk()->assertSee('VII B')->assertDontSee('Unduh karya');
        $this->actingAs($admin)->get("/admin/pendaftaran-lomba/{$d->id}/unduh")->assertNotFound();
        $this->post('/lomba/revisi', ['kode' => $d->kode_unik, 'hp4' => '7890', 'berkas' => $this->berkas('x.pdf')])->assertNotFound();
    }

    public function test_pendaftaran_tim_dengan_anggota_beda_kelas(): void
    {
        $l = $this->lomba();
        $this->get('/lomba')->assertOk()->assertSee('Peserta tunggal')->assertSee('Tambah Anggota');

        $this->post('/lomba', $this->daftar($l, ['jenis_peserta' => 'tim', 'nama_tim' => 'Tim Garuda', 'nama' => 'Ketua Budi', 'kelas' => 'VIII A',
            'anggota' => [['nama' => 'Siti', 'kelas' => 'VII B'], ['nama' => 'Andi', 'kelas' => 'IX C'], ['nama' => '', 'kelas' => '']]]))->assertRedirect('/pengajuan/sukses');

        $p = PendaftaranLomba::with('anggota')->firstOrFail();
        $this->assertTrue($p->adalahTim());
        $this->assertSame('Tim Garuda', $p->nama_tim);
        $this->assertSame(['Siti', 'Andi'], $p->anggota->pluck('nama')->all()); // baris kosong dibuang
        $this->assertSame(['VII B', 'IX C'], $p->anggota->pluck('kelas')->all()); // kelas boleh berbeda
        $this->assertSame('Tim Garuda (3 orang)', $p->labelPeserta());

        // Cek Status menampilkan tim dan jumlah anggota, bukan nama anggota.
        $this->post('/cek-status', ['kode' => $p->kode_unik])->assertSee('Tim Garuda (3 orang)')->assertDontSee('Siti')->assertDontSee('Andi');

        // Admin melihat setiap anggota dengan kelasnya.
        $admin = User::factory()->create(['peran' => ['lomba']]);
        $this->actingAs($admin)->get(route('admin.lomba.pendaftar', $l))->assertSee('Tim Garuda (3 orang)')->assertSee('Ketua: Ketua Budi');
        $this->actingAs($admin)->get(route('admin.pendaftaran-lomba.show', $p))->assertSee('Anggota Tim (2)')->assertSee('Siti')->assertSee('VII B')->assertSee('IX C');
    }

    public function test_validasi_tim_nama_tim_dan_anggota_wajib_dan_tunggal_mengabaikan_anggota(): void
    {
        $l = $this->lomba();
        $tim = fn (array $u) => $this->daftar($l, ['jenis_peserta' => 'tim'] + $u);

        $this->post('/lomba', $tim(['anggota' => [['nama' => 'Siti', 'kelas' => 'VII B']]]))->assertSessionHasErrors('nama_tim');
        $this->post('/lomba', $tim(['nama_tim' => 'Tim A']))->assertSessionHasErrors('anggota');
        $this->post('/lomba', $tim(['nama_tim' => 'Tim A', 'anggota' => [['nama' => 'Siti', 'kelas' => '']]]))->assertSessionHasErrors('anggota.0.kelas');
        $this->post('/lomba', $tim(['nama_tim' => 'Tim A', 'anggota' => array_fill(0, 11, ['nama' => 'X', 'kelas' => 'VII A'])]))->assertSessionHasErrors('anggota');
        $this->assertDatabaseCount('pendaftaran_lomba', 0);

        // Peserta tunggal: isian tim dan anggota yang ikut terkirim diabaikan.
        $this->post('/lomba', $this->daftar($l, ['nama_tim' => 'Sisa', 'anggota' => [['nama' => 'Siti', 'kelas' => 'VII B']]]))->assertSessionHasNoErrors();
        $p = PendaftaranLomba::firstOrFail();
        $this->assertSame('tunggal', $p->jenis_peserta);
        $this->assertNull($p->nama_tim);
        $this->assertSame(0, $p->anggota()->count());
    }

    public function test_menghapus_pendaftaran_tim_ikut_menghapus_anggotanya(): void
    {
        $l = $this->lomba();
        $this->post('/lomba', $this->daftar($l, ['jenis_peserta' => 'tim', 'nama_tim' => 'Tim A', 'anggota' => [['nama' => 'Siti', 'kelas' => 'VII B']]]));
        $p = PendaftaranLomba::firstOrFail();
        $this->assertDatabaseCount('anggota_lomba', 1);

        $p->delete();
        $this->assertDatabaseCount('anggota_lomba', 0);
    }
}
