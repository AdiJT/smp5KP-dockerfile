<?php

namespace App\Http\Controllers;

use App\Models\Galeri;

class ProfilPublikController extends Controller
{
    public function __invoke()
    {
        // $profil dikirim oleh view composer (AppServiceProvider).
        return view('publik.profil', [
            'fasilitas' => Galeri::where('kategori', 'Fasilitas')->latest('id')->take(6)->get(),
        ]);
    }
}
