<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class GaleriPublikController extends Controller
{
    private const PER_HALAMAN = 12;

    /**
     * Foto galeri = foto yang diunggah di menu Galeri + foto berita dan prestasi yang dicentang "tampilkan di galeri".
     * Foto berita/prestasi tidak disalin: dibaca langsung dari sumbernya, jadi ikut berubah bila sumbernya diubah,
     * dan kliknya mengarah ke berita/prestasi itu. Berita kategori Prestasi masuk kategori Prestasi, lainnya Kegiatan.
     * shortcut: digabung di memori lalu dipaginasi manual; cukup untuk ratusan foto, ganti ke query UNION bila ribuan.
     */
    public function __invoke(Request $request)
    {
        $item = Galeri::all()->map(fn ($g) => [
            'foto' => $g->fotoUrl(), 'judul' => $g->judul, 'kategori' => $g->kategori, 'waktu' => $g->created_at, 'tautan' => null,
        ])
            ->concat(Berita::terbit()->where('tampil_galeri', true)->whereNotNull('gambar')->get()->map(fn ($b) => [
                'foto' => $b->gambarUrl(), 'judul' => $b->judul, 'kategori' => $b->kategori === 'Prestasi' ? 'Prestasi' : 'Kegiatan',
                'waktu' => $b->tanggal, 'tautan' => route('berita.show', $b),
            ]))
            ->concat(Prestasi::where('tampil_galeri', true)->whereNotNull('foto')->get()->map(fn ($p) => [
                'foto' => $p->fotoUrl(), 'judul' => $p->nama_prestasi, 'kategori' => 'Prestasi',
                'waktu' => $p->created_at, 'tautan' => route('prestasi.show', $p),
            ]));

        if ($request->kategori) {
            $item = $item->where('kategori', $request->kategori);
        }
        $item = $item->sortByDesc(fn ($i) => $i['waktu']->timestamp)->values();

        $halaman = LengthAwarePaginator::resolveCurrentPage();
        $galeri = new LengthAwarePaginator($item->forPage($halaman, self::PER_HALAMAN)->values(), $item->count(), self::PER_HALAMAN, $halaman, [
            'path' => $request->url(), 'query' => $request->query(),
        ]);

        return view('publik.galeri', compact('galeri'));
    }
}
