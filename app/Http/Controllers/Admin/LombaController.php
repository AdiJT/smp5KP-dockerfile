<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LombaRequest;
use App\Models\Lomba;
use App\Models\PendaftaranLomba;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LombaController extends Controller
{
    public function index()
    {
        $lomba = Lomba::withCount([
            'pendaftaran',
            'pendaftaran as menunggu' => fn ($q) => $q->where('status', 'menunggu'),
        ])->orderByDesc('deadline')->paginate(20);

        return view('admin.lomba.index', compact('lomba'));
    }

    public function create()
    {
        return view('admin.lomba.form', ['lomba' => new Lomba(['kategori' => 'akademik', 'tanggal_buka' => today(), 'deadline' => today()->addWeeks(2)])]);
    }

    public function store(LombaRequest $request)
    {
        Lomba::create($request->validated());

        return redirect()->route('admin.lomba.index')->with('sukses', 'Lomba disimpan dan tampil di halaman pendaftaran.');
    }

    public function edit(Lomba $lomba)
    {
        return view('admin.lomba.form', compact('lomba'));
    }

    public function update(LombaRequest $request, Lomba $lomba)
    {
        $lomba->update($request->validated());

        return redirect()->route('admin.lomba.index')->with('sukses', 'Lomba diperbarui.');
    }

    public function destroy(Lomba $lomba)
    {
        if ($lomba->pendaftaran()->exists()) {
            return back()->withErrors(['hapus' => 'Lomba yang sudah memiliki pendaftar tidak bisa dihapus.']);
        }
        $lomba->delete();

        return redirect()->route('admin.lomba.index')->with('sukses', 'Lomba dihapus.');
    }

    public function pendaftar(Request $request, Lomba $lomba)
    {
        $pendaftar = $lomba->pendaftaran()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')->get();

        return view('admin.lomba.pendaftar', compact('lomba', 'pendaftar'));
    }

    public function show(PendaftaranLomba $pendaftaran)
    {
        return view('admin.lomba.show', compact('pendaftaran'));
    }

    public function verifikasi(Request $request, PendaftaranLomba $pendaftaran)
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu,diterima,revisi,ditolak'],
            'catatan_panitia' => ['nullable', 'required_if:status,revisi,ditolak', 'string', 'max:500'],
            'juara' => ['nullable', 'string', 'max:100'],
        ], ['catatan_panitia.required_if' => 'Tulis catatan agar peserta tahu apa yang harus diperbaiki atau alasannya.']);

        $pendaftaran->forceFill($data + ['diverifikasi_oleh' => $request->user()->id])->save();

        return redirect()->route('admin.pendaftaran-lomba.show', $pendaftaran)->with('sukses', 'Verifikasi disimpan.');
    }

    /** Admin mengunduh karya lewat controller (wajib login); berkas tidak punya URL publik. */
    public function unduh(PendaftaranLomba $pendaftaran)
    {
        abort_unless($pendaftaran->file_karya && Storage::disk('local')->exists($pendaftaran->file_karya), 404);

        return Storage::disk('local')->download($pendaftaran->file_karya, $pendaftaran->kode_unik.' - '.$pendaftaran->nama_file_asli);
    }

    public function hapusPendaftaran(PendaftaranLomba $pendaftaran)
    {
        abort_unless($pendaftaran->bisaDihapusOleh(request()->user()), 403, 'Hanya yang ditolak (atau yang disetujui, khusus operator) yang bisa dihapus.');
        if ($pendaftaran->file_karya) {
            Storage::disk('local')->delete($pendaftaran->file_karya);
        }
        $pendaftaran->delete();

        return redirect()->route('admin.lomba.pendaftar', $pendaftaran->lomba_id)->with('sukses', 'Pendaftaran '.$pendaftaran->kode_unik.' dihapus.');
    }
}
