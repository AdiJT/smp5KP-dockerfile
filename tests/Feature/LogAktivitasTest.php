<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kunjungan;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LogAktivitasTest extends TestCase
{
    use RefreshDatabase;

    private function berita(array $ubah = []): array
    {
        return array_merge(['judul' => 'Juara Lomba Pramuka', 'kategori' => 'Kegiatan', 'isi' => 'Isi berita rahasia', 'tanggal' => today()->toDateString(), 'status' => 'terbit'], $ubah);
    }

    public function test_tambah_ubah_hapus_tercatat_dengan_role_pemilik_modul(): void
    {
        $humas = User::factory()->peran('berita', 'galeri')->create(['username' => 'humas']);

        $this->actingAs($humas)->post('/admin/berita', $this->berita())->assertRedirect();
        $b = Berita::firstOrFail();
        $this->actingAs($humas)->put("/admin/berita/{$b->id}", $this->berita(['judul' => 'Judul Baru', 'status' => 'draf']));
        $this->actingAs($humas)->delete("/admin/berita/{$b->id}");

        $log = LogAktivitas::orderBy('id')->get();
        $this->assertSame(['tambah', 'ubah', 'hapus'], $log->pluck('aksi')->all());
        $this->assertSame(['Berita', 'Berita', 'Berita'], $log->pluck('modul')->all());
        $this->assertSame(['humas'], $log->pluck('nama_akun')->unique()->all());
        // Akun ini punya role berita + galeri; yang dicatat role yang memberi akses ke modul Berita.
        $this->assertSame(['berita'], $log->pluck('peran')->unique()->all());
        $this->assertSame('Pengelola Berita & Prestasi', $log[0]->namaPeran());
        // Perubahan hanya mencatat NAMA kolom, tidak isinya.
        $this->assertStringContainsString('judul', $log[1]->kolom);
        $this->assertStringContainsString('status', $log[1]->kolom);
        $this->assertStringNotContainsString('Judul Baru', $log[1]->kolom);
    }

    public function test_operator_tercatat_sebagai_operator(): void
    {
        $op = User::factory()->create(['username' => 'operator']);

        $this->actingAs($op)->post('/admin/berita', $this->berita());

        $this->assertSame('operator', LogAktivitas::firstOrFail()->peran);
    }

    public function test_isi_data_tidak_pernah_masuk_log(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/berita', $this->berita(['isi' => 'ISI-RAHASIA-123']));

        $this->assertStringNotContainsString('ISI-RAHASIA-123', json_encode(LogAktivitas::all()->toArray()));
    }

    public function test_pengajuan_pengunjung_dicatat_tanpa_nama_dan_nomor_hp(): void
    {
        $this->post('/kunjungan', ['nama' => 'Budi Rahasia', 'instansi' => 'Dinas', 'jenis_kunjungan' => 'dinas', 'no_hp' => '081234567890',
            'tanggal' => now()->addDays(2)->toDateString(), 'keperluan' => 'Urusan pribadi', 'setuju' => '1', 'setuju_data' => '1']);

        $l = LogAktivitas::firstOrFail();
        $this->assertSame('Pengunjung', $l->nama_akun);
        $this->assertSame('pengunjung', $l->peran);
        $this->assertSame('tambah', $l->aksi);
        $this->assertSame('Kunjungan', $l->modul);
        $this->assertSame(Kunjungan::first()->kode_unik, $l->objek); // kode, bukan nama
        $dump = json_encode(LogAktivitas::all()->toArray());
        $this->assertStringNotContainsString('Budi Rahasia', $dump);
        $this->assertStringNotContainsString('081234567890', $dump);
    }

    public function test_verifikasi_layanan_dicatat_sebagai_verifikasi(): void
    {
        $k = Kunjungan::create(['nama' => 'X', 'instansi' => 'X', 'no_hp' => '081200000000', 'jenis_kunjungan' => 'dinas', 'tanggal' => now()->addDay(), 'keperluan' => 'x', 'setuju_data' => true]);
        $pengelola = User::factory()->peran('kunjungan')->create(['username' => 'kunj']);

        $this->actingAs($pengelola)->put("/admin/kunjungan/{$k->id}", ['aksi' => 'setujui', 'jadwal_konfirmasi' => '2030-01-15T09:30']);

        $l = LogAktivitas::latest('id')->firstOrFail();
        $this->assertSame('verifikasi', $l->aksi);
        $this->assertSame('kunjungan', $l->peran);
        $this->assertSame('kunj', $l->nama_akun);
        $this->assertStringContainsString('status', $l->kolom);
    }

    public function test_seeder_dan_konsol_tanpa_akun_tidak_dicatat(): void
    {
        Berita::create(['judul' => 'Dari konsol', 'slug' => 'konsol', 'kategori' => 'Kegiatan', 'isi' => 'x', 'tanggal' => today(), 'status' => 'terbit']);
        Galeri::create(['judul' => 'Foto', 'kategori' => 'Kegiatan', 'foto' => 'galeri/x.png']);

        $this->assertDatabaseCount('log_aktivitas', 0);
    }

    public function test_login_berhasil_dan_gagal_dicatat_tanpa_menyimpan_tebakan_asing(): void
    {
        User::factory()->peran('galeri')->create(['username' => 'humas']);

        $this->post('/login', ['login' => 'humas', 'password' => 'password'])->assertRedirect('/admin');
        auth()->logout();
        $this->post('/login', ['login' => 'humas', 'password' => 'salah']);
        $this->post('/login', ['login' => 'PasswordYangSalahDiketikDiSini', 'password' => 'x']);

        $log = LogAktivitas::orderBy('id')->get();
        $this->assertSame(['login', 'login_gagal', 'login_gagal'], $log->pluck('aksi')->all());
        $this->assertSame('galeri', $log[0]->peran);
        $this->assertSame('humas', $log[1]->nama_akun);
        $this->assertSame('(tidak dikenal)', $log[2]->nama_akun);
        $this->assertNull($log[2]->objek);
        $this->assertStringNotContainsString('PasswordYangSalahDiketikDiSini', json_encode($log->toArray()));
        $this->assertNotNull($log[0]->ip);
    }

    public function test_halaman_log_hanya_untuk_operator(): void
    {
        $this->get('/admin/log')->assertRedirect('/login');
        $this->actingAs(User::factory()->peran('berita')->create())->get('/admin/log')->assertForbidden();
        $this->actingAs(User::factory()->peran('berita')->create())->put('/admin/log/pengaturan', ['log_simpan_hari' => 1])->assertForbidden();
        $this->assertNull(Pengaturan::find('log_simpan_hari'));

        $this->actingAs(User::factory()->create())->get('/admin/log')->assertOk()->assertSee('Log History');
    }

    public function test_filter_log_per_role_modul_dan_tanggal(): void
    {
        $op = User::factory()->create();
        LogAktivitas::create(['nama_akun' => 'a', 'peran' => 'galeri', 'aksi' => 'tambah', 'modul' => 'Galeri', 'objek' => 'FotoGaleriA', 'created_at' => now()]);
        LogAktivitas::create(['nama_akun' => 'b', 'peran' => 'berita', 'aksi' => 'ubah', 'modul' => 'Berita', 'objek' => 'BeritaB', 'created_at' => now()]);
        LogAktivitas::create(['nama_akun' => 'c', 'peran' => 'galeri', 'aksi' => 'hapus', 'modul' => 'Galeri', 'objek' => 'LamaC', 'created_at' => now()->subDays(10)]);

        $this->actingAs($op)->get('/admin/log?peran=galeri')->assertSee('FotoGaleriA')->assertSee('LamaC')->assertDontSee('BeritaB');
        $this->actingAs($op)->get('/admin/log?modul=Berita')->assertSee('BeritaB')->assertDontSee('FotoGaleriA');
        $this->actingAs($op)->get('/admin/log?aksi=hapus')->assertSee('LamaC')->assertDontSee('BeritaB');
        $this->actingAs($op)->get('/admin/log?dari='.now()->subDays(2)->toDateString())->assertSee('BeritaB')->assertDontSee('LamaC');
        $this->actingAs($op)->get('/admin/log?sampai=1990-01-01&dari=2000-01-01')->assertSessionHasErrors('sampai');
    }

    public function test_log_lama_dihapus_sesuai_masa_simpan(): void
    {
        LogAktivitas::create(['nama_akun' => 'lama', 'aksi' => 'tambah', 'modul' => 'Berita', 'created_at' => now()->subDays(31)]);
        LogAktivitas::create(['nama_akun' => 'baru', 'aksi' => 'tambah', 'modul' => 'Berita', 'created_at' => now()->subDays(29)]);

        Cache::forget('log-aktivitas-dibersihkan');
        LogAktivitas::catat('login', 'Login', 'operator'); // log baru memicu pembersihan bergulir

        $this->assertDatabaseMissing('log_aktivitas', ['nama_akun' => 'lama']);
        $this->assertDatabaseHas('log_aktivitas', ['nama_akun' => 'baru']);
    }

    public function test_operator_mengubah_masa_simpan_dan_langsung_berlaku(): void
    {
        $op = User::factory()->create();
        LogAktivitas::create(['nama_akun' => 'sepuluh-hari', 'aksi' => 'tambah', 'modul' => 'Berita', 'created_at' => now()->subDays(10)]);

        $this->assertSame(30, LogAktivitas::masaSimpan()); // bawaan

        $this->actingAs($op)->put('/admin/log/pengaturan', ['log_simpan_hari' => 7])->assertRedirect('/admin/log');

        $this->assertSame(7, LogAktivitas::masaSimpan());
        $this->assertDatabaseMissing('log_aktivitas', ['nama_akun' => 'sepuluh-hari']);
        $this->assertDatabaseHas('log_aktivitas', ['modul' => 'Pengaturan Log']); // perubahan pengaturan ikut tercatat
    }

    public function test_masa_simpan_divalidasi(): void
    {
        $op = User::factory()->create();

        foreach (['0', '400', 'abc', ''] as $nilai) {
            $this->actingAs($op)->put('/admin/log/pengaturan', ['log_simpan_hari' => $nilai])->assertSessionHasErrors('log_simpan_hari');
        }
        $this->assertSame(30, LogAktivitas::masaSimpan());
    }

    public function test_perubahan_akun_oleh_operator_tercatat_tanpa_password(): void
    {
        $op = User::factory()->create(['username' => 'operator']);

        $this->actingAs($op)->post('/admin/akun', ['name' => 'Maria', 'username' => 'maria', 'email' => 'm@x.test', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'peran' => ['galeri'], 'aktif' => '1']);

        $l = LogAktivitas::where('modul', 'Akun')->firstOrFail();
        $this->assertSame('tambah', $l->aksi);
        $this->assertSame('maria', $l->objek);
        $this->assertStringNotContainsString('rahasia123', json_encode(LogAktivitas::all()->toArray()));
    }

    public function test_mengetik_hapus_meminta_konfirmasi_lalu_menghapus_semua_log_dan_meninggalkan_jejak(): void
    {
        $op = User::factory()->create();
        LogAktivitas::catat('tambah', 'Berita', 'LogLamaA');
        LogAktivitas::catat('ubah', 'Galeri', 'LogLamaB');
        $sebelum = LogAktivitas::count();

        // Bukan operator: ditolak di kedua langkah.
        $lain = User::factory()->peran('berita')->create();
        $this->actingAs($lain)->put('/admin/log/pengaturan', ['log_simpan_hari' => 'hapus'])->assertForbidden();
        $this->actingAs($lain)->withSession(['log_hapus_siap' => now()->addMinute()->timestamp])->delete('/admin/log')->assertForbidden();
        $this->assertSame($sebelum, LogAktivitas::count());
        $this->flushSession(); // sesi tiap pengguna terpisah; jangan bawa izin suntikan tadi

        // Isian lain yang bukan angka tetap ditolak seperti biasa; halaman tidak menampilkan petunjuk apa pun.
        foreach (['hapus semua', 'abc', '0', '366', ''] as $salah) {
            $this->actingAs($op)->put('/admin/log/pengaturan', ['log_simpan_hari' => $salah])->assertSessionHasErrors('log_simpan_hari');
        }
        $this->actingAs($op)->get('/admin/log')->assertOk()->assertDontSee('Yakin hapus')->assertDontSee('Hapus Semua Log')->assertDontSee('hapus semua log', false)->assertDontSee('log_hapus', false);
        $this->assertSame($sebelum, LogAktivitas::count());

        // Hapus langsung tanpa langkah rahasia: ditolak.
        $this->actingAs($op)->delete('/admin/log')->assertForbidden();
        $this->assertSame($sebelum, LogAktivitas::count());

        // Langkah 1: mengetik "hapus" (huruf besar/kecil dan spasi bebas) hanya memunculkan konfirmasi, belum menghapus.
        $this->actingAs($op)->put('/admin/log/pengaturan', ['log_simpan_hari' => '  HaPuS '])->assertRedirect('/admin/log');
        $this->assertSame($sebelum, LogAktivitas::count());
        $this->get('/admin/log')->assertOk()->assertSee('Yakin hapus semua log?')->assertSee('Ya, hapus semua log')->assertSee("Seluruh $sebelum catatan");

        // Batal: izin dicabut, log utuh, konfirmasi hilang, dan menghapus lagi ditolak.
        $this->delete('/admin/log', ['batal' => 1])->assertRedirect('/admin/log');
        $this->assertSame($sebelum, LogAktivitas::count());
        $this->get('/admin/log')->assertDontSee('Yakin hapus semua log?');
        $this->delete('/admin/log')->assertForbidden();

        // Izin kedaluwarsa: ditolak.
        $this->withSession(['log_hapus_siap' => now()->subSeconds(5)->timestamp])->delete('/admin/log')->assertForbidden();
        $this->assertSame($sebelum, LogAktivitas::count());

        // Langkah 2 setelah konfirmasi: semua hilang, tersisa satu catatan jejak; izin hanya berlaku sekali.
        $this->put('/admin/log/pengaturan', ['log_simpan_hari' => 'hapus']);
        $this->delete('/admin/log')->assertRedirect('/admin/log')->assertSessionHas('sukses');
        $this->assertDatabaseMissing('log_aktivitas', ['objek' => 'LogLamaA']);
        $this->assertDatabaseMissing('log_aktivitas', ['objek' => 'LogLamaB']);
        $this->assertSame(1, LogAktivitas::count());
        $jejak = LogAktivitas::firstOrFail();
        $this->assertSame(['hapus', 'Log History'], [$jejak->aksi, $jejak->modul]);
        $this->assertStringContainsString("semua log ($sebelum catatan)", $jejak->objek);
        $this->delete('/admin/log')->assertForbidden();

        // Masa simpan angka biasa tetap bekerja.
        $this->put('/admin/log/pengaturan', ['log_simpan_hari' => 45])->assertSessionHasNoErrors();
        $this->assertSame(45, LogAktivitas::masaSimpan());
    }
}
