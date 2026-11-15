<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lomba extends Model
{
    protected $table = 'lomba';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tanggal_buka' => 'date', 'deadline' => 'date'];

    public function pendaftaran() { return $this->hasMany(PendaftaranLomba::class); }
}
