<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    // Aman karena data selalu lewat Form Request (validated()), bukan request mentah.
    protected $guarded = [];

    protected $casts = ['tanggal_kunjungan' => 'date', 'jadwal_konfirmasi' => 'datetime', 'setuju_data_pribadi' => 'boolean'];
}
