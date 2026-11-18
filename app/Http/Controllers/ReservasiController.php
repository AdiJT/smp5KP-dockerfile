<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservasiRequest;
use App\Models\ReservasiSarana;
use App\Models\Sarana;

class ReservasiController extends Controller
{
    public function index()
    {
        return view('publik.reservasi', [
            'sarana' => Sarana::where('status', 'tersedia')->orderBy('nama_sarana')->get(),
            // shortcut: kalender menampilkan 100 jadwal terdekat; tambah filter bulan bila sekolah butuh melihat lebih jauh.
            'kalender' => ReservasiSarana::kalender()->with('sarana')->limit(100)->get(),
        ]);
    }

    public function store(ReservasiRequest $request)
    {
        $reservasi = ReservasiSarana::create($request->safe()->except(['setuju', 'website']) + ['setuju_data' => true]);

        return redirect()->route('pengajuan.sukses')->with('kode', $reservasi->kode_unik);
    }
}
