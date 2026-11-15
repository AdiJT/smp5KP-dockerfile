<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MenyimpanFoto;
use App\Http\Controllers\Controller;
use App\Http\Requests\PrestasiRequest;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    use MenyimpanFoto;

    public function index(Request $request)
    {
        $prestasi = Prestasi::terbaru()
            ->when($request->q, fn ($q, $kata) => $q->where(fn ($w) => $w->where('nama_prestasi', 'like', "%$kata%")->orWhere('peraih', 'like', "%$kata%")))
            ->when($request->tahun, fn ($q, $t) => $q->where('tahun', $t))
            ->when($request->tingkat, fn ($q, $t) => $q->where('tingkat', $t))
            ->paginate(20)->withQueryString();

        return view('admin.prestasi.index', compact('prestasi'));
    }

    public function create()
    {
        return view('admin.prestasi.form', ['prestasi' => new Prestasi(['tingkat' => 'kota', 'tahun' => date('Y')])]);
    }

    public function store(PrestasiRequest $request)
    {
        $data = $request->safe()->except('foto');
        $data['foto'] = $this->simpanFoto($request, 'foto', 'prestasi');

        Prestasi::create($data);

        return redirect()->route('admin.prestasi.index')->with('sukses', 'Prestasi disimpan.');
    }

    public function edit(Prestasi $prestasi)
    {
        return view('admin.prestasi.form', compact('prestasi'));
    }

    public function update(PrestasiRequest $request, Prestasi $prestasi)
    {
        $data = $request->safe()->except('foto');
        if ($baru = $this->simpanFoto($request, 'foto', 'prestasi', $prestasi->foto)) {
            $data['foto'] = $baru;
        }

        $prestasi->update($data);

        return redirect()->route('admin.prestasi.index')->with('sukses', 'Prestasi diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        if ($prestasi->foto) {
            Storage::disk('public')->delete($prestasi->foto);
        }
        $prestasi->delete();

        return redirect()->route('admin.prestasi.index')->with('sukses', 'Prestasi dihapus.');
    }
}
