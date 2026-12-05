<?php

namespace Tests\Feature;

use App\Models\ReservasiSarana;
use App\Models\RiwayatPeminjaman;
use App\Models\Sarana;
use App\Models\User;
use App\Support\Xlsx;
use DOMDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

/** Arsip peminjaman yang disetujui: tersimpan di tabel, ditulis ke berkas spreadsheet, bisa dilihat dan diunduh. */
class RiwayatPeminjamanTest extends TestCase
{
    use RefreshDatabase;

    private const PENANDATANGAN = ['nama_pemberi' => 'Ibu Pemberi', 'jabatan_pemberi' => 'Pengelola Sarpras', 'nama_kepala_tu' => 'Bapak Kepala TU'];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function pengajuan(string $nama = 'Maria Goreti', string $barang = 'Laptop', int $jumlah = 2): ReservasiSarana
    {
        $s = Sarana::firstOrCreate(['nama_sarana' => $barang], ['kategori' => 'alat', 'jumlah' => 10, 'status' => 'tersedia', 'kode_barang' => 'INV-'.strtoupper(substr($barang, 0, 3))]);
        $r = ReservasiSarana::create(['nama' => $nama, 'jabatan' => 'Ketua OSIS', 'unit' => 'OSIS SMPN 5', 'no_hp' => '081234567890',
            'tanggal' => now()->addDays(3), 'tanggal_kembali' => now()->addDays(5), 'keperluan' => 'Pentas seni & "perpisahan" <akhir>', 'setuju_data' => true]);
        $r->item()->create(['sarana_id' => $s->id, 'jumlah' => $jumlah]);

        return $r;
    }

    private function admin(): User
    {
        return User::factory()->create(['peran' => ['reservasi'], 'name' => 'Pengelola Sarana']);
    }

    private function setujui(ReservasiSarana $r, ?User $admin = null)
    {
        return $this->actingAs($admin ?? $this->admin())->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1'] + self::PENANDATANGAN);
    }

    /** Isi semua bagian XML dari berkas .xlsx yang tersimpan; sekaligus memastikan semuanya XML yang sah. */
    private function bagianXlsx(): array
    {
        $this->assertTrue(Storage::disk('local')->exists(RiwayatPeminjaman::BERKAS));
        $zip = new ZipArchive;
        $this->assertTrue($zip->open(Storage::disk('local')->path(RiwayatPeminjaman::BERKAS)) === true);
        $hasil = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $nama = $zip->getNameIndex($i);
            $isi = $zip->getFromIndex($i);
            $dom = new DOMDocument;
            $this->assertTrue($dom->loadXML($isi), "$nama bukan XML yang sah");
            $hasil[$nama] = $isi;
        }

        return $hasil;
    }

    public function test_persetujuan_mencatat_riwayat_dan_menulis_berkas_spreadsheet(): void
    {
        $r = $this->pengajuan();
        $this->setujui($r)->assertSessionHasNoErrors();

        $b = RiwayatPeminjaman::firstOrFail();
        $this->assertSame($r->kode_unik, $b->kode_unik);
        $this->assertSame('disetujui', $b->status);
        $this->assertSame('Barang', $b->jenis);
        $this->assertSame('Laptop (2)', $b->rincian);
        $this->assertSame('Pengelola Sarana', $b->disetujui_oleh);
        $this->assertSame(['Ibu Pemberi', 'Pengelola Sarpras', 'Bapak Kepala TU'], [$b->nama_pemberi, $b->jabatan_pemberi, $b->nama_kepala_tu]);

        $bagian = $this->bagianXlsx();
        foreach (['[Content_Types].xml', '_rels/.rels', 'xl/workbook.xml', 'xl/_rels/workbook.xml.rels', 'xl/styles.xml', 'xl/worksheets/sheet1.xml'] as $wajib) {
            $this->assertArrayHasKey($wajib, $bagian);
        }
        $lembar = $bagian['xl/worksheets/sheet1.xml'];
        foreach (['Kode', 'Peminjam', 'Sarana / Barang', 'Kepala Tata Usaha', $r->kode_unik, 'Maria Goreti', 'Laptop (2)', 'Disetujui', 'Ibu Pemberi', 'Bapak Kepala TU'] as $isi) {
            $this->assertStringContainsString($isi, $lembar);
        }
        // Karakter khusus pada keperluan aman di XML.
        $this->assertStringContainsString('Pentas seni &amp; &quot;perpisahan&quot; &lt;akhir&gt;', $lembar);
        $this->assertStringContainsString('<autoFilter ref="A1:S2"/>', $lembar);
    }

    public function test_pengajuan_menunggu_dan_ditolak_tidak_masuk_riwayat(): void
    {
        $menunggu = $this->pengajuan('Budi Menunggu');
        $ditolak = $this->pengajuan('Siti Ditolak');
        $this->actingAs($this->admin())->put("/admin/reservasi/{$ditolak->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Tidak tersedia.'])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('riwayat_peminjaman', 0);
        $this->assertFalse(Storage::disk('local')->exists(RiwayatPeminjaman::BERKAS));
    }

    public function test_pengembalian_dan_pembatalan_memperbarui_status_riwayat(): void
    {
        $admin = $this->admin();
        $r = $this->pengajuan();
        $this->setujui($r, $admin);

        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}/kembali");
        $b = RiwayatPeminjaman::firstOrFail();
        $this->assertSame('dikembalikan', $b->status);
        $this->assertNotNull($b->dikembalikan_pada);
        $this->assertStringContainsString('Sudah dikembalikan', $this->bagianXlsx()['xl/worksheets/sheet1.xml']);

        // Tanda dikembalikan dibatalkan (salah pencet): kembali Disetujui.
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}/kembali");
        $this->assertSame('disetujui', $b->fresh()->status);
        $this->assertNull($b->fresh()->dikembalikan_pada);

        // Persetujuan dibatalkan (diubah menjadi ditolak): riwayat tetap ada dengan status Dibatalkan.
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Dibatalkan pemohon.']);
        $this->assertSame('dibatalkan', $b->fresh()->status);
        $this->assertDatabaseCount('riwayat_peminjaman', 1);
    }

    public function test_menyetujui_ulang_tidak_menggandakan_baris(): void
    {
        $admin = $this->admin();
        $r = $this->pengajuan();
        $this->setujui($r, $admin);
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Batal.']);
        $this->setujui($r, $admin);

        $this->assertDatabaseCount('riwayat_peminjaman', 1);
        $this->assertSame('disetujui', RiwayatPeminjaman::first()->status);
    }

    public function test_riwayat_tetap_ada_walau_pengajuan_dihapus(): void
    {
        $admin = $this->admin();
        $r = $this->pengajuan();
        $this->setujui($r, $admin);
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}/kembali");

        // Sudah dikembalikan, jadi boleh dihapus.
        $this->actingAs($admin)->delete("/admin/reservasi/{$r->id}")->assertRedirect(route('admin.reservasi.index'));
        $this->assertModelMissing($r);

        $b = RiwayatPeminjaman::firstOrFail();
        $this->assertNull($b->reservasi_id);
        $this->assertSame('Maria Goreti', $b->nama);
        $this->actingAs($admin)->get('/admin/riwayat-peminjaman')->assertOk()->assertSee('Maria Goreti')->assertSee('Laptop (2)');
    }

    public function test_halaman_riwayat_dan_unduhan_dijaga_role(): void
    {
        $r = $this->pengajuan();
        $this->setujui($r);

        $this->app['auth']->guard()->logout(); // sesi dari langkah persetujuan: kembali menjadi pengunjung
        $this->get('/admin/riwayat-peminjaman')->assertRedirect('/login');
        $this->get('/admin/riwayat-peminjaman/unduh')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['peran' => ['galeri']]))->get('/admin/riwayat-peminjaman')->assertForbidden();
        $this->actingAs(User::factory()->create(['peran' => ['galeri']]))->get('/admin/riwayat-peminjaman/unduh')->assertForbidden();

        $reservasi = User::factory()->create(['peran' => ['reservasi']]);
        $this->actingAs($reservasi)->get('/admin/riwayat-peminjaman')->assertOk()->assertSee('Riwayat Peminjaman')->assertSee($r->kode_unik)->assertSee('Ibu Pemberi')->assertSee('Unduh Spreadsheet');
        $this->actingAs($reservasi)->get('/admin/riwayat-peminjaman?q=Maria')->assertOk()->assertSee($r->kode_unik);
        $this->actingAs($reservasi)->get('/admin/riwayat-peminjaman?q=tidak-ada-orang-ini')->assertOk()->assertDontSee($r->kode_unik);
        $this->actingAs(User::factory()->peran('operator')->create())->get('/admin/riwayat-peminjaman')->assertOk();

        $unduh = $this->actingAs($reservasi)->get('/admin/riwayat-peminjaman/unduh')->assertOk();
        $this->assertStringContainsString('Riwayat Peminjaman SMPN 5 Kupang.xlsx', $unduh->headers->get('Content-Disposition'));
        $this->assertSame('PK', substr($unduh->streamedContent(), 0, 2)); // berkas ZIP/.xlsx
    }

    public function test_unduhan_membuat_berkas_bila_belum_ada(): void
    {
        $this->assertFalse(Storage::disk('local')->exists(RiwayatPeminjaman::BERKAS));
        $this->actingAs($this->admin())->get('/admin/riwayat-peminjaman/unduh')->assertOk();
        $this->assertTrue(Storage::disk('local')->exists(RiwayatPeminjaman::BERKAS));
    }

    public function test_penulis_xlsx_menangani_banyak_kolom_karakter_terlarang_dan_angka(): void
    {
        $judul = array_map(fn ($i) => "K$i", range(1, 30)); // melewati kolom Z (AA, AB, ...)
        $isi = Xlsx::buat($judul, [[7, "teks\x01\x08berbahaya & <b>"] + array_fill(2, 28, 'x')], 'Uji');
        $berkas = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($berkas, $isi);
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($berkas) === true);
        $lembar = $zip->getFromName('xl/worksheets/sheet1.xml');
        @unlink($berkas);

        $dom = new DOMDocument;
        $this->assertTrue($dom->loadXML($lembar));
        $this->assertStringContainsString('r="AD1"', $lembar); // kolom ke-30
        $this->assertStringContainsString('<c r="A2" s="2"><v>7</v></c>', $lembar); // bilangan bulat jadi angka
        $this->assertStringContainsString('teksberbahaya &amp; &lt;b&gt;', $lembar); // kontrol dibuang, tanda khusus di-escape
        $this->assertStringContainsString('<autoFilter ref="A1:AD2"/>', $lembar);
    }

    public function test_hanya_operator_yang_bisa_membersihkan_riwayat(): void
    {
        $r = $this->pengajuan();
        $pengelola = $this->admin();
        $this->setujui($r, $pengelola);

        $this->actingAs($pengelola)->get('/admin/riwayat-peminjaman')->assertDontSee('Bersihkan Riwayat');
        $this->actingAs($pengelola)->delete('/admin/riwayat-peminjaman')->assertForbidden();
        $this->assertDatabaseCount('riwayat_peminjaman', 1);

        $operator = User::factory()->peran('operator')->create();
        $this->actingAs($operator)->get('/admin/riwayat-peminjaman')->assertSee('Bersihkan Riwayat');
        $this->actingAs($operator)->delete('/admin/riwayat-peminjaman')->assertRedirect(route('admin.riwayat.index'));

        $this->assertDatabaseCount('riwayat_peminjaman', 0);
        $this->assertModelExists($r);
        $this->assertDatabaseHas('log_aktivitas', ['modul' => 'Riwayat Peminjaman', 'aksi' => 'hapus', 'user_id' => $operator->id]);
        Storage::disk('local')->assertExists(RiwayatPeminjaman::BERKAS);
    }
}
