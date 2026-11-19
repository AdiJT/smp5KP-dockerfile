# Panduan Input Data Real di Sekolah

Untuk dibawa saat ke SMPN 5 Kota Kupang. Tujuannya: datang sudah siap, data dikumpulkan dalam satu putaran, dan input berjalan berurutan tanpa bolak-balik.

## 1. Sebelum berangkat (di rumah)

- [ ] Laragon menyala (Apache + MySQL). Layanan `mysql` XAMPP **mati**.
- [ ] Buka `http://web-smpn5.test` (atau alamat yang biasa), pastikan beranda tampil dan bisa login.
- [ ] `php artisan storage:link` sudah pernah dijalankan (kalau tidak, foto tidak tampil).
- [ ] **Ganti password operator.** Password awal di `.env` (`ADMIN_PASSWORD`) lemah. Ganti lewat Kelola Akun sebelum data real masuk.
- [ ] Siapkan flashdisk atau laptop untuk menyalin foto dan berkas dari sekolah.
- [ ] Bawa [lembar wawancara](lembar-wawancara-sekolah.docx) untuk mencatat keputusan sekolah.
- [ ] Cadangkan database dulu (ekspor `smpn5_db` dari HeidiSQL/phpMyAdmin Laragon) supaya data uji bisa dikembalikan kalau salah.
- [ ] Putuskan: data contoh dihapus atau ditimpa? Paling cepat: **edit** Profil Sekolah (hanya satu baris), lalu hapus data contoh lain satu per satu setelah data real masuk.

## 2. Yang harus diminta dari sekolah

Minta dalam bentuk **file digital** (foto/PDF/Word) supaya tidak mengetik ulang. Urutan di bawah = urutan input.

| No | Data | Bentuk yang diminta | Halaman admin |
|---|---|---|---|
| 1 | Profil: nama resmi, NPSN, akreditasi, alamat, telepon, email, nama kepala sekolah, sambutan, visi, misi, sejarah | Dokumen Word/PDF | Profil Sekolah |
| 2 | Foto kepala sekolah, gambar struktur organisasi | JPG/PNG | Profil Sekolah |
| 3 | Daftar guru dan staf: nama, jabatan, kategori (pimpinan/guru/staf), mapel, foto | Excel atau Word + foto per orang | Guru & Staf |
| 4 | Foto fasilitas (ruang kelas, lab, perpustakaan, lapangan, dll.) dan foto kegiatan | JPG/PNG | Galeri |
| 5 | Prestasi: nama lomba, peraih, tingkat, tahun, foto | Daftar + foto | Prestasi |
| 6 | Berita/kegiatan terbaru (3 sampai 5 cukup untuk awal) | Teks + foto | Berita |
| 7 | Info SPMB: tahun ajaran, status, kuota, tautan portal resmi Dinas, persyaratan, jadwal tahap | Dokumen/brosur | Pengumuman & SPMB |
| 8 | Dokumen dan tautan akademik (kalender, tata tertib, dll.) | PDF atau alamat tautan | Dokumen & Tautan |
| 9 | Daftar sarana yang boleh dipinjam: nama, kategori (ruang/alat), kapasitas | Daftar | Sarana |
| 10 | Siapa saja pengelola dan role-nya | Daftar nama | Kelola Akun |

Pertanyaan keputusan yang perlu dijawab sekolah (catat di lembar wawancara):
- NIP guru tidak ditampilkan di publik (hanya di admin). Setuju?
- Siapa yang memegang akun Operator, dan siapa pengelola per bidang?
- Hosting dan domain: siapa yang memutuskan dan kapan?

## 3. Urutan input (hemat waktu)

Kerjakan per halaman sampai selesai, jangan loncat-loncat.

1. **Kelola Akun** dulu: buat akun pengelola sekolah dengan password sementara. Jadi pengelola bisa mulai mengisi bagiannya sendiri sementara Anda mengerjakan yang lain.
2. **Profil Sekolah**: satu form, paling cepat.
3. **Guru & Staf**: terbanyak. Isi cepat: nama, kategori, jabatan dulu. Foto menyusul kalau belum ada (kolom foto boleh kosong).
4. **Galeri**: unggah foto fasilitas dan kegiatan. Pilih kategori yang tepat (Kegiatan, Fasilitas, Prestasi).
5. **Prestasi**, lalu **Berita**.
6. **Pengumuman & SPMB**: satu halaman untuk banner, info, dan jadwal. Tahun ajaran ditulis `2027/2028`. Tautan portal harus diawali `https://`.
7. **Dokumen & Tautan**.
8. **Sarana**, lalu buat contoh **Lomba/Kegiatan** hanya jika sekolah sudah punya acaranya.

Batas isian yang sering membuat error:

| Isian | Batas |
|---|---|
| Foto dan berkas | JPG/PNG (foto) atau PDF/JPG/PNG (berkas), maksimal 5 MB |
| Judul berita | 200 karakter. Ringkasan 300. Isi 20.000 |
| Teks banner pengumuman | 120 karakter |
| Sejarah | 20.000 karakter. Misi 5.000. Visi 1.000. Sambutan 2.000 |
| Tahun prestasi | 1980 sampai tahun depan |
| Username akun | huruf, angka, strip, garis bawah; tanpa spasi |

## 4. Tips hemat waktu

- **Kecilkan foto dulu** (misalnya 1600 px sisi terpanjang). Foto HP sering 5 MB lebih dan ditolak. Satu kali kecilkan massal lebih cepat daripada mengulang satu per satu.
- **Beri nama file foto sesuai isinya** (`lab-ipa.jpg`, `ibu-maria-guru-ipa.jpg`) supaya tidak salah pasang.
- **Salin teks dari Word**: tempel ke Notepad dulu agar format aneh tidak ikut.
- Kalau data guru banyak, minta Excel; rapikan kolom jadi nama, kategori, jabatan, mapel, lalu isi sambil membaca satu baris per satu.
- Bagi tugas: pengelola sekolah mengisi Berita dan Galeri sendiri (sekalian latihan), Anda fokus Profil, Guru, SPMB.
- Hanya Operator yang bisa membuka Profil Sekolah dan Guru & Staf. Login sebagai operator untuk dua halaman itu.
- Simpan **screenshot** tiap halaman admin yang sudah terisi, untuk Bab IV.

## 5. Privasi (UU PDP)

- Jangan menyimpan data siswa/orang tua yang tidak perlu. Untuk Prestasi cukup nama dan tingkat.
- NIP hanya tampil di admin. Jangan menempel NIP di teks publik.
- Jangan fotokopi atau memotret data pribadi tanpa izin sekolah.

## 6. Sebelum pulang (cek cepat)

- [ ] Buka **beranda publik**: nama sekolah, kepala sekolah, dan foto muncul benar.
- [ ] Halaman **Guru**, **Galeri**, **Berita**, **Prestasi**, dan **SPMB** menampilkan data real.
- [ ] Coba login dengan akun pengelola, pastikan menunya sesuai role.
- [ ] Hapus data contoh yang tersisa.
- [ ] Cadangkan database lagi (ekspor `smpn5_db`) dan salin foto asli dari sekolah.
- [ ] Lembar wawancara terisi: keputusan NIP, pemegang akun, hosting.

## 7. Kalau ada masalah

| Masalah | Penyebab umum | Solusi |
|---|---|---|
| Foto tidak tampil | `storage:link` belum dijalankan | `php artisan storage:link` |
| Gagal unggah foto | Lebih dari 5 MB atau bukan JPG/PNG | Kecilkan atau konversi |
| Tidak bisa login | Layanan XAMPP merebut port 3306 | Matikan layanan `mysql` XAMPP, nyalakan MySQL Laragon |
| Halaman "403" | Akun tidak punya role itu | Login Operator atau tambah role di Kelola Akun |
| Tanggal/waktu salah | Zona waktu | Sudah `Asia/Makassar`; cek jam laptop |
| Error tak jelas | Lihat `storage/logs/laravel.log` | Baca baris paling bawah, kirim ke saya |
