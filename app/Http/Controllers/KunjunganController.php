<?php

namespace App\Http\Controllers;

use App\Http\Requests\KunjunganRequest;
use App\Models\Kunjungan;

class KunjunganController extends Controller
{
    public function create()
    {
        return view('publik.kunjungan');
    }

    public function store(KunjunganRequest $request)
    {
        $kunjungan = Kunjungan::create($request->safe()->except(['setuju', 'website']) + ['setuju_data' => true]);

        // Kode dikirim lewat session sekali pakai, bukan di URL, agar tidak tercatat di riwayat browser.
        return redirect()->route('pengajuan.sukses')->with('kode', $kunjungan->kode_unik);
    }
}
