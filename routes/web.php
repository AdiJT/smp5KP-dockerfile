<?php

use App\Http\Controllers\Admin\AkunController as AdminAkunController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DokumenController as AdminDokumenController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Admin\LogController as AdminLogController;
use App\Http\Controllers\Admin\KunjunganController as AdminKunjunganController;
use App\Http\Controllers\Admin\LombaController as AdminLombaController;
use App\Http\Controllers\Admin\PrestasiController as AdminPrestasiController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\Admin\SlideBerandaController as AdminSlideBerandaController;
use App\Http\Controllers\Admin\PengaturanSuratController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Admin\RiwayatPeminjamanController as AdminRiwayatPeminjamanController;
use App\Http\Controllers\Admin\SaranaController as AdminSaranaController;
use App\Http\Controllers\Admin\SpmbController as AdminSpmbController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaPublikController;
use App\Http\Controllers\DokumenPublikController;
use App\Http\Controllers\GaleriPublikController;
use App\Http\Controllers\GuruPublikController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LombaController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PrestasiPublikController;
use App\Http\Controllers\ProfilPublikController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpmbPublikController;
use App\Http\Controllers\SuratPeminjamanController;
use Illuminate\Support\Facades\Route;


// Halaman publik
Route::get('/', BerandaController::class)->name('beranda');
Route::get('/profil', ProfilPublikController::class)->name('profil');
Route::get('/guru-staf', GuruPublikController::class)->name('guru-staf');
Route::get('/galeri', GaleriPublikController::class)->name('galeri');
Route::get('/berita', [BeritaPublikController::class, 'index'])->name('berita.index');
Route::get('/robots.txt', [SitemapController::class, 'robots']);
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap']);
Route::get('/berita/{berita:slug}', [BeritaPublikController::class, 'show'])->name('berita.show');
Route::get('/prestasi/{prestasi}', PrestasiPublikController::class)->name('prestasi.show');
Route::get('/spmb', SpmbPublikController::class)->name('spmb');
Route::get('/dokumen', DokumenPublikController::class)->name('dokumen');
Route::get('/kunjungan', [KunjunganController::class, 'create'])->name('kunjungan.create');
Route::post('/kunjungan', [KunjunganController::class, 'store'])->middleware('throttle:10,1,kunjungan')->name('kunjungan.store');
Route::get('/lomba', [LombaController::class, 'index'])->name('lomba.index');
Route::post('/lomba', [LombaController::class, 'store'])->middleware('throttle:10,1,lomba')->name('lomba.store');
Route::post('/lomba/revisi', [LombaController::class, 'revisi'])->middleware('throttle:5,1,revisi')->name('lomba.revisi');
Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
Route::get('/reservasi/jadwal-ruang', [ReservasiController::class, 'jadwalRuang'])->middleware('throttle:60,1,jadwalruang')->name('reservasi.jadwal-ruang');
Route::get('/reservasi/ketersediaan', [ReservasiController::class, 'ketersediaan'])->middleware('throttle:60,1,ketersediaan')->name('reservasi.ketersediaan');
Route::post('/reservasi', [ReservasiController::class, 'store'])->middleware('throttle:10,1,reservasi')->name('reservasi.store');
Route::get('/reservasi/surat/{kode}/pratinjau', [SuratPeminjamanController::class, 'pratinjauBertanda'])->middleware(['signed', 'throttle:30,1,surat-pratinjau'])->name('reservasi.surat.pratinjau');
Route::get('/reservasi/surat/{kode}', [SuratPeminjamanController::class, 'bertanda'])->middleware(['signed', 'throttle:30,1,surat-bertanda'])->name('reservasi.surat');
Route::post('/reservasi/surat', [SuratPeminjamanController::class, 'cek'])->middleware('throttle:10,1,surat-cek')->name('reservasi.surat.cek');
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::post('/kegiatan', [KegiatanController::class, 'store'])->middleware('throttle:10,1,kegiatan')->name('kegiatan.store');
Route::get('/pengajuan/sukses', [PengajuanController::class, 'sukses'])->name('pengajuan.sukses');
Route::get('/cek-status', [PengajuanController::class, 'cekStatus'])->name('cek-status');
// throttle:maks,menit,nama. Nama membuat tiap form punya penghitung sendiri per IP;
// tanpa nama, semua route berbagi satu penghitung (banyak siswa di jaringan sekolah = satu IP).
Route::post('/cek-status', [PengajuanController::class, 'hasil'])->middleware('throttle:10,1,cek-status')->name('cek-status.hasil');

// Panel admin (wajib login)
Route::middleware(['auth', 'aktif'])->prefix('admin')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');

    // Setiap kelompok dijaga role-nya di server (middleware peran:...). Operator selalu boleh.
    // Pemetaan ini sama dengan App\Support\MenuAdmin (yang menentukan menu sidebar).
    Route::name('admin.')->group(function () {
        Route::middleware('peran:operator')->group(function () {
            Route::get('slide', [AdminSlideBerandaController::class, 'index'])->name('slide');
            Route::post('slide', [AdminSlideBerandaController::class, 'store'])->name('slide.store');
            Route::put('slide', [AdminSlideBerandaController::class, 'update'])->name('slide.update');
            Route::put('slide/judul', [AdminSlideBerandaController::class, 'judul'])->name('slide.judul');
            Route::delete('slide/{slide}', [AdminSlideBerandaController::class, 'destroy'])->name('slide.hapus');
            Route::get('profil', [AdminProfilController::class, 'edit'])->name('profil');
            Route::put('profil', [AdminProfilController::class, 'update'])->name('profil.update');
            Route::resource('guru', AdminGuruController::class)->except('show')->parameters(['guru' => 'guru']);
            Route::resource('akun', AdminAkunController::class)->except(['show'])->parameters(['akun' => 'akun']);
            Route::put('sarana-batas', [AdminSaranaController::class, 'batas'])->name('sarana.batas');
            Route::get('log', [AdminLogController::class, 'index'])->name('log.index');
            Route::put('log/pengaturan', [AdminLogController::class, 'pengaturan'])->name('log.pengaturan');
            Route::delete('log', [AdminLogController::class, 'bersihkan'])->name('log.bersihkan');
        });

        Route::middleware('peran:berita')->group(function () {
            Route::resource('berita', AdminBeritaController::class)->except('show')->parameters(['berita' => 'berita']);
            Route::resource('prestasi', AdminPrestasiController::class)->except('show')->parameters(['prestasi' => 'prestasi']);
        });

        Route::middleware('peran:galeri')->group(function () {
            Route::resource('galeri', AdminGaleriController::class)->except('show')->parameters(['galeri' => 'galeri']);
        });

        Route::middleware('peran:spmb')->group(function () {
            Route::get('spmb', [AdminSpmbController::class, 'edit'])->name('spmb');
            Route::put('spmb/banner', [AdminSpmbController::class, 'simpanBanner'])->name('spmb.banner');
            Route::put('spmb/info', [AdminSpmbController::class, 'simpanSpmb'])->name('spmb.info');
            Route::put('spmb/teks-berjalan', [AdminSpmbController::class, 'simpanTeksBerjalan'])->name('spmb.teks');
            Route::post('spmb/jadwal', [AdminSpmbController::class, 'tambahJadwal'])->name('spmb.jadwal.tambah');
            Route::delete('spmb/jadwal/{jadwal}', [AdminSpmbController::class, 'hapusJadwal'])->name('spmb.jadwal.hapus');
        });

        Route::middleware('peran:akademik')->group(function () {
            Route::resource('dokumen', AdminDokumenController::class)->except('show')->parameters(['dokumen' => 'dokumen']);
        });

        Route::middleware('peran:kunjungan')->group(function () {
            Route::get('kunjungan/{kunjungan}/surat', [AdminKunjunganController::class, 'unduhSurat'])->name('kunjungan.surat');
            Route::resource('kunjungan', AdminKunjunganController::class)->only(['index', 'show', 'update', 'destroy'])->parameters(['kunjungan' => 'kunjungan']);
        });

        Route::middleware('peran:kegiatan')->group(function () {
            Route::resource('kegiatan', AdminKegiatanController::class)->except('show')->parameters(['kegiatan' => 'kegiatan']);
            Route::get('kegiatan/{kegiatan}/peserta', [AdminKegiatanController::class, 'peserta'])->name('kegiatan.peserta');
            Route::put('pendaftaran-kegiatan/{pendaftaran}', [AdminKegiatanController::class, 'verifikasi'])->name('pendaftaran-kegiatan.verifikasi');
            Route::delete('pendaftaran-kegiatan/{pendaftaran}', [AdminKegiatanController::class, 'hapusPendaftaran'])->name('pendaftaran-kegiatan.hapus');
        });

        Route::middleware('peran:lomba')->group(function () {
            Route::resource('lomba', AdminLombaController::class)->except('show')->parameters(['lomba' => 'lomba']);
            Route::get('lomba/{lomba}/pendaftar', [AdminLombaController::class, 'pendaftar'])->name('lomba.pendaftar');
            Route::get('pendaftaran-lomba/{pendaftaran}', [AdminLombaController::class, 'show'])->name('pendaftaran-lomba.show');
            Route::put('pendaftaran-lomba/{pendaftaran}', [AdminLombaController::class, 'verifikasi'])->name('pendaftaran-lomba.verifikasi');
            Route::delete('pendaftaran-lomba/{pendaftaran}', [AdminLombaController::class, 'hapusPendaftaran'])->name('pendaftaran-lomba.hapus');
            Route::get('pendaftaran-lomba/{pendaftaran}/unduh', [AdminLombaController::class, 'unduh'])->name('pendaftaran-lomba.unduh');
        });

        Route::middleware('peran:reservasi')->group(function () {
            Route::get('pengaturan-surat', [PengaturanSuratController::class, 'edit'])->name('pengaturan-surat');
            Route::get('pengaturan-surat/template', [PengaturanSuratController::class, 'unduh'])->name('pengaturan-surat.template');
            Route::post('pengaturan-surat/template', [PengaturanSuratController::class, 'unggah'])->name('pengaturan-surat.unggah');
            Route::delete('pengaturan-surat/template', [PengaturanSuratController::class, 'kembalikan'])->name('pengaturan-surat.reset');
            Route::get('riwayat-peminjaman', [AdminRiwayatPeminjamanController::class, 'index'])->name('riwayat.index');
            Route::delete('riwayat-peminjaman', [AdminRiwayatPeminjamanController::class, 'bersihkan'])->middleware('peran:operator')->name('riwayat.bersihkan');
            Route::get('riwayat-peminjaman/unduh', [AdminRiwayatPeminjamanController::class, 'unduh'])->name('riwayat.unduh');
            Route::put('reservasi/{reservasi}/paraf', [AdminReservasiController::class, 'paraf'])->name('reservasi.paraf');
            Route::put('reservasi/{reservasi}/kembali', [AdminReservasiController::class, 'kembali'])->name('reservasi.kembali');
            Route::get('reservasi/{reservasi}/surat', [SuratPeminjamanController::class, 'admin'])->name('reservasi.surat');
            Route::resource('reservasi', AdminReservasiController::class)->only(['index', 'show', 'update', 'destroy'])->parameters(['reservasi' => 'reservasi']);
            Route::resource('sarana', AdminSaranaController::class)->except('show')->parameters(['sarana' => 'sarana']);
        });
    });
});

require __DIR__.'/auth.php';
