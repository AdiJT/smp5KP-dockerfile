<?php

namespace App\Support;

use App\Models\Pengaturan;

/**
 * Teks surat peminjaman. Bawaan mengikuti template "Surat Peminjaman.docx" sekolah;
 * pengelola dapat menggantinya lewat halaman Pengaturan Surat (disimpan di tabel pengaturan, kunci surat_*).
 * Kolom yang dikosongkan kembali ke teks bawaan.
 */
class SuratPeminjaman
{
    public const BAWAAN = [
        'kop_1' => 'DINAS PEMERINTAH KOTA KUPANG',
        'kop_2' => 'DINAS KEPENDIDIKAN DAN KEBUDAYAAN',
        'kop_3' => 'UPTD SEKOLAH MENENGAH PERTAMA NEGERI 5 KUPANG',
        'kop_alamat' => 'Jl. Fran Seda Kelapa Lima - Telepon (0380) 831913 / Fax (0380) 831913 Kupang Kode Pos 85228 - NTT',
        'judul' => 'BUKTI PEMINJAMAN BARANG',
        'pembuka' => 'Yang bertanda tangan di bawah ini.',
        'pernyataan' => 'Menyatakan bahwa peralatan UPTD SMP Negeri 5 Kupang dipinjam untuk keperluan',
        'penutup' => 'Selanjutnya akan bertanggung jawab penuh terhadap barang-barang tersebut dan akan segera dikembalikan begitu kegiatan sudah selesai. Demikian bukti peminjaman ini dilaksanakan.',
        'kota' => 'Kupang',
        'nama_kepala_tu' => '',
    ];

    /** Label untuk halaman admin. */
    public const LABEL = [
        'kop_1' => 'Kop baris 1',
        'kop_2' => 'Kop baris 2',
        'kop_3' => 'Kop baris 3 (nama sekolah)',
        'kop_alamat' => 'Alamat dan kontak di bawah kop',
        'judul' => 'Judul surat',
        'pembuka' => 'Kalimat pembuka',
        'pernyataan' => 'Kalimat sebelum keperluan',
        'penutup' => 'Kalimat penutup',
        'kota' => 'Kota (untuk "Kupang, tanggal")',
        'nama_kepala_tu' => 'Nama Kepala Tata Usaha (tercetak di tanda tangan; kosong = diisi tangan)',
    ];

    /** Teks yang dipakai: pengaturan admin, atau bawaan bila kosong. */
    public static function teks(): array
    {
        $teks = [];
        foreach (self::BAWAAN as $kunci => $bawaan) {
            $teks[$kunci] = trim((string) Pengaturan::ambil('surat_'.$kunci, '')) ?: $bawaan;
        }

        return $teks;
    }
}
