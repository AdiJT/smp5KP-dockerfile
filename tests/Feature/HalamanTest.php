<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    use RefreshDatabase;

    private function halaman(string $awalan): array
    {
        return collect(Route::getRoutes())
            ->filter(fn ($r) => in_array('GET', $r->methods()) && $r->getActionName() === '\Illuminate\Routing\ViewController')
            ->map(fn ($r) => '/'.ltrim($r->uri(), '/'))
            ->filter(fn ($uri) => str_starts_with($uri, '/admin') === ($awalan === '/admin'))
            ->values()->all();
    }

    public function test_semua_halaman_publik_tampil(): void
    {
        foreach ($this->halaman('/') as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_halaman_admin_wajib_login(): void
    {
        foreach ($this->halaman('/admin') as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_halaman_admin_tampil_untuk_admin(): void
    {
        $admin = User::factory()->create();

        foreach ($this->halaman('/admin') as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }

    public function test_registrasi_publik_mati(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
