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

    /** Semua halaman publik yang bisa dibuka langsung (GET, tanpa parameter di alamat), apa pun jenis route-nya. */
    private function halamanPublik(): array
    {
        return collect(Route::getRoutes())
            ->filter(fn ($r) => in_array('GET', $r->methods()))
            ->map(fn ($r) => '/'.ltrim($r->uri(), '/'))
            ->reject(fn ($uri) => str_contains($uri, '{') || str_starts_with($uri, '/admin') || $uri === '/up')
            ->unique()->values()->all();
    }

    public function test_semua_halaman_publik_tampil(): void
    {
        $halaman = $this->halamanPublik();

        // Daftar kosong berarti tes ini tidak menguji apa-apa (itu yang terjadi saat semua halaman pindah dari Route::view ke controller).
        $this->assertGreaterThan(10, count($halaman), 'Daftar halaman publik terlalu sedikit: '.implode(', ', $halaman));
        $this->assertContains('/', $halaman);
        $this->assertContains('/galeri', $halaman);

        foreach ($halaman as $uri) {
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
