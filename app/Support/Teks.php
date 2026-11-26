<?php

namespace App\Support;

class Teks
{
    /** Nomor WhatsApp seluler Indonesia: diawali 08, total 10 sampai 13 digit (contoh 081234567890). */
    public const NOMOR_WA = '/^08[0-9]{8,11}$/';

    public const PESAN_NOMOR_WA = 'Nomor WhatsApp tidak valid. Harus diawali 08 dan terdiri dari 10 sampai 13 digit, contoh 081234567890.';

    /**
     * Teks biasa -> HTML aman: di-escape dulu, lalu alamat http(s) otomatis menjadi tautan (buka di tab baru),
     * dan baris baru menjadi <br>. Tanda baca di ujung alamat tidak ikut tertaut.
     */
    public static function bertautan(string $teks): string
    {
        $aman = preg_replace_callback('~https?://[^\s<]+~i', function ($m) {
            $url = $m[0];
            $ekor = '';
            if (preg_match('~(?:[.,;:!?)]|&quot;|&#039;)+$~', $url, $k)) {
                $ekor = $k[0];
                $url = substr($url, 0, -strlen($ekor));
            }

            return '<a href="'.$url.'" target="_blank" rel="noopener noreferrer nofollow">'.$url.'</a>'.$ekor;
        }, e($teks));

        return nl2br($aman);
    }
}
