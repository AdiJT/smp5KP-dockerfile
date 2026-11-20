<?php

namespace App\Http\Controllers;

use App\Models\ReservasiSarana;
use App\Support\SuratPeminjaman;
use Illuminate\Http\Request;

/**
 * Surat peminjaman digital (terisi otomatis dari form) untuk dicetak dan dimintakan paraf.
 * Surat memuat data pribadi, jadi hanya bisa dibuka lewat: (1) tautan bertanda tangan sementara dari halaman sukses,
 * (2) kode + 4 digit terakhir HP dari Cek Status, atau (3) admin yang login.
 */
class SuratPeminjamanController extends Controller
{
    /** Tautan bertanda tangan dari halaman sukses (middleware 'signed' menolak URL yang diubah atau kedaluwarsa). */
    public function bertanda(string $kode)
    {
        return $this->tampil(ReservasiSarana::where('kode_unik', $kode)->firstOrFail());
    }

    /** Dari Cek Status: kode + 4 digit terakhir nomor WhatsApp. Pesan galat sama untuk kode atau HP yang salah. */
    public function cek(Request $request)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);
        $data = $request->validate(['kode' => ['required', 'string'], 'hp4' => ['required', 'digits:4']],
            ['hp4.digits' => 'Isi 4 digit terakhir nomor WhatsApp yang didaftarkan.']);

        $reservasi = ReservasiSarana::where('kode_unik', $data['kode'])->first();
        if (! $reservasi || ! $reservasi->cocokHp($data['hp4'])) {
            return back()->withErrors(['hp4' => 'Kode atau 4 digit nomor WhatsApp tidak cocok.'])->withInput($request->only('kode'));
        }

        return $this->tampil($reservasi);
    }

    /** Admin (login + role reservasi): cetak surat dari halaman rincian. */
    public function admin(ReservasiSarana $reservasi)
    {
        return $this->tampil($reservasi, true);
    }

    private function tampil(ReservasiSarana $reservasi, bool $admin = false)
    {
        $reservasi->load('item.sarana');

        return view('surat.peminjaman', ['r' => $reservasi, 'teks' => SuratPeminjaman::teks(), 'admin' => $admin]);
    }
}
