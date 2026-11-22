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

    protected $table = 'reservasi_sarana';

    // Hanya kolom isian pemohon. status, kode_unik, catatan, diverifikasi_oleh diisi lewat kode.
    protected $fillable = ['nama', 'jabatan', 'unit', 'no_hp', 'tanggal', 'tanggal_kembali', 'jam_mulai', 'jam_selesai', 'keperluan', 'setuju_data'];

    protected $casts = ['tanggal' => 'date', 'tanggal_kembali' => 'date', 'setuju_data' => 'boolean'];

    public function item()
    {
        return $this->hasMany(ReservasiItem::class, 'reservasi_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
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

    /** "07.30–10.00 WITA" (MySQL mengembalikan jam sebagai 07:30:00); null bila jam tidak diisi. */
    /**
     * Peminjaman disetujui yang jatuh tempo (tanggal kembali) dalam 2 hari ke depan atau terlewat sampai 7 hari.
     * shortcut: belum ada penanda "sudah dikembalikan", jadi yang lewat 7 hari hilang dari pengingat sendiri; tambah kolom bila perlu.
     */
    public function scopeJatuhTempo(Builder $q): Builder
    {
        return $q->where('status', 'disetujui')
            ->whereRaw('coalesce(tanggal_kembali, tanggal) between ? and ?', [today()->subDays(7)->toDateString(), today()->addDays(2)->toDateString()])
            ->orderByRaw('coalesce(tanggal_kembali, tanggal)');
    }

    public function tanggalJatuhTempo(): \Illuminate\Support\Carbon
    {
        return $this->tanggal_kembali ?? $this->tanggal;
    }

    /** Tautan WhatsApp berisi pesan pengingat siap kirim; admin yang menekan kirim (tidak ada pengiriman otomatis). */
    public function linkIngatkanWa(): string
    {
        $nomor = preg_replace('/^(\+?62|0)/', '62', preg_replace('/\D/', '', $this->no_hp));
        $pesan = "Yth. {$this->nama}, kami dari SMP Negeri 5 Kota Kupang mengingatkan bahwa peminjaman {$this->kode_unik} ({$this->namaSarana()}) "
            .'jatuh tempo pada '.$this->tanggalJatuhTempo()->translatedFormat('j F Y').'. Mohon dikembalikan tepat waktu. Terima kasih.';

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan);
    }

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
