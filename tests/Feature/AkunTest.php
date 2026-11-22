<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AkunTest extends TestCase
{
    use RefreshDatabase;

    private function akunBaru(array $ubah = []): array
    {
        return array_merge(['name' => 'Maria Humas', 'username' => 'humas', 'email' => 'humas@sekolah.test',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'peran' => ['berita', 'galeri'], 'aktif' => '1'], $ubah);
    }

    public function test_login_dengan_username_atau_email(): void
    {
        $u = User::factory()->create(['username' => 'humas', 'email' => 'humas@sekolah.test']);

        $this->post('/login', ['login' => 'humas', 'password' => 'password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($u);
        $this->post('/logout');

        $this->post('/login', ['login' => 'humas@sekolah.test', 'password' => 'password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($u);
    }

    public function test_login_gagal_pesan_bahasa_indonesia(): void
    {
        User::factory()->create(['username' => 'humas']);

        $this->post('/login', ['login' => 'humas', 'password' => 'salah'])
            ->assertSessionHasErrors(['login' => 'Username/email atau password salah.']);
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        User::factory()->nonaktif()->create(['username' => 'lama']);

        $this->post('/login', ['login' => 'lama', 'password' => 'password'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_akun_yang_dinonaktifkan_saat_login_langsung_dikeluarkan(): void
    {
        $u = User::factory()->peran('galeri')->create();
        $this->actingAs($u)->get('/admin')->assertOk();

        $u->forceFill(['aktif' => false])->save();
        $this->actingAs($u)->get('/admin')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_operator_membuat_akun_dengan_beberapa_role(): void
    {
        $operator = User::factory()->create();

        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru())->assertRedirect('/admin/akun');

        $baru = User::where('username', 'humas')->firstOrFail();
        $this->assertSame(['berita', 'galeri'], $baru->peran);
        $this->assertTrue($baru->aktif);
        $this->assertTrue(Hash::check('rahasia123', $baru->password));
        $this->assertSame('Pengelola Berita & Prestasi, Pengelola Galeri', $baru->namaPeran());
    }

    public function test_validasi_akun(): void
    {
        $operator = User::factory()->create(['username' => 'operator']);

        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru([
            'username' => 'operator', 'password_confirmation' => 'beda', 'peran' => [], 'email' => 'bukan-email',
        ]))->assertSessionHasErrors(['username', 'password', 'peran', 'email']);
        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru(['peran' => ['dewa']]))->assertSessionHasErrors('peran.0');
        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru(['username' => 'ada spasi']))->assertSessionHasErrors('username');
        $this->assertSame(1, User::count());
    }

    public function test_operator_mereset_password_dan_password_kosong_tidak_mengubah(): void
    {
        $operator = User::factory()->create();
        $u = User::factory()->peran('galeri')->create(['username' => 'galeri1']);
        $data = ['name' => $u->name, 'username' => 'galeri1', 'email' => $u->email, 'peran' => ['galeri'], 'aktif' => '1'];

        $this->actingAs($operator)->put("/admin/akun/{$u->id}", $data + ['password' => '', 'password_confirmation' => '']);
        $this->assertTrue(Hash::check('password', $u->fresh()->password));

        $this->actingAs($operator)->put("/admin/akun/{$u->id}", $data + ['password' => 'baru12345', 'password_confirmation' => 'baru12345']);
        $this->assertTrue(Hash::check('baru12345', $u->fresh()->password));
    }

    public function test_bukan_operator_tidak_bisa_kelola_akun(): void
    {
        $u = User::factory()->peran('berita', 'galeri')->create();

        $this->actingAs($u)->get('/admin/akun')->assertForbidden();
        $this->actingAs($u)->post('/admin/akun', $this->akunBaru(['username' => 'penyusup', 'email' => 'p@x.test', 'peran' => ['operator']]))->assertForbidden();
        $this->actingAs($u)->put("/admin/akun/{$u->id}", ['name' => 'x', 'username' => 'x', 'email' => 'x@x.test', 'peran' => ['operator'], 'aktif' => '1'])->assertForbidden();

        $this->assertSame(['berita', 'galeri'], $u->fresh()->peran);
        $this->assertDatabaseMissing('users', ['username' => 'penyusup']);
    }

    public function test_operator_tidak_bisa_menambah_operator_lain(): void
    {
        $operator = User::factory()->create(['username' => 'operator']);

        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru(['peran' => ['operator']]))->assertSessionHasErrors('peran.0');
        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru(['peran' => ['galeri', 'operator']]))->assertSessionHasErrors('peran.1');
        $this->assertDatabaseMissing('users', ['username' => 'humas']);

        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru())->assertSessionHasNoErrors();
        $this->assertSame(1, User::whereJsonContains('peran', 'operator')->count());
    }

    public function test_operator_tidak_bisa_menaikkan_pengelola_menjadi_operator(): void
    {
        $operator = User::factory()->create();
        $u = User::factory()->peran('galeri')->create(['username' => 'humas']);

        $this->actingAs($operator)->put("/admin/akun/{$u->id}", ['name' => $u->name, 'username' => 'humas', 'email' => $u->email, 'peran' => ['operator'], 'aktif' => '1'])
            ->assertSessionHasErrors('peran.0');

        $this->assertSame(['galeri'], $u->fresh()->peran);
    }

    public function test_akun_operator_tetap_operator_dan_aktif_walau_dikirim_role_lain(): void
    {
        $operator = User::factory()->create(['username' => 'operator']);

        $this->actingAs($operator)->put("/admin/akun/{$operator->id}", ['name' => 'Nama Baru', 'username' => 'operator', 'email' => $operator->email, 'peran' => ['berita']])
            ->assertSessionHasNoErrors();

        $o = $operator->fresh();
        $this->assertSame('Nama Baru', $o->name);
        $this->assertSame(['operator'], $o->peran);
        $this->assertTrue($o->aktif); // checkbox aktif tidak dikirim, tetap aktif
    }

    public function test_form_akun_tidak_menawarkan_role_operator(): void
    {
        $operator = User::factory()->create();
        $u = User::factory()->peran('galeri')->create();

        $this->actingAs($operator)->get('/admin/akun/create')->assertOk()->assertDontSee('value="operator"', false)->assertSee('Pengelola Galeri');
        $this->actingAs($operator)->get("/admin/akun/{$operator->id}/edit")->assertOk()->assertDontSee('name="peran[]"', false);
        $this->actingAs($operator)->get("/admin/akun/{$u->id}/edit")->assertOk()->assertSee('name="peran[]"', false);
    }

    public function test_operator_menghapus_akun_pengelola_tapi_riwayatnya_tetap(): void
    {
        $operator = User::factory()->create(['username' => 'operator']);
        $u = User::factory()->peran('berita')->create(['username' => 'humas']);
        $berita = \App\Models\Berita::create(['judul' => 'B', 'slug' => 'b', 'kategori' => 'Kegiatan', 'isi' => 'x', 'tanggal' => today(), 'status' => 'terbit', 'user_id' => $u->id]);

        $this->actingAs($operator)->delete("/admin/akun/{$u->id}")->assertRedirect('/admin/akun')->assertSessionHas('sukses');

        $this->assertDatabaseMissing('users', ['id' => $u->id]);
        $this->assertNull($berita->fresh()->user_id); // berita tetap ada
        $this->assertDatabaseHas('log_aktivitas', ['modul' => 'Akun', 'aksi' => 'hapus', 'objek' => 'humas']);
    }

    public function test_operator_tidak_bisa_menghapus_akun_sendiri_atau_operator(): void
    {
        $operator = User::factory()->create(['username' => 'operator']);
        $lain = User::factory()->create(['username' => 'operator2']);

        $this->actingAs($operator)->delete("/admin/akun/{$operator->id}")->assertSessionHasErrors('akun');
        $this->actingAs($operator)->delete("/admin/akun/{$lain->id}")->assertSessionHasErrors('akun');
        $this->assertDatabaseHas('users', ['id' => $operator->id]);
        $this->assertDatabaseHas('users', ['id' => $lain->id]);
    }

    public function test_pengelola_tidak_bisa_menghapus_akun(): void
    {
        $u = User::factory()->peran('berita')->create();
        $target = User::factory()->peran('galeri')->create();

        $this->actingAs($u)->delete("/admin/akun/{$target->id}")->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_halaman_breeze_lama_sudah_tidak_ada(): void
    {
        $u = User::factory()->create();

        foreach (['/register', '/forgot-password', '/reset-password/token', '/verify-email', '/confirm-password'] as $uri) {
            $this->get($uri)->assertNotFound();
        }
        $this->actingAs($u)->get('/profile')->assertNotFound();
        $this->actingAs($u)->delete('/profile', ['password' => 'password'])->assertNotFound();
        $this->assertDatabaseHas('users', ['id' => $u->id]);
    }

    public function test_halaman_kelola_akun_tampil_dan_role_di_header(): void
    {
        $operator = User::factory()->create(['name' => 'Operator Sekolah']);
        $u = User::factory()->peran('kunjungan')->create();

        $this->actingAs($operator)->get('/admin/akun')->assertOk()->assertSee($u->username)->assertSee('Pengelola Kunjungan');
        $this->actingAs($operator)->get('/admin/akun/create')->assertOk();
        $this->actingAs($operator)->get("/admin/akun/{$u->id}/edit")->assertOk();
        $this->actingAs($operator)->get('/admin')->assertSee('Kelola Akun');

        $this->actingAs($u)->get('/admin')->assertSee('Pengelola Kunjungan')->assertDontSee('Kelola Akun');
    }

    public function test_email_akun_opsional_login_lewat_username_dan_email_yang_diisi_tetap_unik(): void
    {
        $operator = User::factory()->create(['username' => 'operator']);

        // Tanpa email (kosong atau tidak dikirim): akun terbuat; beberapa akun tanpa email tidak bentrok.
        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru(['username' => 'tanpa1', 'email' => '']))->assertSessionHasNoErrors();
        $this->actingAs($operator)->post('/admin/akun', array_diff_key($this->akunBaru(['username' => 'tanpa2']), ['email' => 1]))->assertSessionHasNoErrors();
        $this->assertNull(User::where('username', 'tanpa1')->firstOrFail()->email);
        $this->assertNull(User::where('username', 'tanpa2')->firstOrFail()->email);

        // Login dengan username tetap bisa.
        $this->post('/logout');
        $this->post('/login', ['login' => 'tanpa1', 'password' => 'rahasia123'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs(User::where('username', 'tanpa1')->first());
        $this->post('/logout');

        // Email yang diisi tetap divalidasi dan tetap unik.
        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru(['username' => 'ada1', 'email' => 'dobel@sekolah.test']))->assertSessionHasNoErrors();
        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru(['username' => 'ada2', 'email' => 'dobel@sekolah.test']))->assertSessionHasErrors('email');
        $this->actingAs($operator)->post('/admin/akun', $this->akunBaru(['username' => 'ada3', 'email' => 'bukan-email']))->assertSessionHasErrors('email');

        // Mengubah akun: email bisa dikosongkan lagi; daftar akun menampilkan "-".
        $ada = User::where('username', 'ada1')->firstOrFail();
        $this->actingAs($operator)->put('/admin/akun/'.$ada->id, ['name' => $ada->name, 'username' => 'ada1', 'email' => '', 'peran' => ['berita'], 'aktif' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($ada->fresh()->email);
        $this->actingAs($operator)->get('/admin/akun')->assertOk();
        $this->actingAs($operator)->get('/admin/akun/create')->assertSee('Email (opsional)');
    }
}
