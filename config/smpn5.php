<?php

// Saklar fitur. Ubah lewat .env (true/false), lalu `php artisan config:clear`.
return [
    // Judul karya + unggah berkas karya (dan revisi) pada pendaftaran lomba.
    'karya_lomba' => (bool) env('FITUR_KARYA_LOMBA', false),
    // Kalender pemakaian sarana di halaman publik.
    'kalender_reservasi' => (bool) env('FITUR_KALENDER_RESERVASI', false),
];
