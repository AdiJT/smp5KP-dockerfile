<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\ExecutableFinder;

/**
 * Mengubah surat peminjaman (.docx) menjadi PDF dengan tampilan identik berkas Word sekolah.
 * Pilihan mesin: LibreOffice (cocok untuk server Linux/Windows) atau Microsoft Word (hanya Windows yang memiliki Word).
 * Hasil disimpan sementara berdasarkan isi berkas, jadi surat yang sama tidak dikonversi berulang.
 * Bila tidak ada mesin yang tersedia, mengembalikan null dan pemanggil memberikan .docx.
 */
class SuratPdf
{
    /** Hanya untuk tes: pengganti konversi nyata. */
    public static ?Closure $pengubah = null;

    private const FOLDER_CACHE = 'surat-cache';

    /** Nama mesin yang akan dipakai ("LibreOffice" / "Microsoft Word"), atau null bila tidak tersedia. */
    public static function mesin(): ?string
    {
        $mode = config('smpn5.surat_pdf', 'auto');
        if ($mode === 'off') {
            return null;
        }
        if (in_array($mode, ['auto', 'libreoffice'], true) && self::cariSoffice()) {
            return 'LibreOffice';
        }
        if (in_array($mode, ['auto', 'word'], true) && self::cariWord()) {
            return 'Microsoft Word';
        }

        return null;
    }

    public static function dariDocx(string $docx): ?string
    {
        if (self::$pengubah) {
            return (self::$pengubah)($docx);
        }
        $mesin = self::mesin();
        if (! $mesin || Cache::has('surat-pdf-gagal')) {
            return null;
        }

        $berkas = self::FOLDER_CACHE.'/'.sha1($docx).'.pdf';
        if (Storage::disk('local')->exists($berkas)) {
            return Storage::disk('local')->get($berkas);
        }

        // Satu konversi pada satu waktu (Word hanya mengizinkan satu instance dengan aman).
        $pdf = Cache::lock('surat-konversi', 120)->block(100, fn () => $mesin === 'LibreOffice' ? self::libreOffice($docx) : self::word($docx));

        if (! $pdf) {
            Cache::put('surat-pdf-gagal', true, 300); // jangan mencoba lagi tiap permintaan selama 5 menit
            report(new \RuntimeException("Konversi surat ke PDF gagal memakai {$mesin}. Surat diberikan sebagai .docx."));

            return null;
        }

        Storage::disk('local')->put($berkas, $pdf);
        self::bersihkanCache();

        return $pdf;
    }

    private static function libreOffice(string $docx): ?string
    {
        $soffice = self::cariSoffice();

        return self::dalamFolderSementara($docx, function ($dir, $masuk) use ($soffice) {
            $profil = str_replace('\\', '/', $dir).'/profil';
            $hasil = Process::timeout(90)->run([$soffice, '--headless', '--norestore', '-env:UserInstallation=file:///'.ltrim($profil, '/'),
                '--convert-to', 'pdf', '--outdir', $dir, $masuk]);

            return $hasil->successful() ? $dir.'/surat.pdf' : null;
        });
    }

    private static function word(string $docx): ?string
    {
        $skrip = '$ErrorActionPreference = "Stop"; $w = $null; $d = $null; try { $w = New-Object -ComObject Word.Application; $w.Visible = $false; $w.DisplayAlerts = 0; '
            .'$d = $w.Documents.Open($env:SURAT_MASUK, $false, $true); $d.ExportAsFixedFormat($env:SURAT_KELUAR, 17) } '
            .'finally { if ($d) { $d.Close(0) }; if ($w) { $w.Quit() } }';

        return self::dalamFolderSementara($docx, function ($dir, $masuk) use ($skrip) {
            $keluar = $dir.'/surat.pdf';
            $hasil = Process::timeout(90)->env(['SURAT_MASUK' => $masuk, 'SURAT_KELUAR' => $keluar])
                ->run(['powershell', '-NoProfile', '-NonInteractive', '-ExecutionPolicy', 'Bypass', '-Command', $skrip]);

            return $hasil->successful() ? $keluar : null;
        });
    }

    /** Tulis docx ke folder sementara, jalankan konversi, baca PDF hasilnya, lalu bersihkan folder. */
    private static function dalamFolderSementara(string $docx, Closure $jalankan): ?string
    {
        $dir = str_replace('\\', '/', sys_get_temp_dir()).'/surat-'.Str::random(10);
        mkdir($dir, 0777, true);
        $masuk = $dir.'/surat.docx';
        file_put_contents($masuk, $docx);

        try {
            $keluar = $jalankan($dir, $masuk);

            return $keluar && is_file($keluar) && filesize($keluar) > 0 ? file_get_contents($keluar) : null;
        } finally {
            foreach (glob($dir.'/*') ?: [] as $f) {
                is_dir($f) ? self::hapusFolder($f) : @unlink($f);
            }
            @rmdir($dir);
        }
    }

    private static function hapusFolder(string $dir): void
    {
        foreach (glob($dir.'/{,.}*', GLOB_BRACE) ?: [] as $f) {
            if (in_array(basename($f), ['.', '..'], true)) {
                continue;
            }
            is_dir($f) ? self::hapusFolder($f) : @unlink($f);
        }
        @rmdir($dir);
    }

    private static function cariSoffice(): ?string
    {
        $kustom = config('smpn5.soffice_path');
        if ($kustom && is_file($kustom)) {
            return $kustom;
        }
        $finder = new ExecutableFinder;
        foreach (['soffice', 'libreoffice'] as $nama) {
            if ($path = $finder->find($nama)) {
                return $path;
            }
        }
        foreach (['C:/Program Files/LibreOffice/program/soffice.exe', 'C:/Program Files (x86)/LibreOffice/program/soffice.exe'] as $p) {
            if (is_file($p)) {
                return $p;
            }
        }

        return null;
    }

    private static function cariWord(): ?string
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return null;
        }
        foreach (['Office16', 'Office15', 'Office14'] as $v) {
            foreach (['C:/Program Files/Microsoft Office/root/', 'C:/Program Files (x86)/Microsoft Office/root/', 'C:/Program Files/Microsoft Office/', 'C:/Program Files (x86)/Microsoft Office/'] as $induk) {
                if (is_file("{$induk}{$v}/WINWORD.EXE")) {
                    return "{$induk}{$v}/WINWORD.EXE";
                }
            }
        }

        return null;
    }

    /** Buang PDF cadangan yang lebih dari 14 hari. */
    private static function bersihkanCache(): void
    {
        $disk = Storage::disk('local');
        foreach ($disk->files(self::FOLDER_CACHE) as $f) {
            if ($disk->lastModified($f) < now()->subDays(14)->timestamp) {
                $disk->delete($f);
            }
        }
    }
}
