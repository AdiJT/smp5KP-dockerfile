<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifikasiKunjunganRequest;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $kunjungan = Kunjungan::latest('id')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $kata) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%$kata%")->orWhere('instansi', 'like', "%$kata%")->orWhere('kode_unik', 'like', "%$kata%")))
            ->paginate(20)->withQueryString();

        $jumlah = Kunjungan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.kunjungan.index', compact('kunjungan', 'jumlah'));
    }

    public function show(Kunjungan $kunjungan)
    {
        return view('admin.kunjungan.show', compact('kunjungan'));
    }

    public function update(VerifikasiKunjunganRequest $request, Kunjungan $kunjungan)
    {
        $kunjungan->forceFill([
            'status' => $request->aksi === 'setujui' ? 'disetujui' : 'ditolak',
            'jadwal_konfirmasi' => $request->jadwal_konfirmasi,
            'catatan_admin' => $request->catatan_admin,
            'diverifikasi_oleh' => $request->user()->id,
        ])->save();

        return redirect()->route('admin.kunjungan.show', $kunjungan)->with('sukses', 'Verifikasi disimpan.');
    }
}
