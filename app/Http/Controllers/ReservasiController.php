<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservasiRequest;
use App\Models\ReservasiSarana;
use App\Models\Sarana;
use App\Support\Ketersediaan;
use Illuminate\Http\Request;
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

    /**
     * Stok yang masih tersedia untuk tanggal/jam yang dipilih (dipakai form untuk memperbarui pilihan secara langsung).
     * Tanpa tanggal yang valid: kembalikan stok total. Tidak memuat data pemohon.
     */
    public function ketersediaan(Request $request)
    {
        $sarana = Sarana::where('status', 'tersedia')->get();
        $ok = validator($request->query(), [
            'tanggal' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i'],
        ])->passes();

        $hasil = $ok
            ? Ketersediaan::hitung($sarana, $request->query('tanggal'), $request->query('tanggal_kembali') ?: $request->query('tanggal'), $request->query('jam_mulai'), $request->query('jam_selesai'))
            : $sarana->mapWithKeys(fn ($s) => [$s->id => ['stok' => (int) $s->jumlah, 'terpakai' => 0, 'tersisa' => (int) $s->jumlah]]);

        return response()->json($hasil);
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
