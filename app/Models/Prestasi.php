<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Prestasi extends Model
{
    protected $table = 'prestasi';

    public const TINGKAT = ['kecamatan' => 'Kecamatan', 'kota' => 'Kota', 'provinsi' => 'Provinsi', 'nasional' => 'Nasional'];

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tampil_galeri' => 'boolean'];

    public function scopeTerbaru(Builder $q): Builder
    {
        return $q->orderByDesc('tahun')->orderByDesc('id');
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    public function namaTingkat(): string
    {
        return self::TINGKAT[$this->tingkat] ?? $this->tingkat;
    }
}
