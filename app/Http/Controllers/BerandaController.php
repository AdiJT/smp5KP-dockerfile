<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kegiatan;
use App\Models\Lomba;
use App\Models\Pengaturan;
use App\Models\Prestasi;
use App\Models\Sarana;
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
            // Keterangan nyata di bagian Layanan Online (bukan kalimat umum).
            'lombaBuka' => Lomba::dibuka()->get()->reject(fn ($l) => $l->penuh())->values(),
            'kegiatanBerikut' => Kegiatan::mendatang()->denganTerisi()->first(),
            'saranaContoh' => Sarana::where('status', 'tersedia')->orderBy('nama_sarana')->limit(4)->pluck('nama_sarana'),
            'slide' => SlideBeranda::berurutan()->get(),
            'judulSlide' => Pengaturan::ambil('judul_slide', SlideBeranda::JUDUL_BAWAAN),
            // Berita yang ditandai pengelola agar tampil paling atas (maks 3, hanya yang terbit).
            'sorotan' => Berita::terbit()->where('sorotan', true)->take(3)->get(),
        ]);
    }
}
