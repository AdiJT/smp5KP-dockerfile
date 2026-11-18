<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sarana extends Model
{
    protected $table = 'sarana';

    public const KATEGORI = ['ruang' => 'Ruang', 'alat' => 'Alat'];

    public const STATUS = ['tersedia' => 'Tersedia', 'perbaikan' => 'Dalam perbaikan'];

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    public function reservasi()
    {
        return $this->hasMany(ReservasiSarana::class);
    }
}
