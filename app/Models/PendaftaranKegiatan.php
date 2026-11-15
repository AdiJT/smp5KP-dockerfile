<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranKegiatan extends Model
{
    protected $table = 'pendaftaran_kegiatan';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];

    protected $casts = ['setuju_data_pribadi' => 'boolean'];

    public function kegiatan() { return $this->belongsTo(Kegiatan::class); }
}
