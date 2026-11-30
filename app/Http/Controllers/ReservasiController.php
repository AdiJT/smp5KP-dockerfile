<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservasiRequest;
use App\Models\ReservasiSarana;
use App\Models\Pengaturan;
use App\Models\Sarana;
use App\Support\JadwalRuang;
use App\Support\Ketersediaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index()
    {
        return view('publik.reservasi', [
            'barang' => Sarana::where('status', 'tersedia')->where('kategori', 'alat')->orderBy('nama_sarana')->get(),
            'ruang' => Sarana::where('status', 'tersedia')->where('kategori', 'ruang')->orderBy('nama_sarana')->get(),
            'maksHari' => Pengaturan::maksHariPinjam(),
            'maksItem' => ReservasiRequest::MAKS_ITEM,
            'jadwalRuang' => $this->jadwalRuangSemua(),
            // shortcut: kalender menampilkan 100 jadwal terdekat; tambah filter bulan bila sekolah butuh melihat lebih jauh.
            'kalender' => ReservasiSarana::kalender()->with('item.sarana')->limit(100)->get(),
        ]);
    }

    /**
     * Stok barang yang masih tersedia untuk tanggal yang dipilih (dipakai form untuk memperbarui pilihan secara langsung).
     * Tanpa tanggal yang valid: kembalikan stok total. Tidak memuat data pemohon.
     */
    /** Waktu yang sudah terpakai (disetujui) per ruang: hanya tanggal dan jam, tanpa data pemohon. */
    private function jadwalRuangSemua()
    {
        return Sarana::where('status', 'tersedia')->where('kategori', 'ruang')->get()
            ->mapWithKeys(fn ($r) => [$r->id => JadwalRuang::mendatang($r->id)->all()]);
    }

    public function jadwalRuang()
    {
        return response()->json($this->jadwalRuangSemua());
    }

    public function ketersediaan(Request $request)
    {
        $sarana = Sarana::where('status', 'tersedia')->get();
        $ok = validator($request->query(), [
            'tanggal' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal'],
        ])->passes();

        $hasil = $ok
            ? Ketersediaan::hitung($sarana, $request->query('tanggal'), $request->query('tanggal_kembali') ?: $request->query('tanggal'))
            : $sarana->mapWithKeys(fn ($s) => [$s->id => ['stok' => (int) $s->jumlah, 'terpakai' => 0, 'tersisa' => (int) $s->jumlah]]);

        return response()->json($hasil);
    }

    public function store(ReservasiRequest $request)
    {
        $reservasi = DB::transaction(function () use ($request) {
            $data = $request->safe()->except(['item', 'setuju', 'website', 'jenis', 'jumlah']) + ['setuju_data' => true];
            // Barang tidak memakai jam pemakaian (hanya sarana/ruang).
            if (Sarana::whereKey($request->validated('item.0.sarana_id'))->value('kategori') === 'alat') {
                $data['jam_mulai'] = $data['jam_selesai'] = null;
            }
            $reservasi = ReservasiSarana::create($data);
            $reservasi->item()->createMany($request->validated('item'));

            return $reservasi;
        });

        return redirect()->route('pengajuan.sukses')->with('kode', $reservasi->kode_unik);
    }
}
