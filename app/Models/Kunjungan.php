<?php

namespace App\Models;

use App\Models\Concerns\PunyaKodeUnik;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use PunyaKodeUnik;

    public const AWALAN_KODE = 'KJG';

    public const NAMA_LAYANAN = 'Kunjungan Tamu';

    public const JENIS = [
        'dinas' => 'Kunjungan dinas / instansi',
        'studi' => 'Studi banding / penelitian',
        'perpustakaan' => 'Kunjungan perpustakaan',
        'orang_tua' => 'Orang tua / wali murid',
        'lainnya' => 'Lainnya',
    ];

    protected $table = 'kunjungan';

    // Hanya kolom isian pengunjung. status, kode_unik, catatan, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['nama', 'instansi', 'no_hp', 'jenis_kunjungan', 'tanggal', 'keperluan', 'setuju_data'];

    protected $casts = ['tanggal' => 'date', 'jadwal_konfirmasi' => 'datetime', 'setuju_data' => 'boolean'];

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function namaJenis(): string
    {
        return self::JENIS[$this->jenis_kunjungan] ?? $this->jenis_kunjungan;
    }

    /** Data yang aman ditampilkan di halaman sukses dan Cek Status (tanpa nomor HP). */
    public function ringkasan(): array
    {
        return [
            'Jenis kunjungan' => $this->namaJenis(),
            'Tanggal diajukan' => $this->tanggal->translatedFormat('j F Y'),
            'Jadwal konfirmasi' => $this->jadwal_konfirmasi
                ? $this->jadwal_konfirmasi->translatedFormat('j F Y, H.i').' WITA'
                : 'Belum ditentukan',
        ];
    }
}
