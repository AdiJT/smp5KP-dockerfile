<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KegiatanRequest;
use App\Models\Kegiatan;
use App\Models\PendaftaranKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::denganTerisi()
            ->withCount(['pendaftaran as menunggu' => fn ($q) => $q->where('status', 'menunggu')])
            ->orderByDesc('tanggal')->paginate(20);

        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return view('admin.kegiatan.form', ['kegiatan' => new Kegiatan(['tanggal' => today()->addWeek()])]);
    }

    public function store(KegiatanRequest $request)
    {
        Kegiatan::create($request->validated());

        return redirect()->route('admin.kegiatan.index')->with('sukses', 'Kegiatan disimpan dan tampil di halaman publik.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.form', compact('kegiatan'));
    }

    public function update(KegiatanRequest $request, Kegiatan $kegiatan)
    {
        $kegiatan->update($request->validated());

        return redirect()->route('admin.kegiatan.index')->with('sukses', 'Kegiatan diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        // Database juga menolak (restrictOnDelete); dicek di sini agar admin melihat pesan, bukan halaman error.
        if ($kegiatan->pendaftaran()->exists()) {
            return back()->withErrors(['hapus' => 'Kegiatan yang sudah memiliki pendaftar tidak bisa dihapus.']);
        }
        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')->with('sukses', 'Kegiatan dihapus.');
    }

    public function peserta(Kegiatan $kegiatan)
    {
        $peserta = $kegiatan->pendaftaran()->orderByRaw("case status when 'menunggu' then 1 when 'dikonfirmasi' then 2 else 3 end")->oldest()->get();

        return view('admin.kegiatan.peserta', compact('kegiatan', 'peserta'));
    }

    public function verifikasi(Request $request, PendaftaranKegiatan $pendaftaran)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:konfirmasi,tolak'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        // Kunci baris kegiatan selama transaksi: dua admin yang mengonfirmasi bersamaan
        // akan antre, sehingga hitungan kuota selalu benar dan tidak terlampaui.
        $berhasil = DB::transaction(function () use ($data, $pendaftaran, $request) {
            $kegiatan = Kegiatan::whereKey($pendaftaran->kegiatan_id)->lockForUpdate()->first();
            $peserta = PendaftaranKegiatan::whereKey($pendaftaran->id)->lockForUpdate()->first();

            if ($data['aksi'] === 'konfirmasi' && $peserta->status !== 'dikonfirmasi'
                && $kegiatan->pendaftaran()->where('status', 'dikonfirmasi')->count() >= $kegiatan->kuota) {
                return false;
            }

            $peserta->forceFill([
                'status' => $data['aksi'] === 'konfirmasi' ? 'dikonfirmasi' : 'ditolak',
                'catatan_admin' => $data['catatan_admin'] ?? null,
                'diverifikasi_oleh' => $request->user()->id,
            ])->save();

            return true;
        });

        if (! $berhasil) {
            return back()->withErrors(['kuota' => 'Kuota penuh. Tolak peserta lain atau naikkan kuota terlebih dahulu.']);
        }

        return back()->with('sukses', 'Status peserta disimpan.');
    }

    public function hapusPendaftaran(PendaftaranKegiatan $pendaftaran)
    {
        abort_unless($pendaftaran->bisaDihapusOleh(request()->user()), 403, 'Hanya yang ditolak (atau yang disetujui, khusus operator) yang bisa dihapus.');
        $pendaftaran->delete();

        return redirect()->route('admin.kegiatan.peserta', $pendaftaran->kegiatan_id)->with('sukses', 'Pendaftaran '.$pendaftaran->kode_unik.' dihapus.');
    }
}
