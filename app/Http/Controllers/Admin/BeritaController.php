<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BeritaRequest;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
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
        $data = $this->simpanGambar($request, $request->safe()->except('gambar'));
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
        // slug tidak berubah agar tautan lama tetap jalan
        $berita->update($this->simpanGambar($request, $request->safe()->except('gambar'), $berita));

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

    /** Simpan gambar di disk public dengan nama acak; hapus gambar lama saat diganti. */
    private function simpanGambar(BeritaRequest $request, array $data, ?Berita $lama = null): array
    {
        if ($request->hasFile('gambar')) {
            if ($lama?->gambar) {
                Storage::disk('public')->delete($lama->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        return $data;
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
