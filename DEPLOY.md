# Panduan Pemasangan di Server

Untuk **pengelola hosting** (dosen atau pihak yang menyiapkan server) Web SMPN 5 Kota Kupang.
Aplikasi Laravel 13 dengan MySQL. Tidak memakai npm/Vite, cron, queue worker, maupun pengiriman
email.

Dokumen ini berisi: apa yang Anda terima, kebutuhan server, langkah pemasangan, pemeriksaan
setelah online, dan perawatan. Perkiraan waktu 30–60 menit bila server sudah siap.

## 1. Yang diterima dari mahasiswa

**Cukup tautan repo:** `https://github.com/alfanRamadan/smp5KP` (publik, bisa di-clone tanpa akun
GitHub). Tidak ada berkas lain yang perlu dikirim: kode, foto dan dokumen publik, serta data awal
konten sudah ada di repo.

## 2. Kebutuhan server

| Kebutuhan | Nilai |
|---|---|
| PHP | 8.4.1 atau lebih baru (**bukan 8.3**) |
| Ekstensi PHP | `pdo_mysql`, `mbstring`, `openssl`, `zip`, `fileinfo`, `dom`, `xml`, `ctype`, `tokenizer`, `curl` |
| Composer | Versi 2 |
| Database | MySQL 8 (atau MariaDB 10.4+) |
| Document root | Diarahkan ke folder **`public/`**, bukan folder proyek |
| HTTPS | Disarankan, dan hampir semua penyedia menyediakan SSL gratis |
| Ruang disk | 1 GB sudah cukup |
| Akses | SSH sangat disarankan; tanpa SSH lihat bagian 4 |

Pengaturan `php.ini`:

```ini
upload_max_filesize = 12M
post_max_size = 110M
max_file_uploads = 20
```

Ekstensi `zip` wajib karena aplikasi membuat surat peminjaman berformat Word.

## 3. Pemasangan

### 3.1 Ambil kode

```bash
git clone https://github.com/alfanRamadan/smp5KP.git web-smpn5
cd web-smpn5
```

### 3.2 Pasang pustaka dan kunci aplikasi

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Jangan menjalankan `git add` atau `git commit` di server. Repo bersifat publik dan `.env` berisi
kata sandi.

### 3.3 Isi `.env`

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://alamat-domain-anda

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=nama_pengguna
DB_PASSWORD=kata_sandi
```

`APP_DEBUG` wajib `false` agar pesan error tidak membocorkan konfigurasi. `APP_URL` harus memakai
`https` bila SSL sudah aktif.

### 3.4 Isi database

Buat database kosong (`utf8mb4`), isi `ADMIN_EMAIL=smpnegeri5kupang.80@gmail.com` dan
`ADMIN_PASSWORD` (kata sandi sementara yang kuat) di `.env`, lalu:

```bash
php artisan migrate --force
php artisan db:seed --force
```

Hasilnya: akun Operator dan konten publik (profil, guru tanpa NIP, berita, prestasi, slide, dokumen,
pengumuman, SPMB, kegiatan). Login memakai username `operator`, kemudian kosongkan `ADMIN_PASSWORD`.
`db:seed` hanya mengisi tabel yang masih kosong.

> **Jangan** menjalankan `migrate:fresh` atau `db:wipe` pada web yang sudah berjalan. Data di server
> akan terhapus.

### 3.5 Tampilkan foto

```bash
php artisan storage:link
```

Foto dan dokumen publik sudah ikut `git clone` di `storage/app/public`.

### 3.6 Hak akses dan optimasi

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
php artisan optimize
```

Nama pengguna server web bisa berbeda (`www-data`, `apache`, `nginx`). Jalankan
`php artisan optimize` lagi setiap kali `.env` diubah.

### 3.7 Aktifkan HTTPS

Pasang sertifikat SSL lewat panel hosting (biasanya Let's Encrypt gratis), aktifkan pengalihan
HTTP ke HTTPS, lalu sesuaikan `APP_URL` dan jalankan `php artisan optimize`.

## 4. Bila tidak ada SSH (cPanel atau File Manager)

1. Di komputer Anda, clone repo lalu jalankan `composer install --no-dev --optimize-autoloader`.
2. Karena `artisan` tidak bisa dijalankan di server, siapkan database di komputer Anda: ikuti 3.2
   sampai 3.4 dengan database MySQL lokal, lalu ekspor database itu menjadi berkas `.sql`.
3. Buat `APP_KEY` untuk server dengan `php artisan key:generate --show`, salin nilainya.
4. Zip folder proyek **tanpa** `.env`, lalu unggah dan ekstrak di luar `public_html`.
5. Arahkan document root domain ke folder `public` proyek (menu **Domains**).
6. Buat `.env` lewat File Manager dan tempel `APP_KEY` tadi.
7. Impor berkas `.sql` lewat phpMyAdmin. Bila server memakai MariaDB dan muncul
   `Unknown collation: utf8mb4_0900_ai_ci`, ganti teks itu di berkas `.sql` menjadi
   `utf8mb4_unicode_ci`.
8. Buat pintasan `public/storage`:
   - Lewat **Cron Jobs** sekali jalan:
     `ln -s /home/akun/web-smpn5/storage/app/public /home/akun/web-smpn5/public/storage`
   - Bila symlink dilarang, ubah `config/filesystems.php` pada disk `public` menjadi
     `'root' => public_path('storage'),` lalu salin isi `storage/app/public` ke `public/storage`.

Hosting gratis seperti **InfinityFree** membatasi berkas 10 MB dan tidak mendukung symlink,
sehingga langkah di atas perlu penyesuaian: unggah berkas lewat FTP tanpa ZIP.

## 5. Pemeriksaan setelah online

- [ ] Beranda tampil lengkap dengan foto.
- [ ] Login Operator berhasil, lalu kata sandi diganti.
- [ ] Konten tampil: berita, guru, prestasi.
- [ ] Ajukan satu peminjaman: dapat kode, surat Word terunduh, Cek Status bekerja.
- [ ] Unggah satu foto berita dan tampil di halaman publik.
- [ ] `https://alamat-domain/.env` menghasilkan 404.
- [ ] Situs dapat dibuka dari ponsel.
- [ ] Hapus pengajuan percobaan yang dibuat saat pemeriksaan.

## 6. Memperbarui kode

```bash
cd web-smpn5
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

`git pull` hanya memperbarui kode. Database dan berkas unggahan di server tidak tersentuh.
Jangan meng-commit `.env` atau berkas lain di server.

## 7. Masalah yang sering muncul

| Gejala | Penyebab dan solusi |
|---|---|
| Foto tidak tampil | `storage:link` belum dijalankan, foto tidak tersalin, atau `APP_URL` salah |
| Tampilan tanpa warna | `APP_URL` belum `https`, atau document root bukan `public/`. Bila di belakang proxy/Cloudflare, tambahkan `$middleware->trustProxies(at: '*');` di `bootstrap/app.php` |
| Error 500 | Lihat `storage/logs/laravel.log`; biasanya hak akses `storage` atau isi `.env` |
| 404 pada semua halaman selain beranda | `mod_rewrite` belum aktif. Pada Nginx tambahkan `try_files $uri $uri/ /index.php?$query_string;` |
| Surat atau spreadsheet gagal diunduh | Ekstensi `zip` belum aktif |
| Unggah berkas gagal | Batas `php.ini` pada bagian 2 belum diterapkan |
| Halaman 419 saat mengirim formulir | `APP_URL`/domain tidak cocok, atau folder `storage` tidak bisa ditulis |
| Aplikasi menolak jalan, menyebut PHP 8.4.1 | Versi PHP server masih 8.3; ganti versi PHP domain ke 8.4 atau lebih baru |

## 8. Keamanan dan serah terima

Setelah web berjalan:

1. Hapus berkas `.sql` atau ZIP yang dibuat saat pemasangan.
2. Ganti kata sandi semua akun lewat menu **Kelola Akun**, termasuk Operator.
3. Pastikan `.env` tidak dapat diakses lewat browser dan tidak masuk repositori.
4. Catat jadwal pencadangan database dari penyedia hosting, atau buat sendiri.
5. Catat masa aktif hosting dan domain, serta siapa yang memperpanjang.
6. Berikan ke mahasiswa/sekolah: alamat web, kontak bila bermasalah, dan cara pencadangan.
