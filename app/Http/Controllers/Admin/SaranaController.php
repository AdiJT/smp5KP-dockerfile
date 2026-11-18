<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaranaRequest;
use App\Models\Sarana;

class SaranaController extends Controller
{
    public function index()
    {
        return view('admin.sarana.index', ['sarana' => Sarana::withCount('reservasi')->orderBy('nama_sarana')->get()]);
    }

    public function create()
    {
        return view('admin.sarana.form', ['sarana' => new Sarana(['kategori' => 'ruang', 'status' => 'tersedia'])]);
    }

    public function store(SaranaRequest $request)
    {
        Sarana::create($request->validated());

        return redirect()->route('admin.sarana.index')->with('sukses', 'Sarana disimpan.');
    }

    public function edit(Sarana $sarana)
    {
        return view('admin.sarana.form', compact('sarana'));
    }

    public function update(SaranaRequest $request, Sarana $sarana)
    {
        $sarana->update($request->validated());

        return redirect()->route('admin.sarana.index')->with('sukses', 'Sarana diperbarui.');
    }

    public function destroy(Sarana $sarana)
    {
        if ($sarana->reservasi()->exists()) {
            return back()->withErrors(['hapus' => 'Sarana yang sudah pernah direservasi tidak bisa dihapus. Ubah statusnya menjadi "Dalam perbaikan" jika tidak bisa dipinjam.']);
        }
        $sarana->delete();

        return redirect()->route('admin.sarana.index')->with('sukses', 'Sarana dihapus.');
    }
}
