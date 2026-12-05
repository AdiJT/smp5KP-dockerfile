<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\ReservasiSarana;
use App\Models\Sarana;
use App\Models\User;
use App\Support\SuratDocx;
use DOMDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;
use ZipArchive;

class SuratPeminjamanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function ajukan(?array $barang = null, array $ubah = []): ReservasiSarana
    {
        if ($barang === null) {
            $p = Sarana::create(['nama_sarana' => 'Proyektor', 'kode_barang' => 'INV-PRJ-01', 'spesifikasi' => 'Epson 3300 lumen', 'kategori' => 'alat', 'jumlah' => 3, 'status' => 'tersedia']);
            $laptop = Sarana::create(['nama_sarana' => 'Laptop Guru', 'kategori' => 'alat', 'jumlah' => 5, 'status' => 'tersedia']);
            $barang = [['sarana_id' => $p->id, 'jumlah' => 2], ['sarana_id' => $laptop->id, 'jumlah' => 1]];
        }

        $this->post('/reservasi', array_merge(['item' => $barang,
            'nama' => 'Maria Goreti', 'asal_peminjam' => 'internal', 'jabatan' => 'Ketua OSIS', 'unit' => 'OSIS SMPN 5', 'no_hp' => '0812 3456 7890',
            'tanggal' => now()->addDays(3)->toDateString(), 'tanggal_kembali' => now()->addDays(4)->toDateString(),
            'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'keperluan' => 'Pentas seni akhir semester', 'setuju' => '1', 'setuju_data' => '1'], $ubah))
            ->assertSessionHasNoErrors();

        return ReservasiSarana::latest('id')->firstOrFail();
    }

    /** XML mentah word/document.xml dari isi berkas .docx. */
    private function xmlDocx(string $isi): string
    {
        $path = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($path, $isi);
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path) === true, 'respons bukan berkas docx yang valid');
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        unlink($path);

        return $xml;
    }

    /** Teks polos dokumen (tanpa tag). */
    private function teksDocx(string $isi): string
    {
        return html_entity_decode(strip_tags(str_replace('</w:p>', "\n", $this->xmlDocx($isi))), ENT_QUOTES | ENT_XML1);
    }

    public function test_surat_terisi_otomatis_dari_template_sekolah_lewat_tautan_halaman_sukses(): void
    {
        $r = $this->ajukan();

        $html = $this->withSession(['kode' => $r->kode_unik])->get('/pengajuan/sukses')->assertOk()->assertSee('Lihat dan Unduh Surat Peminjaman')->getContent();
        preg_match('#href="([^"]*reservasi/surat/[A-Z0-9-]+/pratinjau[^"]*)"#', html_entity_decode($html), $pr);
        $this->assertNotEmpty($pr, 'tautan pratinjau tidak ditemukan');

        $halaman = html_entity_decode($this->get($pr[1])->assertOk()->assertSee('Pratinjau surat')->getContent());
        preg_match('#href="([^"]*reservasi/surat/[A-Z0-9-]+\?[^"]+)"#', $halaman, $m);
        $this->assertNotEmpty($m, 'tautan unduh di halaman pratinjau tidak ditemukan');

        $respons = $this->get($m[1])->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $this->assertStringContainsString('Surat Peminjaman '.$r->kode_unik.'.docx', $respons->headers->get('Content-Disposition'));

        $teks = $this->teksDocx($respons->getContent());
        foreach (['BUKTI PEMINJAMAN BARANG', 'Kode Pengajuan: '.$r->kode_unik, 'Maria Goreti', 'Ketua OSIS, OSIS SMPN 5', 'Pentas seni akhir semester',
            'INV-PRJ-01', 'Epson 3300 lumen', 'Proyektor', 'Laptop Guru', 'Menyatakan', 'Selanjutnya', 'Kepala Tata Usaha',
            now()->addDays(4)->translatedFormat('j F Y')] as $diharapkan) {
            $this->assertStringContainsString($diharapkan, $teks);
        }
        $this->assertStringNotContainsString('{{', $teks, 'ada penanda yang belum terisi');
        $this->assertSame(1, preg_match('/Kupang, '.preg_quote($r->created_at->translatedFormat('j F Y'), '/').'/', $teks));
    }

    public function test_surat_sarana_memuat_ruang_dan_jam_pemakaian(): void
    {
        $aula = Sarana::create(['nama_sarana' => 'Aula Serbaguna', 'kategori' => 'ruang', 'kapasitas' => 200, 'jumlah' => 1, 'status' => 'tersedia']);
        $r = $this->ajukan([['sarana_id' => $aula->id, 'jumlah' => 1]]);
        $isi = $this->teksDocx($this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890', 'unduh' => '1'])->getContent());

        $this->assertStringContainsString('Aula Serbaguna', $isi);
        $this->assertStringContainsString('08.00–12.00 WITA', $isi);
    }

    public function test_kop_dan_logo_dari_berkas_sekolah_tetap_ada(): void
    {
        $r = $this->ajukan();
        $isi = $this->get(URL::temporarySignedRoute('reservasi.surat', now()->addHour(), ['kode' => $r->kode_unik]))->getContent();

        $path = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($path, $isi);
        $zip = new ZipArchive;
        $zip->open($path);
        $header = $zip->getFromName('word/header1.xml');
        $ada = $zip->locateName('word/media/image1.png') !== false;
        $zip->close();
        unlink($path);

        $this->assertStringContainsString('DINAS PEMERINTAH KOTA KUPANG', strip_tags($header));
        $this->assertTrue($ada, 'gambar logo/kop hilang');
    }

    public function test_baris_kelima_hanya_ada_bila_dipakai_dan_xml_tetap_valid_dengan_karakter_khusus(): void
    {
        $dua = $this->ajukan();
        $xml2 = $this->xmlDocx($this->get(URL::temporarySignedRoute('reservasi.surat', now()->addHour(), ['kode' => $dua->kode_unik]))->getContent());

        $barang = collect(range(1, 5))->map(fn ($n) => ['sarana_id' => Sarana::create(['nama_sarana' => "Kursi & Meja <$n>", 'kategori' => 'alat', 'jumlah' => 9, 'status' => 'tersedia'])->id, 'jumlah' => 1])->all();
        $lima = $this->ajukan($barang, ['keperluan' => 'Acara "Seni" & Budaya <2026>']);
        $isi5 = $this->get(URL::temporarySignedRoute('reservasi.surat', now()->addHour(), ['kode' => $lima->kode_unik]))->getContent();
        $xml5 = $this->xmlDocx($isi5);

        $hitungBaris = fn ($x) => preg_match_all('/<w:tr[ >]/', $x);
        $this->assertSame(6, $hitungBaris($xml2)); // judul + 4 baris barang + 1 baris tanda tangan
        $this->assertSame(7, $hitungBaris($xml5)); // + baris ke-5

        $dom = new DOMDocument;
        $this->assertTrue($dom->loadXML($xml5), 'XML tidak valid setelah diisi karakter khusus');
        $teks = $this->teksDocx($isi5);
        $this->assertStringContainsString('Kursi & Meja <5>', $teks);
        $this->assertStringContainsString('Acara "Seni" & Budaya <2026>', $teks);
    }

    public function test_tautan_surat_diubah_atau_tanpa_tanda_tangan_ditolak(): void
    {
        $r = $this->ajukan();

        $this->get('/reservasi/surat/'.$r->kode_unik)->assertForbidden();
        $this->get(URL::temporarySignedRoute('reservasi.surat', now()->addHours(2), ['kode' => $r->kode_unik]).'x')->assertForbidden();
        $this->get(URL::temporarySignedRoute('reservasi.surat', now()->subMinute(), ['kode' => $r->kode_unik]))->assertForbidden(); // kedaluwarsa
        $this->get(URL::temporarySignedRoute('reservasi.surat', now()->addHour(), ['kode' => 'RSV-TIDAKADA']))->assertNotFound();
    }

    public function test_dari_cek_status_butuh_kode_dan_empat_digit_hp(): void
    {
        $r = $this->ajukan();

        $this->post('/cek-status', ['kode' => $r->kode_unik])->assertOk()->assertSee('Lihat Surat');

        $this->assertStringContainsString($r->kode_unik, $this->teksDocx($this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890', 'unduh' => '1'])->assertOk()->getContent()));
        $this->post('/reservasi/surat', ['kode' => strtolower($r->kode_unik), 'hp4' => '7890'])->assertOk();
        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '0000'])->assertSessionHasErrors(['hp4' => 'Kode atau 4 digit nomor WhatsApp tidak cocok.']);
        $this->post('/reservasi/surat', ['kode' => 'RSV-TIDAKADA', 'hp4' => '7890'])->assertSessionHasErrors(['hp4' => 'Kode atau 4 digit nomor WhatsApp tidak cocok.']);
        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => 'abcd'])->assertSessionHasErrors('hp4');
    }

    public function test_admin_mengunduh_surat_hanya_role_reservasi(): void
    {
        $r = $this->ajukan();

        $this->get("/admin/reservasi/{$r->id}/surat")->assertRedirect('/login');
        $this->actingAs(User::factory()->peran('galeri')->create())->get("/admin/reservasi/{$r->id}/surat")->assertForbidden();

        $admin = User::factory()->peran('reservasi')->create();
        $this->actingAs($admin)->get("/admin/reservasi/{$r->id}")->assertOk()->assertSee('Lihat Surat Peminjaman');
        $this->assertStringContainsString($r->kode_unik, $this->teksDocx($this->actingAs($admin)->get("/admin/reservasi/{$r->id}/surat?unduh=1")->assertOk()->getContent()));
    }

    public function test_penandatangan_diisi_saat_menyetujui_dan_tercetak_tanpa_mengulang_kepala_tu(): void
    {
        $r = $this->ajukan();
        $admin = User::factory()->peran('reservasi')->create(['username' => 'tu']);
        $teks = fn () => $this->teksDocx($this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890', 'unduh' => '1'])->getContent());

        // Sebelum disetujui: titik-titik (ditulis tangan).
        $this->assertStringContainsString('. . . . . . . . . . . . . . . . . . . . . . . .', $teks());

        // Menyetujui tanpa nama penandatangan ditolak.
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1'])->assertSessionHasErrors(['nama_pemberi', 'jabatan_pemberi', 'nama_kepala_tu']);
        $this->assertSame('menunggu', $r->fresh()->status);

        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", [
            'aksi' => 'setujui', 'sudah_cek' => '1', 'nama_pemberi' => 'Ibu Pemberi Sarana', 'jabatan_pemberi' => 'Pengelola Sarpras', 'nama_kepala_tu' => 'Bapak Kepala TU, S.Pd.',
        ])->assertSessionHasNoErrors();
        $isi = $teks();

        // Nama pemberi pinjaman tercetak (kalimat pembuka dan kolom tanda tangan), jabatannya juga.
        $this->assertSame(2, substr_count($isi, 'Ibu Pemberi Sarana'));
        $this->assertStringContainsString('Pengelola Sarpras', $isi);
        // "Kepala Tata Usaha" hanya satu kali (kolom Mengetahui); kolom ketiga menjadi Peminjam + nama peminjam.
        $this->assertSame(1, substr_count($isi, 'Kepala Tata Usaha'));
        $this->assertSame(1, substr_count($isi, 'Bapak Kepala TU, S.Pd.'));
        $this->assertStringContainsString('Peminjam', $isi);
        $this->assertGreaterThanOrEqual(2, substr_count($isi, 'Maria Goreti'));

        // Log hanya mencatat nama kolom, bukan nama yang diketik.
        $this->assertStringNotContainsString('Ibu Pemberi Sarana', json_encode(LogAktivitas::all()->toArray()));

        // Menolak tidak memerlukan nama penandatangan, dan menghapus isian lama.
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Dibatalkan.'])->assertSessionHasNoErrors();
        $this->assertNull($r->fresh()->nama_pemberi);
    }

    public function test_halaman_pengaturan_dan_unduh_template_bawaan(): void
    {
        $admin = User::factory()->peran('reservasi')->create();

        $this->actingAs($admin)->get('/admin/pengaturan-surat')->assertOk()->assertSee('Pengaturan Surat Peminjaman')->assertSee('berkas bawaan sekolah');
        $this->assertStringContainsString('{{KODE}}', $this->xmlDocx($this->actingAs($admin)->get('/admin/pengaturan-surat/template')->assertOk()->streamedContent()));

        $this->actingAs(User::factory()->peran('galeri')->create())->get('/admin/pengaturan-surat')->assertForbidden();
        $this->actingAs(User::factory()->peran('galeri')->create())->post('/admin/pengaturan-surat/template', [])->assertForbidden();
    }

    public function test_ganti_template_valid_dipakai_dan_bisa_dikembalikan(): void
    {
        $r = $this->ajukan();
        $admin = User::factory()->peran('reservasi')->create();

        // Template pengganti: berkas bawaan dengan satu kalimat diubah (penanda tetap utuh).
        $isi = file_get_contents(resource_path(SuratDocx::TEMPLATE_BAWAAN));
        $path = tempnam(sys_get_temp_dir(), 'tpl');
        file_put_contents($path, $isi);
        $zip = new ZipArchive;
        $zip->open($path);
        $zip->addFromString('word/document.xml', str_replace('BUKTI PEMINJAMAN BARANG', 'TANDA TERIMA PEMINJAMAN', $zip->getFromName('word/document.xml')));
        $zip->close();
        $baru = UploadedFile::fake()->createWithContent('template.docx', file_get_contents($path));
        unlink($path);

        $this->actingAs($admin)->post('/admin/pengaturan-surat/template', ['template' => $baru])->assertRedirect('/admin/pengaturan-surat')->assertSessionHasNoErrors();
        $this->assertTrue(SuratDocx::adaTemplateKustom());

        $teks = $this->teksDocx($this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890', 'unduh' => '1'])->getContent());
        $this->assertStringContainsString('TANDA TERIMA PEMINJAMAN', $teks);
        $this->assertStringContainsString($r->kode_unik, $teks);

        $this->actingAs($admin)->delete('/admin/pengaturan-surat/template')->assertRedirect('/admin/pengaturan-surat');
        $this->assertFalse(SuratDocx::adaTemplateKustom());
        $this->assertStringContainsString('BUKTI PEMINJAMAN BARANG', $this->teksDocx($this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890', 'unduh' => '1'])->getContent()));
    }

    public function test_template_pengganti_yang_rusak_atau_tanpa_penanda_ditolak(): void
    {
        $admin = User::factory()->peran('reservasi')->create();

        $bukanDocx = UploadedFile::fake()->createWithContent('palsu.docx', 'ini bukan zip');
        $this->actingAs($admin)->post('/admin/pengaturan-surat/template', ['template' => $bukanDocx])->assertSessionHasErrors('template');

        $path = tempnam(sys_get_temp_dir(), 'tpl');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('word/document.xml', '<w:document><w:body><w:p><w:r><w:t>Tanpa penanda apa pun</w:t></w:r></w:p></w:body></w:document>');
        $zip->close();
        $tanpaPenanda = UploadedFile::fake()->createWithContent('kosong.docx', file_get_contents($path));
        unlink($path);
        $this->actingAs($admin)->post('/admin/pengaturan-surat/template', ['template' => $tanpaPenanda])->assertSessionHasErrors('template');

        $this->actingAs($admin)->post('/admin/pengaturan-surat/template', ['template' => UploadedFile::fake()->create('gambar.png', 10)])->assertSessionHasErrors('template');
        $this->assertFalse(SuratDocx::adaTemplateKustom());
        $this->assertNull(Pengaturan::find('surat_template'));
    }

    public function test_nomor_wa_peminjam_tercetak_di_surat(): void
    {
        $r = $this->ajukan();
        $teks = $this->teksDocx($this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890', 'unduh' => '1'])->getContent());

        $this->assertStringContainsString($r->no_hp, $teks);
    }

    public function test_pratinjau_menampilkan_surat_yang_sama_dengan_unduhan_dan_tautan_harus_bertanda_tangan(): void
    {
        $r = $this->ajukan();
        $url = URL::temporarySignedRoute('reservasi.surat.pratinjau', now()->addHour(), ['kode' => $r->kode_unik]);

        $html = $this->get($url)->assertOk()->assertHeader('Cache-Control', 'no-store, private')
            ->assertSee('assets/vendor/docx-preview.min.js', false)->assertSee('assets/vendor/jszip.min.js', false)
            ->assertSee('Unduh Surat (Word)')->assertSee('Cek Status')->getContent();

        // Berkas yang disematkan untuk pratinjau = surat Word terisi (kode, nama, barang).
        preg_match('#<script id="isi-docx" type="text/plain">([^<]+)</script>#', $html, $m);
        $teks = $this->teksDocx(base64_decode($m[1]));
        foreach (['Kode Pengajuan: '.$r->kode_unik, 'Maria Goreti', 'Proyektor', 'INV-PRJ-01', 'Pentas seni akhir semester'] as $diharapkan) {
            $this->assertStringContainsString($diharapkan, $teks);
        }

        $this->get('/reservasi/surat/'.$r->kode_unik.'/pratinjau')->assertForbidden();
        $this->get($url.'x')->assertForbidden();
        $this->get(URL::temporarySignedRoute('reservasi.surat.pratinjau', now()->subMinute(), ['kode' => $r->kode_unik]))->assertForbidden();
        $this->get(URL::temporarySignedRoute('reservasi.surat.pratinjau', now()->addHour(), ['kode' => 'RSV-TIDAKADA']))->assertNotFound();
    }

    public function test_pratinjau_dari_cek_status_butuh_kode_dan_hp_lalu_unduh_lewat_formulir(): void
    {
        $r = $this->ajukan();

        $halaman = $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890'])->assertOk()->assertSee('Pratinjau surat')
            ->assertSee('name="unduh"', false)->assertSee('name="hp4" value="7890"', false)->getContent();
        $this->assertStringNotContainsString('Content-Disposition', $halaman);

        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '0000'])->assertSessionHasErrors('hp4');
        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890', 'unduh' => '1'])->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    }

    public function test_admin_pratinjau_dan_unduh_dijaga_role(): void
    {
        $r = $this->ajukan();
        $admin = User::factory()->peran('reservasi')->create();

        $this->get("/admin/reservasi/{$r->id}/surat")->assertRedirect('/login');
        $this->actingAs(User::factory()->peran('galeri')->create())->get("/admin/reservasi/{$r->id}/surat?unduh=1")->assertForbidden();

        $this->actingAs($admin)->get("/admin/reservasi/{$r->id}/surat")->assertOk()->assertSee('Pratinjau surat')->assertSee('Kembali ke rincian')
            ->assertSee("/admin/reservasi/{$r->id}/surat?unduh=1", false);
        $this->actingAs($admin)->get("/admin/reservasi/{$r->id}/surat?unduh=1")->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    }
}
