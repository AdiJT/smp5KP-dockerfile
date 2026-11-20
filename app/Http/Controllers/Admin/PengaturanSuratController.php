<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Support\SuratPeminjaman;
use Illuminate\Http\Request;

/** Edit teks surat peminjaman (kop, kalimat, nama Kepala Tata Usaha). Kolom kosong = teks bawaan template sekolah. */
class PengaturanSuratController extends Controller
{
    private const BATAS = ['kop_1' => 150, 'kop_2' => 150, 'kop_3' => 150, 'kop_alamat' => 255, 'judul' => 100, 'pembuka' => 150,
        'pernyataan' => 300, 'penutup' => 600, 'kota' => 50, 'nama_kepala_tu' => 100];

    public function edit()
    {
        return view('admin.pengaturan-surat', [
            'nilai' => collect(SuratPeminjaman::BAWAAN)->mapWithKeys(fn ($b, $k) => [$k => (string) Pengaturan::ambil('surat_'.$k, '')]),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(collect(self::BATAS)->map(fn ($maks) => ['nullable', 'string', 'max:'.$maks])->all());

        $berubah = [];
        foreach (self::BATAS as $kunci => $maks) {
            $baru = trim((string) ($data[$kunci] ?? ''));
            if ($baru !== (string) Pengaturan::ambil('surat_'.$kunci, '')) {
                $berubah[] = $kunci;
            }
            Pengaturan::simpan('surat_'.$kunci, $baru);
        }
        if ($berubah) {
            LogAktivitas::catat('ubah', 'Pengaturan Surat', 'surat_peminjaman', implode(', ', $berubah), 'reservasi'); // nama kolom saja, bukan isinya
        }

        return redirect()->route('admin.pengaturan-surat')->with('sukses', 'Teks surat disimpan. Kolom yang dikosongkan memakai teks bawaan.');
    }
}
