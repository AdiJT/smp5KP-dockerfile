<?php

namespace App\Providers;

use App\Models\LogAktivitas;
use App\Models\Pengumuman;
use App\Models\ProfilSekolah;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nama bulan/hari pada tanggal (translatedFormat) berbahasa Indonesia, apa pun isi APP_LOCALE di .env.
        Carbon::setLocale('id');
        app()->setLocale('id'); // pesan validasi dari lang/id/validation.php

        // Log history: pasang pencatatan perubahan pada semua model yang terdaftar di LogAktivitas::PETA.
        LogAktivitas::daftarkan();

        // Data profil sekolah (alamat, email, kepala sekolah, ...) dibutuhkan footer, beranda, dan halaman profil.
        View::composer(['layouts.publik', 'publik.*'], function ($view) {
            $view->with('profil', ProfilSekolah::ambil());
        });

        View::composer('layouts.publik', fn ($view) => $view->with('banner', Pengumuman::banner()));

        // Grafik layanan hanya untuk operator di dashboard; periode lewat ?periode=6 atau 12 (bulan).
        View::composer('admin.dashboard', function ($view) {
            if (auth()->user()?->adalahOperator()) {
                $view->with('grafik', \App\Support\GrafikLayanan::susun((int) request('periode', 6)));
            }
        });
    }
}
