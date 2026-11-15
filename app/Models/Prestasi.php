<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];
}
