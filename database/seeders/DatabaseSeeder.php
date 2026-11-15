<?php

namespace Database\Seeders;

use App\Models\ProfilSekolah;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password admin dibaca dari .env, tidak ditulis di kode (kode ini tersimpan di GitHub).
        $email = env('ADMIN_EMAIL', 'admin@smpn5kupang.sch.id');
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            $this->command->warn('ADMIN_PASSWORD kosong di .env, akun admin tidak dibuat.');
        } else {
            // firstOrCreate: kalau admin sudah ada, password-nya TIDAK ditimpa saat seeding ulang.
            User::firstOrCreate(['email' => $email], ['name' => 'Admin SMPN 5', 'password' => $password]);
        }

        ProfilSekolah::firstOrCreate([]); // satu baris profil, diedit lewat CMS
    }
}
