<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];

    protected $casts = ['waktu_mulai' => 'datetime'];

    public function pendaftaran() { return $this->hasMany(PendaftaranKegiatan::class); }
}
