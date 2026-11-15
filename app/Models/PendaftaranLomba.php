<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranLomba extends Model
{
    protected $table = 'pendaftaran_lomba';

    // Hanya kolom isian pengunjung. status, kode_unik, catatan, juara, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['lomba_id', 'nama', 'asal_instansi', 'no_hp', 'judul_karya', 'setuju_data'];

    protected $casts = ['setuju_data' => 'boolean'];

    public function lomba() { return $this->belongsTo(Lomba::class); }

    public function verifikator() { return $this->belongsTo(User::class, 'diverifikasi_oleh'); }
}
