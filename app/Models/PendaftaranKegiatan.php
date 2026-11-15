<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranKegiatan extends Model
{
    protected $table = 'pendaftaran_kegiatan';

    // Hanya kolom isian pengunjung. status, kode_unik, catatan, juara, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['kegiatan_id', 'nama', 'asal_instansi', 'no_hp', 'setuju_data'];

    protected $casts = ['setuju_data' => 'boolean'];

    public function kegiatan() { return $this->belongsTo(Kegiatan::class); }

    public function verifikator() { return $this->belongsTo(User::class, 'diverifikasi_oleh'); }
}
