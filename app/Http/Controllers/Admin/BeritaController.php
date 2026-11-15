<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MenyimpanFoto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BeritaRequest;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    use MenyimpanFoto;

    public function index(Request $request)
    {
        $berita = Berita::with('penulis')
            ->when($request->q, fn ($q, $kata) => $q->where('judul', 'like', "%$kata%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('tanggal')->latest('id')
            ->paginate(15)->withQueryString();

        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.berita.form', ['berita' => new Berita(['tanggal' => today(), 'status' => 'draf'])]);
    }

    public function store(BeritaRequest $request)
    {
        $data = $request->safe()->except('gambar');
        $data['gambar'] = $this->simpanFoto($request, 'gambar', 'berita');
        $data['slug'] = $this->slugUnik($data['judul']);
        $data['user_id'] = $request->user()->id;

        Berita::create($data);

        return redirect()->route('admin.berita.index')->with('sukses', 'Berita disimpan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.form', compact('berita'));
    }

    public function update(BeritaRequest $request, Berita $berita)
    {
        $data = $request->safe()->except('gambar');
        if ($baru = $this->simpanFoto($request, 'gambar', 'berita', $berita->gambar)) {
            $data['gambar'] = $baru;
        }

        $berita->update($data); // slug tidak berubah agar tautan lama tetap jalan

        return redirect()->route('admin.berita.index')->with('sukses', 'Berita diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('sukses', 'Berita dihapus.');
    }

    private function slugUnik(string $judul): string
    {
        $dasar = Str::slug(Str::limit($judul, 80, '')) ?: 'berita';
        $slug = $dasar;
        while (Berita::where('slug', $slug)->exists()) {
            $slug = $dasar.'-'.Str::lower(Str::random(4));
        }

        return $slug;
    }
}
