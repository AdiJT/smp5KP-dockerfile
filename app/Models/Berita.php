<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tanggal' => 'date'];

    public function penulis() { return $this->belongsTo(User::class, 'user_id'); }
}
