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

    public const JUDUL_BERANDA_BAWAAN = 'Belajar, Berkarya, dan Berprestasi di SMPN 5 Kupang';

    public const TEKS_BERANDA_BAWAAN = 'Informasi sekolah, prestasi siswa, dan layanan administrasi dalam satu tempat.';

    /** Judul dan kalimat beranda; kosong di admin = kembali ke teks bawaan. */
    public function judulBeranda(): string
    {
        return filled($this->judul_beranda) ? $this->judul_beranda : self::JUDUL_BERANDA_BAWAAN;
    }

    public function teksBeranda(): string
    {
        return filled($this->teks_beranda) ? $this->teks_beranda : self::TEKS_BERANDA_BAWAAN;
    }

    /** Misi ditulis satu baris satu butir. */
    public function daftarMisi(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->misi))));
    }
}
