<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Revisi sekolah: Learning Room dan English Day dihapus dari situs. */
class MenuAkademikTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_dan_beranda_tanpa_learning_room_dan_english_day(): void
    {
        $this->get('/')->assertOk()->assertSee('Tautan Platform')->assertDontSee('Tautan Layanan')
            ->assertDontSee('Learning Room')->assertDontSee('English Day');
    }

    public function test_kategori_berita_english_day_tidak_bisa_dipilih_lagi(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/berita', [
            'judul' => 'Uji', 'kategori' => 'English Day', 'isi' => 'x', 'tanggal' => today()->toDateString(), 'status' => 'terbit',
        ])->assertSessionHasErrors('kategori');

        $this->get('/berita')->assertDontSee('English Day');
    }
}
