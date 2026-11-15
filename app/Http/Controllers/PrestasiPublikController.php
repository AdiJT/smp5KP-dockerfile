<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;

class PrestasiPublikController extends Controller
{
    public function __invoke(Prestasi $prestasi)
    {
        $terkait = Prestasi::terbaru()->whereKeyNot($prestasi->id)->take(3)->get();

        return view('publik.prestasi-detail', compact('prestasi', 'terkait'));
    }
}
