<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GuruStaf extends Model
{
    protected $table = 'guru_staf';

    public const KATEGORI = ['pimpinan' => 'Pimpinan', 'guru' => 'Guru', 'staf' => 'Staf'];

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    protected $casts = ['aktif' => 'boolean'];

    /** Urutan tampil publik: Pimpinan, Guru, Staf; lalu nomor urut; lalu nama. */
    public function scopeUrut(Builder $q): Builder
    {
        return $q->orderByRaw("case kategori when 'pimpinan' then 1 when 'guru' then 2 else 3 end")
            ->orderBy('urutan')->orderBy('nama_guru');
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    /** Huruf awal dua kata pertama, untuk pengganti foto. */
    public function inisial(): string
    {
        return Str::upper(Str::of($this->nama_guru)->explode(' ')->filter()->take(2)
            ->map(fn ($kata) => Str::substr($kata, 0, 1))->implode(''));
    }
}
