<?php

namespace App\Support;

class Teks
{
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
