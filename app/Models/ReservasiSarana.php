<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservasiSarana extends Model
{
    protected $table = 'reservasi_sarana';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];

    protected $casts = ['tanggal' => 'date', 'setuju_data_pribadi' => 'boolean'];

    public function sarana() { return $this->belongsTo(Sarana::class); }
}
