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
        $email = config('app.admin_email');
        $password = config('app.admin_password');

        if (blank($password)) {
            $this->command->warn('ADMIN_PASSWORD kosong di .env, akun admin tidak dibuat.');
        } else {
            // firstOrCreate: kalau admin sudah ada, password-nya TIDAK ditimpa saat seeding ulang.
            $operator = User::firstOrCreate(['email' => $email], ['name' => 'Operator Sekolah', 'username' => 'operator', 'password' => $password]);
            if ($operator->wasRecentlyCreated) {
                $operator->forceFill(['peran' => ['operator'], 'aktif' => true])->save();
            }
        }

        $this->call(KontenAwalSeeder::class);

        // Satu baris profil, diedit lewat CMS. Alamat dan email dari website sekolah saat ini.
        ProfilSekolah::firstOrCreate([], [
            'alamat' => 'Jl. Frans Seda, Kel. Kelapa Lima, Kec. Kelapa Lima, Kota Kupang, NTT 85228',
            'email' => 'smpnegeri5kupang.80@gmail.com',
        ]);
    }
}
