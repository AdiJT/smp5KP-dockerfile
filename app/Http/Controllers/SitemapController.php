<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Prestasi;

/** robots.txt dan sitemap.xml dinamis (alamat mengikuti domain yang sedang dipakai). */
class SitemapController extends Controller
{
    public function robots()
    {
        $aturan = "User-agent: *\nDisallow: /admin\nDisallow: /login\nDisallow: /cek-status\nDisallow: /pengajuan\nDisallow: /reservasi/surat\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($aturan, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap()
    {
        $halaman = collect(['beranda', 'profil', 'guru-staf', 'berita.index', 'galeri', 'spmb', 'dokumen', 'kunjungan.create', 'lomba.index', 'kegiatan.index', 'reservasi.index'])
            ->map(fn ($r) => ['loc' => route($r), 'lastmod' => null]);
        $berita = Berita::terbit()->get()->map(fn ($b) => ['loc' => route('berita.show', $b), 'lastmod' => $b->updated_at]);
        $prestasi = Prestasi::terbaru()->get()->map(fn ($p) => ['loc' => route('prestasi.show', $p), 'lastmod' => $p->updated_at]);

        // Deklarasi XML ditulis di sini: Blade menganggap "<?xml" sebagai tag PHP.
        $isi = '<?xml version="1.0" encoding="UTF-8"?>'."
".view('sitemap', ['urls' => $halaman->concat($berita)->concat($prestasi)])->render();

        return response($isi, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
