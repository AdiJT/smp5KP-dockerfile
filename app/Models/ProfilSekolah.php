<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolah';

    // Hanya diisi admin lewat Form Request (validated()).
    protected $guarded = [];

    /** Profil sekolah hanya satu baris. Belum ada baris = objek kosong (tidak menulis ke database). */
    public static function ambil(): self
    {
        return static::first() ?? new static(['nama_sekolah' => 'SMP Negeri 5 Kota Kupang']);
    }

    public function urlFoto(string $kolom): ?string
    {
        return $this->{$kolom} ? Storage::disk('public')->url($this->{$kolom}) : null;
    }

    public const JUDUL_BERANDA_BAWAAN = 'Belajar, Berkarya, dan Berprestasi di SMPN 5 Kupang';

    public const TEKS_BERANDA_BAWAAN = 'Informasi sekolah, prestasi siswa, dan layanan administrasi dalam satu tempat.';

    /** Judul dan kalimat beranda; kosong di admin = kembali ke teks bawaan. */
    public function judulBeranda(): string
    {
        return filled($this->judul_beranda) ? $this->judul_beranda : self::JUDUL_BERANDA_BAWAAN;
    }

    public function teksBeranda(): string
    {
        return filled($this->teks_beranda) ? $this->teks_beranda : self::TEKS_BERANDA_BAWAAN;
    }

    /** Kata kunci pencarian lokasi: nama sekolah + alamat. */
    private function kataKunciPeta(): string
    {
        return trim($this->nama_sekolah.' '.$this->alamat);
    }

    /** Alamat iframe peta: tautan embed dari admin bila ada, selain itu pencarian Google Maps (tanpa kunci API). */
    public function urlPetaEmbed(): string
    {
        return filled($this->peta_embed)
            ? $this->peta_embed
            : 'https://www.google.com/maps?q='.rawurlencode($this->kataKunciPeta()).'&output=embed';
    }

    /** Tautan "Buka di Google Maps" / petunjuk arah (skema URL resmi Google Maps, tanpa kunci API). */
    public function urlBukaPeta(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->kataKunciPeta());
    }

    /** Kanal YouTube sekolah (sama dengan tautan di footer). Awalan UC diganti UU = daftar semua unggahan kanal. */
    private const KANAL_YOUTUBE = 'UCqFI5MzB6pjWHWjmUjy6tvw';

    public const MAKS_VIDEO = 3;

    /** Satu tautan YouTube menjadi alamat embed; null bila bukan video/playlist YouTube yang dikenali. */
    public static function embedDari(string $url): ?string
    {
        $dasar = 'https://www.youtube-nocookie.com/embed/';

        if (preg_match('/[?&]list=([\w-]+)/', $url, $m)) {
            return $dasar.'videoseries?list='.$m[1];
        }
        if (preg_match('~(?:[?&]v=|youtu\.be/|/shorts/|/embed/)([\w-]{11})~', $url, $m)) {
            return $dasar.$m[1];
        }

        return null;
    }

    /**
     * Alamat embed semua video beranda (maks 3, satu tautan per baris di admin). Mengenali tautan video
     * (watch?v=, youtu.be, shorts) dan playlist (list=). Kosong = satu pemutar berisi video terbaru kanal sekolah.
     */
    public function daftarVideoEmbed(): array
    {
        $daftar = collect(preg_split('/\R/', (string) $this->youtube_url))
            ->map(fn ($u) => self::embedDari(trim($u)))->filter()->take(self::MAKS_VIDEO)->values()->all();

        return $daftar ?: ['https://www.youtube-nocookie.com/embed/videoseries?list=UU'.substr(self::KANAL_YOUTUBE, 2)];
    }

    /** Tautan WhatsApp ke operator untuk pengunjung yang lupa kode pengajuan; null bila nomornya belum diisi. */
    public function linkWaOperator(): ?string
    {
        if (blank($this->wa_operator)) {
            return null;
        }
        $nomor = preg_replace('/^(\+?62|0)/', '62', preg_replace('/\D/', '', $this->wa_operator));
        $pesan = 'Halo operator SMPN 5 Kupang, saya lupa kode pengajuan saya. Nama pengaju: ..., layanan: ..., nomor HP yang saya pakai saat mengajukan: ...';

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan);
    }

    /** Misi ditulis satu baris satu butir. */
    public function daftarMisi(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->misi))));
    }
}
