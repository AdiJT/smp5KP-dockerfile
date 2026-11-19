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

    public static function simpan(string $kunci, string|int $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
    }
}
