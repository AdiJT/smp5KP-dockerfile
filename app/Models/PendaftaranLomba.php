<?php

namespace App\Models;

use App\Models\Concerns\PunyaKodeUnik;
use Illuminate\Database\Eloquent\Model;

class PendaftaranLomba extends Model
{
    use PunyaKodeUnik;

    public const AWALAN_KODE = 'LMB';

    public const NAMA_LAYANAN = 'Pendaftaran Lomba';

    /** Folder di disk 'local' (storage/app/private): tidak bisa dibuka lewat URL publik. */
    public const FOLDER_KARYA = 'karya-lomba';

    protected $table = 'pendaftaran_lomba';

    // Hanya kolom isian pengunjung. status, kode_unik, file, catatan, juara, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['lomba_id', 'jenis_peserta', 'nama_tim', 'nama', 'asal_instansi', 'kelas', 'no_hp', 'judul_karya', 'setuju_data'];

    protected $casts = ['setuju_data' => 'boolean'];

    public function lomba()
    {
        return $this->belongsTo(Lomba::class);
    }

    public function anggota()
    {
        return $this->hasMany(AnggotaLomba::class, 'pendaftaran_lomba_id')->orderBy('id');
    }

    public function adalahTim(): bool
    {
        return $this->jenis_peserta === 'tim';
    }

    /** "Tim Garuda (4 orang)" untuk daftar; peserta tunggal = namanya. Anggota termasuk ketua. */
    public function labelPeserta(): string
    {
        if (! $this->adalahTim()) {
            return $this->nama;
        }
        $tim = preg_match('/^tim(\s|$)/i', $this->nama_tim) ? $this->nama_tim : 'Tim '.$this->nama_tim; // "Tim Garuda", bukan "Tim Tim Garuda"

        return $tim.' ('.($this->anggota->count() + 1).' orang)';
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /** Data yang aman ditampilkan di halaman sukses dan Cek Status (tanpa nomor HP). */
    public function ringkasan(): array
    {
        return array_filter([
            'Lomba' => $this->lomba->nama_lomba,
            'Peserta' => $this->adalahTim() ? $this->labelPeserta() : null,
            'Kelas' => $this->adalahTim() ? null : $this->kelas,
            'Judul karya' => $this->judul_karya,
            'Batas pendaftaran' => $this->lomba->deadline->translatedFormat('j F Y'),
            'Juara' => $this->juara,
        ]);
    }

    public function catatan(): ?string
    {
        return $this->catatan_panitia;
    }

    /** Verifikasi pemilik untuk unggah ulang: 4 digit terakhir nomor WhatsApp yang didaftarkan. */
    public function cocokHp(string $empatDigit): bool
    {
        return hash_equals(substr($this->no_hp, -4), $empatDigit);
    }
}
