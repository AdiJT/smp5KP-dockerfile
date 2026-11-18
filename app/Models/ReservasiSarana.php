<?php

namespace App\Models;

use App\Models\Concerns\PunyaKodeUnik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ReservasiSarana extends Model
{
    use PunyaKodeUnik;

    public const AWALAN_KODE = 'RSV';

    public const NAMA_LAYANAN = 'Reservasi Sarana';

    protected $table = 'reservasi_sarana';

    // Hanya kolom isian pemohon. status, kode_unik, catatan, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['sarana_id', 'nama', 'unit', 'no_hp', 'tanggal', 'jam_mulai', 'jam_selesai', 'keperluan', 'setuju_data'];

    protected $casts = ['tanggal' => 'date', 'setuju_data' => 'boolean'];

    public function sarana()
    {
        return $this->belongsTo(Sarana::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /** Isi kalender publik: hanya yang disetujui, mulai hari ini. */
    public function scopeKalender(Builder $q): Builder
    {
        return $q->where('status', 'disetujui')->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')->orderBy('jam_mulai');
    }

    /** "07.30–10.00 WITA" (MySQL mengembalikan jam sebagai 07:30:00). */
    public function waktu(): string
    {
        $jam = fn ($t) => str_replace(':', '.', substr($t, 0, 5));

        return $jam($this->jam_mulai).'–'.$jam($this->jam_selesai).' WITA';
    }

    /** Data yang aman ditampilkan di halaman sukses dan Cek Status (tanpa nomor HP). */
    public function ringkasan(): array
    {
        return [
            'Sarana' => $this->sarana->nama_sarana,
            'Tanggal' => $this->tanggal->translatedFormat('l, j F Y'),
            'Waktu' => $this->waktu(),
        ];
    }
}
