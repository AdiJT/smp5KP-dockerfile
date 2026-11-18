<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Lomba extends Model
{
    protected $table = 'lomba';

    public const KATEGORI = ['akademik' => 'Akademik', 'non-akademik' => 'Non-akademik'];

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tanggal_buka' => 'date', 'deadline' => 'date'];

    public function pendaftaran()
    {
        return $this->hasMany(PendaftaranLomba::class);
    }

    /** Lomba yang pendaftarannya sedang dibuka hari ini. */
    public function scopeDibuka(Builder $q): Builder
    {
        return $q->whereDate('deadline', '>=', today())
            ->where(fn ($w) => $w->whereNull('tanggal_buka')->orWhereDate('tanggal_buka', '<=', today()))
            ->orderBy('deadline');
    }

    /** Pendaftar yang dihitung untuk kuota: semua kecuali yang ditolak. */
    public function jumlahPendaftar(): int
    {
        return $this->pendaftaran()->where('status', '!=', 'ditolak')->count();
    }

    public function penuh(): bool
    {
        return $this->kuota !== null && $this->jumlahPendaftar() >= $this->kuota;
    }

    public function namaKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? $this->kategori;
    }
}
