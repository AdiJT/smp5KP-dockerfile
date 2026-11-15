<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];
}
