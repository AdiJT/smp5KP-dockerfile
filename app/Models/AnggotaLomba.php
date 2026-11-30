<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Anggota tim pada pendaftaran lomba (selain ketua/pendaftar). Data pribadi: hanya tampil di admin. */
class AnggotaLomba extends Model
{
    protected $table = 'anggota_lomba';

    protected $fillable = ['nama', 'kelas'];

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranLomba::class, 'pendaftaran_lomba_id');
    }
}
