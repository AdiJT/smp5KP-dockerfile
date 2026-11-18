<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\PendaftaranKegiatan;
use App\Models\PendaftaranLomba;
use App\Models\ReservasiSarana;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Halaman bersama keempat layanan: pengajuan berhasil dan Cek Status. */
class PengajuanController extends Controller
{
    /** Awalan kode => model layanan. Layanan baru cukup ditambahkan di sini. */
    public const LAYANAN = [
        Kunjungan::AWALAN_KODE => Kunjungan::class,
        PendaftaranKegiatan::AWALAN_KODE => PendaftaranKegiatan::class,
        PendaftaranLomba::AWALAN_KODE => PendaftaranLomba::class,
        ReservasiSarana::AWALAN_KODE => ReservasiSarana::class,
    ];

    public function sukses()
    {
        return view('publik.sukses', ['pengajuan' => $this->cari(session('kode'))]);
    }

    public function cekStatus(Request $request)
    {
        // Setelah unggah ulang revisi (berhasil/gagal), tampilkan lagi hasil kode yang sama.
        // Kode dibawa lewat session (old input), bukan URL.
        $kode = strtoupper((string) $request->old('kode')) ?: null;

        return view('publik.cek-status', ['kode' => $kode, 'pengajuan' => $this->cari($kode)]);
    }

    public function hasil(Request $request)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);
        $request->validate(
            ['kode' => ['required', 'regex:/^[A-Z]{3}-[A-Z0-9]{8}$/']],
            ['kode.required' => 'Masukkan kode pengajuan.', 'kode.regex' => 'Format kode tidak dikenali. Contoh: KJG-8F3K29XQ.'],
        );

        return view('publik.cek-status', ['kode' => $request->kode, 'pengajuan' => $this->cari($request->kode)]);
    }

    private function cari(?string $kode): ?Model
    {
        $model = self::LAYANAN[substr((string) $kode, 0, 3)] ?? null;

        return $model ? $model::where('kode_unik', $kode)->first() : null;
    }
}
