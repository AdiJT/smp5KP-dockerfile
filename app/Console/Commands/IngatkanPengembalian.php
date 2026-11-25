<?php

namespace App\Console\Commands;

use App\Mail\PengingatPengembalian;
use App\Models\ReservasiSarana;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class IngatkanPengembalian extends Command
{
    protected $signature = 'reservasi:ingatkan';

    protected $description = 'Kirim email pengingat H-3 pengembalian sarana/barang (sekali per pengajuan)';

    public function handle(): int
    {
        // "<= H+3" (bukan "= H+3") agar pengajuan yang terlewat saat penjadwal tidak jalan tetap diingatkan.
        $daftar = ReservasiSarana::with('item.sarana')
            ->where('status', 'disetujui')->whereNull('dikembalikan_pada')->whereNull('diingatkan_pada')
            ->whereNotNull('email')
            ->whereRaw('date(coalesce(tanggal_kembali, tanggal)) <= ?', [today()->addDays(3)->toDateString()])
            ->get();

        $terkirim = 0;
        foreach ($daftar as $r) {
            try {
                Mail::to($r->email)->send(new PengingatPengembalian($r));
            } catch (\Throwable $e) {
                $this->error("{$r->kode_unik}: gagal kirim ({$e->getMessage()})");

                continue; // dicoba lagi besok
            }
            $r->forceFill(['diingatkan_pada' => now()])->saveQuietly();
            $terkirim++;
        }
        $this->info("Email pengingat terkirim: {$terkirim}");

        return self::SUCCESS;
    }
}
