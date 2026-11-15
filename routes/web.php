<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// shortcut: semua halaman masih tampilan statis dari prototipe (Route::view).
// Ganti satu per satu dengan controller saat backend fitur itu dibuat.

// Halaman publik
Route::view('/', 'publik.beranda')->name('beranda');
Route::view('/profil', 'publik.profil')->name('profil');
Route::view('/guru-staf', 'publik.guru-staf')->name('guru-staf');
Route::view('/galeri', 'publik.galeri')->name('galeri');
Route::view('/berita', 'publik.berita')->name('berita.index');
Route::view('/berita/contoh', 'publik.berita-detail')->name('berita.show');
Route::view('/prestasi/contoh', 'publik.prestasi-detail')->name('prestasi.show');
Route::view('/spmb', 'publik.spmb')->name('spmb');
Route::view('/dokumen', 'publik.dokumen')->name('dokumen');
Route::view('/kunjungan', 'publik.kunjungan')->name('kunjungan.create');
Route::view('/kunjungan/sukses', 'publik.kunjungan-sukses')->name('kunjungan.sukses');
Route::view('/lomba', 'publik.lomba')->name('lomba.index');
Route::view('/reservasi', 'publik.reservasi')->name('reservasi.index');
Route::view('/kegiatan', 'publik.kegiatan')->name('kegiatan.index');
Route::view('/pengajuan/sukses', 'publik.sukses')->name('pengajuan.sukses');
Route::view('/cek-status', 'publik.cek-status')->name('cek-status');

// Panel admin (wajib login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');

    Route::name('admin.')->group(function () {
        foreach (['profil', 'guru', 'berita', 'prestasi', 'galeri', 'spmb', 'dokumen',
            'kunjungan', 'lomba', 'reservasi', 'sarana', 'kegiatan', 'akun'] as $halaman) {
            Route::view($halaman, "admin.$halaman")->name($halaman);
        }
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
