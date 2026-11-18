<?php

namespace App\Http\Controllers;

use App\Http\Requests\PendaftaranKegiatanRequest;
use App\Models\Kegiatan;
use App\Models\PendaftaranKegiatan;

class KegiatanController extends Controller
{
    public function index()
    {
        return view('publik.kegiatan', ['kegiatan' => Kegiatan::mendatang()->denganTerisi()->get()]);
    }

    public function store(PendaftaranKegiatanRequest $request)
    {
        $daftar = PendaftaranKegiatan::create($request->safe()->except(['setuju', 'website']) + ['setuju_data' => true]);

        return redirect()->route('pengajuan.sukses')->with('kode', $daftar->kode_unik);
    }
}
