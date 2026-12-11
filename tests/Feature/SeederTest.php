<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.admin_email' => 'admin@smpn5kupang.sch.id']); // abaikan isi .env lokal
    }

    public function test_seeder_membuat_admin_dari_env(): void
    {
        config(['app.admin_password' => 'rahasia-awal']);

        $this->seed();

        $admin = User::where('email', 'admin@smpn5kupang.sch.id')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia-awal', $admin->password));
    }

    public function test_seeding_ulang_tidak_menimpa_password_admin(): void
    {
        User::factory()->create(['email' => 'admin@smpn5kupang.sch.id', 'password' => 'sudah-diganti']);
        config(['app.admin_password' => 'rahasia-awal']);

        $this->seed();

        $this->assertTrue(Hash::check('sudah-diganti', User::firstWhere('email', 'admin@smpn5kupang.sch.id')->password));
    }

    public function test_tanpa_password_admin_tidak_dibuat(): void
    {
        config(['app.admin_password' => '']); // abaikan isi .env lokal
        $this->seed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_konten_awal_terisi_tanpa_nip_dan_tidak_berganda(): void
    {
        config(['app.admin_password' => '']);
        $konten = json_decode(file_get_contents(database_path('seeders/data/konten-awal.json')), true);

        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('guru_staf', count($konten['guru_staf']));
        $this->assertDatabaseCount('profil_sekolah', 1);
        $this->assertArrayNotHasKey('nip', $konten['guru_staf'][0]);
        $this->assertArrayNotHasKey('users', $konten);
        $this->get('/')->assertOk();
    }
}
