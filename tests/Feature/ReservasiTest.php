<?php

namespace Tests\Feature;

use App\Models\ReservasiSarana;
use App\Models\Sarana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservasiTest extends TestCase
{
    use RefreshDatabase;

    private function sarana(array $ubah = []): Sarana
    {
        return Sarana::create(array_merge(['nama_sarana' => 'Aula Serbaguna', 'kategori' => 'ruang', 'kapasitas' => 200, 'status' => 'tersedia'], $ubah));
    }

    private function data(Sarana $s, array $ubah = []): array
    {
        return array_merge(['item' => [['sarana_id' => $s->id, 'jumlah' => 1]], 'nama' => 'Budi Pemohon Rahasia', 'jabatan' => 'Ketua Komite', 'unit' => 'Komite Sekolah',
            'no_hp' => '081234567890', 'tanggal' => now()->addDays(5)->toDateString(), 'tanggal_kembali' => now()->addDays(5)->toDateString(),
            'jam_mulai' => '08:00', 'jam_selesai' => '12:00',
            'keperluan' => 'Rapat komite membahas data rahasia', 'setuju' => '1', 'setuju_data' => '1'], $ubah);
    }

    /** Pengajuan langsung di database (tanpa lewat form), lengkap dengan baris sarana/barangnya. */
    private function reservasi(Sarana $s, string $status = 'menunggu', array $ubah = [], int $jumlah = 1): ReservasiSarana
    {
        $d = $this->data($s, $ubah);
        $r = ReservasiSarana::create(collect($d)->except(['item', 'setuju'])->all() + ['setuju_data' => true]);
        $r->item()->create(['sarana_id' => $s->id, 'jumlah' => $jumlah]);
        $r->forceFill(['status' => $status])->save();

        return $r;
    }

    public function test_pemohon_mengajukan_dan_mendapat_kode(): void
    {
        $s = $this->sarana();

        $this->get('/reservasi')->assertOk()->assertSee('Aula Serbaguna');
        $this->post('/reservasi', $this->data($s))->assertRedirect('/pengajuan/sukses');

        $r = ReservasiSarana::firstOrFail();
        $this->assertMatchesRegularExpression('/^RSV-[A-Z0-9]{8}$/', $r->kode_unik);
        $this->post('/cek-status', ['kode' => $r->kode_unik])->assertSee('Peminjaman Sarana & Barang')->assertSee('08.00–12.00 WITA')->assertSee('Menunggu');
    }

    public function test_validasi_jam_tanggal_dan_sarana_perbaikan(): void
    {
        $s = $this->sarana();
        $rusak = $this->sarana(['nama_sarana' => 'Proyektor', 'kategori' => 'alat', 'status' => 'perbaikan']);

        $this->post('/reservasi', $this->data($s, ['jam_mulai' => '12:00', 'jam_selesai' => '08:00']))->assertSessionHasErrors('jam_selesai');
        $this->post('/reservasi', $this->data($s, ['tanggal' => now()->toDateString()]))->assertSessionHasErrors('tanggal');
        $this->post('/reservasi', $this->data($rusak))->assertSessionHasErrors(['item.0.sarana_id' => 'Sarana/barang tidak tersedia untuk dipinjam.']);
        $this->post('/reservasi', $this->data($s, ['website' => 'spam']))->assertSessionHasErrors('website');
        $this->get('/reservasi')->assertDontSee('Proyektor');
        $this->assertDatabaseCount('reservasi_sarana', 0);
    }

    public function test_tidak_ada_blokir_bentrok_otomatis(): void
    {
        // Sesuai batasan sistem: dua pengajuan di jam yang sama tetap diterima; admin yang memutuskan.
        $s = $this->sarana();
        $this->post('/reservasi', $this->data($s));
        $this->post('/reservasi', $this->data($s));

        $this->assertDatabaseCount('reservasi_sarana', 2);
    }

    public function test_kalender_publik_hanya_yang_disetujui_tanpa_data_pribadi(): void
    {
        $s = $this->sarana();
        $this->reservasi($s, 'disetujui', ['unit' => 'Unit Tampil']);
        $this->reservasi($s, 'menunggu', ['unit' => 'Unit Menunggu']);
        $this->reservasi($s, 'disetujui', ['unit' => 'Unit Lampau', 'tanggal' => now()->subDay()->toDateString()]);

        $this->get('/reservasi')->assertSee('Unit Tampil')->assertDontSee('Unit Menunggu')->assertDontSee('Unit Lampau')
            ->assertDontSee('Budi Pemohon Rahasia')->assertDontSee('data rahasia')->assertDontSee('081234567890');
    }

    public function test_admin_wajib_cek_ketersediaan_sebelum_menyetujui(): void
    {
        $admin = User::factory()->create();
        $s = $this->sarana();
        $lain = $this->reservasi($s, 'disetujui', ['unit' => 'OSIS', 'jam_mulai' => '09:00', 'jam_selesai' => '11:00']);
        $r = $this->reservasi($s);

        // Halaman detail menampilkan jadwal lain yang sudah disetujui di hari yang sama sebagai bahan cek manual.
        $this->actingAs($admin)->get("/admin/reservasi/{$r->id}")->assertOk()->assertSee('09.00–11.00 WITA')->assertSee($lain->kode_unik);

        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui'])->assertSessionHasErrors('sudah_cek');
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'tolak'])->assertSessionHasErrors('catatan_admin');
        $this->assertSame('menunggu', $r->fresh()->status);

        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Bentrok dengan OSIS.'])
            ->assertRedirect("/admin/reservasi/{$r->id}");
        $this->assertSame('ditolak', $r->fresh()->status);

        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1']);
        $r->refresh();
        $this->assertSame('disetujui', $r->status);
        $this->assertSame($admin->id, $r->diverifikasi_oleh);
    }

    public function test_admin_kelola_sarana_dan_tidak_bisa_hapus_yang_pernah_dipakai(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin)->post('/admin/sarana', ['nama_sarana' => 'Laboratorium IPA', 'kategori' => 'ruang', 'kapasitas' => 32, 'status' => 'tersedia'])
            ->assertRedirect('/admin/sarana');
        $s = Sarana::firstOrFail();

        $this->actingAs($admin)->put("/admin/sarana/{$s->id}", ['nama_sarana' => 'Lab IPA', 'kategori' => 'ruang', 'status' => 'perbaikan']);
        $this->assertSame('perbaikan', $s->fresh()->status);

        $this->reservasi($s);
        $this->actingAs($admin)->from('/admin/sarana')->delete("/admin/sarana/{$s->id}")->assertSessionHasErrors('hapus');
        $this->assertDatabaseCount('sarana', 1);
    }

    public function test_halaman_admin_tampil_dan_wajib_login(): void
    {
        $s = $this->sarana();
        $r = $this->reservasi($s);

        $this->get('/admin/reservasi')->assertRedirect('/login');
        $this->get('/admin/sarana')->assertRedirect('/login');
        $this->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1'])->assertRedirect('/login');
        $this->assertSame('menunggu', $r->fresh()->status);

        $admin = User::factory()->create();
        $this->actingAs($admin)->get('/admin/reservasi')->assertOk()->assertSee($r->kode_unik);
        $this->actingAs($admin)->get('/admin/reservasi?status=disetujui')->assertDontSee($r->kode_unik);
        $this->actingAs($admin)->get('/admin/sarana')->assertOk()->assertSee('Aula Serbaguna');
        $this->actingAs($admin)->get('/admin/sarana/create')->assertOk();
        $this->actingAs($admin)->get("/admin/sarana/{$s->id}/edit")->assertOk();
    }

    public function test_kalender_dimatikan_tidak_tampil_di_halaman_dan_menu(): void
    {
        config(['smpn5.kalender_reservasi' => false]);

        $this->get('/reservasi')->assertOk()->assertDontSee('Kalender Pemakaian Sarana')->assertDontSee('id="kalender"', false);
        $this->get('/')->assertDontSee('#kalender', false);
    }

    public function test_barang_punya_kode_spesifikasi_dan_jumlah_ruang_selalu_satu(): void
    {
        $admin = User::factory()->peran('reservasi')->create();

        $this->actingAs($admin)->post('/admin/sarana', ['nama_sarana' => 'Proyektor', 'kategori' => 'alat', 'kode_barang' => ' INV-001 ', 'spesifikasi' => 'Epson 3300 lumen', 'jumlah' => 4, 'status' => 'tersedia'])
            ->assertSessionHasNoErrors();
        $this->actingAs($admin)->post('/admin/sarana', ['nama_sarana' => 'Aula', 'kategori' => 'ruang', 'jumlah' => 9, 'status' => 'tersedia'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post('/admin/sarana', ['nama_sarana' => 'Kursi', 'kategori' => 'alat', 'status' => 'tersedia'])->assertSessionHasNoErrors();

        $p = Sarana::where('nama_sarana', 'Proyektor')->first();
        $this->assertSame('INV-001', $p->kode_barang);
        $this->assertSame(4, $p->jumlah);
        $this->assertSame(1, Sarana::where('nama_sarana', 'Aula')->first()->jumlah);
        $this->assertSame(1, Sarana::where('nama_sarana', 'Kursi')->first()->jumlah);

        // Kode barang unik, tapi boleh kosong berkali-kali dan boleh dipertahankan saat mengedit diri sendiri.
        $this->actingAs($admin)->post('/admin/sarana', ['nama_sarana' => 'Proyektor 2', 'kategori' => 'alat', 'kode_barang' => 'INV-001', 'status' => 'tersedia'])->assertSessionHasErrors('kode_barang');
        $this->actingAs($admin)->put("/admin/sarana/{$p->id}", ['nama_sarana' => 'Proyektor', 'kategori' => 'alat', 'kode_barang' => 'INV-001', 'jumlah' => 3, 'status' => 'tersedia'])->assertSessionHasNoErrors();
        $this->assertSame(3, $p->fresh()->jumlah);
    }

    public function test_satu_pengajuan_beberapa_barang_dengan_jumlah_dan_stok(): void
    {
        $aula = $this->sarana();
        $proyektor = $this->sarana(['nama_sarana' => 'Proyektor', 'kategori' => 'alat', 'kode_barang' => 'INV-1', 'jumlah' => 3]);

        $this->post('/reservasi', $this->data($aula, ['item' => [
            ['sarana_id' => $aula->id, 'jumlah' => 1], ['sarana_id' => '', 'jumlah' => ''], ['sarana_id' => $proyektor->id, 'jumlah' => 2],
        ]]))->assertSessionHasNoErrors()->assertRedirect('/pengajuan/sukses');

        $r = ReservasiSarana::firstOrFail();
        $this->assertCount(2, $r->item); // baris kosong dibuang
        $this->assertSame('Aula Serbaguna, Proyektor (2)', $r->namaSarana());
        $this->assertSame('Ketua Komite', $r->jabatan);
        $this->post('/cek-status', ['kode' => $r->kode_unik])->assertSee('Proyektor (2)');

        // Melebihi stok, duplikat, kosong semua, dan lebih dari 5 baris.
        $this->post('/reservasi', $this->data($proyektor, ['item' => [['sarana_id' => $proyektor->id, 'jumlah' => 4]]]))->assertSessionHasErrors('item.0.jumlah');
        $this->post('/reservasi', $this->data($proyektor, ['item' => [['sarana_id' => $proyektor->id, 'jumlah' => 1], ['sarana_id' => $proyektor->id, 'jumlah' => 1]]]))->assertSessionHasErrors('item.0.sarana_id');
        $this->post('/reservasi', $this->data($proyektor, ['item' => [['sarana_id' => '', 'jumlah' => 1]]]))->assertSessionHasErrors('item');
        $enam = collect(range(1, 6))->map(fn ($n) => ['sarana_id' => $this->sarana(['nama_sarana' => "B$n", 'kategori' => 'alat', 'jumlah' => 5])->id, 'jumlah' => 1])->all();
        $this->post('/reservasi', $this->data($proyektor, ['item' => $enam]))->assertSessionHasErrors('item');
        $this->assertDatabaseCount('reservasi_sarana', 1);
    }

    public function test_jam_opsional_tanggal_kembali_dan_jabatan_wajib(): void
    {
        $s = $this->sarana(['nama_sarana' => 'Kursi', 'kategori' => 'alat', 'jumlah' => 10]);

        $this->post('/reservasi', $this->data($s, ['jam_mulai' => '', 'jam_selesai' => '']))->assertSessionHasNoErrors();
        $this->post('/reservasi', $this->data($s, ['jam_mulai' => '08:00', 'jam_selesai' => '']))->assertSessionHasErrors('jam_selesai');
        $this->post('/reservasi', $this->data($s, ['tanggal_kembali' => now()->addDay()->toDateString()]))->assertSessionHasErrors('tanggal_kembali');
        $this->post('/reservasi', $this->data($s, ['jabatan' => '']))->assertSessionHasErrors('jabatan');
        $this->assertDatabaseCount('reservasi_sarana', 1);
        $this->assertNull(ReservasiSarana::first()->waktu());
    }

    public function test_admin_melihat_peminjaman_lain_yang_beririsan_dan_stok_terpakai(): void
    {
        $admin = User::factory()->create();
        $p = $this->sarana(['nama_sarana' => 'Proyektor', 'kategori' => 'alat', 'jumlah' => 5]);
        $besok = now()->addDays(5);
        $lain = $this->reservasi($p, 'disetujui', ['unit' => 'OSIS', 'tanggal' => $besok->copy()->subDays(2)->toDateString(), 'tanggal_kembali' => $besok->copy()->addDay()->toDateString(), 'jam_mulai' => null, 'jam_selesai' => null], 2);
        $jauh = $this->reservasi($p, 'disetujui', ['unit' => 'Unit Jauh', 'tanggal' => $besok->copy()->addDays(30)->toDateString(), 'tanggal_kembali' => $besok->copy()->addDays(31)->toDateString()]);
        $r = $this->reservasi($p, 'menunggu', [], 1);

        $this->actingAs($admin)->get("/admin/reservasi/{$r->id}")->assertOk()
            ->assertSee($lain->kode_unik)->assertDontSee($jauh->kode_unik)
            ->assertSee('Stok 5; sudah disetujui dipinjam pada rentang ini: 2');
    }

    public function test_pengingat_jatuh_tempo_tampil_dengan_tautan_wa_dan_hanya_untuk_yang_disetujui(): void
    {
        $s = $this->sarana();
        $dekat = $this->reservasi($s, 'disetujui', ['nama' => 'Budi Dekat', 'tanggal' => today()->subDay()->toDateString(), 'tanggal_kembali' => today()->addDay()->toDateString()]);
        $this->reservasi($s, 'disetujui', ['nama' => 'Siti Jauh', 'tanggal_kembali' => today()->addDays(10)->toDateString()]);
        $this->reservasi($s, 'menunggu', ['nama' => 'Andi Menunggu', 'tanggal' => today()->toDateString(), 'tanggal_kembali' => today()->toDateString()]);
        $admin = User::factory()->create(['peran' => ['reservasi']]);

        $this->actingAs($admin)->get(route('admin.reservasi.index'))
            ->assertSee('hampir/sudah jatuh tempo')->assertSee('https://wa.me/6281234567890?text=', false);
        // Dashboard tidak punya tabel daftar, jadi hanya yang jatuh tempo yang boleh muncul.
        $this->actingAs($admin)->get(route('dashboard'))->assertSee('Budi Dekat')->assertDontSee('Siti Jauh')->assertDontSee('Andi Menunggu');
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $dekat->linkIngatkanWa());
    }

    public function test_tandai_sudah_dikembalikan_menghentikan_pengingat_dan_membebaskan_jadwal(): void
    {
        $s = $this->sarana();
        $lama = $this->reservasi($s, 'disetujui', ['nama' => 'Budi Terlambat', 'tanggal' => today()->subDays(30)->toDateString(), 'tanggal_kembali' => today()->subDays(20)->toDateString()]);
        $admin = User::factory()->create(['peran' => ['reservasi']]);

        // Terlambat jauh tetap diingatkan sampai ditandai dikembalikan.
        $this->actingAs($admin)->get(route('dashboard'))->assertSee('Budi Terlambat')->assertSee('terlambat 20 hari');

        $this->actingAs($admin)->put(route('admin.reservasi.kembali', $lama))->assertRedirect();
        $this->assertNotNull($lama->fresh()->dikembalikan_pada);
        $this->actingAs($admin)->get(route('dashboard'))->assertDontSee('Budi Terlambat');
        $this->actingAs($admin)->get(route('admin.reservasi.show', $lama))->assertSee('Sudah dikembalikan pada');

        // Tekan lagi = batal tanda.
        $this->actingAs($admin)->put(route('admin.reservasi.kembali', $lama));
        $this->assertNull($lama->fresh()->dikembalikan_pada);

        // Hanya yang disetujui, dan hanya role reservasi.
        $menunggu = $this->reservasi($s, 'menunggu');
        $this->actingAs($admin)->put(route('admin.reservasi.kembali', $menunggu))->assertForbidden();
        $this->actingAs(User::factory()->create(['peran' => ['berita']]))->put(route('admin.reservasi.kembali', $lama))->assertForbidden();
    }
}
