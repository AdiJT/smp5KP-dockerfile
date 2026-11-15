<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait MenyimpanFoto
{
    /**
     * Simpan upload ke disk public dengan nama acak, hapus file lama jika diganti.
     * Mengembalikan path baru, atau null jika tidak ada file yang diunggah.
     */
    protected function simpanFoto(Request $request, string $kolom, string $folder, ?string $lama = null): ?string
    {
        if (! $request->hasFile($kolom)) {
            return null;
        }
        if ($lama) {
            Storage::disk('public')->delete($lama);
        }

        return $request->file($kolom)->store($folder, 'public');
    }
}
