<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];
}
