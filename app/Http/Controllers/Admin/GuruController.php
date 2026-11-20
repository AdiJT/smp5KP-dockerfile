<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MenyimpanFoto;
use App\Http\Controllers\Controller;
use App\Http\Requests\GuruRequest;
use App\Models\GuruStaf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    use MenyimpanFoto;

    public function index(Request $request)
    {
        $ganda = GuruStaf::idGanda();
        $guru = GuruStaf::urut()
            ->when($request->ganda, fn ($q) => $q->whereIn('id', $ganda))
            ->when($request->q, fn ($q, $kata) => $q->where(fn ($w) => $w->where('nama_guru', 'like', "%$kata%")->orWhere('jabatan', 'like', "%$kata%")))
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori', $k))
            ->paginate(20)->withQueryString();

        return view('admin.guru.index', compact('guru', 'ganda'));
    }

    public function create()
    {
        return view('admin.guru.form', ['guru' => new GuruStaf(['kategori' => 'guru', 'aktif' => true, 'urutan' => 0])]);
    }

    public function store(GuruRequest $request)
    {
        $data = $request->safe()->except(['foto', 'tetap_simpan']);
        $data['foto'] = $this->simpanFoto($request, 'foto', 'guru');

        GuruStaf::create($data);

        return redirect()->route('admin.guru.index')->with('sukses', 'Data guru/staf disimpan.');
    }

    public function edit(GuruStaf $guru)
    {
        return view('admin.guru.form', compact('guru'));
    }

    public function update(GuruRequest $request, GuruStaf $guru)
    {
        $data = $request->safe()->except(['foto', 'tetap_simpan']);
        if ($baru = $this->simpanFoto($request, 'foto', 'guru', $guru->foto)) {
            $data['foto'] = $baru;
        }

        $guru->update($data);

        return redirect()->route('admin.guru.index')->with('sukses', 'Data guru/staf diperbarui.');
    }

    public function destroy(GuruStaf $guru)
    {
        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }
        $guru->delete();

        return redirect()->route('admin.guru.index')->with('sukses', 'Data guru/staf dihapus.');
    }
}
