<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class BeritaPublikController extends Controller
{
    public function index(Request $request)
    {
        $berita = Berita::terbit()
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori', $k))
            ->when($request->q, fn ($q, $kata) => $q->where('judul', 'like', "%$kata%"))
            ->paginate(9)->withQueryString();

        $jumlahKategori = Berita::where('status', 'terbit')
            ->selectRaw('kategori, count(*) as total')->groupBy('kategori')->pluck('total', 'kategori');

        $prestasi = Prestasi::terbaru()->get();

        return view('publik.berita', compact('berita', 'jumlahKategori', 'prestasi'));
    }

    public function show(Berita $berita)
    {
        abort_unless($berita->status === 'terbit', 404); // draf tidak boleh terlihat publik

        $terkait = Berita::terbit()->whereKeyNot($berita->id)->take(3)->get();

        return view('publik.berita-detail', compact('berita', 'terkait'));
    }
}
