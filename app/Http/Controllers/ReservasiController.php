<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservasiRequest;
use App\Models\ReservasiSarana;
use App\Models\Sarana;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index()
    {
        return view('publik.reservasi', [
            'sarana' => Sarana::where('status', 'tersedia')->orderBy('kategori')->orderBy('nama_sarana')->get(),
            'maksItem' => ReservasiRequest::MAKS_ITEM,
            // shortcut: kalender menampilkan 100 jadwal terdekat; tambah filter bulan bila sekolah butuh melihat lebih jauh.
            'kalender' => ReservasiSarana::kalender()->with('item.sarana')->limit(100)->get(),
        ]);
    }

    public function store(ReservasiRequest $request)
    {
        $reservasi = DB::transaction(function () use ($request) {
            $reservasi = ReservasiSarana::create($request->safe()->except(['item', 'setuju', 'website']) + ['setuju_data' => true]);
            $reservasi->item()->createMany($request->validated('item'));

            return $reservasi;
        });

        return redirect()->route('pengajuan.sukses')->with('kode', $reservasi->kode_unik);
    }
}
