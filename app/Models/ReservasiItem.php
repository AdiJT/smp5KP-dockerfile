<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Satu baris sarana/barang beserta jumlahnya dalam satu pengajuan peminjaman. */
class ReservasiItem extends Model
{
    protected $table = 'reservasi_item';

    public $timestamps = false;

    protected $fillable = ['reservasi_id', 'sarana_id', 'jumlah'];

    public function reservasi()
    {
        return $this->belongsTo(ReservasiSarana::class, 'reservasi_id');
    }

    public function sarana()
    {
        return $this->belongsTo(Sarana::class);
    }
}
