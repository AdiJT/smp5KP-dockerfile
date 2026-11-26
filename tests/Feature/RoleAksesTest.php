<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\User;
use App\Support\MenuAdmin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAksesTest extends TestCase
{
    use RefreshDatabase;

    /** Setiap menu: role pemiliknya boleh membuka (200), semua role lain ditolak (403). */
    public function test_matriks_akses_setiap_menu_untuk_setiap_role(): void
    {
        $semuaPeran = array_keys(User::PERAN);

        foreach (MenuAdmin::DAFTAR as $daftar) {
            foreach ($daftar as [$label, $route, , $pemilik]) {
                foreach ($semuaPeran as $peran) {
                    $u = User::factory()->peran($peran)->create();
                    $boleh = $peran === 'operator' || $peran === $pemilik;

                    $this->actingAs($u)->get(route($route))
                        ->assertStatus($boleh ? 200 : 403, "Menu {$label} untuk role {$peran}");
                }
            }
        }
    }

    public function test_aksi_tulis_dan_unduh_juga_dijaga_bukan_hanya_halaman(): void
    {
        $galeri = User::factory()->peran('galeri')->create();
        $k = Kunjungan::create(['nama' => 'X', 'instansi' => 'X', 'no_hp' => '081200000000', 'jenis_kunjungan' => 'dinas',
            'tanggal' => now()->addDay(), 'keperluan' => 'x', 'setuju_data' => true]);

        $this->actingAs($galeri)->put("/admin/kunjungan/{$k->id}", ['aksi' => 'setujui', 'jadwal_konfirmasi' => '2030-01-01 09:00'])->assertForbidden();
        $this->actingAs($galeri)->get("/admin/kunjungan/{$k->id}/surat")->assertForbidden();
        $this->actingAs($galeri)->put('/admin/spmb/banner', ['teks' => 'Disusupi', 'aktif' => '1'])->assertForbidden();
        $this->actingAs($galeri)->put('/admin/profil', ['nama_sekolah' => 'Disusupi'])->assertForbidden();
        $this->actingAs($galeri)->post('/admin/berita', ['judul' => 'x'])->assertForbidden();

        $this->assertSame('menunggu', $k->fresh()->status);
        $this->assertDatabaseCount('pengumuman', 0);
    }

    public function test_akun_dengan_beberapa_role_mendapat_gabungan_menu(): void
    {
        $u = User::factory()->peran('galeri', 'kunjungan')->create();

        $this->actingAs($u)->get('/admin/galeri')->assertOk();
        $this->actingAs($u)->get('/admin/kunjungan')->assertOk();
        $this->actingAs($u)->get('/admin/berita')->assertForbidden();
    }

    public function test_sidebar_dan_dashboard_sesuai_role(): void
    {
        $u = User::factory()->peran('berita')->create();

        $this->actingAs($u)->get('/admin')->assertOk()
            ->assertSee('Pengelola Berita &amp; Prestasi', false)
            ->assertSee(route('admin.berita.index'))->assertSee(route('admin.prestasi.index'))
            ->assertDontSee(route('admin.galeri.index'))->assertDontSee(route('admin.kunjungan.index'))
            ->assertDontSee(route('admin.akun.index'))->assertDontSee(route('admin.profil'));
    }

    public function test_operator_melihat_semua_menu(): void
    {
        $op = User::factory()->create();
        $halaman = $this->actingAs($op)->get('/admin')->assertOk()->assertSee('Operator');

        foreach (MenuAdmin::DAFTAR as $daftar) {
            foreach ($daftar as [, $route]) {
                $halaman->assertSee(route($route));
            }
        }
    }

    public function test_akun_tanpa_role_hanya_melihat_dashboard(): void
    {
        $u = User::factory()->peran()->create();

        $this->actingAs($u)->get('/admin')->assertOk()->assertSee('belum memiliki role');
        $this->actingAs($u)->get('/admin/berita')->assertForbidden();
    }

    public function test_sidebar_memisahkan_tiap_layanan_dan_memberi_warna_per_kelompok(): void
    {
        // Operator: setiap layanan punya kelompok sendiri (bukan satu kelompok "Layanan"), masing-masing berkelas warna.
        $html = $this->actingAs(User::factory()->peran('operator')->create())->get('/admin')->assertOk()->getContent();
        foreach (['Kunjungan Tamu' => 'kunjungan', 'Kegiatan Sekolah' => 'kegiatan', 'Lomba' => 'lomba', 'Peminjaman' => 'reservasi', 'Konten' => 'konten', 'Sistem' => 'sistem'] as $grup => $warna) {
            $this->assertStringContainsString('side-group warna-'.$warna.'"', $html, "kelompok $grup tidak berwarna $warna");
            $this->assertStringContainsString('side-label">'.$grup.'<', $html);
        }
        $this->assertStringNotContainsString('side-label">Layanan<', $html);

        // Pengelola satu layanan hanya melihat kelompok layanannya.
        $kunjungan = $this->actingAs(User::factory()->peran('kunjungan')->create())->get('/admin')->assertOk()->getContent();
        $this->assertStringContainsString('side-label">Kunjungan Tamu<', $kunjungan);
        foreach (['Peminjaman', 'Lomba', 'Kegiatan Sekolah', 'Sistem'] as $lain) {
            $this->assertStringNotContainsString('side-label">'.$lain.'<', $kunjungan);
        }

        // Bilah atas mengikuti warna layanan yang sedang dibuka; dashboard memakai warna utama.
        $this->actingAs(User::factory()->peran('reservasi')->create())->get('/admin/reservasi')->assertOk()->assertSee('<body class="warna-reservasi">', false);
        $this->get('/admin/riwayat-peminjaman')->assertOk()->assertSee('<body class="warna-reservasi">', false);
        $this->get('/admin')->assertOk()->assertSee('<body class="warna-utama">', false)->assertSee('kartu-aksen', false);
    }
}
