<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumen';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];
}
