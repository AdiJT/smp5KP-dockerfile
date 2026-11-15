<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dokumen extends Model
{
    protected $table = 'dokumen';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    public function adalahFile(): bool
    {
        return $this->tipe === 'file';
    }

    /** Alamat untuk pengunjung: URL berkas di disk public, atau alamat tautan luar. */
    public function alamat(): string
    {
        return $this->adalahFile() ? Storage::disk('public')->url($this->file_url) : $this->file_url;
    }

    public function ekstensi(): string
    {
        return strtoupper(pathinfo($this->file_url, PATHINFO_EXTENSION));
    }

    public function ukuran(): ?string
    {
        if (! $this->adalahFile() || ! Storage::disk('public')->exists($this->file_url)) {
            return null;
        }
        $byte = Storage::disk('public')->size($this->file_url);

        return $byte >= 1048576 ? number_format($byte / 1048576, 1, ',', '').' MB' : max(1, round($byte / 1024)).' KB';
    }
}
