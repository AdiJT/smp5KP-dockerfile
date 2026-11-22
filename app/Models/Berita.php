<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    protected $table = 'berita';

    public const KATEGORI = ['Kegiatan', 'Prestasi', 'Pengumuman', 'Mading Siswa'];

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tanggal' => 'date', 'sorotan' => 'boolean', 'tampil_galeri' => 'boolean'];

    public function penulis()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeTerbit(Builder $q): Builder
    {
        return $q->where('status', 'terbit')->latest('tanggal')->latest('id');
    }

    public function gambarUrl(): ?string
    {
        return $this->gambar ? Storage::disk('public')->url($this->gambar) : null;
    }

    /**
     * Isi berita berupa teks biasa; baris kosong = paragraf baru.
     * shortcut: tanpa editor kaya (tebal/daftar), upgrade jika sekolah memintanya.
     */
    public function paragraf(): array
    {
        return preg_split('/\R{2,}/', trim($this->isi));
    }
}
