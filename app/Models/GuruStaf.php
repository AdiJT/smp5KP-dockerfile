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

    /** Nama dibandingkan tanpa beda huruf besar/kecil dan spasi berlebih. */
    public static function normalisasiNama(?string $nama): string
    {
        return Str::lower(trim(preg_replace('/\s+/', ' ', (string) $nama)));
    }

    /** Id data yang ganda: nama sama (setelah dinormalisasi) atau NIP sama. */
    public static function idGanda(): array
    {
        // Array biasa (bukan koleksi Eloquent) agar groupBy/merge tidak bergantung pada kunci model.
        $semua = static::select('id', 'nama_guru', 'nip')->get()->map(fn ($g) => ['id' => $g->id, 'nama' => static::normalisasiNama($g->nama_guru), 'nip' => trim((string) $g->nip)])->toBase();

        $ganda = [];
        foreach (['nama', 'nip'] as $kolom) {
            $kelompok = $semua->filter(fn ($g) => $g[$kolom] !== '')->groupBy($kolom);
            foreach ($kelompok as $grup) {
                if ($grup->count() > 1) {
                    array_push($ganda, ...$grup->pluck('id')->all());
                }
            }
        }

        return array_values(array_unique($ganda));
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
