# Panduan Hosting: Web SMPN 5 Kota Kupang

Aplikasi Laravel dengan MySQL. Tidak memakai npm/Vite, tidak butuh cron maupun queue worker.

Repositori `https://github.com/alfanRamadan/smp5KP` bersifat **publik** dan **hanya berisi kode**.
Data (isi database dan berkas unggahan) tidak pernah dimasukkan ke Git karena memuat data pribadi
pemohon. Data dipindahkan **sekali** saat pemasangan awal memakai paket pada bagian 2.3.

## 1. Apa yang ada di GitHub dan apa yang tidak

Sebagian berkas sengaja tidak masuk GitHub (`.gitignore`). Berikut cara melengkapinya.

| Berkas / folder | Dibutuhkan web? | Cara melengkapi di hosting |
|---|---|---|
| `.env` (kata sandi, kunci aplikasi) | Ya | Dibuat baru di server dari `.env.example` |
| `vendor/` (pustaka PHP) | Ya | `composer install` di server |
| `storage/app/public/` (foto berita, guru, galeri, slide, dokumen, Mars) | Ya | Dikirim terpisah: `3-berkas-publik.zip` |
| `public/storage` (pintasan ke folder di atas) | Ya | `php artisan storage:link` |
| Isi database (konten, akun, pengajuan, riwayat, log) | Ya | Dikirim terpisah: `1-database.sql` dan `2-tabel-sementara.sql` |
| `storage/app/private/` (surat unggahan, karya lomba, riwayat peminjaman, template surat pengganti) | Ya, agar data lama tetap utuh | Dikirim terpisah: `4-berkas-privat.zip` |
| `docs/` (laporan, diagram, tangkapan layar) | **Tidak** | Tidak perlu. Web tidak membaca apa pun dari folder ini |
| `public/build/`, `graphify-out/`, `.claude/` | Tidak | Abaikan |

Gambar yang tampil di web **tidak diambil dari `docs/`**. Gambar bawaan (logo) ada di `public/assets/img` dan sudah ikut GitHub. Gambar yang diunggah lewat panel admin ada di `storage/app/public`, sehingga cukup dipindahkan lewat zip pada tabel di atas.

Karena repo bersifat publik, jangan pernah memasukkan `.env`, berkas `.sql`, atau isi `storage/`
ke GitHub. Berkas itu memuat kata sandi dan data pribadi, dan akan tersimpan permanen di riwayat
Git yang bisa dibaca siapa saja — menghapusnya di commit berikutnya tidak menghilangkan jejaknya.

## 2. Yang disiapkan mahasiswa (di laptop, PowerShell)

### 2.1 Kirim kode terbaru ke GitHub
```powershell
cd D:\laragon\www\web-smpn5
git status
git push origin main
git status -sb
```
Baris pertama hasil perintah terakhir tidak boleh lagi memuat tulisan `ahead`.

### 2.2 Tautan repositori (publik)
Repositori `https://github.com/alfanRamadan/smp5KP` bersifat **publik**, jadi dosen tidak perlu
akun GitHub maupun undangan. Cukup buka tautannya, atau `git clone` seperti pada 3.2. Kirim
tautan ini bersama pesan penyerahan.

Bila dosen juga akan **mengubah kode** (bukan hanya memasang), barulah tambahkan dia sebagai
collaborator: **Settings**, **Collaborators**, **Add people**. Repo publik tidak mengizinkan
orang lain melakukan push tanpa izin itu.

### 2.3 Buat paket database dan foto
Nyalakan MySQL di Laragon, lalu:
```powershell
cd D:\laragon\www\web-smpn5
powershell -ExecutionPolicy Bypass -File tools\paket-hosting.ps1
explorer D:\paket-hosting-smpn5
```
Hasilnya:
- `1-database.sql`: seluruh data, termasuk konten, akun pengelola, pengajuan layanan, riwayat peminjaman, dan log.
- `2-tabel-sementara.sql`: struktur tabel sesi, cache, dan antrean (tanpa isi).
- `3-berkas-publik.zip`: foto, dokumen, dan berkas unggahan yang tampil di web.
- `4-berkas-privat.zip`: surat unggahan, karya lomba, riwayat peminjaman, dan template surat pengganti.

Buat paket **tepat sebelum diserahkan**. Data yang masuk di laptop sesudahnya tidak ikut.

### 2.4 Kirim paket ke dosen
Paket berisi data pribadi pemohon (UU PDP), jadi kirim hanya ke pengelola hosting secara pribadi (flashdisk, atau tautan Google Drive yang hanya bisa dibuka dosen). Jangan lewat grup, dan **jangan pernah** di-commit ke GitHub — repo publik bisa dibaca siapa saja dan riwayatnya tersimpan permanen. Hapus tautannya setelah dipakai. Login Operator memakai username `operator` atau email resmi sekolah; kata sandinya sama seperti di laptop dan disampaikan terpisah.

### 2.5 Tanyakan kepada dosen
- Jenis hosting: VPS, cPanel, atau lainnya, dan apakah ada akses SSH/Terminal.
- Versi PHP (**wajib 8.4.1 atau lebih baru**).
- Database: MySQL atau MariaDB.
- Alamat domain yang dipakai.

## 3. Langkah pemasangan di server (untuk pengelola hosting)

### 3.1 Kebutuhan
- PHP 8.4.1+ dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `zip`, `fileinfo`, `dom`, `xml`, `ctype`, `tokenizer`, `curl`.
- Composer 2, MySQL 8 (atau MariaDB, lihat 3.4), HTTPS.
- Document root domain diarahkan ke folder **`public/`**, bukan folder proyek.

Pengaturan `php.ini`:
```
upload_max_filesize = 12M
post_max_size = 110M
max_file_uploads = 20
```

### 3.2 Ambil kode dan pustaka
Repo publik, tidak perlu akun GitHub:
```bash
git clone https://github.com/alfanRamadan/smp5KP.git web-smpn5
cd web-smpn5
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```
Hasil clone hanya berisi **kode**. Database masih kosong dan foto belum ada; keduanya menyusul
pada 3.4 dan 3.5.

Jangan menjalankan `git add` atau `git commit` di server. Repositori bersifat publik dan `.env`
berisi kata sandi; biarkan `.env` hanya ada di server.

### 3.3 Isi `.env`
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://alamat-domain-anda
DB_HOST=127.0.0.1
DB_DATABASE=nama_database
DB_USERNAME=nama_pengguna
DB_PASSWORD=kata_sandi
```
`APP_DEBUG` wajib `false` agar pesan error tidak membocorkan konfigurasi.

### 3.4 Impor database
Berkas `1-database.sql` dan `2-tabel-sementara.sql` **tidak ada di GitHub** (repo publik, isinya
data pribadi). Keduanya diterima dari mahasiswa lewat flashdisk atau Drive pribadi. Simpan di
luar folder web, misalnya `/home/akun/paket`, lalu:

Buat database kosong (`utf8mb4`), lalu impor **berurutan**:
```bash
mysql -u nama_pengguna -p nama_database < 1-database.sql
mysql -u nama_pengguna -p nama_database < 2-tabel-sementara.sql
php artisan migrate --force
```
Lewat phpMyAdmin: menu **Import**, pilih berkas 1 lalu berkas 2. Berkas `1-database.sql` berisi
seluruh data (berita, guru, akun, pengajuan, riwayat, log), sedangkan `2-tabel-sementara.sql`
hanya struktur tabel sesi, cache, dan antrean — supaya login lama dari laptop tidak ikut terbawa.

Bila server memakai **MariaDB** dan muncul `Unknown collation: utf8mb4_0900_ai_ci`, jalankan dulu:
```bash
sed -i 's/utf8mb4_0900_ai_ci/utf8mb4_unicode_ci/g' 1-database.sql 2-tabel-sementara.sql
```

**Alternatif tanpa membawa data** (web kosong): isi `ADMIN_PASSWORD` di `.env`, lalu
```bash
php artisan migrate --force
php artisan db:seed --force
```
Login pertama memakai username `operator`. Setelah berhasil, hapus nilai `ADMIN_PASSWORD`.

### 3.5 Pasang foto dan berkas
```bash
unzip 3-berkas-publik.zip -d storage/app/public/
unzip 4-berkas-privat.zip -d storage/app/private/
php artisan storage:link
```
Berkas privat harus berada di `storage/app/private`, jangan di folder `public`.

### 3.6 Hak akses dan optimasi
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
php artisan optimize
```
Nama pengguna server web (`www-data`) dapat berbeda. Setiap kali `.env` diubah, jalankan `php artisan optimize` lagi.

### 3.7 Setelah berhasil
- Hapus berkas `.sql` dan `.zip` dari server.
- Operator login lalu mengganti kata sandi semua akun lewat Kelola Akun.

## 4. Bila hosting cPanel tanpa SSH

> Hosting gratis seperti **InfinityFree** membatasi berkas 10 MB dan tidak mendukung symlink,
> sehingga langkah di bagian ini perlu penyesuaian: ekstrak ZIP di laptop lalu unggah isinya
> lewat FTP, dan arahkan document root ke `public/`.

1. Di laptop, salin proyek ke folder lain, jalankan `composer install --no-dev --optimize-autoloader` di salinan itu, lalu zip (termasuk `vendor/`, **tanpa** `.env`).
2. Unggah lewat File Manager di luar `public_html`, lalu ekstrak.
3. Arahkan document root domain ke folder `public` proyek (menu **Domains**).
4. Buat `.env` lewat File Manager. `APP_KEY` dibuat di laptop dengan `php artisan key:generate --show`, lalu ditempel.
5. Impor SQL lewat phpMyAdmin.
6. Ekstrak `3-berkas-publik.zip` ke `storage/app/public` dan `4-berkas-privat.zip` ke `storage/app/private`.
7. Pintasan `public/storage`: buat lewat **Cron Jobs** sekali jalan (hapus setelahnya):
   `ln -s /home/akun/web-smpn5/storage/app/public /home/akun/web-smpn5/public/storage`

Bila hosting melarang symlink, ubah di `config/filesystems.php` bagian disk `public`: `'root' => public_path('storage'),` lalu ekstrak foto langsung ke `public/storage`.

## 5. Memperbarui web setelah ada perubahan kode
```bash
cd web-smpn5
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```
`git pull` hanya memperbarui kode. Database dan berkas unggahan di server tidak tersentuh.
Jangan mengimpor ulang SQL pada web yang sudah berjalan, karena data di server akan tertimpa.
Jangan pula meng-commit `.env` atau berkas lain di server: repo bersifat publik.

## 6. Masalah yang sering muncul

| Gejala | Penyebab dan solusi |
|---|---|
| Foto tidak tampil | `storage:link` belum dijalankan, zip salah folder (harus langsung berisi `storage/app/public/berita` dan seterusnya), atau `APP_URL` salah |
| Tampilan tanpa warna (CSS tidak termuat) | `APP_URL` belum `https`, atau document root bukan `public/`. Bila di belakang proxy/Cloudflare, tambahkan `$middleware->trustProxies(at: '*');` di `bootstrap/app.php` |
| Error 500 | Lihat `storage/logs/laravel.log`; biasanya hak akses `storage` atau isi `.env` |
| 404 pada semua halaman selain beranda | `mod_rewrite` belum aktif; pada Nginx tambahkan `try_files $uri $uri/ /index.php?$query_string;` |
| Surat atau spreadsheet gagal diunduh | Ekstensi `zip` belum aktif |
| Unggah berkas gagal | Batas `php.ini` pada 3.1 belum diterapkan |
| Halaman 419 saat mengirim formulir | `APP_URL`/domain tidak cocok atau folder `storage` tidak bisa ditulis |

## 7. Daftar periksa setelah online
- [ ] Beranda tampil lengkap dengan foto.
- [ ] Login Operator berhasil, kata sandi sudah diganti.
- [ ] Unggah satu foto berita, tampil di publik.
- [ ] Ajukan satu peminjaman, dapat kode, surat terunduh, Cek Status bekerja.
- [ ] Alamat `https://domain/.env` tidak bisa dibuka.
- [ ] Data lama (berita, guru, pengajuan, riwayat) tampil lengkap.
- [ ] Hapus pengajuan percobaan yang dibuat saat memeriksa.
