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

    private const PENANDATANGAN = ['nama_pemberi' => 'Ibu Pemberi', 'jabatan_pemberi' => 'Pengelola Sarpras', 'nama_kepala_tu' => 'Bapak Kepala TU'];

    private function sarana(array $ubah = []): Sarana
    {
        return Sarana::create(array_merge(['nama_sarana' => 'Aula Serbaguna', 'kategori' => 'ruang', 'kapasitas' => 200, 'status' => 'tersedia'], $ubah));
    }

    private function data(Sarana $s, array $ubah = []): array
    {
        return array_merge(['item' => [['sarana_id' => $s->id, 'jumlah' => 1]], 'nama' => 'Budi Pemohon Rahasia', 'asal_peminjam' => 'internal', 'jabatan' => 'Ketua Komite', 'unit' => 'Komite Sekolah',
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
        // Yang disetujui dianggap sudah diparaf, kecuali tes paraf mengosongkannya.
        $r->forceFill(['status' => $status, 'surat_diparaf_pada' => $status === 'disetujui' ? now() : null])->save();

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

    public function test_pengajuan_menunggu_tidak_memblokir_pengajuan_lain(): void
    {
        // Hanya pengajuan yang DISETUJUI yang memblokir jadwal; dua yang masih menunggu boleh sama.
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

        // Ruang yang jamnya bentrok dengan peminjaman yang sudah disetujui tidak bisa disetujui (09.00-11.00 sama dengan 08.00-12.00).
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1', ...self::PENANDATANGAN])->assertSessionHasErrors();
        $this->assertSame('ditolak', $r->fresh()->status);

        // Jam yang tidak beririsan boleh disetujui.
        $r->forceFill(['status' => 'menunggu', 'jam_mulai' => '13:00', 'jam_selesai' => '15:00'])->save();
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1', ...self::PENANDATANGAN])->assertSessionHasNoErrors();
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
        $this->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1', ...self::PENANDATANGAN])->assertRedirect('/login');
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
        $kursi = $this->sarana(['nama_sarana' => 'Kursi', 'kategori' => 'alat', 'jumlah' => 10]);
        $proyektor = $this->sarana(['nama_sarana' => 'Proyektor', 'kategori' => 'alat', 'kode_barang' => 'INV-1', 'jumlah' => 3]);

        $this->post('/reservasi', $this->data($kursi, ['item' => [
            ['sarana_id' => $kursi->id, 'jumlah' => 1], ['sarana_id' => '', 'jumlah' => ''], ['sarana_id' => $proyektor->id, 'jumlah' => 2],
        ]]))->assertSessionHasNoErrors()->assertRedirect('/pengajuan/sukses');

        $r = ReservasiSarana::firstOrFail();
        $this->assertCount(2, $r->item); // baris kosong dibuang
        $this->assertSame('Kursi, Proyektor (2)', $r->namaSarana());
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
            ->assertSee('Stok 5; sedang dipinjam pengajuan lain yang disetujui (hari terpadat): 2; tersisa 3');
    }

    public function test_daftar_jatuh_tempo_tampil_hanya_untuk_yang_disetujui(): void
    {
        $s = $this->sarana();
        $dekat = $this->reservasi($s, 'disetujui', ['nama' => 'Budi Dekat', 'tanggal' => today()->subDay()->toDateString(), 'tanggal_kembali' => today()->addDay()->toDateString()]);
        $this->reservasi($s, 'disetujui', ['nama' => 'Siti Jauh', 'tanggal_kembali' => today()->addDays(10)->toDateString()]);
        $this->reservasi($s, 'menunggu', ['nama' => 'Andi Menunggu', 'tanggal' => today()->toDateString(), 'tanggal_kembali' => today()->toDateString()]);
        $admin = User::factory()->create(['peran' => ['reservasi']]);

        $this->actingAs($admin)->get(route('admin.reservasi.index'))
            ->assertSee('hampir/sudah jatuh tempo')->assertDontSee('lewat email');
        // Dashboard tidak punya tabel daftar, jadi hanya yang jatuh tempo yang boleh muncul.
        $this->actingAs($admin)->get(route('dashboard'))->assertSee('Budi Dekat')->assertDontSee('Siti Jauh')->assertDontSee('Andi Menunggu');
    }

    public function test_tandai_sudah_dikembalikan_mengeluarkan_dari_daftar_jatuh_tempo_dan_membebaskan_jadwal(): void
    {
        $s = $this->sarana();
        $lama = $this->reservasi($s, 'disetujui', ['nama' => 'Budi Terlambat', 'tanggal' => today()->subDays(30)->toDateString(), 'tanggal_kembali' => today()->subDays(20)->toDateString()]);
        $admin = User::factory()->create(['peran' => ['reservasi']]);

        // Terlambat jauh tetap tampil di daftar jatuh tempo sampai ditandai dikembalikan.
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

    private function ajukan(Sarana $s, int $jumlah, array $ubah = [])
    {
        return $this->post('/reservasi', $this->data($s, ['item' => [['sarana_id' => $s->id, 'jumlah' => $jumlah]]] + $ubah));
    }

    public function test_pengaju_hanya_bisa_meminjam_stok_yang_tersisa_setelah_yang_disetujui(): void
    {
        $laptop = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 3]);
        $hari = now()->addDays(10)->toDateString();
        $this->reservasi($laptop, 'disetujui', ['tanggal' => $hari, 'tanggal_kembali' => $hari], 2);

        // Stok 3, 2 sudah disetujui: ajukan 5 atau 2 ditolak, ajukan 1 diterima.
        $this->ajukan($laptop, 5, ['tanggal' => $hari, 'tanggal_kembali' => $hari])->assertSessionHasErrors('item.0.jumlah');
        $this->ajukan($laptop, 2, ['tanggal' => $hari, 'tanggal_kembali' => $hari])->assertSessionHasErrors('item.0.jumlah');
        $pesan = session('errors')->first('item.0.jumlah');
        $this->assertStringContainsString('hanya 1', $pesan);
        $this->assertStringContainsString('2 sedang dipinjam', $pesan);
        $this->flushSession();
        $this->ajukan($laptop, 1, ['tanggal' => $hari, 'tanggal_kembali' => $hari])->assertSessionHasNoErrors();

        // Pengajuan yang masih menunggu TIDAK mengurangi stok: stok 3 tetap bisa diajukan penuh di hari lain.
        $lain = now()->addDays(20)->toDateString();
        $this->ajukan($laptop, 3, ['tanggal' => $lain, 'tanggal_kembali' => $lain])->assertSessionHasNoErrors();
        $this->ajukan($laptop, 3, ['tanggal' => $lain, 'tanggal_kembali' => $lain])->assertSessionHasNoErrors();

        // Habis total pada hari itu.
        $this->reservasi($laptop, 'disetujui', ['tanggal' => $lain, 'tanggal_kembali' => $lain], 3);
        $this->ajukan($laptop, 1, ['tanggal' => $lain, 'tanggal_kembali' => $lain])->assertSessionHasErrors('item.0.jumlah');
        $this->assertStringContainsString('tidak tersedia', session('errors')->first('item.0.jumlah'));
    }

    public function test_stok_dihitung_per_hari_dan_dikembalikan_membebaskan_stok(): void
    {
        $laptop = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 3]);
        $d = fn (int $n) => now()->addDays($n)->toDateString();
        // Dua pengajuan disetujui yang TIDAK pernah bersamaan: hari ke-10 (2 unit) dan hari ke-14 (2 unit).
        $a = $this->reservasi($laptop, 'disetujui', ['tanggal' => $d(10), 'tanggal_kembali' => $d(10)], 2);
        $this->reservasi($laptop, 'disetujui', ['tanggal' => $d(14), 'tanggal_kembali' => $d(14)], 2);

        // Meminjam 1 unit selama hari ke-10 sampai 14: puncaknya 2 per hari (bukan 4), jadi tersisa 1 dan lolos.
        $this->ajukan($laptop, 1, ['tanggal' => $d(10), 'tanggal_kembali' => $d(14)])->assertSessionHasNoErrors();
        // 2 unit tidak lolos karena pada hari ke-10 hanya tersisa 1.
        $this->ajukan($laptop, 2, ['tanggal' => $d(10), 'tanggal_kembali' => $d(14)])->assertSessionHasErrors('item.0.jumlah');
        $this->flushSession();
        // Di antaranya (hari ke-12) tidak ada yang dipakai: 3 unit boleh.
        $this->ajukan($laptop, 3, ['tanggal' => $d(12), 'tanggal_kembali' => $d(12)])->assertSessionHasNoErrors();

        // Sudah dikembalikan = stok bebas lagi.
        $a->forceFill(['dikembalikan_pada' => now()])->save();
        $this->ajukan($laptop, 3, ['tanggal' => $d(10), 'tanggal_kembali' => $d(10)])->assertSessionHasNoErrors();
    }

    public function test_ruang_bentrok_tanggal_dan_jam_ditolak_dan_jam_wajib_untuk_sarana(): void
    {
        $aula = $this->sarana();
        $hari = now()->addDays(8)->toDateString();
        $this->reservasi($aula, 'disetujui', ['tanggal' => $hari, 'tanggal_kembali' => $hari, 'jam_mulai' => '08:00', 'jam_selesai' => '10:00']);
        $coba = fn (array $u) => $this->ajukan($aula, 1, ['tanggal' => $hari, 'tanggal_kembali' => $hari] + $u);

        // Jam beririsan dengan pengajuan yang sudah disetujui ditolak, dengan keterangan waktu yang terpakai.
        $coba(['jam_mulai' => '09:00', 'jam_selesai' => '11:00'])->assertSessionHasErrors('jam_mulai');
        $this->assertStringContainsString('08.00–10.00 WITA', session('errors')->first('jam_mulai'));
        $this->assertDatabaseCount('reservasi_sarana', 1);

        // Bersinggungan tepat di batas (10.00) atau jam lain di hari yang sama tidak bentrok.
        $this->flushSession();
        $coba(['jam_mulai' => '10:00', 'jam_selesai' => '12:00'])->assertSessionHasNoErrors();
        $this->flushSession();
        // Hari lain tidak bentrok.
        $this->ajukan($aula, 1, ['tanggal' => now()->addDays(9)->toDateString(), 'tanggal_kembali' => now()->addDays(9)->toDateString(), 'jam_mulai' => '08:00', 'jam_selesai' => '10:00'])->assertSessionHasNoErrors();
        $this->flushSession();

        // Jam pemakaian wajib untuk setiap sarana (ruang).
        $this->flushSession();
        $coba(['jam_mulai' => '', 'jam_selesai' => ''])->assertSessionHasErrors(['jam_mulai', 'jam_selesai']);
    }

    public function test_formulir_katalog_barang_dan_tab_sarana_mengirim_jenis_yang_benar(): void
    {
        $laptop = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 5]);
        $kursi = $this->sarana(['nama_sarana' => 'Kursi', 'kategori' => 'alat', 'jumlah' => 20]);
        $aula = $this->sarana();
        $dasar = $this->data($laptop);
        unset($dasar['item']);

        // Tab Barang: jumlah per kartu; yang 0 dibuang; jam diabaikan dan tidak disimpan.
        $this->post('/reservasi', $dasar + ['jenis' => 'barang', 'jumlah' => [$laptop->id => 2, $kursi->id => 0], 'ruang_id' => $aula->id])->assertSessionHasNoErrors();
        $b = ReservasiSarana::latest('id')->first();
        $this->assertSame('Laptop (2)', $b->namaSarana());
        $this->assertNull($b->jam_mulai);

        // Tab Barang tanpa jumlah sama sekali: ditolak.
        $this->flushSession();
        $this->post('/reservasi', $dasar + ['jenis' => 'barang', 'jumlah' => [$laptop->id => 0]])->assertSessionHasErrors('item');

        // Tab Sarana: satu ruang, jam wajib.
        $this->flushSession();
        $this->post('/reservasi', array_merge($dasar, ['jenis' => 'sarana', 'ruang_id' => $aula->id, 'jam_mulai' => '', 'jam_selesai' => '']))->assertSessionHasErrors('jam_mulai');
        $this->flushSession();
        $this->post('/reservasi', $dasar + ['jenis' => 'sarana', 'ruang_id' => $aula->id])->assertSessionHasNoErrors();
        $this->assertSame('Aula Serbaguna', ReservasiSarana::latest('id')->first()->namaSarana());
        $this->assertSame('08.00–12.00 WITA', ReservasiSarana::latest('id')->first()->waktu());

        // Barang dan ruang tidak boleh dicampur dalam satu pengajuan (bentuk lama), dan jenis harus cocok dengan isinya.
        $this->flushSession();
        $this->post('/reservasi', $this->data($laptop, ['item' => [['sarana_id' => $laptop->id, 'jumlah' => 1], ['sarana_id' => $aula->id, 'jumlah' => 1]]]))->assertSessionHasErrors('item');
        $this->flushSession();
        $this->post('/reservasi', $dasar + ['jenis' => 'sarana', 'ruang_id' => $laptop->id])->assertSessionHasErrors('item');
    }

    public function test_halaman_verifikasi_memuat_isian_penandatangan_surat(): void
    {
        $r = $this->reservasi($this->sarana(), 'menunggu');
        $this->actingAs(User::factory()->create(['peran' => ['reservasi']]))->get("/admin/reservasi/{$r->id}")->assertOk()
            ->assertSee('Penandatangan Surat')->assertSee('name="nama_pemberi"', false)->assertSee('name="nama_kepala_tu"', false);
        // Pengaturan Surat tidak lagi memuat isian nama.
        $this->actingAs(User::factory()->create(['peran' => ['reservasi']]))->get('/admin/pengaturan-surat')->assertOk()->assertDontSee('name="nama_pemberi"', false);
    }

    public function test_lama_pinjam_dibatasi_per_kategori(): void
    {
        $laptop = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 3]);
        $aula = $this->sarana(['nama_sarana' => 'Aula 2', 'kategori' => 'ruang']);
        $mulai = now()->addDays(3);

        // Barang: 14 hari boleh, 15 hari ditolak. Setahun jelas ditolak.
        $this->ajukan($laptop, 1, ['tanggal' => $mulai->toDateString(), 'tanggal_kembali' => $mulai->copy()->addDays(15)->toDateString()])->assertSessionHasErrors('tanggal_kembali');
        $this->ajukan($laptop, 1, ['tanggal' => $mulai->toDateString(), 'tanggal_kembali' => $mulai->copy()->addYear()->toDateString()])->assertSessionHasErrors('tanggal_kembali');
        $this->flushSession();
        $this->ajukan($laptop, 1, ['tanggal' => $mulai->toDateString(), 'tanggal_kembali' => $mulai->copy()->addDays(14)->toDateString()])->assertSessionHasNoErrors();

        // Ruang: maksimal 3 hari.
        $this->flushSession();
        $this->ajukan($aula, 1, ['tanggal' => $mulai->toDateString(), 'tanggal_kembali' => $mulai->copy()->addDays(4)->toDateString()])->assertSessionHasErrors('tanggal_kembali');
        $this->flushSession();
        $this->ajukan($aula, 1, ['tanggal' => $mulai->toDateString(), 'tanggal_kembali' => $mulai->copy()->addDays(3)->toDateString()])->assertSessionHasNoErrors();
    }

    public function test_hapus_hanya_bila_ditolak_atau_sudah_dikembalikan_dan_stok_ikut_kembali(): void
    {
        $operator = User::factory()->create(['peran' => ['reservasi']]);
        $laptop = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 5]);
        $hari = today()->addDays(4);
        $sisa = fn () => $this->get('/reservasi/ketersediaan?tanggal='.$hari->toDateString())->json((string) $laptop->id.'.tersisa');
        $buat = fn (string $status) => $this->reservasi($laptop, $status, ['tanggal' => $hari->toDateString(), 'tanggal_kembali' => $hari->toDateString()], 2);

        // Menunggu dan disetujui-belum-dikembalikan tidak bisa dihapus (juga oleh operator utama).
        $menunggu = $buat('menunggu');
        $setuju = $buat('disetujui');
        $this->assertSame(3, $sisa());
        $this->actingAs($operator)->delete(route('admin.reservasi.destroy', $menunggu))->assertForbidden();
        $this->actingAs($operator)->delete(route('admin.reservasi.destroy', $setuju))->assertForbidden();
        $this->assertSame(3, $sisa());

        // Dibatalkan (diubah jadi ditolak): stok kembali, lalu boleh dihapus; stok tetap.
        $this->actingAs($operator)->put("/admin/reservasi/{$setuju->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Dibatalkan.']);
        $this->assertSame(5, $sisa());
        $this->actingAs($operator)->delete(route('admin.reservasi.destroy', $setuju))->assertRedirect(route('admin.reservasi.index'));
        $this->assertSame(5, $sisa());

        // Disetujui lalu dikembalikan: stok kembali dan boleh dihapus.
        $kembali = $buat('disetujui');
        $this->assertSame(3, $sisa());
        $this->actingAs($operator)->put("/admin/reservasi/{$kembali->id}/kembali");
        $this->assertSame(5, $sisa());
        $this->actingAs($operator)->delete(route('admin.reservasi.destroy', $kembali))->assertRedirect(route('admin.reservasi.index'));
        $this->assertModelMissing($kembali);
    }

    public function test_stok_barang_selalu_akurat_di_setiap_tahap_pengajuan(): void
    {
        $admin = User::factory()->create();
        $laptop = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 5]);
        $hari = today()->addDays(4);
        $tersisa = fn () => \App\Support\Ketersediaan::hitung(collect([$laptop->fresh()]), $hari, $hari)[$laptop->id]['tersisa'];

        $this->assertSame(5, $tersisa());
        $r = $this->reservasi($laptop, 'menunggu', ['tanggal' => $hari->toDateString(), 'tanggal_kembali' => $hari->toDateString()], 3);
        $this->assertSame(5, $tersisa(), 'pengajuan yang menunggu tidak mengurangi stok');

        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1', ...self::PENANDATANGAN]);
        $this->assertSame(2, $tersisa(), 'disetujui mengurangi stok');

        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Batal.']);
        $this->assertSame(5, $tersisa(), 'diubah jadi ditolak mengembalikan stok');

        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}", ['aksi' => 'setujui', 'sudah_cek' => '1', ...self::PENANDATANGAN]);
        $this->assertSame(2, $tersisa());
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}/kembali");
        $this->assertSame(5, $tersisa(), 'sudah dikembalikan mengembalikan stok');

        // Terlambat dan belum ditandai kembali: barang masih di peminjam, jadi stok tetap berkurang.
        $lama = $this->reservasi($laptop, 'disetujui', ['tanggal' => today()->subDays(10)->toDateString(), 'tanggal_kembali' => today()->subDays(5)->toDateString()], 4);
        $this->assertSame(1, $tersisa(), 'terlambat belum dikembalikan tetap mengurangi stok');
        $lama->forceFill(['dikembalikan_pada' => now()])->save();
        $this->assertSame(5, $tersisa());
    }

    public function test_admin_tidak_bisa_menyetujui_dua_pengajuan_yang_melampaui_stok(): void
    {
        $admin = User::factory()->create();
        $laptop = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 3]);
        $hari = now()->addDays(10)->toDateString();
        $a = $this->reservasi($laptop, 'menunggu', ['tanggal' => $hari, 'tanggal_kembali' => $hari], 2);
        $b = $this->reservasi($laptop, 'menunggu', ['tanggal' => $hari, 'tanggal_kembali' => $hari], 2);

        $this->actingAs($admin)->put("/admin/reservasi/{$a->id}", ['aksi' => 'setujui', 'sudah_cek' => '1', ...self::PENANDATANGAN])->assertSessionHasNoErrors();
        $this->actingAs($admin)->put("/admin/reservasi/{$b->id}", ['aksi' => 'setujui', 'sudah_cek' => '1', ...self::PENANDATANGAN])->assertSessionHasErrors('stok');
        $this->assertSame('menunggu', $b->fresh()->status);
        $this->actingAs($admin)->get("/admin/reservasi/{$b->id}")->assertSee('tersisa 1');

        // Menolak tetap boleh.
        $this->actingAs($admin)->put("/admin/reservasi/{$b->id}", ['aksi' => 'tolak', 'catatan_admin' => 'Stok habis.'])->assertSessionHasNoErrors();
        $this->assertSame('ditolak', $b->fresh()->status);
    }

    public function test_endpoint_ketersediaan_menampilkan_stok_tersisa_tanpa_data_pemohon(): void
    {
        $laptop = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 3]);
        $hari = now()->addDays(10)->toDateString();
        $this->reservasi($laptop, 'disetujui', ['nama' => 'Rahasia Pemohon', 'tanggal' => $hari, 'tanggal_kembali' => $hari], 2);

        $this->getJson('/reservasi/ketersediaan?tanggal='.$hari)->assertOk()->assertExactJson([(string) $laptop->id => ['stok' => 3, 'terpakai' => 2, 'tersisa' => 1]])->assertDontSee('Rahasia');
        // Tanggal lain atau tanpa tanggal: stok penuh.
        $this->getJson('/reservasi/ketersediaan?tanggal='.now()->addDays(30)->toDateString())->assertOk()->assertJsonPath($laptop->id.'.tersisa', 3);
        $this->getJson('/reservasi/ketersediaan')->assertOk()->assertJsonPath($laptop->id.'.tersisa', 3);
        $this->getJson('/reservasi/ketersediaan?tanggal=bukan-tanggal')->assertOk()->assertJsonPath($laptop->id.'.tersisa', 3);
        // Form memuat alamat endpoint untuk pembaruan langsung.
        $this->get('/reservasi')->assertOk()->assertSee('data-ketersediaan-url', false)->assertSee('data-kartu', false)->assertSee('Laptop');
    }

    public function test_operator_mengatur_batas_lama_pinjam_dan_form_mengikutinya(): void
    {
        $barang = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 5, 'kode_barang' => 'LTP']);
        $mulai = now()->addDays(2);
        $form = fn (int $hari) => $this->data($barang, ['tanggal' => $mulai->toDateString(), 'tanggal_kembali' => $mulai->copy()->addDays($hari)->toDateString(), 'item' => [['sarana_id' => $barang->id, 'jumlah' => 1]]]);

        // Bawaan 14 hari untuk barang.
        $this->post('/reservasi', $form(20))->assertSessionHasErrors('tanggal_kembali');

        // Hanya Operator yang boleh mengubah.
        $this->actingAs(User::factory()->create(['peran' => ['reservasi']]))->put('/admin/sarana-batas', ['maks_hari_alat' => 30, 'maks_hari_ruang' => 5])->assertForbidden();
        $this->actingAs(User::factory()->peran('operator')->create())->put('/admin/sarana-batas', ['maks_hari_alat' => 30, 'maks_hari_ruang' => 5])->assertRedirect(route('admin.sarana.index'));
        $this->assertSame(['alat' => 30, 'ruang' => 5], \App\Models\Pengaturan::maksHariPinjam());

        $this->app['auth']->guard()->logout();
        $this->post('/reservasi', $form(20))->assertSessionHasNoErrors();
        $this->post('/reservasi', $form(31))->assertSessionHasErrors('tanggal_kembali');
        $this->get('/reservasi')->assertSee('maksimal 30 hari untuk barang dan 5 hari untuk ruang');

        // Nilai tidak masuk akal ditolak.
        $this->actingAs(User::factory()->peran('operator')->create())->put('/admin/sarana-batas', ['maks_hari_alat' => 0, 'maks_hari_ruang' => 400])->assertSessionHasErrors(['maks_hari_alat', 'maks_hari_ruang']);
        $this->actingAs(User::factory()->peran('operator')->create())->get('/admin/sarana')->assertOk()->assertSee('Batas Lama Peminjaman');
        $this->actingAs(User::factory()->create(['peran' => ['reservasi']]))->get('/admin/sarana')->assertOk()->assertDontSee('Batas Lama Peminjaman');
    }

    public function test_tombol_pengingat_whatsapp_untuk_peminjaman_jatuh_tempo(): void
    {
        $s = $this->sarana(['nama_sarana' => 'Laptop', 'kategori' => 'alat', 'jumlah' => 5, 'kode_barang' => 'LTP']);
        $r = $this->reservasi($s, 'disetujui', ['nama' => 'Budi Dekat', 'no_hp' => '081234567890', 'tanggal' => today()->subDay()->toDateString(), 'tanggal_kembali' => today()->addDay()->toDateString()]);
        $url = $r->urlPengingatWa();

        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $url);
        $this->assertStringContainsString(rawurlencode($r->kode_unik), $url);
        $this->assertStringContainsString(rawurlencode('Budi Dekat'), $url);

        $admin = User::factory()->create(['peran' => ['reservasi']]);
        $this->actingAs($admin)->get(route('dashboard'))->assertSee('Ingatkan via WhatsApp')->assertSee(e($url), false);
        $this->actingAs($admin)->get(route('admin.reservasi.show', $r))->assertSee(e($url), false);
        // Pengunjung tidak pernah melihat tautan ini.
        $this->app['auth']->guard()->logout();
        $this->post('/cek-status', ['kode' => $r->kode_unik])->assertDontSee('wa.me/6281234567890');
    }

    public function test_jadwal_ruang_tampil_di_form_dan_pengajuan_menunggu_atau_dikembalikan_tidak_memblokir(): void
    {
        $aula = $this->sarana();
        $hari = now()->addDays(8)->toDateString();
        $disetujui = $this->reservasi($aula, 'disetujui', ['tanggal' => $hari, 'tanggal_kembali' => $hari, 'jam_mulai' => '08:00', 'jam_selesai' => '10:00', 'nama' => 'Rahasia Peminjam']);
        $this->reservasi($aula, 'menunggu', ['tanggal' => $hari, 'tanggal_kembali' => $hari, 'jam_mulai' => '13:00', 'jam_selesai' => '14:00']);

        // Form menampilkan waktu yang tidak tersedia (tanggal dan jam saja), bukan identitas pemohon.
        $this->get('/reservasi')->assertSee('Waktu tidak tersedia')->assertSee('08.00–10.00 WITA')->assertDontSee('13.00–14.00 WITA')->assertDontSee('Rahasia Peminjam');
        $this->getJson('/reservasi/jadwal-ruang')->assertOk()->assertJsonPath($aula->id.'.0.jam_mulai', '08:00')->assertJsonMissing(['nama' => 'Rahasia Peminjam']);

        // Setelah ditandai dikembalikan, jadwalnya bebas lagi.
        $disetujui->forceFill(['dikembalikan_pada' => now()])->save();
        $this->get('/reservasi')->assertSee('Belum ada jadwal terpakai.');
        $this->getJson('/reservasi/jadwal-ruang')->assertJsonPath((string) $aula->id, []);
        $this->ajukan($aula, 1, ['tanggal' => $hari, 'tanggal_kembali' => $hari, 'jam_mulai' => '08:00', 'jam_selesai' => '10:00'])->assertSessionHasNoErrors();
    }

    public function test_tanpa_konfirmasi_paraf_peminjaman_batal_otomatis_pada_h_plus_1(): void
    {
        $s = $this->sarana();
        $besok = now()->addDay()->toDateString();
        $lupa = $this->reservasi($s, 'disetujui', ['tanggal' => $besok, 'tanggal_kembali' => $besok]);
        $lupa->forceFill(['surat_diparaf_pada' => null])->save();
        $diparaf = $this->reservasi($s, 'disetujui', ['tanggal' => $besok, 'tanggal_kembali' => $besok]);
        $admin = User::factory()->create(['peran' => ['reservasi']]);

        $this->travelTo(now()->addDay()->setTime(23, 59)); // H pukul 23.59: masih boleh
        $this->get('/reservasi')->assertOk();
        $this->assertSame('disetujui', $lupa->fresh()->status);

        $this->travel(2)->minutes(); // H+1: batal
        $this->get('/reservasi')->assertOk();
        $this->assertSame('ditolak', $lupa->fresh()->status);
        $this->assertStringContainsString('Dibatalkan otomatis', $lupa->fresh()->catatan_admin);
        $this->assertSame('disetujui', $diparaf->fresh()->status);
        $this->assertDatabaseHas('log_aktivitas', ['objek' => $lupa->kode_unik, 'nama_akun' => 'Sistem', 'user_id' => null]);

        // Tidak bisa disetujui ulang, dan konfirmasi yang sudah lewat batas tidak bisa dicabut.
        $this->actingAs($admin)->put("/admin/reservasi/{$lupa->id}", ['aksi' => 'setujui', 'sudah_cek' => '1'] + self::PENANDATANGAN)->assertSessionHasErrors('stok');
        $this->actingAs($admin)->put("/admin/reservasi/{$diparaf->id}/paraf")->assertForbidden();
    }

    public function test_asal_peminjam_wajib_dan_admin_mengonfirmasi_paraf(): void
    {
        $s = $this->sarana();
        $this->post('/reservasi', $this->data($s, ['asal_peminjam' => '']))->assertSessionHasErrors('asal_peminjam');

        $r = $this->reservasi($s, 'disetujui', ['asal_peminjam' => 'eksternal']);
        $r->forceFill(['surat_diparaf_pada' => null])->save();
        $admin = User::factory()->create(['peran' => ['reservasi']]);

        $this->actingAs($admin)->get("/admin/reservasi/{$r->id}")->assertSee('Umum / eksternal')->assertSee('Surat Sudah Diparaf');
        $this->actingAs($admin)->put("/admin/reservasi/{$r->id}/paraf")->assertRedirect();
        $this->assertNotNull($r->fresh()->surat_diparaf_pada);
    }
}
