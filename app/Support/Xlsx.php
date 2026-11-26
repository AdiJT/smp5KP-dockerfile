<?php

namespace App\Support;

use ZipArchive;

/**
 * Penulis berkas spreadsheet .xlsx sederhana (satu lembar, baris judul tebal, kolom lebar tetap, baris pertama dibekukan,
 * filter otomatis). Tanpa pustaka tambahan: berkas .xlsx hanyalah ZIP berisi XML, seperti SuratDocx untuk .docx.
 * Semua sel berupa teks, kecuali bilangan bulat murni yang ditulis sebagai angka.
 */
class Xlsx
{
    private const NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    /**
     * @param  array<int,string>  $judul  baris pertama
     * @param  array<int,array<int,string|int|null>>  $baris
     * @param  array<int,int>  $lebar  lebar kolom (karakter), opsional
     */
    public static function buat(array $judul, array $baris, string $lembar = 'Riwayat', array $lebar = []): string
    {
        $jumlahKolom = count($judul);
        $kolom = fn (int $i): string => self::hurufKolom($i);

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="'.self::NS.'">'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="15"/>';
        if ($lebar) {
            $xml .= '<cols>';
            foreach ($lebar as $i => $w) {
                $xml .= '<col min="'.($i + 1).'" max="'.($i + 1).'" width="'.$w.'" customWidth="1"/>';
            }
            $xml .= '</cols>';
        }
        $xml .= '<sheetData>';
        $xml .= '<row r="1">'.collect($judul)->map(fn ($t, $i) => self::sel($kolom($i).'1', $t, 1))->implode('').'</row>';
        foreach (array_values($baris) as $r => $isi) {
            $no = $r + 2;
            $xml .= '<row r="'.$no.'">';
            for ($i = 0; $i < $jumlahKolom; $i++) {
                $xml .= self::sel($kolom($i).$no, $isi[$i] ?? '', 2);
            }
            $xml .= '</row>';
        }
        $xml .= '</sheetData><autoFilter ref="A1:'.$kolom($jumlahKolom - 1).max(1, count($baris) + 1).'"/></worksheet>';

        $berkas = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/>'
                .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="'.self::NS.'" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<sheets><sheet name="'.self::esc(mb_substr($lembar, 0, 31)).'" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
            'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="'.self::NS.'">'
                .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
                .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FFDCE6F2"/><bgColor indexed="64"/></patternFill></fill></fills>'
                .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
                .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
                .'<cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
                .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
                .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf></cellXfs>'
                .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>',
            'xl/worksheets/sheet1.xml' => $xml,
        ];

        $sementara = tempnam(sys_get_temp_dir(), 'xls');
        $zip = new ZipArchive;
        try {
            if ($zip->open($sementara, ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Berkas spreadsheet tidak bisa dibuat.');
            }
            foreach ($berkas as $nama => $isi) {
                $zip->addFromString($nama, $isi);
            }
            $zip->close();

            return (string) file_get_contents($sementara);
        } finally {
            @unlink($sementara);
        }
    }

    /** 0 => A, 25 => Z, 26 => AA. */
    private static function hurufKolom(int $i): string
    {
        $h = '';
        for ($n = $i + 1; $n > 0; $n = intdiv($n - 1, 26)) {
            $h = chr(65 + ($n - 1) % 26).$h;
        }

        return $h;
    }

    private static function sel(string $ref, string|int|null $nilai, int $gaya): string
    {
        if (is_int($nilai) && $gaya === 2) {
            return '<c r="'.$ref.'" s="2"><v>'.$nilai.'</v></c>';
        }

        return '<c r="'.$ref.'" s="'.$gaya.'" t="inlineStr"><is><t xml:space="preserve">'.self::esc((string) $nilai).'</t></is></c>';
    }

    /** Aman untuk XML: karakter kontrol yang dilarang XML dibuang, lalu tanda khusus di-escape. */
    private static function esc(string $teks): string
    {
        return htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $teks), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
