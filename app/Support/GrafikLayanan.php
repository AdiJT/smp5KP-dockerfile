<?php

namespace App\Support;

use App\Models\Kunjungan;
use App\Models\PendaftaranKegiatan;
use App\Models\PendaftaranLomba;
use App\Models\ReservasiSarana;

/**
 * Data grafik layanan di dashboard operator: pengajuan per bulan (empat layanan) dan status per layanan.
 * Dihitung di PHP dari kolom created_at dan status, supaya sama di MySQL maupun SQLite (tes).
 */
class GrafikLayanan
{
    /** kunci => [nama tampil, model]. Urutan tetap = urutan warna tetap (warna mengikuti layanan, bukan peringkat). */
    public const LAYANAN = [
        'kunjungan' => ['Kunjungan', Kunjungan::class],
        'lomba' => ['Lomba', PendaftaranLomba::class],
        'kegiatan' => ['Kegiatan', PendaftaranKegiatan::class],
        'reservasi' => ['Peminjaman', ReservasiSarana::class],
    ];

    public const STATUS = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];

    /** Status tiap layanan dilipat ke tiga kelompok: revisi lomba = masih menunggu, diterima/dikonfirmasi = disetujui. */
    private const PETA_STATUS = [
        'menunggu' => 'menunggu', 'revisi' => 'menunggu',
        'disetujui' => 'disetujui', 'diterima' => 'disetujui', 'dikonfirmasi' => 'disetujui',
        'ditolak' => 'ditolak',
    ];

    public static function susun(int $bulan = 6): array
    {
        $bulan = in_array($bulan, [6, 12], true) ? $bulan : 6;
        $awal = now()->startOfMonth()->subMonths($bulan - 1);

        $daftarBulan = [];
        for ($i = 0; $i < $bulan; $i++) {
            $m = $awal->copy()->addMonths($i);
            $daftarBulan[$m->format('Y-m')] = ['singkat' => $m->translatedFormat('M'), 'penuh' => $m->translatedFormat('F Y'), 'tahun' => $m->format('Y')];
        }

        $perBulan = array_fill_keys(array_keys($daftarBulan), array_fill_keys(array_keys(self::LAYANAN), 0));
        $status = array_fill_keys(array_keys(self::LAYANAN), array_fill_keys(array_keys(self::STATUS), 0));

        foreach (self::LAYANAN as $kunci => [, $kelas]) {
            foreach ($kelas::where('created_at', '>=', $awal)->get(['created_at', 'status']) as $r) {
                $perBulan[$r->created_at->format('Y-m')][$kunci]++;
                $status[$kunci][self::PETA_STATUS[$r->status] ?? 'menunggu']++;
            }
        }

        $totalLayanan = [];
        foreach (array_keys(self::LAYANAN) as $kunci) {
            $totalLayanan[$kunci] = array_sum(array_column($perBulan, $kunci));
        }
        $totalBulan = array_map('array_sum', $perBulan);
        $totalStatus = array_map('array_sum', $status);

        $langkah = self::langkahBagus(max($totalBulan));
        $puncak = max(1, (int) ceil(max($totalBulan) / $langkah)) * $langkah;

        return [
            'bulan' => $bulan,
            'daftarBulan' => $daftarBulan,
            'perBulan' => $perBulan,
            'totalBulan' => $totalBulan,
            'totalLayanan' => $totalLayanan,
            'status' => $status,
            'totalStatus' => $totalStatus,
            'maksStatus' => max(1, max($totalStatus)),
            'jumlah' => array_sum($totalLayanan),
            'puncak' => $puncak,
            'langkah' => $langkah,
            'tanda' => range(0, $puncak, $langkah),
        ];
    }

    /** Selang sumbu yang bulat (1, 2, 5, 10, 20, 50, ...) sehingga paling banyak sekitar 5 garis bantu. */
    private static function langkahBagus(int $maks): int
    {
        foreach ([1, 2, 5, 10, 20, 50, 100, 200, 500, 1000, 2000, 5000] as $l) {
            if ($maks / $l <= 5) {
                return $l;
            }
        }

        return 10000;
    }
}
