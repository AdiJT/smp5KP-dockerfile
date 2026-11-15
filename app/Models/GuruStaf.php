<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruStaf extends Model
{
    protected $table = 'guru_staf';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['aktif' => 'boolean'];
}
