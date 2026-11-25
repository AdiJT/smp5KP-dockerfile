<?php

namespace App\Support;

use App\Models\ReservasiSarana;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Berapa stok BARANG yang masih bisa dipinjam pada rentang tanggal tertentu.
 *
 * - Stok tidak disimpan sebagai angka yang dikurangi/ditambah; selalu dihitung dari pengajuan, jadi tidak bisa meleset:
 *   menunggu = tidak mengurangi; disetujui = mengurangi; ditolak, dihapus, atau sudah dikembalikan = stok kembali.
 * - Dihitung per hari: dua pengajuan yang tidak pernah bersamaan tidak dijumlahkan. Yang dipakai adalah hari terpadat.
 * - Disetujui yang lewat tanggal kembali tetapi belum ditandai "sudah dikembalikan" tetap mengurangi stok (barangnya
 *   masih di peminjam) sampai admin menandainya.
 * - Jam diabaikan. RUANG tidak dicek otomatis (stok selalu penuh): bentrok jadwal ruang diperiksa operator.
 */
class Ketersediaan
{
    /**
     * @param  Collection  $sarana  koleksi model Sarana
     * @param  int|null  $kecuali  id pengajuan yang diabaikan (saat memeriksa pengajuan itu sendiri)
     * @return Collection kunci = id sarana, nilai = ['stok' => int, 'terpakai' => int, 'tersisa' => int]
     */
    public static function hitung(Collection $sarana, $mulai, $akhir, ?int $kecuali = null): Collection
    {
        $mulai = Carbon::parse($mulai)->startOfDay();
        $akhir = Carbon::parse($akhir ?: $mulai)->startOfDay();
        $hariIni = today();
        $barang = $sarana->where('kategori', 'alat');

        $lain = ReservasiSarana::with('item')
            ->where('status', 'disetujui')->whereNull('dikembalikan_pada')
            ->when($kecuali, fn ($q, $id) => $q->whereKeyNot($id))
            ->whereDate('tanggal', '<=', $akhir->toDateString())
            ->whereHas('item', fn ($q) => $q->whereIn('sarana_id', $barang->pluck('id')))
            ->get()
            ->filter(fn ($r) => self::ujung($r, $hariIni) >= $mulai);

        // Pemakaian hanya naik pada awal sebuah pengajuan, jadi puncaknya pasti ada di awal rentang atau di awal pengajuan lain.
        $hari = $lain->map(fn ($r) => $r->tanggal->copy()->startOfDay()->max($mulai))->push($mulai)->unique(fn ($d) => $d->toDateString());

        return $sarana->mapWithKeys(function ($s) use ($lain, $hari, $hariIni) {
            if ($s->kategori !== 'alat') {
                return [$s->id => ['stok' => (int) $s->jumlah, 'terpakai' => 0, 'tersisa' => (int) $s->jumlah]];
            }
            $puncak = 0;
            foreach ($hari as $d) {
                $pakai = $lain
                    ->filter(fn ($r) => $r->tanggal->copy()->startOfDay() <= $d && self::ujung($r, $hariIni) >= $d)
                    ->flatMap->item->where('sarana_id', $s->id)->sum('jumlah');
                $puncak = max($puncak, $pakai);
            }

            return [$s->id => ['stok' => (int) $s->jumlah, 'terpakai' => (int) $puncak, 'tersisa' => max(0, (int) $s->jumlah - (int) $puncak)]];
        });
    }

    /** Hari terakhir barang dianggap masih di peminjam; yang terlambat dianggap masih dipakai sampai ditandai kembali. */
    private static function ujung(ReservasiSarana $r, Carbon $hariIni): Carbon
    {
        $selesai = ($r->tanggal_kembali ?? $r->tanggal)->copy()->startOfDay();

        return $selesai < $hariIni ? $hariIni->copy()->addYears(5) : $selesai;
    }
}
