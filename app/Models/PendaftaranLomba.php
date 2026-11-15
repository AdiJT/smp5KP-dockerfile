<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranLomba extends Model
{
    protected $table = 'pendaftaran_lomba';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];

    protected $casts = ['setuju_data_pribadi' => 'boolean'];

    public function lomba() { return $this->belongsTo(Lomba::class); }
}
