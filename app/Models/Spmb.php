<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Spmb extends Model
{
    protected $table = 'spmb';

    public const STATUS = ['segera' => 'Segera dibuka', 'dibuka' => 'Pendaftaran dibuka', 'ditutup' => 'Pendaftaran ditutup'];

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    public function jadwal()
    {
        return $this->hasMany(JadwalSpmb::class)->orderBy('tanggal_mulai');
    }

    public function namaStatus(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    /** Persyaratan ditulis satu baris satu syarat. */
    public function daftarSyarat(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->persyaratan))));
    }
}
