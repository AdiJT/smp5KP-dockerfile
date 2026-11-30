<?php

namespace App\Http\Controllers;

use App\Http\Requests\PendaftaranLombaRequest;
use App\Models\Lomba;
use App\Models\PendaftaranLomba;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LombaController extends Controller
{
    public function index()
    {
        return view('publik.lomba', ['lomba' => Lomba::dibuka()->get()]);
    }

    public function store(PendaftaranLombaRequest $request)
    {
        $daftar = new PendaftaranLomba($request->safe()->except(['berkas', 'setuju', 'website', 'anggota']) + ['setuju_data' => true]);
        if ($berkas = $request->file('berkas')) {
            $daftar->forceFill([
                // Nama acak di storage/app/private: tidak bisa ditebak atau dibuka lewat URL publik.
                'file_karya' => $berkas->store(PendaftaranLomba::FOLDER_KARYA, 'local'),
                'nama_file_asli' => mb_substr($berkas->getClientOriginalName(), 0, 200),
            ]);
        }
        DB::transaction(function () use ($daftar, $request) {
            $daftar->save();
            $daftar->anggota()->createMany($request->validated('anggota', []));
        });

        return redirect()->route('pengajuan.sukses')->with('kode', $daftar->kode_unik);
    }

    /** Peserta mengunggah ulang karya setelah panitia meminta revisi (dari halaman Cek Status). */
    public function revisi(Request $request)
    {
        abort_unless(config('smpn5.karya_lomba'), 404);
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);
        $data = $request->validate([
            'kode' => ['required', 'string'],
            'hp4' => ['required', 'digits:4'],
            'berkas' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'hp4.digits' => 'Isi 4 digit terakhir nomor WhatsApp yang didaftarkan.',
            'berkas.mimes' => 'Berkas karya harus PDF, JPG, atau PNG.',
            'berkas.max' => 'Berkas karya maksimal 5 MB.',
        ]);

        $daftar = PendaftaranLomba::where('kode_unik', $data['kode'])->first();
        // Pesan sama untuk kode salah dan HP salah, agar tidak membocorkan kode mana yang ada.
        if (! $daftar || ! $daftar->cocokHp($data['hp4'])) {
            return back()->withErrors(['hp4' => 'Kode atau 4 digit nomor WhatsApp tidak cocok.'])->withInput($request->only('kode'));
        }
        if ($daftar->status !== 'revisi') {
            return back()->withErrors(['hp4' => 'Pendaftaran ini tidak sedang diminta revisi.'])->withInput($request->only('kode'));
        }

        $lama = $daftar->file_karya;
        $daftar->forceFill([
            'file_karya' => $request->file('berkas')->store(PendaftaranLomba::FOLDER_KARYA, 'local'),
            'nama_file_asli' => mb_substr($request->file('berkas')->getClientOriginalName(), 0, 200),
            'status' => 'menunggu',
        ])->save();
        Storage::disk('local')->delete($lama); // hapus berkas lama setelah data baru tersimpan

        return redirect()->route('cek-status')->withInput(['kode' => $daftar->kode_unik])
            ->with('sukses', 'Berkas perbaikan terkirim. Status kembali ke Menunggu.');
    }
}
