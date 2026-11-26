<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Yohanes Tefa',
            'instansi' => 'Dinas Pendidikan Kota Kupang',
            'jenis_kunjungan' => 'dinas',
            'no_hp' => '0812-3456 7890',
            'tanggal' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Koordinasi program literasi.',
            'setuju' => '1',
            'setuju_data' => '1',
            'website' => '',
        ], $ubah);
    }

    public function test_pengunjung_mengajukan_dan_mendapat_kode_unik(): void
    {
        $this->post('/kunjungan', $this->data())->assertRedirect('/pengajuan/sukses');

        $k = Kunjungan::firstOrFail();
        $this->assertMatchesRegularExpression('/^KJG-[23456789ABCDEFGHJKMNPQRSTUVWXYZ]{8}$/', $k->kode_unik);
        $this->assertSame('menunggu', $k->fresh()->status);
        $this->assertSame('081234567890', $k->no_hp); // spasi dan strip dibersihkan
        $this->assertTrue($k->setuju_data);

        // Halaman sukses menampilkan kode sekali (dari session), lalu tidak lagi.
        $this->withSession(['kode' => $k->kode_unik])->get('/pengajuan/sukses')->assertSee($k->kode_unik)->assertSee('Yohanes Tefa');
        $this->get('/pengajuan/sukses')->assertOk()->assertDontSee($k->kode_unik)->assertSee('Tidak ada pengajuan baru');
    }

    public function test_nomor_whatsapp_harus_diawali_08_dengan_10_sampai_13_digit(): void
    {
        // Ditolak: awalan +62/62, bukan 08, terlalu pendek (9 digit), terlalu panjang (14 digit), mengandung huruf.
        foreach (['+6281234567890', '6281234567890', '0712345678901', '081234567', '08123456789012', '0812abc78901'] as $salah) {
            $this->post('/kunjungan', $this->data(['no_hp' => $salah]))->assertSessionHasErrors('no_hp');
        }
        // Diterima: 10 dan 13 digit; spasi dan tanda hubung diabaikan.
        foreach (['0812345678', '0812-3456-78901', '0812 3456 7890'] as $benar) {
            $this->flushSession();
            $this->post('/kunjungan', $this->data(['no_hp' => $benar]))->assertSessionHasNoErrors();
        }
    }

    public function test_kode_unik_berbeda_setiap_pengajuan(): void
    {
        $this->post('/kunjungan', $this->data());
        $this->post('/kunjungan', $this->data());

        $this->assertSame(2, Kunjungan::distinct()->count('kode_unik'));
    }

    public function test_validasi_dan_persetujuan_data_wajib(): void
    {
        $this->post('/kunjungan', $this->data([
            'nama' => '', 'no_hp' => '12345', 'tanggal' => now()->toDateString(), 'jenis_kunjungan' => 'piknik', 'setuju_data' => null,
        ]))->assertSessionHasErrors(['nama', 'no_hp', 'tanggal', 'jenis_kunjungan', 'setuju_data']);

        $this->assertDatabaseCount('kunjungan', 0);
    }

    public function test_pesan_validasi_berbahasa_indonesia(): void
    {
        $this->post('/kunjungan', $this->data(['nama' => '']))->assertSessionHasErrors(['nama' => 'Nama wajib diisi.']);
    }

    public function test_honeypot_menolak_bot(): void
    {
        $this->post('/kunjungan', $this->data(['website' => 'http://spam.example']))->assertSessionHasErrors('website');
        $this->assertDatabaseCount('kunjungan', 0);
    }

    public function test_pengunjung_tidak_bisa_menyetujui_sendiri(): void
    {
        $this->post('/kunjungan', $this->data(['status' => 'disetujui', 'kode_unik' => 'KJG-AAAAAAAA', 'catatan_admin' => 'x']));

        $k = Kunjungan::firstOrFail()->fresh();
        $this->assertSame('menunggu', $k->status);
        $this->assertNotSame('KJG-AAAAAAAA', $k->kode_unik);
        $this->assertNull($k->catatan_admin);
    }

    public function test_pengiriman_form_dibatasi(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/kunjungan', $this->data());
        }
        $this->post('/kunjungan', $this->data())->assertStatus(429); // terlalu sering

        $this->assertDatabaseCount('kunjungan', 10);
    }

    public function test_batas_tiap_form_terpisah(): void
    {
        // Cek Status berkali-kali tidak boleh menghabiskan jatah form pengajuan (IP sekolah dipakai bersama).
        for ($i = 0; $i < 10; $i++) {
            $this->post('/cek-status', ['kode' => 'KJG-ZZZZZZZZ']);
        }
        $this->post('/kunjungan', $this->data())->assertRedirect('/pengajuan/sukses');
    }

    public function test_cek_status_menampilkan_status_tanpa_data_pribadi(): void
    {
        $k = Kunjungan::create($this->data(['no_hp' => '081299998888']) + ['setuju_data' => true]);
        $k->forceFill(['status' => 'ditolak', 'catatan_admin' => 'Jadwal bentrok dengan ujian.'])->save();

        $this->get('/cek-status')->assertOk();
        $this->post('/cek-status', ['kode' => strtolower($k->kode_unik)])   // huruf kecil tetap dikenali
            ->assertOk()->assertSee($k->kode_unik)->assertSee('Ditolak')->assertSee('Jadwal bentrok dengan ujian.')
            ->assertDontSee('081299998888')->assertDontSee('Yohanes Tefa');
    }

    public function test_cek_status_kode_salah_atau_format_salah(): void
    {
        $this->post('/cek-status', ['kode' => 'KJG-ZZZZZZZZ'])->assertOk()->assertSee('Kode tidak ditemukan');
        $this->post('/cek-status', ['kode' => 'abc'])->assertSessionHasErrors('kode');
        $this->post('/cek-status', ['kode' => 'XYZ-ZZZZZZZZ'])->assertOk()->assertSee('Kode tidak ditemukan');
    }

    public function test_cek_status_dibatasi_agar_kode_tidak_bisa_ditebak(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/cek-status', ['kode' => 'KJG-ZZZZZZZZ']);
        }
        $this->post('/cek-status', ['kode' => 'KJG-ZZZZZZZZ'])->assertStatus(429);
    }

    public function test_admin_wajib_login(): void
    {
        $k = Kunjungan::create($this->data() + ['setuju_data' => true]);

        $this->get('/admin/kunjungan')->assertRedirect('/login');
        $this->get("/admin/kunjungan/{$k->id}")->assertRedirect('/login');
        $this->put("/admin/kunjungan/{$k->id}", ['aksi' => 'setujui'])->assertRedirect('/login');
        $this->assertSame('menunggu', $k->fresh()->status);
    }

    public function test_admin_menerima_tanpa_jadwal_dan_menolak_wajib_dengan_alasan(): void
    {
        $admin = User::factory()->create();
        $k = Kunjungan::create($this->data() + ['setuju_data' => true]);

        // Tidak ada lagi isian jadwal: terima langsung bisa. Tolak tanpa alasan ditolak.
        $this->actingAs($admin)->put("/admin/kunjungan/{$k->id}", ['aksi' => 'tolak'])->assertSessionHasErrors('catatan_admin');
        $this->assertSame('menunggu', $k->fresh()->status);

        $this->actingAs($admin)->put("/admin/kunjungan/{$k->id}", ['aksi' => 'setujui', 'jadwal_konfirmasi' => '2030-01-15T09:30'])
            ->assertRedirect("/admin/kunjungan/{$k->id}"); // isian jadwal lama (bila terkirim) diabaikan
        $k->refresh();
        $this->assertSame('disetujui', $k->status);
        $this->assertSame($admin->id, $k->diverifikasi_oleh);
        $this->post('/cek-status', ['kode' => $k->kode_unik])->assertSee('Tanggal kunjungan')->assertDontSee('Jadwal konfirmasi');

        // Ditolak dengan alasan: alasan tampil ke pengunjung dan ia boleh mengajukan ulang (kode baru).
        $k2 = Kunjungan::create($this->data() + ['setuju_data' => true]);
        $this->actingAs($admin)->put("/admin/kunjungan/{$k2->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Tanggal bentrok dengan ujian.'])->assertRedirect();
        $this->assertSame('ditolak', $k2->fresh()->status);
        $this->post('/cek-status', ['kode' => $k2->kode_unik])->assertSee('Tanggal bentrok dengan ujian.');
        $this->post('/kunjungan', $this->data())->assertSessionHasNoErrors();
    }

    public function test_halaman_admin_tampil_dan_bisa_difilter(): void
    {
        $admin = User::factory()->create();
        $a = Kunjungan::create($this->data(['nama' => 'Pengunjung Menunggu']) + ['setuju_data' => true]);
        $b = Kunjungan::create($this->data(['nama' => 'Pengunjung Ditolak']) + ['setuju_data' => true]);
        $b->forceFill(['status' => 'ditolak'])->save();

        $this->actingAs($admin)->get('/admin/kunjungan')->assertOk()->assertSee('Pengunjung Menunggu')->assertSee('Pengunjung Ditolak');
        $this->actingAs($admin)->get('/admin/kunjungan?status=ditolak')->assertDontSee('Pengunjung Menunggu')->assertSee('Pengunjung Ditolak');
        $this->actingAs($admin)->get("/admin/kunjungan/{$a->id}")->assertOk()->assertSee($a->no_hp);
    }

    public function test_opsi_kunjungan_perpustakaan_sudah_tidak_ditawarkan_tetapi_data_lama_tetap_terbaca(): void
    {
        $this->get('/kunjungan')->assertOk()->assertDontSee('Kunjungan perpustakaan')->assertDontSee('value="perpustakaan"', false)
            ->assertSee('Kunjungan dinas / instansi')->assertSee('Studi banding / penelitian');

        $this->post('/kunjungan', $this->data(['jenis_kunjungan' => 'perpustakaan']))->assertSessionHasErrors('jenis_kunjungan');
        $this->assertDatabaseCount('kunjungan', 0);

        // Data lama dengan jenis itu tetap tampil dengan namanya, bukan kunci mentah.
        $lama = Kunjungan::create($this->data(['jenis_kunjungan' => 'perpustakaan']) + ['setuju_data' => true]);
        $this->assertSame('Kunjungan perpustakaan', $lama->namaJenis());
    }
}
