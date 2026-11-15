<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservasiSarana extends Model
{
    protected $table = 'reservasi_sarana';

    // Hanya kolom isian pengunjung. status, kode_unik, catatan, juara, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['sarana_id', 'nama', 'unit', 'no_hp', 'tanggal', 'jam_mulai', 'jam_selesai', 'keperluan', 'setuju_data'];

    protected $casts = ['tanggal' => 'date', 'setuju_data' => 'boolean'];

    public function sarana() { return $this->belongsTo(Sarana::class); }

    public function verifikator() { return $this->belongsTo(User::class, 'diverifikasi_oleh'); }
}
