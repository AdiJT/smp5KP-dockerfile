<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    // Hanya kolom isian pengunjung. status, kode_unik, catatan, juara, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['nama', 'instansi', 'no_hp', 'jenis_kunjungan', 'tanggal', 'keperluan', 'setuju_data'];

    protected $casts = ['tanggal' => 'date', 'jadwal_konfirmasi' => 'datetime', 'setuju_data' => 'boolean'];

    public function verifikator() { return $this->belongsTo(User::class, 'diverifikasi_oleh'); }
}
