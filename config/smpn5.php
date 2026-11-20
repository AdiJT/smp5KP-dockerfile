<?php

// Saklar fitur. Ubah lewat .env (true/false), lalu `php artisan config:clear`.
return [
    // Judul karya + unggah berkas karya (dan revisi) pada pendaftaran lomba.
    'karya_lomba' => (bool) env('FITUR_KARYA_LOMBA', false),
    // Kalender pemakaian sarana di halaman publik.
    'kalender_reservasi' => (bool) env('FITUR_KALENDER_RESERVASI', false),
    // Konversi surat peminjaman Word -> PDF: auto (LibreOffice, lalu Microsoft Word di Windows), libreoffice, word, atau off (unduh .docx).
    'surat_pdf' => env('SURAT_PDF', 'auto'),
    // Lokasi soffice bila tidak ada di PATH, mis. C:\Program Files\LibreOffice\program\soffice.exe
    'soffice_path' => env('SOFFICE_PATH'),
];
