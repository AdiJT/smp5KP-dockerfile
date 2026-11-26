<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

    /** Unduh berkas spreadsheet (diperbarui otomatis setiap ada persetujuan, pengembalian, atau pembatalan). */
    public function unduh()
    {
        RiwayatPeminjaman::pastikanBerkas();

        return Storage::disk('local')->download(RiwayatPeminjaman::BERKAS, 'Riwayat Peminjaman SMPN 5 Kupang.xlsx');
    }
}
