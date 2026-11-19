<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// peran dan aktif sengaja TIDAK fillable: hanya diubah operator lewat Kelola Akun (forceFill).
#[Fillable(['name', 'username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Role akun. Operator berakses penuh; role lain hanya membuka menu miliknya. */
    public const PERAN = [
        'operator' => 'Operator',
        'berita' => 'Pengelola Berita & Prestasi',
        'galeri' => 'Pengelola Galeri',
        'spmb' => 'Pengelola SPMB & Pengumuman',
        'akademik' => 'Pengelola Akademik',
        'kunjungan' => 'Pengelola Kunjungan',
        'kegiatan' => 'Pengelola Kegiatan',
        'lomba' => 'Pengelola Lomba',
        'reservasi' => 'Pengelola Reservasi & Sarana',
    ];

    /** Role yang boleh diberikan lewat Kelola Akun. Operator hanya satu (akun email sekolah), tidak bisa ditambah dari aplikasi. */
    public static function peranBisaDiberikan(): array
    {
        return array_diff_key(self::PERAN, ['operator' => true]);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'peran' => 'array',
            'aktif' => 'boolean',
        ];
    }

    public function adalahOperator(): bool
    {
        return in_array('operator', $this->peran ?? [], true);
    }

    /** Operator dianggap memiliki semua role. */
    public function punyaPeran(string ...$peran): bool
    {
        return $this->adalahOperator() || array_intersect($peran, $this->peran ?? []) !== [];
    }

    /** "Pengelola Galeri, Pengelola Kunjungan" untuk tampilan. */
    public function namaPeran(): string
    {
        return collect($this->peran ?? [])->map(fn ($p) => self::PERAN[$p] ?? $p)->implode(', ') ?: 'Belum ada role';
    }
}
