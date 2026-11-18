<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Unggah surat resmi (opsional) pada pengajuan kunjungan, dan pengingat membawa surat asli. */
class KunjunganSuratTest extends TestCase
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

    private function data(array $ubah = []): array
    {
        return array_merge(['nama' => 'Yohanes Tefa', 'instansi' => 'Dinas Pendidikan', 'jenis_kunjungan' => 'dinas',
            'no_hp' => '081234567890', 'tanggal' => now()->addDays(3)->toDateString(), 'keperluan' => 'Koordinasi.',
            'setuju' => '1', 'setuju_data' => '1'], $ubah);
    }

    public function test_tanpa_surat_tetap_bisa_mengajukan(): void
    {
        $this->post('/kunjungan', $this->data())->assertRedirect('/pengajuan/sukses');

        $this->assertNull(Kunjungan::firstOrFail()->file_surat);
    }

    public function test_surat_disimpan_privat_dengan_nama_acak(): void
    {
        $this->post('/kunjungan', $this->data(['surat' => $this->berkas('surat tugas dinas.pdf')]))->assertRedirect('/pengajuan/sukses');

        $k = Kunjungan::firstOrFail();
        $this->assertStringStartsWith('surat-kunjungan/', $k->file_surat);
        $this->assertStringNotContainsString('surat tugas', $k->file_surat);
        $this->assertSame('surat tugas dinas.pdf', $k->nama_file_surat);
        Storage::disk('local')->assertExists($k->file_surat);
    }

    public function test_surat_berbahaya_atau_terlalu_besar_ditolak(): void
    {
        $this->post('/kunjungan', $this->data(['surat' => $this->berkas('surat.pdf', '<?php echo 1;')]))
            ->assertSessionHasErrors(['surat' => 'Surat harus berupa PDF, JPG, atau PNG.']);
        $this->post('/kunjungan', $this->data(['surat' => $this->berkas('surat.pdf', self::PDF.str_repeat(' ', 5 * 1024 * 1024))]))
            ->assertSessionHasErrors(['surat' => 'Berkas surat maksimal 5 MB.']);
        $this->assertDatabaseCount('kunjungan', 0);
    }

    public function test_pengunjung_tidak_bisa_menentukan_lokasi_berkas_sendiri(): void
    {
        $this->post('/kunjungan', $this->data(['file_surat' => '../../.env']));

        $this->assertNull(Kunjungan::firstOrFail()->file_surat);
    }

    public function test_hanya_admin_yang_bisa_mengunduh_surat(): void
    {
        $this->post('/kunjungan', $this->data(['surat' => $this->berkas('surat.pdf')]));
        $k = Kunjungan::firstOrFail();

        $this->get("/admin/kunjungan/{$k->id}/surat")->assertRedirect('/login');

        $admin = User::factory()->create();
        $this->actingAs($admin)->get("/admin/kunjungan/{$k->id}")->assertSee('Unduh (surat.pdf)');
        $this->actingAs($admin)->get("/admin/kunjungan/{$k->id}/surat")->assertOk()->assertDownload($k->kode_unik.' - surat.pdf');
    }

    public function test_unduh_surat_yang_tidak_ada_404(): void
    {
        $this->post('/kunjungan', $this->data());
        $k = Kunjungan::firstOrFail();

        $admin = User::factory()->create();
        $this->actingAs($admin)->get("/admin/kunjungan/{$k->id}")->assertSee('Tidak diunggah');
        $this->actingAs($admin)->get("/admin/kunjungan/{$k->id}/surat")->assertNotFound();
    }

    public function test_pengingat_bawa_surat_tampil_di_form_sukses_dan_cek_status(): void
    {
        $this->get('/kunjungan')->assertSee(Kunjungan::PENGINGAT_SURAT);

        $this->post('/kunjungan', $this->data());
        $k = Kunjungan::firstOrFail();

        $this->withSession(['kode' => $k->kode_unik])->get('/pengajuan/sukses')->assertSee(Kunjungan::PENGINGAT_SURAT);
        $this->post('/cek-status', ['kode' => $k->kode_unik])->assertSee(Kunjungan::PENGINGAT_SURAT);
    }
}
