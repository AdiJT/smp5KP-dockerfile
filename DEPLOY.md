# Panduan Hosting: Web SMPN 5 Kota Kupang

Aplikasi Laravel dengan MySQL. Tidak memakai npm/Vite, tidak butuh cron maupun queue worker.

## 1. Apa yang ada di GitHub dan apa yang tidak

Sebagian berkas sengaja tidak masuk GitHub (`.gitignore`). Berikut cara melengkapinya.

| Berkas / folder | Dibutuhkan web? | Cara melengkapi di hosting |
|---|---|---|
| `.env` (kata sandi, kunci aplikasi) | Ya | Dibuat baru di server dari `.env.example` |
| `vendor/` (pustaka PHP) | Ya | `composer install` di server |
| `storage/app/public/` (foto berita, guru, galeri, slide, dokumen, Mars) | Ya | Dikirim terpisah: `3-foto-dan-dokumen.zip` |
| `public/storage` (pintasan ke folder di atas) | Ya | `php artisan storage:link` |
| Isi database (profil, berita, akun, dan lain-lain) | Ya | Dikirim terpisah: `1-isi-konten.sql` dan `2-tabel-kosong.sql` |
| `storage/app/private/` (surat unggahan, riwayat peminjaman) | Tidak, terisi sendiri | Tidak dipindahkan (memuat data pribadi) |
| Template surat pengganti (bila pernah diunggah) | Bila ada | `4-template-surat-pengganti.docx` |
| `docs/` (laporan, diagram, tangkapan layar) | **Tidak** | Tidak perlu. Web tidak membaca apa pun dari folder ini |
| `public/build/`, `graphify-out/`, `.claude/` | Tidak | Abaikan |

Gambar yang tampil di web **tidak diambil dari `docs/`**. Gambar bawaan (logo) ada di `public/assets/img` dan sudah ikut GitHub. Gambar yang diunggah lewat panel admin ada di `storage/app/public`, sehingga cukup dipindahkan lewat zip pada tabel di atas.

Jangan memaksa memasukkan `.env`, berkas `.sql`, atau isi `storage/` ke GitHub. Berkas itu memuat kata sandi dan data pribadi, dan akan tersimpan permanen di riwayat Git.

## 2. Yang disiapkan mahasiswa (di laptop, PowerShell)

### 2.1 Kirim kode terbaru ke GitHub
```powershell
cd D:\laragon\www\web-smpn5
git status
git push origin main
git status -sb
```
Baris pertama hasil perintah terakhir tidak boleh lagi memuat tulisan `ahead`.

### 2.2 Beri akses repositori (repositori privat)
1. Buka repositori di GitHub, lalu **Settings**, **Collaborators**, **Add people**.
2. Masukkan username GitHub dosen.
3. Dosen menerima undangan lewat email atau notifikasi GitHub.

### 2.3 Buat paket database dan foto
Nyalakan MySQL di Laragon, lalu:
```powershell
cd D:\laragon\www\web-smpn5
powershell -ExecutionPolicy Bypass -File tools\paket-hosting.ps1
explorer D:\paket-hosting-smpn5
```
Hasilnya:
- `1-isi-konten.sql`: profil, berita, galeri, guru, sarana, lomba, kegiatan, akun pengelola, dan pengaturan.
- `2-tabel-kosong.sql`: tabel pengajuan dan log tanpa isi, sehingga data pemohon uji coba tidak ikut terbawa.
- `3-foto-dan-dokumen.zip`: berkas unggahan.

Periksa dulu isi web di laptop: hapus berita, foto, atau akun percobaan yang tidak ingin tampil, lalu jalankan ulang skrip.

### 2.4 Kirim paket ke dosen
Kirim secara pribadi (flashdisk atau tautan Google Drive yang hanya bisa dibuka dosen). Jangan lewat grup. Kata sandi Operator disampaikan terpisah.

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
```bash
git clone https://github.com/alfanRamadan/smp5KP.git web-smpn5
cd web-smpn5
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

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
Buat database kosong (`utf8mb4`), lalu impor **berurutan**:
```bash
mysql -u nama_pengguna -p nama_database < 1-isi-konten.sql
mysql -u nama_pengguna -p nama_database < 2-tabel-kosong.sql
php artisan migrate --force
```
Lewat phpMyAdmin: menu **Import**, pilih berkas 1 lalu berkas 2.

Bila server memakai **MariaDB** dan muncul `Unknown collation: utf8mb4_0900_ai_ci`, jalankan dulu:
```bash
sed -i 's/utf8mb4_0900_ai_ci/utf8mb4_unicode_ci/g' 1-isi-konten.sql 2-tabel-kosong.sql
```

**Alternatif tanpa membawa data** (web kosong): isi `ADMIN_PASSWORD` di `.env`, lalu
```bash
php artisan migrate --force
php artisan db:seed --force
```
Login pertama memakai username `operator`. Setelah berhasil, hapus nilai `ADMIN_PASSWORD`.

### 3.5 Pasang foto dan berkas
```bash
unzip 3-foto-dan-dokumen.zip -d storage/app/public/
php artisan storage:link
```
Bila ada `4-template-surat-pengganti.docx`, simpan sebagai `storage/app/private/surat/template-peminjaman.docx`.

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
1. Di laptop, salin proyek ke folder lain, jalankan `composer install --no-dev --optimize-autoloader` di salinan itu, lalu zip (termasuk `vendor/`, **tanpa** `.env`).
2. Unggah lewat File Manager di luar `public_html`, lalu ekstrak.
3. Arahkan document root domain ke folder `public` proyek (menu **Domains**).
4. Buat `.env` lewat File Manager. `APP_KEY` dibuat di laptop dengan `php artisan key:generate --show`, lalu ditempel.
5. Impor SQL lewat phpMyAdmin.
6. Ekstrak zip foto ke `storage/app/public`.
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
Jangan mengimpor ulang SQL pada web yang sudah berjalan, karena data di server akan tertimpa.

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
- [ ] Hapus data percobaan.
