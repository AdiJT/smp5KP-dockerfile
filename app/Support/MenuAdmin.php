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
        'Layanan' => [
            ['Kunjungan', 'admin.kunjungan.index', ['admin.kunjungan.*'], 'kunjungan'],
            ['Kegiatan', 'admin.kegiatan.index', ['admin.kegiatan.*', 'admin.pendaftaran-kegiatan.*'], 'kegiatan'],
            ['Lomba', 'admin.lomba.index', ['admin.lomba.*', 'admin.pendaftaran-lomba.*'], 'lomba'],
            ['Reservasi', 'admin.reservasi.index', ['admin.reservasi.*'], 'reservasi'],
            ['Riwayat Peminjaman', 'admin.riwayat.index', ['admin.riwayat.*'], 'reservasi'],
            ['Sarana & Barang', 'admin.sarana.index', ['admin.sarana.*'], 'reservasi'],
            ['Pengaturan Surat', 'admin.pengaturan-surat', ['admin.pengaturan-surat*'], 'reservasi'],
        ],
        'Sistem' => [
            ['Kelola Akun', 'admin.akun.index', ['admin.akun.*'], 'operator'],
            ['Log History', 'admin.log.index', ['admin.log.*'], 'operator'],
        ],
    ];

    /** Menu yang boleh dilihat akun ini, per grup; grup kosong dibuang. */
    public static function untuk(User $user): array
    {
        return array_filter(array_map(
            fn ($menu) => array_values(array_filter($menu, fn ($m) => $user->punyaPeran($m[3]))),
            self::DAFTAR,
        ));
    }
}
