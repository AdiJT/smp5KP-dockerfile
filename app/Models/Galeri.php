<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Galeri extends Model
{
    protected $table = 'galeri';

    // Fasilitas sekolah = kategori "Fasilitas" di galeri (sesuai ERD, tidak ada tabel terpisah).
    public const KATEGORI = ['Kegiatan', 'Fasilitas', 'Prestasi'];

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    public function fotoUrl(): string
    {
        return Storage::disk('public')->url($this->foto);
    }
}
