<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Log history: siapa mengubah apa, dengan role apa. Hanya NAMA kolom yang dicatat, tidak isinya,
 * supaya log tidak ikut menyimpan nomor HP atau data siswa (UU PDP: data seperlunya).
 * Pencatatan model dipasang lewat event model dari daftar PETA di bawah, jadi controller tidak perlu diubah.
 */
class LogAktivitas extends Model
{
    public const UPDATED_AT = null;

    public const HARI_BAWAAN = 30;

    public const AKSI = [
        'tambah' => 'Tambah', 'ubah' => 'Ubah', 'hapus' => 'Hapus', 'verifikasi' => 'Verifikasi',
        'login' => 'Login', 'login_gagal' => 'Login gagal',
    ];

    /** model => [nama modul di log, role pemilik modul, ubah status = "verifikasi"?] */
    public const PETA = [
        Berita::class => ['Berita', 'berita', false],
        Prestasi::class => ['Prestasi', 'berita', false],
        Galeri::class => ['Galeri', 'galeri', false],
        GuruStaf::class => ['Guru & Staf', 'operator', false],
        ProfilSekolah::class => ['Profil Sekolah', 'operator', false],
        SlideBeranda::class => ['Slide Beranda', 'operator', false],
        Pengumuman::class => ['Pengumuman', 'spmb', false],
        Spmb::class => ['SPMB', 'spmb', false],
        JadwalSpmb::class => ['Jadwal SPMB', 'spmb', false],
        Dokumen::class => ['Dokumen & Tautan', 'akademik', false],
        Kunjungan::class => ['Kunjungan', 'kunjungan', true],
        Kegiatan::class => ['Kegiatan', 'kegiatan', false],
        PendaftaranKegiatan::class => ['Pendaftaran Kegiatan', 'kegiatan', true],
        Lomba::class => ['Lomba', 'lomba', false],
        PendaftaranLomba::class => ['Pendaftaran Lomba', 'lomba', true],
        Sarana::class => ['Sarana', 'reservasi', false],
        ReservasiSarana::class => ['Reservasi', 'reservasi', true],
        User::class => ['Akun', 'operator', false],
    ];

    /** Kolom yang tidak dianggap "perubahan". */
    private const ABAIKAN = ['updated_at', 'created_at', 'remember_token'];

    /** Atribut yang dipakai sebagai label data, berurutan. kode_unik didahulukan: tidak memuat data pribadi. */
    private const LABEL = ['kode_unik', 'judul', 'nama_guru', 'nama_prestasi', 'nama_kegiatan', 'nama_lomba', 'nama_sarana', 'username', 'tahun_ajaran', 'tahap', 'teks', 'keterangan', 'nama_sekolah'];

    protected $table = 'log_aktivitas';

    protected $guarded = [];

    protected $casts = ['created_at' => 'datetime'];

    /** Dipanggil sekali dari AppServiceProvider: pasang pencatatan di semua model pada PETA. */
    public static function daftarkan(): void
    {
        foreach (self::PETA as $kelas => [$modul, $peran, $verifikasi]) {
            $kelas::created(fn ($m) => self::dariModel('tambah', $m, $modul, $peran, $verifikasi));
            $kelas::updated(fn ($m) => self::dariModel('ubah', $m, $modul, $peran, $verifikasi));
            $kelas::deleted(fn ($m) => self::dariModel('hapus', $m, $modul, $peran, $verifikasi));
        }
    }

    public static function dariModel(string $aksi, Model $model, string $modul, string $peran, bool $verifikasi): void
    {
        $user = auth()->user();

        // Seeder, tinker, dan artisan (tanpa route dan tanpa akun) bukan aktivitas pengguna: tidak dicatat.
        // Kelola Akun hanya dicatat bila dilakukan akun yang login.
        if (! $user && (request()->route() === null || $model instanceof User)) {
            return;
        }

        $kolom = null;
        if ($aksi === 'ubah') {
            $berubah = array_values(array_diff(array_keys($model->getChanges()), self::ABAIKAN));
            if ($berubah === []) {
                return;
            }
            $kolom = implode(', ', $berubah);
            if ($verifikasi && $user && in_array('status', $berubah, true)) {
                $aksi = 'verifikasi';
            }
        }

        self::catat(
            $aksi, $modul, self::labelData($model), $kolom,
            peran: $user ? ($user->adalahOperator() ? 'operator' : $peran) : 'pengunjung',
        );
    }

    public static function catat(string $aksi, string $modul, ?string $objek = null, ?string $kolom = null, ?string $peran = null, ?string $namaAkun = null, ?string $ip = null): void
    {
        $user = auth()->user();

        static::create([
            'user_id' => $peran === 'sistem' ? null : $user?->id,
            'nama_akun' => $namaAkun ?? $user?->username ?? 'Pengunjung',
            'peran' => $peran,
            'aksi' => $aksi,
            'modul' => $modul,
            'objek' => $objek,
            'kolom' => $kolom,
            'ip' => $ip,
            'created_at' => now(),
        ]);

        // Pembersihan bergulir tanpa cron: cukup dicek paling sering sekali per jam, saat ada log baru.
        if (Cache::add('log-aktivitas-dibersihkan', true, 3600)) {
            self::bersihkan();
        }
    }

    /** Hapus log yang lebih lama dari masa simpan (default 30 hari, diatur operator). */
    public static function bersihkan(): int
    {
        return static::where('created_at', '<', now()->subDays(self::masaSimpan()))->delete();
    }

    public static function masaSimpan(): int
    {
        return max(1, (int) Pengaturan::ambil('log_simpan_hari', self::HARI_BAWAAN));
    }

    /** Nama modul untuk filter: semua modul pada PETA, ditambah Login. */
    public static function daftarModul(): array
    {
        $daftar = array_unique([...array_column(self::PETA, 0), 'Login', 'Log History', 'Pengaturan Surat', 'Teks Berjalan', 'Riwayat Peminjaman']);
        sort($daftar);

        return $daftar;
    }

    public function namaPeran(): string
    {
        return collect(explode(',', (string) $this->peran))->filter()
            ->map(fn ($p) => User::PERAN[$p] ?? (['pengunjung' => 'Pengunjung', 'sistem' => 'Sistem'][$p] ?? $p))->implode(', ') ?: '-';
    }

    private static function labelData(Model $model): ?string
    {
        foreach (self::LABEL as $atribut) {
            $nilai = $model->getAttribute($atribut);
            if (filled($nilai)) {
                return mb_substr((string) $nilai, 0, 200);
            }
        }

        return null;
    }
}
