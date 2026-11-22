<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Pengaturan;
use App\Models\Prestasi;
use App\Models\SlideBeranda;

class BerandaController extends Controller
{
    public function __invoke()
    {
        return view('publik.beranda', [
            'berita' => Berita::terbit()->take(3)->get(),
            // Satu baris = satu pesan, digabung dengan pemisah titik.
            'teksBerjalan' => collect(preg_split('/\R/', (string) Pengaturan::ambil('teks_berjalan', '')))->map(fn ($t) => trim($t))->filter()->implode("   \u{2022}   "),
            'prestasi' => Prestasi::terbaru()->take(3)->get(),
            'slide' => SlideBeranda::berurutan()->get(),
            'judulSlide' => Pengaturan::ambil('judul_slide', SlideBeranda::JUDUL_BAWAAN),
            // Berita yang ditandai pengelola agar tampil paling atas (maks 3, hanya yang terbit).
            'sorotan' => Berita::terbit()->where('sorotan', true)->take(3)->get(),
        ]);
    }
}
