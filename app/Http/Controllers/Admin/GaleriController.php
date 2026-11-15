<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MenyimpanFoto;
use App\Http\Controllers\Controller;
use App\Http\Requests\GaleriRequest;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    use MenyimpanFoto;

    public function index(Request $request)
    {
        $galeri = Galeri::latest('id')
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori', $k))
            ->paginate(12)->withQueryString();

        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.form', ['galeri' => new Galeri(['kategori' => 'Kegiatan'])]);
    }

    public function store(GaleriRequest $request)
    {
        $data = $request->safe()->except('foto');
        $data['foto'] = $this->simpanFoto($request, 'foto', 'galeri');

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto diunggah.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.form', compact('galeri'));
    }

    public function update(GaleriRequest $request, Galeri $galeri)
    {
        $data = $request->safe()->except('foto');
        if ($baru = $this->simpanFoto($request, 'foto', 'galeri', $galeri->foto)) {
            $data['foto'] = $baru;
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        Storage::disk('public')->delete($galeri->foto);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto dihapus.');
    }
}
