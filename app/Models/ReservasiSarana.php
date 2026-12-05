<?php

namespace App\Models;

use App\Models\Concerns\PunyaKodeUnik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ReservasiSarana extends Model
{
    use PunyaKodeUnik;

    public const AWALAN_KODE = 'RSV';

    public const NAMA_LAYANAN = 'Peminjaman Sarana & Barang';

    public const ASAL = ['internal' => 'Internal sekolah', 'eksternal' => 'Umum / eksternal'];

    protected $table = 'reservasi_sarana';

    // Hanya kolom isian pemohon. status, kode_unik, catatan, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['nama', 'asal_peminjam', 'jabatan', 'unit', 'no_hp', 'tanggal', 'tanggal_kembali', 'jam_mulai', 'jam_selesai', 'keperluan', 'setuju_data'];

    protected $casts = ['tanggal' => 'date', 'tanggal_kembali' => 'date', 'dikembalikan_pada' => 'datetime', 'surat_diparaf_pada' => 'datetime', 'setuju_data' => 'boolean'];

    public function item()
    {
        return $this->hasMany(ReservasiItem::class, 'reservasi_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /**
     * Peminjaman hanya boleh dihapus bila ditolak atau sudah dikembalikan. Yang masih menunggu, atau disetujui tetapi
     * belum dikembalikan, tidak bisa dihapus (barangnya masih dipinjam); batalkan dulu dengan mengubahnya menjadi ditolak.
     */
    public function bisaDihapusOleh($user): bool
    {
        return $this->status === 'ditolak' || ($this->status === 'disetujui' && $this->dikembalikan_pada !== null);
    }

    /** Hari terakhir paraf surat boleh dikonfirmasi: tanggal pinjam (H). Mulai H+1 batal otomatis. */
    public function batasParaf(): \Illuminate\Support\Carbon
    {
        return $this->tanggal->copy();
    }

    public function lewatBatasParaf(): bool
    {
        return today()->gt($this->batasParaf());
    }

    /**
     * Batalkan peminjaman disetujui yang parafnya tidak dikonfirmasi sampai akhir tanggal pinjam: mulai H+1 statusnya jadi ditolak
     * sehingga stok dan jadwal ruang kembali. Dipanggil dari middleware web (tanpa cron).
     * shortcut: baru berjalan saat ada yang membuka situs; pakai scheduler bila status harus berubah tepat tengah malam.
     */
    public static function batalkanTanpaParaf(): void
    {
        $lewat = static::where('status', 'disetujui')->whereNull('surat_diparaf_pada')->whereNull('dikembalikan_pada')
            ->whereDate('tanggal', '<', today()->toDateString())->get();

        foreach ($lewat as $r) {
            $catatan = 'Dibatalkan otomatis: paraf surat peminjaman tidak dikonfirmasi sampai '.$r->batasParaf()->translatedFormat('j F Y').'.';
            // Syarat diulang di UPDATE supaya dua permintaan bersamaan tidak membatalkan (dan mencatat) dua kali.
            $berubah = static::whereKey($r->id)->where('status', 'disetujui')->whereNull('surat_diparaf_pada')
                ->update(['status' => 'ditolak', 'catatan_admin' => $catatan]);
            if ($berubah) {
                RiwayatPeminjaman::perbarui($r->refresh(), 'dibatalkan');
                LogAktivitas::catat('verifikasi', 'Reservasi', $r->kode_unik, 'status', peran: 'sistem', namaAkun: 'Sistem');
            }
        }
    }

    public function pengingat(): ?string
    {
        if ($this->status === 'ditolak' || $this->surat_diparaf_pada || $this->dikembalikan_pada) {
            return null;
        }

        return 'Cetak surat peminjaman, minta paraf, lalu tunjukkan ke pengelola paling lambat '.$this->batasParaf()->translatedFormat('l, j F Y')
            .' (hari peminjaman). Tanpa konfirmasi paraf, peminjaman yang disetujui batal otomatis.';
    }

    /** Verifikasi pemilik untuk membuka surat: 4 digit terakhir nomor WhatsApp yang didaftarkan. */
    public function cocokHp(string $empatDigit): bool
    {
        return hash_equals(substr($this->no_hp, -4), $empatDigit);
    }

    /** Isi kalender publik: hanya yang disetujui, mulai hari ini. */
    public function scopeKalender(Builder $q): Builder
    {
        return $q->where('status', 'disetujui')->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')->orderBy('jam_mulai');
    }

    /**
     * Peminjaman disetujui yang belum dikembalikan dan jatuh tempo (tanggal kembali) dalam 2 hari ke depan
     * atau sudah terlewat. Yang terlambat terus tampil sampai admin menandai "sudah dikembalikan".
     */
    public function scopeJatuhTempo(Builder $q): Builder
    {
        return $q->where('status', 'disetujui')->whereNull('dikembalikan_pada')
            ->whereRaw('coalesce(tanggal_kembali, tanggal) <= ?', [today()->addDays(2)->toDateString()])
            ->orderByRaw('coalesce(tanggal_kembali, tanggal)');
    }

    public function tanggalJatuhTempo(): \Illuminate\Support\Carbon
    {
        return $this->tanggal_kembali ?? $this->tanggal;
    }

    /**
     * Tautan WhatsApp (wa.me) ke nomor yang didaftarkan pemohon, dengan pesan pengingat pengembalian siap kirim.
     * Operator/pengelola yang menekan tombolnya dan mengirim sendiri; sistem tidak mengirim apa pun.
     */
    public function urlPengingatWa(): string
    {
        $nomor = '62'.substr(preg_replace('/\D/', '', (string) $this->no_hp), 1); // 08xx -> 628xx
        $pesan = 'Halo '.$this->nama.', kami dari SMP Negeri 5 Kota Kupang mengingatkan bahwa peminjaman '.$this->kode_unik.' ('.$this->namaSarana().') jatuh tempo pada '
            .$this->tanggalJatuhTempo()->translatedFormat('l, j F Y').'. Mohon dikembalikan tepat waktu. Terima kasih.';

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan);
    }

    /** "07.30–10.00 WITA" (MySQL mengembalikan jam sebagai 07:30:00); null bila jam tidak diisi. */
    public function waktu(): ?string
    {
        if (! $this->jam_mulai || ! $this->jam_selesai) {
            return null;
        }
        $jam = fn ($t) => str_replace(':', '.', substr($t, 0, 5));

        return $jam($this->jam_mulai).'–'.$jam($this->jam_selesai).' WITA';
    }

    /** "Proyektor (2), Aula Serbaguna" untuk daftar dan ringkasan. */
    public function namaSarana(): string
    {
        $this->loadMissing('item.sarana');

        return $this->item->map(fn ($i) => $i->sarana->nama_sarana.($i->jumlah > 1 ? ' ('.$i->jumlah.')' : ''))->implode(', ');
    }

    /** Rentang pinjam "20 Nov 2026 – 22 Nov 2026" atau satu tanggal bila kembali di hari yang sama. */
    public function rentang(): string
    {
        $mulai = $this->tanggal->translatedFormat('j F Y');

        return $this->tanggal_kembali && ! $this->tanggal_kembali->isSameDay($this->tanggal)
            ? $mulai.' – '.$this->tanggal_kembali->translatedFormat('j F Y')
            : $mulai;
    }

    /** Data yang aman ditampilkan di halaman sukses dan Cek Status (tanpa nomor HP). */
    public function ringkasan(): array
    {
        return array_filter([
            'Sarana / Barang' => $this->namaSarana(),
            'Tanggal pinjam' => $this->tanggal->translatedFormat('l, j F Y'),
            'Tanggal kembali' => $this->tanggal_kembali?->translatedFormat('l, j F Y'),
            'Waktu' => $this->waktu(),
        ]);
    }
}
