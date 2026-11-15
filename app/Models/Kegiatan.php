<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tanggal' => 'date'];

    public function pendaftaran() { return $this->hasMany(PendaftaranKegiatan::class); }
}
