<?php

namespace App\Support;

use App\Models\ReservasiSarana;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Berapa stok barang (atau ruang) yang masih bisa dipinjam pada rentang tanggal dan jam tertentu.
 *
 * - Hanya pengajuan DISETUJUI yang belum dikembalikan yang mengurangi stok. Yang masih menunggu tidak dihitung.
 * - Dihitung per hari: dua pengajuan yang tidak pernah bersamaan tidak dijumlahkan. Yang dipakai adalah hari terpadat.
 * - Jam beririsan bila kedua pengajuan mengisi jam dan rentangnya bertumpuk; bila salah satu tanpa jam, dianggap seharian.
 * - Ruang punya stok 1, jadi aturan yang sama menjadi pemeriksaan bentrok jadwal.
 */
class Ketersediaan
{
    /**
     * @param  Collection  $sarana  koleksi model Sarana
     * @param  int|null  $kecuali  id pengajuan yang diabaikan (saat memeriksa pengajuan itu sendiri)
     * @return Collection kunci = id sarana, nilai = ['stok' => int, 'terpakai' => int, 'tersisa' => int]
     */
    public static function hitung(Collection $sarana, $mulai, $akhir, ?string $jamMulai = null, ?string $jamSelesai = null, ?int $kecuali = null): Collection
    {
        $mulai = Carbon::parse($mulai)->startOfDay();
        $akhir = Carbon::parse($akhir ?: $mulai)->startOfDay();

        $lain = ReservasiSarana::with('item')
            ->where('status', 'disetujui')->whereNull('dikembalikan_pada')
            ->when($kecuali, fn ($q, $id) => $q->whereKeyNot($id))
            ->whereDate('tanggal', '<=', $akhir->toDateString())
            ->whereRaw('coalesce(tanggal_kembali, tanggal) >= ?', [$mulai->toDateString()])
            ->whereHas('item', fn ($q) => $q->whereIn('sarana_id', $sarana->pluck('id')))
            ->get()
            ->filter(fn ($r) => self::jamBeririsan($jamMulai, $jamSelesai, $r->jam_mulai, $r->jam_selesai));

        // Pemakaian hanya naik pada awal sebuah pengajuan, jadi puncaknya pasti ada di awal rentang atau di awal pengajuan lain.
        $hari = $lain->map(fn ($r) => $r->tanggal->copy()->startOfDay()->max($mulai))->push($mulai)->unique(fn ($d) => $d->toDateString());

        return $sarana->mapWithKeys(function ($s) use ($lain, $hari) {
            $puncak = 0;
            foreach ($hari as $d) {
                $pakai = $lain
                    ->filter(fn ($r) => $r->tanggal->copy()->startOfDay() <= $d && ($r->tanggal_kembali ?? $r->tanggal)->copy()->startOfDay() >= $d)
                    ->flatMap->item->where('sarana_id', $s->id)->sum('jumlah');
                $puncak = max($puncak, $pakai);
            }

            return [$s->id => ['stok' => (int) $s->jumlah, 'terpakai' => (int) $puncak, 'tersisa' => max(0, (int) $s->jumlah - (int) $puncak)]];
        });
    }

    private static function jamBeririsan(?string $a1, ?string $a2, ?string $b1, ?string $b2): bool
    {
        if (! $a1 || ! $a2 || ! $b1 || ! $b2) {
            return true;
        }
        [$a1, $a2, $b1, $b2] = array_map(fn ($t) => substr($t, 0, 5), [$a1, $a2, $b1, $b2]);

        return $a1 < $b2 && $b1 < $a2;
    }
}
