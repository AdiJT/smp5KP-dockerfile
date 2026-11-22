<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MenyimpanFoto;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProfilRequest;
use App\Models\ProfilSekolah;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    use MenyimpanFoto;

    public function edit()
    {
        return view('admin.profil', ['profil' => ProfilSekolah::ambil()]);
    }

    public function update(ProfilRequest $request)
    {
        $profil = ProfilSekolah::firstOrCreate([]);
        $data = $request->safe()->except(['foto_kepala_sekolah', 'struktur_organisasi', 'foto_gedung', 'foto_latar', 'mars_audio', 'hapus']);

        foreach (['foto_kepala_sekolah', 'struktur_organisasi', 'foto_gedung', 'foto_latar', 'mars_audio'] as $kolom) {
            if ($baru = $this->simpanFoto($request, $kolom, 'profil', $profil->{$kolom})) {
                $data[$kolom] = $baru;
            } elseif ($profil->{$kolom} && in_array($kolom, (array) $request->input('hapus'), true)) {
                Storage::disk('public')->delete($profil->{$kolom});
                $data[$kolom] = null;
            }
        }

        $profil->update($data);

        return redirect()->route('admin.profil')->with('sukses', 'Profil sekolah disimpan.');
    }
}
