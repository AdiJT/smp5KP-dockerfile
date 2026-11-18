<?php

namespace App\Models;

use App\Models\Concerns\PunyaKodeUnik;
use Illuminate\Database\Eloquent\Model;

class PendaftaranKegiatan extends Model
{
    use PunyaKodeUnik;

    public const AWALAN_KODE = 'KGT';

    public const NAMA_LAYANAN = 'Pendaftaran Kegiatan';

    protected $table = 'pendaftaran_kegiatan';

    // Hanya kolom isian pengunjung. status, kode_unik, catatan, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['kegiatan_id', 'nama', 'asal_instansi', 'no_hp', 'setuju_data'];

    protected $casts = ['setuju_data' => 'boolean'];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /** Data yang aman ditampilkan di halaman sukses dan Cek Status (tanpa nomor HP). */
    public function ringkasan(): array
    {
        $k = $this->kegiatan;

        return array_filter([
            'Kegiatan' => $k->nama_kegiatan,
            'Tanggal' => $k->tanggal->translatedFormat('l, j F Y'),
            'Waktu' => $k->waktu(),
            'Lokasi' => $k->lokasi,
        ]);
    }
}
