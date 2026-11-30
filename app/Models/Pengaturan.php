<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $primaryKey = 'kunci';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public static function ambil(string $kunci, string|int|null $bawaan = null): string|int|null
    {
        return static::find($kunci)?->nilai ?? $bawaan;
    }

    /** Batas lama peminjaman (hari) per jenis; diatur Operator, bawaan dari config smpn5.maks_hari_pinjam. */
    public static function maksHariPinjam(): array
    {
        $bawaan = config('smpn5.maks_hari_pinjam');

        return [
            'alat' => max(1, (int) static::ambil('maks_hari_alat', $bawaan['alat'])),
            'ruang' => max(1, (int) static::ambil('maks_hari_ruang', $bawaan['ruang'])),
        ];
    }

    public static function simpan(string $kunci, string|int $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
    }
}
