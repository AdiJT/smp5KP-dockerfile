<?php

namespace App\Models;

use App\Models\Concerns\PunyaKodeUnik;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use PunyaKodeUnik;

    public const AWALAN_KODE = 'KJG';

    public const NAMA_LAYANAN = 'Kunjungan Tamu';

    /** Folder di disk 'local' (storage/app/private): tidak bisa dibuka lewat URL publik. */
    public const FOLDER_SURAT = 'surat-kunjungan';

    public const PENGINGAT_SURAT = 'Bawa surat resmi (asli) dari instansi Anda saat datang berkunjung ke sekolah.';

    public const JENIS = [
        'dinas' => 'Kunjungan dinas / instansi',
        'studi' => 'Studi banding / penelitian',
        'orang_tua' => 'Orang tua / wali murid',
        'lainnya' => 'Lainnya',
    ];

    /** Jenis yang sudah tidak ditawarkan di form, tetapi masih dikenali pada data lama. */
    public const JENIS_LAMA = ['perpustakaan' => 'Kunjungan perpustakaan'];

    protected $table = 'kunjungan';

    // Hanya kolom isian pengunjung. status, kode_unik, file surat, catatan, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['nama', 'instansi', 'no_hp', 'jenis_kunjungan', 'tanggal', 'keperluan', 'setuju_data'];

    protected $casts = ['tanggal' => 'date', 'jadwal_konfirmasi' => 'datetime', 'setuju_data' => 'boolean'];

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function namaJenis(): string
    {
        return self::JENIS[$this->jenis_kunjungan] ?? self::JENIS_LAMA[$this->jenis_kunjungan] ?? $this->jenis_kunjungan;
    }

    public function pengingat(): ?string
    {
        return self::PENGINGAT_SURAT;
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
