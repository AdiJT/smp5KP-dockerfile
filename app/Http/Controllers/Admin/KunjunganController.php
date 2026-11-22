<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifikasiKunjunganRequest;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    /** Admin mengunduh surat lewat controller (wajib login); berkas tidak punya URL publik. */
    public function unduhSurat(Kunjungan $kunjungan)
    {
        abort_unless($kunjungan->file_surat && Storage::disk('local')->exists($kunjungan->file_surat), 404);

        return Storage::disk('local')->download($kunjungan->file_surat, $kunjungan->kode_unik.' - '.$kunjungan->nama_file_surat);
    }

    // Hanya pengajuan yang sudah ditolak boleh dihapus, supaya riwayat yang disetujui/menunggu tidak hilang.
    public function destroy(Kunjungan $kunjungan)
    {
        abort_unless($kunjungan->bisaDihapusOleh(request()->user()), 403, 'Hanya yang ditolak (atau yang disetujui, khusus operator) yang bisa dihapus.');
        if ($kunjungan->file_surat) {
            Storage::disk('local')->delete($kunjungan->file_surat);
        }
        $kunjungan->delete();

        return redirect()->route('admin.kunjungan.index')->with('sukses', 'Pengajuan '.$kunjungan->kode_unik.' dihapus.');
    }
}
