<?php

namespace App\Support;

use App\Models\Pengaturan;
use App\Models\ReservasiSarana;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

/**
 * Mengisi template Word surat peminjaman (berasal dari "Surat Peminjaman.docx" sekolah) dengan data pengajuan.
 * Template berisi penanda {{TOKEN}}; kop, tata letak, dan tabel persis berkas sekolah.
 * Template bawaan: resources/templates/surat-peminjaman.docx. Pengelola boleh menggantinya (disimpan di storage privat).
 */
class SuratDocx
{
    public const TEMPLATE_BAWAAN = 'templates/surat-peminjaman.docx';

    public const TEMPLATE_KUSTOM = 'surat/template-peminjaman.docx'; // disk 'local'

    /** Penanda yang wajib ada utuh di template pengganti. */
    public const TOKEN_WAJIB = ['{{KODE}}', '{{PEMINJAM_NAMA}}', '{{KEPERLUAN}}', '{{RENTANG}}', '{{B1_NAMA}}'];

    private const TITIK = '. . . . . . . . . . . . . . . . . . . . . . . .';

    public static function adaTemplateKustom(): bool
    {
        return Storage::disk('local')->exists(self::TEMPLATE_KUSTOM);
    }

    public static function pathTemplate(): string
    {
        return self::adaTemplateKustom() ? Storage::disk('local')->path(self::TEMPLATE_KUSTOM) : resource_path(self::TEMPLATE_BAWAAN);
    }

    /** Isi berkas .docx (biner) untuk satu pengajuan. */
    public static function buat(ReservasiSarana $r): string
    {
        $r->loadMissing('item.sarana');

        $zip = new ZipArchive;
        $sementara = tempnam(sys_get_temp_dir(), 'srt');
        copy(self::pathTemplate(), $sementara);

        try {
            if ($zip->open($sementara) !== true) {
                throw new \RuntimeException('Template surat tidak bisa dibuka.');
            }
            $xml = (string) $zip->getFromName('word/document.xml');
            $zip->addFromString('word/document.xml', self::isi($xml, $r));
            $zip->close();

            return (string) file_get_contents($sementara);
        } finally {
            @unlink($sementara);
        }
    }

    /** Ganti semua {{TOKEN}} pada XML dokumen; baris ke-5 tabel dibuang bila tidak terpakai. */
    public static function isi(string $xml, ReservasiSarana $r): string
    {
        if ($r->item->count() < 5) {
            $xml = self::buangBarisKelima($xml);
        }

        $nilai = self::nilai($r);

        return strtr($xml, array_map(fn ($v) => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8'), $nilai));
    }

    /** Peta token => teks. Token baris barang yang tidak terpakai dikosongkan. */
    public static function nilai(ReservasiSarana $r): array
    {
        $rentang = $r->rentang().($r->waktu() ? ' ('.$r->waktu().')' : '');
        // Nama pejabat diisi otomatis dari Pengaturan Surat; bila kosong, titik-titik agar ditulis tangan.
        $atur = fn (string $kunci) => ($v = trim((string) Pengaturan::ambil($kunci, ''))) !== '' ? $v : self::TITIK;

        $nilai = [
            '{{KODE}}' => $r->kode_unik,
            '{{PEMINJAM_NAMA}}' => $r->nama,
            '{{PEMINJAM_JABATAN}}' => ($r->jabatan ?: '-').($r->unit ? ', '.$r->unit : ''),
            '{{PEMINJAM_WA}}' => $r->no_hp,
            '{{KEPERLUAN}}' => preg_replace('/\s+/', ' ', $r->keperluan),
            '{{RENTANG}}' => $rentang,
            '{{TANGGAL_SURAT}}' => $r->created_at->translatedFormat('j F Y'),
            '{{KEPALA_TU}}' => $atur('surat_nama_kepala_tu'),
            '{{PEMBERI_NAMA}}' => $atur('surat_nama_pemberi'),
            '{{PEMBERI_JABATAN}}' => $atur('surat_jabatan_pemberi'),
        ];

        $kembali = ($r->tanggal_kembali ?? $r->tanggal)->translatedFormat('j F Y');
        for ($n = 1; $n <= 5; $n++) {
            $baris = $r->item[$n - 1] ?? null;
            $nilai["{{B{$n}_KODE}}"] = $baris ? ($baris->sarana->kode_barang ?: '-') : '';
            $nilai["{{B{$n}_NAMA}}"] = $baris ? $baris->sarana->nama_sarana : '';
            $nilai["{{B{$n}_SPEK}}"] = $baris ? ($baris->sarana->spesifikasi ?: '-') : '';
            $nilai["{{B{$n}_JUMLAH}}"] = $baris ? (string) $baris->jumlah : '';
            $nilai["{{B{$n}_KEMBALI}}"] = $baris ? $kembali : '';
        }

        return array_map('strval', $nilai);
    }

    private static function buangBarisKelima(string $xml): string
    {
        $pos = strpos($xml, '{{B5_');
        if ($pos === false) {
            return $xml;
        }
        $awal = max((int) strrpos(substr($xml, 0, $pos), '<w:tr>'), (int) strrpos(substr($xml, 0, $pos), '<w:tr '));
        $akhir = strpos($xml, '</w:tr>', $pos);
        if ($akhir === false || $awal === 0) {
            return $xml;
        }

        return substr($xml, 0, $awal).substr($xml, $akhir + strlen('</w:tr>'));
    }

    /** Periksa template pengganti: null bila sah, selain itu pesan galat. */
    public static function periksaTemplate(string $path): ?string
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return 'Berkas bukan dokumen Word (.docx) yang valid.';
        }
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        if ($xml === false) {
            return 'Berkas bukan dokumen Word (.docx) yang valid.';
        }

        $hilang = array_values(array_filter(self::TOKEN_WAJIB, fn ($t) => ! str_contains($xml, $t)));
        if ($hilang) {
            return 'Penanda berikut tidak ditemukan utuh di template: '.implode(', ', $hilang).'. Ketik penanda sekaligus tanpa mengubah format di tengahnya, lalu simpan ulang.';
        }

        return null;
    }
}
