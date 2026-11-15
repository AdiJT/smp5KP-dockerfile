<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Spmb extends Model
{
    protected $table = 'spmb';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    public function jadwal() { return $this->hasMany(JadwalSpmb::class)->orderBy('tanggal_mulai'); }
}
