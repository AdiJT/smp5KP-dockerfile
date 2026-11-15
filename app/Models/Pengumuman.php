<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tampil_sampai' => 'date', 'aktif' => 'boolean'];

    /**
     * Banner yang tampil di situs: pengumuman terbaru yang aktif dan belum kedaluwarsa.
     * shortcut: dari CMS hanya satu banner yang dikelola; upgrade jika sekolah butuh beberapa banner bergantian.
     */
    public static function banner(): ?self
    {
        return static::where('aktif', true)
            ->where(fn ($q) => $q->whereNull('tampil_sampai')->orWhereDate('tampil_sampai', '>=', today()))
            ->latest('id')->first();
    }
}
