<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Foto penggeser otomatis di beranda (di atas Berita Terbaru), diatur operator. */
class SlideBeranda extends Model
{
    public const MAKS = 20;

    /** Tulisan di atas slide; operator bisa mengubahnya atau mengosongkannya (disembunyikan). Disimpan di tabel pengaturan. */
    public const JUDUL_BAWAAN = 'Nikmati penjelajahan anda!';

    protected $table = 'slide_beranda';

    // Hanya diisi dari controller admin setelah validasi.
    protected $guarded = [];

    public function fotoUrl(): string
    {
        return Storage::disk('public')->url($this->foto);
    }

    public function scopeBerurutan($q)
    {
        return $q->orderBy('urutan')->orderBy('id');
    }
}
