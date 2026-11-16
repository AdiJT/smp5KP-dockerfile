<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Galeri;
use App\Models\GuruStaf;
use App\Models\Prestasi;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'terbit' => Berita::where('status', 'terbit')->count(),
            'draf' => Berita::where('status', 'draf')->count(),
            'guru' => GuruStaf::where('aktif', true)->count(),
            'prestasi' => Prestasi::count(),
            'galeri' => Galeri::count(),
            'dokumen' => Dokumen::count(),
            'beritaTerbaru' => Berita::latest('id')->take(5)->get(),
        ]);
    }
}
