<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaranaRequest;
use App\Models\Sarana;
use App\Support\Ketersediaan;

class SaranaController extends Controller
{
    public function index()
    {
        $sarana = Sarana::withCount('item')->orderBy('kategori')->orderBy('nama_sarana')->get();
        // Barang yang sedang dipinjam hari ini (disetujui, belum dikembalikan; yang terlambat tetap dihitung).
        $tersedia = Ketersediaan::hitung($sarana, today(), today());

        return view('admin.sarana.index', compact('sarana', 'tersedia'));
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
        if ($sarana->item()->exists()) {
            return back()->withErrors(['hapus' => 'Sarana/barang yang sudah pernah dipinjam tidak bisa dihapus. Ubah statusnya menjadi "Dalam perbaikan" jika tidak bisa dipinjam.']);
        }
        $sarana->delete();

        return redirect()->route('admin.sarana.index')->with('sukses', 'Sarana dihapus.');
    }
}
