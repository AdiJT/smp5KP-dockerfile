<?php

namespace App\Models;

use App\Support\Xlsx;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Arsip peminjaman yang disetujui. Diisi saat admin menyetujui, diperbarui saat ditandai dikembalikan atau dibatalkan,
 * dan TIDAK ikut terhapus bila pengajuannya dihapus. Setiap perubahan menulis ulang berkas spreadsheet (disk local, privat).
 */
class RiwayatPeminjaman extends Model
{
    public const BERKAS = 'riwayat/riwayat-peminjaman.xlsx';

    public const STATUS = ['disetujui' => 'Disetujui', 'dikembalikan' => 'Sudah dikembalikan', 'dibatalkan' => 'Dibatalkan'];

    public const KOLOM = ['No', 'Kode', 'Disetujui pada', 'Disetujui oleh', 'Status', 'Dikembalikan pada', 'Peminjam', 'Jabatan', 'Instansi / Unit', 'No. WhatsApp', 'Email',
        'Jenis', 'Sarana / Barang', 'Tanggal pinjam', 'Tanggal kembali', 'Jam pemakaian', 'Keperluan', 'Pemberi pinjaman', 'Jabatan pemberi', 'Kepala Tata Usaha'];

    protected $table = 'riwayat_peminjaman';

    protected $guarded = [];

    protected $casts = ['disetujui_pada' => 'datetime', 'dikembalikan_pada' => 'datetime', 'tanggal_pinjam' => 'date', 'tanggal_kembali' => 'date'];

    public function reservasi()
    {
        return $this->belongsTo(ReservasiSarana::class, 'reservasi_id');
    }

    /** Dicatat saat admin menyetujui (juga bila disetujui ulang): status kembali Disetujui. */
    public static function catatSetuju(ReservasiSarana $r, ?string $oleh): void
    {
        static::updateOrCreate(['reservasi_id' => $r->id], static::salinan($r) + [
            'disetujui_pada' => now(), 'disetujui_oleh' => $oleh, 'status' => 'disetujui', 'dikembalikan_pada' => null,
        ]);
        static::tulisBerkas();
    }

    /** Dipanggil saat ditandai dikembalikan, tanda dibatalkan, atau persetujuan dibatalkan. */
    public static function perbarui(ReservasiSarana $r, string $status): void
    {
        $baris = static::firstOrNew(['reservasi_id' => $r->id]);
        if (! $baris->exists) { // disetujui sebelum fitur ini ada: buat arsipnya sekarang
            $baris->fill(static::salinan($r) + ['disetujui_pada' => $r->updated_at ?? now(), 'disetujui_oleh' => $r->verifikator?->name]);
        }
        $baris->status = $status;
        $baris->dikembalikan_pada = $status === 'dikembalikan' ? ($r->dikembalikan_pada ?? now()) : null;
        $baris->save();
        static::tulisBerkas();
    }

    private static function salinan(ReservasiSarana $r): array
    {
        $r->loadMissing('item.sarana');

        return [
            'kode_unik' => $r->kode_unik, 'nama' => $r->nama, 'jabatan' => $r->jabatan, 'unit' => $r->unit, 'no_hp' => $r->no_hp, 'email' => $r->email,
            'jenis' => $r->item->first()?->sarana?->kategori === 'ruang' ? 'Sarana' : 'Barang', 'rincian' => $r->namaSarana(),
            'tanggal_pinjam' => $r->tanggal, 'tanggal_kembali' => $r->tanggal_kembali ?? $r->tanggal, 'jam_mulai' => $r->jam_mulai, 'jam_selesai' => $r->jam_selesai,
            'keperluan' => $r->keperluan, 'nama_pemberi' => $r->nama_pemberi, 'jabatan_pemberi' => $r->jabatan_pemberi, 'nama_kepala_tu' => $r->nama_kepala_tu,
        ];
    }

    public function jam(): string
    {
        if (! $this->jam_mulai || ! $this->jam_selesai) {
            return '';
        }
        $f = fn ($t) => str_replace(':', '.', substr($t, 0, 5));

        return $f($this->jam_mulai).'–'.$f($this->jam_selesai).' WITA';
    }

    /** Satu baris untuk berkas spreadsheet (urutan sama dengan KOLOM). */
    public function baris(int $no): array
    {
        return [$no, $this->kode_unik, $this->disetujui_pada->translatedFormat('j F Y H.i'), (string) $this->disetujui_oleh, self::STATUS[$this->status] ?? $this->status,
            $this->dikembalikan_pada?->translatedFormat('j F Y H.i') ?? '', $this->nama, (string) $this->jabatan, (string) $this->unit, (string) $this->no_hp, (string) $this->email,
            $this->jenis, $this->rincian, $this->tanggal_pinjam->translatedFormat('j F Y'), $this->tanggal_kembali->translatedFormat('j F Y'), $this->jam(),
            (string) $this->keperluan, (string) $this->nama_pemberi, (string) $this->jabatan_pemberi, (string) $this->nama_kepala_tu];
    }

    /** Tulis ulang berkas dari seluruh arsip (terbaru di atas). Ratusan baris pun hanya sepersekian detik. */
    public static function tulisBerkas(): void
    {
        $baris = static::orderByDesc('disetujui_pada')->orderByDesc('id')->get()->map(fn ($b, $i) => $b->baris($i + 1))->all();
        Storage::disk('local')->put(self::BERKAS, Xlsx::buat(self::KOLOM, $baris, 'Riwayat Peminjaman',
            [5, 16, 20, 20, 18, 20, 24, 20, 24, 16, 26, 9, 36, 17, 17, 16, 40, 24, 22, 24]));
    }

    public static function pastikanBerkas(): void
    {
        if (! Storage::disk('local')->exists(self::BERKAS)) {
            static::tulisBerkas();
        }
    }
}
