# Proyek KP: Web Profile & Service System SMPN 5 Kota Kupang

## Konteks
Laporan Kerja Praktek (Prodi Ilmu Komputer, Universitas Nusa Cendana). Sistem informasi profil, publikasi, dan layanan administrasi berbasis web untuk SMPN 5 Kupang. Detail lengkap ada di `docs/laporan-kp.md` (baca bagian 3.3 Analisis Sistem Baru dan bagian 7 sebelum membuat fitur).

## Tentang pengguna (PENTING)
- Pemula total di PHP dan Laravel. Waktu pengerjaan terbatas.
- Selalu berbahasa Indonesia. Jelaskan singkat apa yang dibuat dan kenapa, supaya bisa dipahami dan dijelaskan di Bab IV laporan.
- Kerjakan satu fitur sampai jalan, lalu commit. Jangan membuat banyak modul setengah jadi.
- Beri perintah terminal lengkap (Windows PowerShell). Jangan pakai tanda `< >` di perintah.

## Stack dan lingkungan
- Laravel (versi di `composer.json`) + MySQL, Blade (tanpa React/Vue).
- Tampilan memakai CSS prototipe apa adanya: `public/assets/style.css` + `public/assets/app.js` (tanpa Vite/npm). Tailwind hanya tersisa di halaman profil bawaan Breeze. Layout: `layouts/publik` dan `layouts/admin`.
- Sumber prototipe HTML: `D:\Claude\smp5 clonning\prototype\html` (iterasi 3). Diagram: `D:\Claude\smp5 clonning\diagram`.
- Windows + Laragon. Folder proyek: `D:\laragon\www\web-smpn5`. Database: `smpn5_db` (user root, tanpa password).
- Auth admin memakai Laravel Breeze (Blade), sudah terpasang. Registrasi publik HARUS dimatikan.
- Timezone `Asia/Makassar`. Git sudah terhubung ke GitHub (repo private).

## Status saat ini
- Selesai: install Laravel, Breeze, koneksi MySQL, git remote, migration + model awal, frontend statis (16 halaman publik + 14 admin, `Route::view`, data contoh).
- Disepakati tapi belum dikerjakan (setelah frontend): revisi migration sesuai ERD (tambah `dokumen`, `spmb`, `jadwal_spmb`, kolom ERD; data orang tetap di tabel layanan; tanpa peran admin), timezone `Asia/Makassar`, seeder `firstOrCreate` + password dari `.env`, `.env.example` aman.
- Belum: backend CMS, 4 layanan. Saat backend fitur dibuat, ganti `Route::view` jadi controller dan buang logika demo terkait di `app.js`.

## Arsitektur
Dua antarmuka: halaman publik dan panel admin (`/admin`, dilindungi middleware `auth`). Hanya admin/operator yang punya akun (satu peran dulu). Pengunjung TIDAK login.

### Modul CMS (admin)
Profil sekolah (sejarah, visi misi, struktur organisasi, kepala sekolah), guru & staf, fasilitas & galeri, berita, prestasi, pengumuman (termasuk info SPMB + tautan portal resmi Dinas).

### 4 layanan (pola sama)
Form publik, dapat `kode_unik`, admin verifikasi, pengunjung cek status lewat kode.
1. Kunjungan/Tamu: kolom `jenis_kunjungan` (siapkan opsi "perpustakaan").
2. Lomba: admin buat lomba, peserta daftar + upload (PDF/JPG/PNG, maks 5MB), status Diterima/Revisi/Ditolak, input juara manual.
3. Reservasi Sarana: admin cek bentrok MANUAL (tanpa validasi otomatis). Yang disetujui tampil di kalender publik.
4. Kegiatan Sekolah: ada kuota; kuota berkurang saat status peserta dikonfirmasi.

### Usulan tabel (sesuaikan dengan ERD di laporan)
users, profil_sekolah, guru_staf, fasilitas, galeri, berita, prestasi, pengumuman, kunjungan, lomba, pendaftaran_lomba, sarana, reservasi_sarana, kegiatan, pendaftaran_kegiatan.
Tabel layanan: `kode_unik` (unique), `status`, `catatan_admin`, `setuju_data_pribadi`, timestamps.

## Aturan keamanan (wajib)
- `kode_unik` acak dan panjang (contoh `KJG-8F3K29XQ`), BUKAN ID berurutan. Cek status dibatasi `throttle`.
- Form publik: `throttle` + honeypot, validasi lewat Form Request.
- Upload: validasi ekstensi dan MIME, maks 5MB, hanya PDF/JPG/PNG. Simpan di `storage/app/private` dengan nama acak. Admin mengunduh lewat controller, bukan URL publik.
- Kuota kegiatan: pakai `DB::transaction` + `lockForUpdate()`.
- Data pribadi (termasuk siswa di bawah umur): kumpulkan seperlunya, ada checkbox persetujuan, hanya admin yang bisa melihat (UU PDP No. 27/2022).
- Jangan commit `.env`.

## Batasan sistem (jangan dibuat)
Tanpa notifikasi email/WhatsApp, tanpa QR/e-ticket, tanpa auto-booking/anti-bentrok otomatis. SPMB hanya publikasi info dan tautan, bukan pendaftaran.

## Urutan pengerjaan
1. Semua migration + model + relasi, seeder admin awal, matikan register.
2. Layout `publik` dan `admin` (Blade + Tailwind).
3. CMS + halaman publik: Berita, lalu Prestasi, Pengumuman/SPMB, Guru & Staf, Fasilitas & Galeri, Profil.
4. Layanan: Kunjungan, lalu Kegiatan, Lomba, Reservasi (+ kalender).
5. Validasi, throttle, responsif HP, uji black-box (catat kasus uji untuk Bab IV).
6. Deploy dan serah terima (hosting belum diputuskan sekolah).

## Konvensi
- Nama tabel, model, route, dan view dalam bahasa Indonesia, konsisten dengan ERD.
- Pesan commit ringkas dalam bahasa Indonesia. Simpan screenshot dan potongan kode penting untuk Bab IV.
