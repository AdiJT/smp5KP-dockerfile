# Web Profil dan Layanan SMPN 5 Kota Kupang

Sistem informasi berbasis web untuk profil sekolah, publikasi, dan layanan administrasi SMP Negeri 5 Kota Kupang. Dibuat sebagai proyek Kerja Praktek, Program Studi Ilmu Komputer, Universitas Nusa Cendana.

## Fitur

**Halaman publik** (pengunjung tidak perlu login)
- Profil sekolah, guru dan staf, fasilitas dan galeri, berita, prestasi, pengumuman, informasi SPMB, serta dokumen dan tautan.
- Empat layanan daring. Setiap pengajuan mendapat kode unik untuk Cek Status.

| Layanan | Keterangan |
|---|---|
| Kunjungan Tamu | Pengajuan kunjungan, surat resmi opsional |
| Kegiatan Sekolah | Pendaftaran dengan kuota |
| Lomba | Pendaftaran tunggal atau tim, hasil juara dicatat panitia |
| Peminjaman Sarana dan Barang | Cek stok dan bentrok jadwal, surat peminjaman berformat Word |

**Panel admin** (`/admin`)
- Pengelolaan seluruh konten dan verifikasi pengajuan.
- Akses per role: Operator, Berita, Galeri, SPMB, Akademik, Kunjungan, Kegiatan, Lomba, Reservasi. Satu akun boleh memiliki beberapa role; role Operator hanya dimiliki satu akun.
- Kelola Akun (hanya Operator), log aktivitas, grafik layanan, dan riwayat peminjaman yang dapat diunduh sebagai spreadsheet.

## Teknologi
- PHP 8.4.1 atau lebih baru, Laravel 13
- MySQL 8 (database pengembangan: MySQL 8.4)
- Blade, CSS, dan JavaScript biasa (`public/assets`), tanpa npm atau Vite
- PHPUnit untuk pengujian otomatis

## Menjalankan di komputer lokal (Windows, Laragon, PowerShell)

Kebutuhan: Laragon (MySQL menyala), PHP 8.4.1+, Composer, Git.

```powershell
git clone https://github.com/alfanRamadan/smp5KP.git web-smpn5
cd web-smpn5
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Buat database kosong bernama `smpn5_db`. Lalu ubah isi `.env`:
```
APP_ENV=local
APP_DEBUG=true
ADMIN_PASSWORD=isi_kata_sandi_awal
```
Sesuaikan juga `DB_USERNAME` dan `DB_PASSWORD` bila berbeda. Kemudian:
```powershell
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```
Buka `http://localhost:8000`. Login admin memakai username `operator` dan kata sandi dari `ADMIN_PASSWORD`. Setelah berhasil, kosongkan lagi nilai `ADMIN_PASSWORD`.

## Pengujian
```powershell
php artisan test
```
Pengujian memakai database SQLite sementara di memori (ekstensi `pdo_sqlite`), sehingga data asli tidak tersentuh.

## Hosting
Langkah pemasangan di server, termasuk berkas yang tidak ikut di GitHub (`.env`, data, dan unggahan), ada di [DEPLOY.md](DEPLOY.md).

## Susunan folder

| Folder | Isi |
|---|---|
| `app/` | Controller, model, validasi (Form Request), dan kelas pendukung |
| `database/` | Migrasi dan seeder |
| `resources/views/` | Tampilan Blade (publik dan admin) |
| `resources/templates/` | Template surat peminjaman |
| `public/assets/` | CSS, JavaScript, dan gambar bawaan |
| `routes/web.php` | Daftar alamat halaman beserta pembatasan akses |
| `tests/` | Pengujian otomatis |
| `tools/` | Skrip bantu (diagram, template surat, paket hosting) |

## Keamanan dan data pribadi
- Registrasi publik tidak ada. Akun dibuat oleh Operator.
- Kode unik acak, formulir publik dibatasi (*throttle*) dan memakai *honeypot*.
- Unggahan dibatasi PDF, JPG, atau PNG dan disimpan di penyimpanan privat bila memuat data pribadi.
- Data pemohon hanya dapat dilihat pengelola yang berwenang, mengacu pada UU PDP No. 27 Tahun 2022.
- Berkas `.env`, ekspor database, dan isi `storage/` tidak boleh dimasukkan ke repositori.

## Batasan
- Tidak ada notifikasi otomatis (email atau WhatsApp). Pengingat jatuh tempo dikirim manual oleh pengelola.
- Persetujuan pengajuan tetap dilakukan oleh admin.
- SPMB hanya publikasi informasi dan tautan ke portal resmi Dinas, bukan pendaftaran.
