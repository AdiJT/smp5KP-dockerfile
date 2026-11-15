<?php

namespace App\Providers;

use App\Models\ProfilSekolah;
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
        // Data profil sekolah (alamat, email, kepala sekolah, ...) dibutuhkan footer, beranda, dan halaman profil.
        View::composer(['layouts.publik', 'publik.beranda', 'publik.profil'], function ($view) {
            $view->with('profil', ProfilSekolah::ambil());
        });
    }
}
