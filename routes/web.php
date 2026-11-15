<?php

use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\PrestasiController as AdminPrestasiController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaPublikController;
use App\Http\Controllers\GaleriPublikController;
use App\Http\Controllers\GuruPublikController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrestasiPublikController;
use App\Http\Controllers\ProfilPublikController;
use Illuminate\Support\Facades\Route;

// shortcut: semua halaman masih tampilan statis dari prototipe (Route::view).
// Ganti satu per satu dengan controller saat backend fitur itu dibuat.

// Halaman publik
Route::get('/', BerandaController::class)->name('beranda');
Route::get('/profil', ProfilPublikController::class)->name('profil');
Route::get('/guru-staf', GuruPublikController::class)->name('guru-staf');
Route::get('/galeri', GaleriPublikController::class)->name('galeri');
Route::get('/berita', [BeritaPublikController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita:slug}', [BeritaPublikController::class, 'show'])->name('berita.show');
Route::get('/prestasi/{prestasi}', PrestasiPublikController::class)->name('prestasi.show');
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
        Route::get('profil', [AdminProfilController::class, 'edit'])->name('profil');
        Route::put('profil', [AdminProfilController::class, 'update'])->name('profil.update');
        Route::resource('berita', AdminBeritaController::class)->except('show')->parameters(['berita' => 'berita']);
        Route::resource('guru', AdminGuruController::class)->except('show')->parameters(['guru' => 'guru']);
        Route::resource('prestasi', AdminPrestasiController::class)->except('show')->parameters(['prestasi' => 'prestasi']);
        Route::resource('galeri', AdminGaleriController::class)->except('show')->parameters(['galeri' => 'galeri']);

        foreach (['spmb', 'dokumen',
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
