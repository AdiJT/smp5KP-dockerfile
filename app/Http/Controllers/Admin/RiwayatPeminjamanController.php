<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\RiwayatPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RiwayatPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $riwayat = RiwayatPeminjaman::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $kata) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%$kata%")->orWhere('unit', 'like', "%$kata%")->orWhere('kode_unik', 'like', "%$kata%")->orWhere('rincian', 'like', "%$kata%")))
            ->orderByDesc('disetujui_pada')->orderByDesc('id')
            ->paginate(25)->withQueryString();

        $jumlah = RiwayatPeminjaman::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.riwayat.index', compact('riwayat', 'jumlah'));
    }

    /** Kosongkan seluruh arsip (khusus operator). Pengajuan dan stok tidak disentuh. */
    public function bersihkan()
    {
        $jumlah = RiwayatPeminjaman::query()->delete();
        RiwayatPeminjaman::tulisBerkas(); // berkas .xlsx ikut kosong
        LogAktivitas::catat('hapus', 'Riwayat Peminjaman', $jumlah.' baris', peran: 'operator');

        return redirect()->route('admin.riwayat.index')->with('sukses', "Riwayat peminjaman dibersihkan ($jumlah baris).");
    }

    /** Unduh berkas spreadsheet (diperbarui otomatis setiap ada persetujuan, pengembalian, atau pembatalan). */
    public function unduh()
    {
        RiwayatPeminjaman::pastikanBerkas();

        return Storage::disk('local')->download(RiwayatPeminjaman::BERKAS, 'Riwayat Peminjaman SMPN 5 Kupang.xlsx');
    }
}
