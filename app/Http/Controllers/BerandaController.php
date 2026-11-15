<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BerandaController extends Controller
{
    public function __invoke()
    {
        return view('publik.beranda', ['berita' => Berita::terbit()->take(3)->get()]);
    }
}
