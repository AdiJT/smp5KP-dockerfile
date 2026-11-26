<?php

namespace App\Support;

use App\Models\User;

/**
 * Daftar menu panel admin dan role yang boleh membukanya.
 * Dipakai sidebar dan dashboard. Penjagaan aksesnya sendiri ada di routes/web.php
 * (middleware peran:...), dengan pemetaan role yang sama.
 */
class MenuAdmin
{
    /** grup => [label, route, pola route aktif, role] */
    public const DAFTAR = [
        'Konten' => [
            ['Profil Sekolah', 'admin.profil', ['admin.profil*'], 'operator'],
            ['Slide Beranda', 'admin.slide', ['admin.slide*'], 'operator'],
            ['Guru & Staf', 'admin.guru.index', ['admin.guru.*'], 'operator'],
            ['Berita', 'admin.berita.index', ['admin.berita.*'], 'berita'],
            ['Prestasi', 'admin.prestasi.index', ['admin.prestasi.*'], 'berita'],
            ['Galeri', 'admin.galeri.index', ['admin.galeri.*'], 'galeri'],
            ['Pengumuman & SPMB', 'admin.spmb', ['admin.spmb*'], 'spmb'],
            ['Dokumen & Tautan', 'admin.dokumen.index', ['admin.dokumen.*'], 'akademik'],
        ],
        'Kunjungan Tamu' => [
            ['Pengajuan Kunjungan', 'admin.kunjungan.index', ['admin.kunjungan.*'], 'kunjungan'],
        ],
        'Kegiatan Sekolah' => [
            ['Kegiatan & Peserta', 'admin.kegiatan.index', ['admin.kegiatan.*', 'admin.pendaftaran-kegiatan.*'], 'kegiatan'],
        ],
        'Lomba' => [
            ['Lomba & Pendaftar', 'admin.lomba.index', ['admin.lomba.*', 'admin.pendaftaran-lomba.*'], 'lomba'],
        ],
        'Peminjaman' => [
            ['Pengajuan Peminjaman', 'admin.reservasi.index', ['admin.reservasi.*'], 'reservasi'],
            ['Riwayat Peminjaman', 'admin.riwayat.index', ['admin.riwayat.*'], 'reservasi'],
            ['Sarana & Barang', 'admin.sarana.index', ['admin.sarana.*'], 'reservasi'],
            ['Pengaturan Surat', 'admin.pengaturan-surat', ['admin.pengaturan-surat*'], 'reservasi'],
        ],
        'Sistem' => [
            ['Kelola Akun', 'admin.akun.index', ['admin.akun.*'], 'operator'],
            ['Log History', 'admin.log.index', ['admin.log.*'], 'operator'],
        ],
    ];

    /**
     * Kunci warna per kelompok (kelas CSS `warna-...`). Empat layanan memakai warna yang sama dengan Grafik Layanan
     * di dashboard operator, jadi satu layanan = satu warna di seluruh panel.
     */
    public const WARNA = [
        'Konten' => 'konten', 'Kunjungan Tamu' => 'kunjungan', 'Kegiatan Sekolah' => 'kegiatan',
        'Lomba' => 'lomba', 'Peminjaman' => 'reservasi', 'Sistem' => 'sistem',
    ];

    public static function warna(string $grup): string
    {
        return self::WARNA[$grup] ?? 'konten';
    }

    /** Kunci warna kelompok menu yang sedang dibuka (untuk aksen bilah atas); dashboard dan lainnya = 'utama'. */
    public static function warnaAktif(): string
    {
        foreach (self::DAFTAR as $grup => $menu) {
            foreach ($menu as $m) {
                if (request()->routeIs(...$m[2])) {
                    return self::warna($grup);
                }
            }
        }

        return 'utama';
    }

    /** Menu yang boleh dilihat akun ini, per grup; grup kosong dibuang. */
    public static function untuk(User $user): array
    {
        return array_filter(array_map(
            fn ($menu) => array_values(array_filter($menu, fn ($m) => $user->punyaPeran($m[3]))),
            self::DAFTAR,
        ));
    }
}
