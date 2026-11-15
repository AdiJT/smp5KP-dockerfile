<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];

    protected $casts = ['terbit_at' => 'datetime', 'is_spmb' => 'boolean'];
}
