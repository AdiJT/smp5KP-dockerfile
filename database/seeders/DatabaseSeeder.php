<?php

namespace Database\Seeders;

use App\Models\ProfilSekolah;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin awal (satu peran). GANTI password setelah login pertama.
        User::updateOrCreate(
            ['email' => 'admin@smpn5kupang.sch.id'],
            ['name' => 'Admin SMPN 5', 'password' => 'ganti-password-ini']
        );

        ProfilSekolah::firstOrCreate([]); // satu baris profil, diedit lewat CMS
    }
}
