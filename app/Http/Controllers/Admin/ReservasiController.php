<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReservasiSarana;
use App\Models\RiwayatPeminjaman;
use App\Models\Sarana;
use App\Support\JadwalRuang;
use App\Support\Ketersediaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $reservasi = ReservasiSarana::with('item.sarana')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $kata) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%$kata%")->orWhere('unit', 'like', "%$kata%")->orWhere('kode_unik', 'like', "%$kata%")))
            ->orderByRaw("case status when 'menunggu' then 1 else 2 end")->orderBy('tanggal')->orderBy('jam_mulai')
            ->paginate(20)->withQueryString();

        $jumlah = ReservasiSarana::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.reservasi.index', compact('reservasi', 'jumlah'));
    }

    public function show(ReservasiSarana $reservasi)
    {
        $reservasi->load('item.sarana');
        $mulai = $reservasi->tanggal;
        $akhir = $reservasi->tanggal_kembali ?? $reservasi->tanggal;

        // Daftar peminjaman lain yang sudah disetujui, memuat sarana/barang yang sama dan rentang tanggalnya beririsan.
        // Stok barang dan bentrok jam ruang diblokir otomatis saat persetujuan; daftar ini hanya bahan pertimbangan.
        $lain = ReservasiSarana::with('item.sarana')
            ->whereHas('item', fn ($q) => $q->whereIn('sarana_id', $reservasi->item->pluck('sarana_id')))
            ->where('status', 'disetujui')->whereNull('dikembalikan_pada')->whereKeyNot($reservasi->id)
            ->whereDate('tanggal', '<=', $akhir)
            ->whereRaw('coalesce(tanggal_kembali, tanggal) >= ?', [$mulai->toDateString()])
            ->orderBy('tanggal')->orderBy('jam_mulai')->get();

        // Per baris: stok vs pemakaian terpadat (per hari) oleh pengajuan lain yang sudah disetujui pada rentang itu.
        $stok = Ketersediaan::hitung($reservasi->item->pluck('sarana')->unique('id'), $mulai, $akhir, $reservasi->id);

        return view('admin.reservasi.show', ['reservasi' => $reservasi, 'jadwalLain' => $lain, 'stok' => $stok]);
    }

    public function update(Request $request, ReservasiSarana $reservasi)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:setujui,tolak'],
            'sudah_cek' => ['exclude_unless:aksi,setujui', 'accepted'],
            'catatan_admin' => ['nullable', 'required_if:aksi,tolak', 'string', 'max:500'],
            // Penandatangan surat: diisi tiap kali menyetujui.
            'nama_pemberi' => ['exclude_unless:aksi,setujui', 'required', 'string', 'max:100'],
            'jabatan_pemberi' => ['exclude_unless:aksi,setujui', 'required', 'string', 'max:100'],
            'nama_kepala_tu' => ['exclude_unless:aksi,setujui', 'required', 'string', 'max:100'],
        ], [
            'sudah_cek.accepted' => 'Centang bahwa Anda sudah memeriksa ketersediaan sarana sebelum menyetujui.',
            'catatan_admin.required_if' => 'Tulis alasan penolakan agar pemohon tahu.',
            'nama_pemberi.required' => 'Isi nama pemberi pinjaman (yang bertanda tangan) sebelum menyetujui.',
            'jabatan_pemberi.required' => 'Isi jabatan pemberi pinjaman sebelum menyetujui.',
            'nama_kepala_tu.required' => 'Isi nama Kepala Tata Usaha (yang mengetahui) sebelum menyetujui.',
        ]);

        $statusSebelum = $reservasi->status;

        // Menyetujui diperiksa ulang terhadap pengajuan lain yang sudah disetujui. Baris sarana dikunci selama
        // pemeriksaan supaya dua admin yang menyetujui bersamaan tidak melampaui stok.
        $kurang = DB::transaction(function () use ($data, $reservasi, $request) {
            $reservasi->load('item.sarana');
            $kurang = [];

            if ($data['aksi'] === 'setujui' && ! $reservasi->surat_diparaf_pada && $reservasi->lewatBatasParaf()) {
                $kurang[] = 'Batas konfirmasi paraf ('.$reservasi->batasParaf()->translatedFormat('j F Y').') sudah lewat; minta pemohon mengajukan ulang';
            }

            if ($data['aksi'] === 'setujui') {
                $sarana = Sarana::whereIn('id', $reservasi->item->pluck('sarana_id'))->lockForUpdate()->get();
                $tersedia = Ketersediaan::hitung($sarana, $reservasi->tanggal, $reservasi->tanggal_kembali ?? $reservasi->tanggal, $reservasi->id);
                foreach ($reservasi->item->where('sarana.kategori', 'ruang') as $i) {
                    $bentrok = JadwalRuang::bentrok($i->sarana_id, $reservasi->tanggal, $reservasi->tanggal_kembali ?? $reservasi->tanggal, $reservasi->jam_mulai, $reservasi->jam_selesai, $reservasi->id);
                    if ($bentrok->isNotEmpty()) {
                        $kurang[] = $i->sarana->nama_sarana.' bentrok dengan peminjaman yang sudah disetujui ('.$bentrok->map(fn ($r) => $r->kode_unik.': '.JadwalRuang::label($r))->implode('; ').')';
                    }
                }
                foreach ($reservasi->item->where('sarana.kategori', 'alat') as $i) {
                    if ($i->jumlah > $tersedia[$i->sarana_id]['tersisa']) {
                        $kurang[] = $i->sarana->nama_sarana.': diminta '.$i->jumlah.', tersisa '.$tersedia[$i->sarana_id]['tersisa'].' (sedang dipinjam pengajuan lain yang disetujui)';
                    }
                }
            }

            if ($kurang === []) {
                $reservasi->forceFill([
                    'status' => $data['aksi'] === 'setujui' ? 'disetujui' : 'ditolak',
                    'catatan_admin' => $data['catatan_admin'] ?? null,
                    'nama_pemberi' => $data['nama_pemberi'] ?? null,
                    'jabatan_pemberi' => $data['jabatan_pemberi'] ?? null,
                    'nama_kepala_tu' => $data['nama_kepala_tu'] ?? null,
                    'surat_diparaf_pada' => $data['aksi'] === 'setujui' ? $reservasi->surat_diparaf_pada : null,
                    'diverifikasi_oleh' => $request->user()->id,
                ])->save();
            }

            return $kurang;
        });

        if ($kurang === []) {
            // Arsip riwayat (dan berkas spreadsheet) ikut diperbarui.
            if ($data['aksi'] === 'setujui') {
                RiwayatPeminjaman::catatSetuju($reservasi->fresh(['item.sarana']), $request->user()->name);
            } elseif ($statusSebelum === 'disetujui') {
                RiwayatPeminjaman::perbarui($reservasi, 'dibatalkan');
            }
        }

        if ($kurang !== []) {
            return back()->withErrors(['stok' => 'Tidak bisa disetujui. '.implode('; ', $kurang).'.']);
        }

        return redirect()->route('admin.reservasi.show', $reservasi)->with('sukses', 'Verifikasi disimpan.');
    }

    // Konfirmasi surat peminjaman sudah diparaf; tekan lagi untuk membatalkan (hanya selama tanggal pinjam belum lewat).
    public function paraf(ReservasiSarana $reservasi)
    {
        abort_unless($reservasi->status === 'disetujui', 403, 'Hanya peminjaman yang disetujui yang bisa dikonfirmasi parafnya.');
        abort_if($reservasi->surat_diparaf_pada && $reservasi->lewatBatasParaf(), 403, 'Batas konfirmasi sudah lewat; konfirmasi tidak bisa dibatalkan.');
        $reservasi->forceFill(['surat_diparaf_pada' => $reservasi->surat_diparaf_pada ? null : now()])->save();

        return back()->with('sukses', $reservasi->surat_diparaf_pada ? 'Paraf surat dikonfirmasi.' : 'Konfirmasi paraf dibatalkan.');
    }

    // Tandai sudah dikembalikan; tekan lagi untuk membatalkan tanda (salah pencet).
    public function kembali(ReservasiSarana $reservasi)
    {
        abort_unless($reservasi->status === 'disetujui', 403, 'Hanya peminjaman yang disetujui yang bisa ditandai dikembalikan.');
        $reservasi->forceFill(['dikembalikan_pada' => $reservasi->dikembalikan_pada ? null : now()])->save();
        RiwayatPeminjaman::perbarui($reservasi, $reservasi->dikembalikan_pada ? 'dikembalikan' : 'disetujui');

        return back()->with('sukses', $reservasi->dikembalikan_pada ? 'Ditandai sudah dikembalikan.' : 'Tanda dikembalikan dibatalkan.');
    }

    // Hanya pengajuan yang sudah ditolak boleh dihapus; item peminjaman ikut terhapus (cascade).
    public function destroy(ReservasiSarana $reservasi)
    {
        abort_unless($reservasi->bisaDihapusOleh(request()->user()), 403, 'Hanya pengajuan yang ditolak atau sudah dikembalikan yang bisa dihapus.');
        $reservasi->delete();

        return redirect()->route('admin.reservasi.index')->with('sukses', 'Pengajuan '.$reservasi->kode_unik.' dihapus.');
    }
}
