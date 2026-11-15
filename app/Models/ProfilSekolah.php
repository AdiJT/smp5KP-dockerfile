<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolah';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];
}
