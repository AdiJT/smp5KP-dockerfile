<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaranaRequest;
use App\Models\Pengaturan;
use App\Models\Sarana;
use Illuminate\Http\Request;
use App\Support\JadwalRuang;
use App\Support\Ketersediaan;

class SaranaController extends Controller
{
    public function index()
    {
        $sarana = Sarana::withCount('item')->orderBy('kategori')->orderBy('nama_sarana')->get();
        // Barang yang sedang dipinjam hari ini (disetujui, belum dikembalikan; yang terlambat tetap dihitung).
        $tersedia = Ketersediaan::hitung($sarana, today(), today());

        $ruangDipakai = $sarana->where('kategori', 'ruang')->mapWithKeys(fn ($s) => [$s->id => JadwalRuang::bentrok($s->id, today(), today(), null, null)->isNotEmpty()]);

        return view('admin.sarana.index', ['sarana' => $sarana, 'tersedia' => $tersedia, 'ruangDipakai' => $ruangDipakai, 'maksHari' => Pengaturan::maksHariPinjam()]);
    }

    /** Batas lama peminjaman (hari) per jenis; hanya Operator. */
    public function batas(Request $request)
    {
        $data = $request->validate([
            'maks_hari_alat' => ['required', 'integer', 'min:1', 'max:365'],
            'maks_hari_ruang' => ['required', 'integer', 'min:1', 'max:365'],
        ], [
            'maks_hari_alat.required' => 'Isi batas hari untuk barang.',
            'maks_hari_ruang.required' => 'Isi batas hari untuk ruang.',
        ]);
        Pengaturan::simpan('maks_hari_alat', $data['maks_hari_alat']);
        Pengaturan::simpan('maks_hari_ruang', $data['maks_hari_ruang']);

        return redirect()->route('admin.sarana.index')->with('sukses', 'Batas lama peminjaman disimpan.');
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
