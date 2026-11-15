<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolah';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    /** Profil sekolah hanya satu baris. Belum ada baris = objek kosong (tidak menulis ke database). */
    public static function ambil(): self
    {
        return static::first() ?? new static(['nama_sekolah' => 'SMP Negeri 5 Kota Kupang']);
    }

    public function urlFoto(string $kolom): ?string
    {
        return $this->{$kolom} ? Storage::disk('public')->url($this->{$kolom}) : null;
    }

    /** Misi ditulis satu baris satu butir. */
    public function daftarMisi(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->misi))));
    }
}
