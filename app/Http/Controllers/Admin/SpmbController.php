<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalSpmbRequest;
use App\Http\Requests\PengumumanRequest;
use App\Http\Requests\SpmbRequest;
use App\Models\JadwalSpmb;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\Pengumuman;
use App\Models\Spmb;
use Illuminate\Http\Request;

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
            'teksBerjalan' => Pengaturan::ambil('teks_berjalan', ''),
        ]);
    }

    /** Teks berjalan di bawah foto latar beranda. Satu baris = satu pesan; dikosongkan = disembunyikan. */
    public function simpanTeksBerjalan(Request $request)
    {
        $data = $request->validate(['teks_berjalan' => ['nullable', 'string', 'max:500']], [], ['teks_berjalan' => 'teks berjalan']);

        Pengaturan::simpan('teks_berjalan', trim((string) ($data['teks_berjalan'] ?? '')));
        LogAktivitas::catat('ubah', 'Teks Berjalan', 'teks_berjalan', 'nilai', 'spmb');

        return redirect()->route('admin.spmb')->with('sukses', filled($data['teks_berjalan'] ?? null) ? 'Teks berjalan disimpan.' : 'Teks berjalan dikosongkan dan disembunyikan dari beranda.');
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
