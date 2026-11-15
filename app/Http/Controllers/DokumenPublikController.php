<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;

class DokumenPublikController extends Controller
{
    public function __invoke()
    {
        return view('publik.dokumen', [
            'berkas' => Dokumen::where('tipe', 'file')->latest('id')->get(),
            'tautan' => Dokumen::where('tipe', 'tautan')->latest('id')->get(),
        ]);
    }
}
