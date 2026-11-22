<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Foto penggeser otomatis di beranda (di atas Berita Terbaru), diatur operator. */
class SlideBeranda extends Model
{
    public const MAKS = 20;

    /** Cara foto mengisi bingkai 16:9: utuh (tidak dipotong, sisi diisi latar buram) atau dipotong dengan fokus pada satu bagian. */
    public const TAMPILAN = [
        'utuh' => 'Utuh (tidak dipotong)',
        'tengah' => 'Potong, fokus tengah',
        'atas' => 'Potong, fokus atas',
        'bawah' => 'Potong, fokus bawah',
        'kiri' => 'Potong, fokus kiri',
        'kanan' => 'Potong, fokus kanan',
    ];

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
