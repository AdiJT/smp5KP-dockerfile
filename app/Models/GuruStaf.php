<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruStaf extends Model
{
    protected $table = 'guru_staf';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];
}
