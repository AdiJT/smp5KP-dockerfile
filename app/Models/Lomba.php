<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lomba extends Model
{
    protected $table = 'lomba';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];

    protected $casts = ['deadline' => 'date'];

    public function pendaftaran() { return $this->hasMany(PendaftaranLomba::class); }
}
