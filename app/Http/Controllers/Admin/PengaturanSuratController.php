<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Support\SuratDocx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Pengaturan surat peminjaman: nama Kepala Tata Usaha dan penggantian berkas template Word. */
class PengaturanSuratController extends Controller
{
    public function edit()
    {
        return view('admin.pengaturan-surat', [
            'namaKtu' => (string) Pengaturan::ambil('surat_nama_kepala_tu', ''),
            'namaPemberi' => (string) Pengaturan::ambil('surat_nama_pemberi', ''),
            'jabatanPemberi' => (string) Pengaturan::ambil('surat_jabatan_pemberi', ''),
            'kustom' => SuratDocx::adaTemplateKustom(),
            'penanda' => [
                '{{KODE}}' => 'Kode pengajuan (wajib)',
                '{{PEMINJAM_NAMA}}' => 'Nama peminjam (wajib)',
                '{{PEMINJAM_JABATAN}}' => 'Jabatan dan instansi peminjam',
                '{{PEMINJAM_WA}}' => 'Nomor WhatsApp peminjam',
                '{{KEPERLUAN}}' => 'Keperluan (wajib)',
                '{{RENTANG}}' => 'Tanggal pinjam sampai kembali, beserta jam bila ada (wajib)',
                '{{TANGGAL_SURAT}}' => 'Tanggal pengajuan dikirim',
                '{{KEPALA_TU}}' => 'Nama Kepala Tata Usaha (atau titik-titik)',
                '{{PEMBERI_NAMA}}, {{PEMBERI_JABATAN}}' => 'Nama dan jabatan pemberi pinjaman / penanggung jawab sarana (atau titik-titik)',
                '{{B1_KODE}}, {{B1_NAMA}}, {{B1_SPEK}}, {{B1_JUMLAH}}, {{B1_KEMBALI}}' => 'Baris barang ke-1 (nama wajib). Baris ke-2 sampai ke-5 memakai B2_ sampai B5_.',
            ],
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_kepala_tu' => ['nullable', 'string', 'max:100'],
            'nama_pemberi' => ['nullable', 'string', 'max:100'],
            'jabatan_pemberi' => ['nullable', 'string', 'max:100'],
        ], [], ['nama_kepala_tu' => 'nama Kepala Tata Usaha', 'nama_pemberi' => 'nama pemberi pinjaman', 'jabatan_pemberi' => 'jabatan pemberi pinjaman']);

        // Kunci pengaturan => (isian form, nama kolom untuk log). Hanya yang berubah dicatat, dan hanya nama kolomnya.
        foreach (['surat_nama_kepala_tu' => 'nama_kepala_tu', 'surat_nama_pemberi' => 'nama_pemberi', 'surat_jabatan_pemberi' => 'jabatan_pemberi'] as $kunci => $isian) {
            $baru = trim((string) ($data[$isian] ?? ''));
            if ($baru !== (string) Pengaturan::ambil($kunci, '')) {
                Pengaturan::simpan($kunci, $baru);
                LogAktivitas::catat('ubah', 'Pengaturan Surat', 'surat_peminjaman', $isian, 'reservasi'); // nama kolom saja
            }
        }

        return redirect()->route('admin.pengaturan-surat')->with('sukses', 'Pengaturan surat disimpan.');
    }

    /** Unduh template yang sedang dipakai (berisi penanda {{...}}) untuk diedit di Word. */
    public function unduh()
    {
        return response()->download(SuratDocx::pathTemplate(), 'template-surat-peminjaman.docx');
    }

    public function unggah(Request $request)
    {
        $request->validate(['template' => ['required', 'file', 'extensions:docx', 'max:3072']],
            ['template.extensions' => 'Berkas harus berformat .docx.', 'template.max' => 'Ukuran template maksimal 3 MB.', 'template.required' => 'Pilih berkas template (.docx).']);

        if ($galat = SuratDocx::periksaTemplate($request->file('template')->getRealPath())) {
            return back()->withErrors(['template' => $galat]);
        }

        Storage::disk('local')->putFileAs('surat', $request->file('template'), 'template-peminjaman.docx');
        LogAktivitas::catat('ubah', 'Pengaturan Surat', 'surat_peminjaman', 'template', 'reservasi');

        return redirect()->route('admin.pengaturan-surat')->with('sukses', 'Template surat diganti. Surat berikutnya memakai template ini.');
    }

    public function kembalikan()
    {
        Storage::disk('local')->delete(SuratDocx::TEMPLATE_KUSTOM);
        LogAktivitas::catat('ubah', 'Pengaturan Surat', 'surat_peminjaman', 'template', 'reservasi');

        return redirect()->route('admin.pengaturan-surat')->with('sukses', 'Template surat dikembalikan ke berkas bawaan sekolah.');
    }
}
