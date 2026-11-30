<?php

namespace App\Support;

use App\Models\ReservasiSarana;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Jadwal RUANG yang sudah dipakai: pengajuan DISETUJUI yang belum ditandai dikembalikan.
 * Dua pengajuan bentrok bila rentang tanggalnya beririsan DAN jam pemakaiannya beririsan.
 * Jam kosong (data lama) dianggap seharian. Pengajuan yang masih menunggu tidak memblokir.
 */
class JadwalRuang
{
    /** Pengajuan disetujui untuk ruang ini yang beririsan dengan tanggal dan jam yang diminta. */
    public static function bentrok(int $saranaId, $mulai, $akhir, ?string $jamMulai, ?string $jamSelesai, ?int $kecuali = null): Collection
    {
        $mulai = Carbon::parse($mulai)->toDateString();
        $akhir = Carbon::parse($akhir ?: $mulai)->toDateString();

        return self::disetujui($saranaId)
            ->when($kecuali, fn ($q, $id) => $q->whereKeyNot($id))
            ->whereDate('tanggal', '<=', $akhir)
            ->whereRaw('coalesce(tanggal_kembali, tanggal) >= ?', [$mulai])
            ->get()
            ->filter(fn ($r) => self::jamBeririsan($jamMulai, $jamSelesai, $r->jam_mulai, $r->jam_selesai))
            ->values();
    }

    /** Jadwal terpakai yang akan datang (atau sedang berjalan) untuk ditampilkan; tanpa nama atau keperluan pemohon. */
    public static function mendatang(int $saranaId): Collection
    {
        return self::disetujui($saranaId)
            ->whereRaw('coalesce(tanggal_kembali, tanggal) >= ?', [today()->toDateString()])
            ->orderBy('tanggal')->orderBy('jam_mulai')->get()
            ->map(fn ($r) => [
                'mulai' => $r->tanggal->toDateString(),
                'akhir' => ($r->tanggal_kembali ?? $r->tanggal)->toDateString(),
                'jam_mulai' => $r->jam_mulai ? substr($r->jam_mulai, 0, 5) : null,
                'jam_selesai' => $r->jam_selesai ? substr($r->jam_selesai, 0, 5) : null,
                'label' => self::label($r),
            ]);
    }

    public static function label(ReservasiSarana $r): string
    {
        return $r->rentang().', '.($r->waktu() ?? 'seharian');
    }

    private static function disetujui(int $saranaId)
    {
        return ReservasiSarana::where('status', 'disetujui')->whereNull('dikembalikan_pada')
            ->whereHas('item', fn ($q) => $q->where('sarana_id', $saranaId));
    }

    private static function jamBeririsan(?string $m1, ?string $s1, ?string $m2, ?string $s2): bool
    {
        $menit = fn (?string $t, int $bawaan) => $t ? ((int) substr($t, 0, 2)) * 60 + (int) substr($t, 3, 2) : $bawaan;

        return $menit($m1, 0) < $menit($s2, 1440) && $menit($m2, 0) < $menit($s1, 1440);
    }
}
