<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSpmb extends Model
{
    protected $table = 'jadwal_spmb';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public function spmb() { return $this->belongsTo(Spmb::class); }
}
