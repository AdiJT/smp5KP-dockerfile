<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalSpmbRequest;
use App\Http\Requests\PengumumanRequest;
use App\Http\Requests\SpmbRequest;
use App\Models\JadwalSpmb;
use App\Models\Pengumuman;
use App\Models\Spmb;

/**
 * Satu halaman admin untuk banner pengumuman dan informasi SPMB tahun ajaran berjalan.
 * shortcut: hanya satu SPMB aktif (yang terbaru); ganti tahun ajaran dengan mengubah isinya.
 */
class SpmbController extends Controller
{
    public function edit()
    {
        return view('admin.spmb', [
            'banner' => Pengumuman::latest('id')->first() ?? new Pengumuman(['aktif' => true]),
            'spmb' => Spmb::with('jadwal')->latest('id')->first() ?? new Spmb(['status' => 'segera']),
        ]);
    }

    public function simpanBanner(PengumumanRequest $request)
    {
        $banner = Pengumuman::latest('id')->first() ?? new Pengumuman;
        $banner->fill($request->validated())->save();

        return redirect()->route('admin.spmb')->with('sukses', 'Banner pengumuman disimpan.');
    }

    public function simpanSpmb(SpmbRequest $request)
    {
        $spmb = Spmb::latest('id')->first() ?? new Spmb;
        $spmb->fill($request->validated())->save();

        return redirect()->route('admin.spmb')->with('sukses', 'Informasi SPMB disimpan.');
    }

    public function tambahJadwal(JadwalSpmbRequest $request)
    {
        $spmb = Spmb::latest('id')->first();
        if (! $spmb) {
            return redirect()->route('admin.spmb')->withErrors(['jadwal' => 'Simpan informasi SPMB terlebih dahulu sebelum menambah jadwal.']);
        }

        $spmb->jadwal()->create($request->validated());

        return redirect()->route('admin.spmb')->with('sukses', 'Tahap jadwal ditambahkan.');
    }

    public function hapusJadwal(JadwalSpmb $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('admin.spmb')->with('sukses', 'Tahap jadwal dihapus.');
    }
}
