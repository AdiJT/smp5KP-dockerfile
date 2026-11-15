<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MenyimpanFoto;
use App\Http\Controllers\Controller;
use App\Http\Requests\DokumenRequest;
use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    use MenyimpanFoto; // dipakai untuk menyimpan berkas dengan nama acak (bukan hanya foto)

    public function index()
    {
        return view('admin.dokumen.index', [
            'berkas' => Dokumen::where('tipe', 'file')->latest('id')->get(),
            'tautan' => Dokumen::where('tipe', 'tautan')->latest('id')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $tipe = $request->query('tipe') === 'tautan' ? 'tautan' : 'file';

        return view('admin.dokumen.form', ['dokumen' => new Dokumen(['tipe' => $tipe])]);
    }

    public function store(DokumenRequest $request)
    {
        $data = $request->safe()->only(['judul', 'kategori', 'tipe']);
        $data['file_url'] = $data['tipe'] === 'file'
            ? $this->simpanFoto($request, 'berkas', 'dokumen')
            : $request->validated('alamat');

        Dokumen::create($data);

        return redirect()->route('admin.dokumen.index')->with('sukses', 'Disimpan.');
    }

    public function edit(Dokumen $dokumen)
    {
        return view('admin.dokumen.form', compact('dokumen'));
    }

    public function update(DokumenRequest $request, Dokumen $dokumen)
    {
        $data = $request->safe()->only(['judul', 'kategori']);

        if ($dokumen->adalahFile()) {
            if ($baru = $this->simpanFoto($request, 'berkas', 'dokumen', $dokumen->file_url)) {
                $data['file_url'] = $baru;
            }
        } else {
            $data['file_url'] = $request->validated('alamat');
        }

        $dokumen->update($data);

        return redirect()->route('admin.dokumen.index')->with('sukses', 'Diperbarui.');
    }

    public function destroy(Dokumen $dokumen)
    {
        if ($dokumen->adalahFile()) {
            Storage::disk('public')->delete($dokumen->file_url);
        }
        $dokumen->delete();

        return redirect()->route('admin.dokumen.index')->with('sukses', 'Dihapus.');
    }
}
