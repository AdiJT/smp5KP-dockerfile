<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];
}
