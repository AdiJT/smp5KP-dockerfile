<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['tanggal' => 'date'];

    public function pendaftaran()
    {
        return $this->hasMany(PendaftaranKegiatan::class);
    }

    /** Tambahkan kolom `terisi` = jumlah peserta yang sudah dikonfirmasi (dasar hitungan kuota). */
    public function scopeDenganTerisi(Builder $q): Builder
    {
        return $q->withCount(['pendaftaran as terisi' => fn ($p) => $p->where('status', 'dikonfirmasi')]);
    }

    public function scopeMendatang(Builder $q): Builder
    {
        return $q->whereDate('tanggal', '>=', today())->orderBy('tanggal')->orderBy('jam_mulai');
    }

    public function jumlahTerisi(): int
    {
        return $this->terisi ?? $this->pendaftaran()->where('status', 'dikonfirmasi')->count();
    }

    public function penuh(): bool
    {
        return $this->jumlahTerisi() >= $this->kuota;
    }

    /** "08.00–12.00 WITA", "08.00 WITA", atau null. */
    public function waktu(): ?string
    {
        if (! $this->jam_mulai) {
            return null;
        }
        $jam = fn ($t) => str_replace(':', '.', substr($t, 0, 5));

        return $jam($this->jam_mulai).($this->jam_selesai ? '–'.$jam($this->jam_selesai) : '').' WITA';
    }
}
