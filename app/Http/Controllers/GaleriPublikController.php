<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriPublikController extends Controller
{
    public function __invoke(Request $request)
    {
        $galeri = Galeri::latest('id')
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori', $k))
            ->paginate(12)->withQueryString();

        return view('publik.galeri', compact('galeri'));
    }
}
