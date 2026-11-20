<?php

namespace Tests\Feature;

use App\Models\Pengaturan;
use App\Models\ReservasiSarana;
use App\Models\Sarana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SuratPeminjamanTest extends TestCase
{
    use RefreshDatabase;

    private function ajukan(): ReservasiSarana
    {
        $p = Sarana::create(['nama_sarana' => 'Proyektor', 'kode_barang' => 'INV-PRJ-01', 'spesifikasi' => 'Epson 3300 lumen', 'kategori' => 'alat', 'jumlah' => 3, 'status' => 'tersedia']);
        $aula = Sarana::create(['nama_sarana' => 'Aula Serbaguna', 'kategori' => 'ruang', 'kapasitas' => 200, 'jumlah' => 1, 'status' => 'tersedia']);

        $this->post('/reservasi', ['item' => [['sarana_id' => $p->id, 'jumlah' => 2], ['sarana_id' => $aula->id, 'jumlah' => 1]],
            'nama' => 'Maria Goreti', 'jabatan' => 'Ketua OSIS', 'unit' => 'OSIS SMPN 5', 'no_hp' => '0812 3456 7890',
            'tanggal' => now()->addDays(3)->toDateString(), 'tanggal_kembali' => now()->addDays(4)->toDateString(),
            'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'keperluan' => 'Pentas seni akhir semester', 'setuju' => '1', 'setuju_data' => '1'])
            ->assertSessionHasNoErrors();

        return ReservasiSarana::firstOrFail();
    }

    public function test_halaman_sukses_memuat_tautan_surat_bertanda_tangan_yang_terisi_otomatis(): void
    {
        $r = $this->ajukan();

        $html = $this->withSession(['kode' => $r->kode_unik])->get('/pengajuan/sukses')->assertOk()->assertSee('Cetak / Unduh Surat Peminjaman')->getContent();
        preg_match('#href="([^"]*reservasi/surat/[^"]+)"#', html_entity_decode($html), $m);
        $this->assertNotEmpty($m, 'tautan surat tidak ditemukan');

        $this->get($m[1])->assertOk()
            ->assertSee('BUKTI PEMINJAMAN BARANG')->assertSee($r->kode_unik)
            ->assertSee('Maria Goreti')->assertSee('Ketua OSIS')->assertSee('OSIS SMPN 5')->assertSee('Pentas seni akhir semester')
            ->assertSee('INV-PRJ-01')->assertSee('Epson 3300 lumen')->assertSee('Proyektor')->assertSee('Aula Serbaguna')
            ->assertSee(now()->addDays(4)->translatedFormat('j F Y'))->assertSee('DINAS PEMERINTAH KOTA KUPANG')
            ->assertSee('Menunggu persetujuan')->assertDontSee('0812 3456 7890')->assertDontSee('081234567890');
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

        $this->post('/cek-status', ['kode' => $r->kode_unik])->assertOk()->assertSee('Buka Surat untuk Dicetak');

        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890'])->assertOk()->assertSee('BUKTI PEMINJAMAN BARANG')->assertSee($r->kode_unik);
        $this->post('/reservasi/surat', ['kode' => strtolower($r->kode_unik), 'hp4' => '7890'])->assertOk()->assertSee('BUKTI PEMINJAMAN BARANG');
        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '0000'])->assertSessionHasErrors(['hp4' => 'Kode atau 4 digit nomor WhatsApp tidak cocok.']);
        $this->post('/reservasi/surat', ['kode' => 'RSV-TIDAKADA', 'hp4' => '7890'])->assertSessionHasErrors(['hp4' => 'Kode atau 4 digit nomor WhatsApp tidak cocok.']);
        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => 'abcd'])->assertSessionHasErrors('hp4');
    }

    public function test_admin_mencetak_surat_dan_status_disetujui_tertulis(): void
    {
        $r = $this->ajukan();
        $r->forceFill(['status' => 'disetujui'])->save();

        $this->get("/admin/reservasi/{$r->id}/surat")->assertRedirect('/login');
        $this->actingAs(User::factory()->peran('galeri')->create())->get("/admin/reservasi/{$r->id}/surat")->assertForbidden();

        $admin = User::factory()->peran('reservasi')->create();
        $this->actingAs($admin)->get("/admin/reservasi/{$r->id}")->assertOk()->assertSee('Cetak Surat Peminjaman');
        $this->actingAs($admin)->get("/admin/reservasi/{$r->id}/surat")->assertOk()->assertSee('Disetujui')->assertSee('Kembali ke rincian')->assertSee($r->kode_unik);
    }

    public function test_teks_surat_bisa_ditimpa_pengaturan_dan_kosong_kembali_ke_bawaan(): void
    {
        $r = $this->ajukan();
        Pengaturan::simpan('surat_kop_3', 'UPTD SMPN 5 KUPANG (UJI)');
        Pengaturan::simpan('surat_nama_kepala_tu', 'Bapak Kepala TU, S.Pd.');
        Pengaturan::simpan('surat_judul', '');

        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890'])->assertOk()
            ->assertSee('UPTD SMPN 5 KUPANG (UJI)')->assertSee('Bapak Kepala TU, S.Pd.')->assertSee('BUKTI PEMINJAMAN BARANG');
    }

    public function test_tabel_barang_minimal_empat_baris_seperti_template(): void
    {
        $r = $this->ajukan();

        $html = $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890'])->getContent();
        $this->assertSame(2, substr_count($html, '<tr class="kosong">')); // 2 barang + 2 baris kosong = 4
    }

    public function test_pengelola_reservasi_mengedit_teks_surat_dan_tercatat_tanpa_isi(): void
    {
        $r = $this->ajukan();
        $pengelola = User::factory()->peran('reservasi')->create(['username' => 'tu']);

        $this->actingAs($pengelola)->get('/admin/pengaturan-surat')->assertOk()->assertSee('Pengaturan Surat Peminjaman');
        $this->actingAs($pengelola)->put('/admin/pengaturan-surat', ['kop_3' => 'SMPN 5 KUPANG BARU', 'nama_kepala_tu' => 'Ibu Kepala TU', 'judul' => '', 'penutup' => ''])
            ->assertRedirect('/admin/pengaturan-surat')->assertSessionHasNoErrors();

        $this->post('/reservasi/surat', ['kode' => $r->kode_unik, 'hp4' => '7890'])->assertOk()
            ->assertSee('SMPN 5 KUPANG BARU')->assertSee('Ibu Kepala TU')->assertSee('BUKTI PEMINJAMAN BARANG');

        $log = \App\Models\LogAktivitas::where('modul', 'Pengaturan Surat')->firstOrFail();
        $this->assertSame('reservasi', $log->peran);
        $this->assertStringContainsString('kop_3', $log->kolom);
        $this->assertStringNotContainsString('SMPN 5 KUPANG BARU', json_encode($log->toArray())); // isi tidak dicatat

        // Disimpan ulang tanpa perubahan: tidak menambah log.
        $this->actingAs($pengelola)->put('/admin/pengaturan-surat', ['kop_3' => 'SMPN 5 KUPANG BARU', 'nama_kepala_tu' => 'Ibu Kepala TU']);
        $this->assertSame(1, \App\Models\LogAktivitas::where('modul', 'Pengaturan Surat')->count());
    }

    public function test_pengaturan_surat_dibatasi_dan_hanya_untuk_role_reservasi(): void
    {
        $this->actingAs(User::factory()->peran('galeri')->create())->put('/admin/pengaturan-surat', ['kop_3' => 'x'])->assertForbidden();
        $this->assertNull(Pengaturan::find('surat_kop_3'));

        $this->actingAs(User::factory()->peran('reservasi')->create())->put('/admin/pengaturan-surat', ['penutup' => str_repeat('a', 601)])->assertSessionHasErrors('penutup');
    }
}
