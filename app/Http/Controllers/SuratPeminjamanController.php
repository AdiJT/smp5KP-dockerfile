<?php

namespace App\Http\Controllers;

use App\Models\ReservasiSarana;
use App\Support\SuratDocx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/**
 * Surat peminjaman (berkas Word dari template sekolah) terisi otomatis dari data form.
 * Surat memuat data pribadi, jadi hanya bisa diunduh lewat: (1) tautan bertanda tangan sementara dari halaman sukses,
 * (2) kode + 4 digit terakhir HP dari Cek Status, atau (3) admin yang login.
 */
class SuratPeminjamanController extends Controller
{
    /** Tautan bertanda tangan dari halaman sukses: pratinjau. */
    public function pratinjauBertanda(string $kode)
    {
        $r = ReservasiSarana::where('kode_unik', $kode)->firstOrFail();

        return $this->pratinjau($r, [
            'metode' => 'get',
            'url' => URL::temporarySignedRoute('reservasi.surat', now()->addHours(2), ['kode' => $r->kode_unik]),
            'data' => [],
        ], ['url' => route('cek-status'), 'label' => 'Cek Status']);
    }

    /** Tautan bertanda tangan: unduh berkas Word. */
    public function bertanda(string $kode)
    {
        return $this->unduh(ReservasiSarana::where('kode_unik', $kode)->firstOrFail());
    }

    /** Dari Cek Status: kode + 4 digit terakhir nomor WhatsApp. Pratinjau; dengan `unduh=1` langsung berkas Word. */
    public function cek(Request $request)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);
        $data = $request->validate(['kode' => ['required', 'string'], 'hp4' => ['required', 'digits:4']],
            ['hp4.digits' => 'Isi 4 digit terakhir nomor WhatsApp yang didaftarkan.']);

        $reservasi = ReservasiSarana::where('kode_unik', $data['kode'])->first();
        // Pesan galat sama untuk kode atau HP yang salah, agar tidak membocorkan kode mana yang ada.
        if (! $reservasi || ! $reservasi->cocokHp($data['hp4'])) {
            return back()->withErrors(['hp4' => 'Kode atau 4 digit nomor WhatsApp tidak cocok.'])->withInput($request->only('kode'));
        }
        if ($request->boolean('unduh')) {
            return $this->unduh($reservasi);
        }

        return $this->pratinjau($reservasi, [
            'metode' => 'post',
            'url' => route('reservasi.surat.cek'),
            'data' => ['kode' => $reservasi->kode_unik, 'hp4' => $data['hp4']],
        ], ['url' => route('cek-status'), 'label' => 'Kembali ke Cek Status']);
    }

    /** Admin (login + role reservasi): pratinjau; `?unduh=1` langsung berkas Word. */
    public function admin(Request $request, ReservasiSarana $reservasi)
    {
        if ($request->boolean('unduh')) {
            return $this->unduh($reservasi);
        }

        return $this->pratinjau($reservasi, [
            'metode' => 'get',
            'url' => route('admin.reservasi.surat', [$reservasi, 'unduh' => 1]),
            'data' => [],
        ], ['url' => route('admin.reservasi.show', $reservasi), 'label' => 'Kembali ke rincian']);
    }

    /** Halaman pratinjau: berkas Word yang sama disematkan (base64) dan dirender di browser oleh docx-preview. */
    private function pratinjau(ReservasiSarana $reservasi, array $unduh, array $kembali)
    {
        return response()->view('surat.pratinjau', [
            'kode' => $reservasi->kode_unik,
            'docxBase64' => base64_encode(SuratDocx::buat($reservasi)),
            'unduh' => $unduh,
            'kembali' => $kembali,
        ])->header('Cache-Control', 'private, no-store');
    }

    private function unduh(ReservasiSarana $reservasi)
    {
        return response(SuratDocx::buat($reservasi), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="Surat Peminjaman '.$reservasi->kode_unik.'.docx"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
