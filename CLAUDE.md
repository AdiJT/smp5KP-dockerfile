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
- Windows + Laragon. Folder proyek: `D:\laragon\www\web-smpn5`. Database: `smpn5_db` di MySQL 8.4 milik Laragon (data di `D:\laragon\data\mysql-8.4`, port 3306, user root, tanpa password). Struktur tabel dibuat dari `database/migrations` (`php artisan migrate`).
- PERHATIAN: ada layanan Windows `mysql` milik XAMPP (MariaDB, `C:\xampp`) yang menyala otomatis dan memakai port 3306 yang sama. Kalau ia hidup, MySQL Laragon gagal start atau aplikasi diam-diam tersambung ke database XAMPP yang terpisah. Matikan/nonaktifkan layanan itu saat memakai Laragon.
- Auth: hanya login/logout bawaan Breeze (halaman profil, lupa password, verifikasi email sudah dihapus). Login dengan username ATAU email (satu kolom `login`). Registrasi publik mati; akun dibuat dan password di-reset HANYA oleh operator di Kelola Akun (`/admin/akun`). Akun tidak dihapus, cukup dinonaktifkan (`aktif`); middleware `aktif` mengeluarkan akun nonaktif.
- Timezone `Asia/Makassar`. Git sudah terhubung ke GitHub (repo private).

## Status saat ini
- Selesai: install Laravel, Breeze, koneksi MySQL, git remote, frontend statis (16 halaman publik + 14 admin, `Route::view`, data contoh), database sesuai ERD (16 tabel + model), timezone `Asia/Makassar`, seeder admin dari `.env` (`ADMIN_PASSWORD`).
- CMS selesai (semua modul konten): Berita, Guru & Staf, Galeri (+ Fasilitas sebagai kategori), Profil Sekolah (satu baris; dipakai footer/beranda/profil lewat view composer di `AppServiceProvider`), Prestasi, Pengumuman (banner) + SPMB + jadwal (satu halaman admin `/admin/spmb`), Dokumen & Tautan. Admin CRUD + foto/berkas di disk `public` (trait `Concerns/MenyimpanFoto`), halaman publik dari database. NIP guru hanya tampil di admin. Tanggal berbahasa Indonesia (`Carbon::setLocale('id')` di `AppServiceProvider`).
- Pola fitur: controller `Admin\XController` + Form Request + view `admin/x/{index,form}` + tes; hapus blok demo terkait di `app.js`.
- Layanan selesai: Kunjungan (KJG), Kegiatan (KGT, kuota via DB::transaction + lockForUpdate), Lomba (LMB, karya di disk `local` = storage/app/private, unduh lewat controller, revisi via Cek Status + 4 digit HP), Reservasi (RSV, tanpa anti-bentrok otomatis; admin lihat jadwal disetujui lain + wajib centang sudah cek; kalender publik tanpa nama/keperluan). Fondasi bersama: trait `Models/Concerns/PunyaKodeUnik` (kode acak random_int), `PengajuanController` (halaman sukses via session flash + Cek Status; daftar awalan kode di `LAYANAN`), partial `honeypot` dan `status-badge`, throttle bernama per route (`throttle:10,1,nama`) karena tanpa nama semua route berbagi satu penghitung per IP. Pesan validasi bahasa Indonesia di `lang/id/validation.php` (locale dipaksa `id` di AppServiceProvider).
- Berikutnya: uji responsif HP dan di browser, uji black-box (kasus uji contoh ada di `docs/catatan-revisi-laporan.md`), ekspor ulang prototipe statis, deploy. Dashboard admin kini menampilkan role + pintasan menu (tanpa angka statistik).
- Setelah clone: jalankan `php artisan storage:link` agar gambar berita tampil.

## Arsitektur
Dua antarmuka: halaman publik dan panel admin (`/admin`, middleware `auth` + `aktif`). Pengunjung TIDAK login.

### Role akun (`users.peran`, JSON, boleh lebih dari satu)
Daftar di `User::PERAN`: operator (akses penuh + Kelola Akun + Log), berita (Berita & Prestasi), galeri, spmb (SPMB + banner Pengumuman), akademik (Dokumen & Tautan), kunjungan, kegiatan, lomba, reservasi (Reservasi + Sarana). Profil Sekolah dan Guru & Staf hanya operator. Pembatasan di server lewat middleware `peran:nama` (`CekPeran`) per kelompok route di `routes/web.php`; operator selalu lolos. Menu sidebar dan pintasan dashboard dibuat dari `App\Support\MenuAdmin::DAFTAR` (label, route, pola aktif, role); tambah menu baru di sana DAN di grup route yang sesuai (tes `RoleAksesTest` memeriksa keduanya cocok). Pengaman: operator tidak bisa menghapus role Operator/menonaktifkan dirinya, dan harus selalu ada minimal satu operator aktif.

### Log history (`log_aktivitas`, halaman `/admin/log`, khusus operator)
Mencatat tambah/ubah/hapus/verifikasi pada semua model di `LogAktivitas::PETA` (model => modul, role pemilik, flag verifikasi), plus login berhasil/gagal. Dipasang lewat event model di `AppServiceProvider` (`LogAktivitas::daftarkan()`), jadi controller TIDAK perlu diubah; model baru cukup ditambah ke PETA. Yang disimpan: akun, role yang dipakai (role pemilik modul; operator = operator; pengunjung = pengunjung), aksi, modul, label data (kode_unik/judul, BUKAN nama pengunjung), dan NAMA kolom yang berubah, bukan isinya (UU PDP). Login gagal hanya menyimpan username yang memang ada. Aktivitas konsol/seeder/tinker tanpa akun tidak dicatat. Retensi bergulir default 30 hari, diatur operator di halaman log (tabel `pengaturan`, kunci `log_simpan_hari`); dibersihkan saat ada log baru (dicek maks sekali per jam lewat Cache), tanpa cron.

### Modul CMS (admin)
Profil sekolah (sejarah, visi misi, struktur organisasi, kepala sekolah), guru & staf, fasilitas & galeri, berita, prestasi, pengumuman (termasuk info SPMB + tautan portal resmi Dinas).

### 4 layanan (pola sama)
Form publik, dapat `kode_unik`, admin verifikasi, pengunjung cek status lewat kode.
1. Kunjungan/Tamu: kolom `jenis_kunjungan` (siapkan opsi "perpustakaan").
2. Lomba: admin buat lomba, peserta daftar + upload (PDF/JPG/PNG, maks 5MB), status Diterima/Revisi/Ditolak, input juara manual.
3. Reservasi Sarana: admin cek bentrok MANUAL (tanpa validasi otomatis). Yang disetujui tampil di kalender publik.
4. Kegiatan Sekolah: ada kuota; kuota berkurang saat status peserta dikonfirmasi.

### Tabel (sudah dibuat, mengikuti ERD)
users, profil_sekolah, guru_staf, berita, prestasi, galeri (fasilitas = kategori galeri), pengumuman (banner), dokumen, spmb, jadwal_spmb, kunjungan, lomba, pendaftaran_lomba, kegiatan, pendaftaran_kegiatan, sarana, reservasi_sarana, log_aktivitas, pengaturan (kunci => nilai; kini hanya `log_simpan_hari`). Kunjungan punya `file_surat`/`nama_file_surat` (surat resmi opsional, disk `local`, unduh admin lewat controller). ERD terbaru: `docs/erd.mmd` (v4, dibuat ulang dengan `python tools/buat-erd.py docs/erd.mmd`); use case per modul: `docs/usecase/uc*.puml` (uc6 Kegiatan tidak berubah, tetap pakai diagram lama); catatan perubahan untuk laporan: `docs/catatan-revisi-laporan.md`. Ubah struktur tabel => perbarui `tools/buat-erd.py` lalu jalankan ulang.
Tabel layanan: `kode_unik` (unique), `status`, catatan (`catatan_admin`; lomba: `catatan_panitia`), `setuju_data`, `diverifikasi_oleh` (FK users), timestamps. Data orang (nama, instansi, no_hp) disimpan langsung di tabel layanan (penyederhanaan entitas Peserta/Pengunjung/Pemohon di ERD).
Model layanan memakai `$fillable` (status/kode/juara diisi lewat kode). Lomba/kegiatan/sarana `restrictOnDelete` selama ada pendaftar.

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

## graphify

This project has a knowledge graph at graphify-out/ with god nodes, community structure, and cross-file relationships.

Rules:
- When graphify-out/graph.json exists, run `graphify query "<question>"` before your first grep, search or source-file read for a codebase question, and put this rule in every subagent prompt that explores code. Read raw files only for lines the graph or an earlier read already located. Use `graphify path "<A>" "<B>"` for relationships and `graphify explain "<concept>"` for focused concepts. These return a scoped subgraph, usually much smaller than GRAPH_REPORT.md or raw grep output.
- If graphify-out/wiki/index.md exists, use it for broad navigation instead of raw source browsing.
- Read graphify-out/GRAPH_REPORT.md only for broad architecture review or when query/path/explain do not surface enough context.
- After modifying code, run `graphify update .` to keep the graph current (AST-only, no API cost).
- A committed graphify-out/graph.json is rewritten whole on every build, so a large diff to it in a pull request is expected. Do not flag it as churn or suggest skipping the graph rebuild or its hooks.
