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
        $kunjungan = new Kunjungan($request->safe()->except(['setuju', 'website', 'surat']) + ['setuju_data' => true]);

        if ($surat = $request->file('surat')) {
            $kunjungan->forceFill([
                // Nama acak di storage/app/private: hanya admin yang bisa mengunduh lewat controller.
                'file_surat' => $surat->store(Kunjungan::FOLDER_SURAT, 'local'),
                'nama_file_surat' => mb_substr($surat->getClientOriginalName(), 0, 200),
            ]);
        }
        $kunjungan->save();

        // Kode dikirim lewat session sekali pakai, bukan di URL, agar tidak tercatat di riwayat browser.
        return redirect()->route('pengajuan.sukses')->with('kode', $kunjungan->kode_unik);
    }
}
