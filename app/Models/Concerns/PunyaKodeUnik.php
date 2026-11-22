<?php

namespace App\Models\Concerns;

/**
 * Kode pengajuan untuk layanan publik, mis. KJG-8F3K29XQ.
 * Acak (random_int = pengacak kriptografis), bukan ID berurutan, agar tidak bisa ditebak.
 * Model pemakai wajib punya konstanta AWALAN_KODE dan NAMA_LAYANAN serta method ringkasan().
 */
trait PunyaKodeUnik
{
    protected static function bootPunyaKodeUnik(): void
    {
        static::creating(function ($model) {
            $model->kode_unik ??= static::kodeBaru();
        });
    }

    public static function kodeBaru(): string
    {
        $abjad = '23456789ABCDEFGHJKMNPQRSTUVWXYZ'; // tanpa 0/O, 1/I/L agar tidak salah baca

        do {
            $acak = '';
            for ($i = 0; $i < 8; $i++) {
                $acak .= $abjad[random_int(0, strlen($abjad) - 1)];
            }
            $kode = static::AWALAN_KODE.'-'.$acak;
        } while (static::where('kode_unik', $kode)->exists());

        return $kode;
    }

    /** Pesan pengingat khusus layanan, tampil di halaman sukses dan Cek Status. */
    public function pengingat(): ?string
    {
        return null;
    }

    /**
     * Yang ditolak boleh dihapus admin layanan; yang sudah disetujui/diterima/dikonfirmasi hanya operator.
     * Yang masih menunggu atau revisi tidak bisa dihapus agar tidak hilang sebelum diproses.
     */
    public function bisaDihapusOleh($user): bool
    {
        return $this->status === 'ditolak'
            || (in_array($this->status, ['disetujui', 'diterima', 'dikonfirmasi'], true) && $user->adalahOperator());
    }

    /** Catatan admin yang boleh dibaca pengaju di halaman Cek Status. */
    public function catatan(): ?string
    {
        return $this->catatan_admin;
    }
}
