<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BerandaController extends Controller
{
    public function __invoke()
    {
        return view('publik.beranda', [
            'berita' => Berita::terbit()->take(3)->get(),
            // Berita yang ditandai pengelola agar tampil paling atas (maks 3, hanya yang terbit).
            'sorotan' => Berita::terbit()->where('sorotan', true)->take(3)->get(),
        ]);
    }
}
