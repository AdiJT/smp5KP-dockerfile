<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];
}
