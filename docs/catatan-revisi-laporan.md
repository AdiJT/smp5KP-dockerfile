# Catatan Revisi untuk Laporan KP

Daftar ini merangkum perubahan sistem sejak draf laporan (`laporan-kp.md`), beserta teks siap pakai untuk bab yang perlu diperbarui. Disusun supaya laporan sesuai dengan aplikasi yang sudah dibangun.

## 1. Ringkasan perubahan

| Perubahan | Alasan | Dampak di laporan |
|---|---|---|
| Role akun (9 role, satu akun boleh lebih dari satu) | Pembagian tugas pengelola konten dan layanan | Bab III: kebutuhan fungsional, use case. Bab IV: tampilan dan kasus uji |
| Login dengan username atau email | Mempermudah pengelola | Bab III: kebutuhan fungsional |
| Akun dibuat dan di-reset passwordnya hanya oleh operator | Sistem tanpa email, kontrol akses terpusat | Bab III: batasan sistem |
| Log history (siapa, role apa, modul, kolom berubah), disimpan 30 hari (bisa diatur) | Jejak audit perubahan, hanya dilihat operator | Bab III: kebutuhan fungsional dan nonfungsional, ERD. Bab IV |
| Surat resmi opsional pada Kunjungan Tamu, disertai pengingat membawa surat asli | Verifikasi tamu dari instansi | Bab III: kebutuhan fungsional modul Kunjungan, ERD (atribut baru) |
| Learning Room dan English Day dihapus dari menu Akademik | Permintaan sekolah | Bab III bagian 7 (tabel fitur website lama): keputusan sekolah |
| Halaman profil, lupa password, dan verifikasi email bawaan Breeze dihapus | Tidak dipakai (sistem tanpa email) | Bab II/IV: tidak perlu dijelaskan |

## 2. Hak akses per role (untuk tabel di Bab III atau IV)

| Role | Menu yang dapat dibuka |
|---|---|
| Operator | Semua menu, ditambah Kelola Akun dan Log History |
| Pengelola Berita & Prestasi | Berita, Prestasi |
| Pengelola Galeri | Galeri (termasuk foto Fasilitas) |
| Pengelola SPMB & Pengumuman | Pengumuman & SPMB (banner, informasi, jadwal) |
| Pengelola Akademik | Dokumen & Tautan |
| Pengelola Kunjungan | Kunjungan |
| Pengelola Kegiatan | Kegiatan dan konfirmasi peserta |
| Pengelola Lomba | Lomba, penilaian, dan unduh karya |
| Pengelola Reservasi & Sarana | Reservasi dan Sarana |

Profil Sekolah dan Guru & Staf hanya dapat dikelola Operator.

## 3. Teks siap pakai: Bab III, bagian 3.3 (Kebutuhan Fungsional)

Tambahkan kelompok baru setelah Modul Pendaftaran Kegiatan Sekolah.

**F. Modul Akun, Role, dan Log History**

1. Login: pengguna masuk dengan username atau email dan password.
2. Manajemen Akun: Operator membuat akun, menentukan satu atau beberapa role, menonaktifkan akun, dan mengatur ulang password. Akun tidak dihapus agar riwayat tetap utuh.
3. Pembatasan Akses: setiap pengguna hanya melihat dan membuka menu sesuai role-nya. Operator dapat membuka semua menu.
4. Tampilan Role: halaman utama (dashboard) menuliskan role pengguna yang sedang login.
5. Log History: sistem mencatat setiap penambahan, perubahan, penghapusan, dan verifikasi data beserta akun, role, dan modulnya, serta login berhasil dan gagal. Log hanya dapat dilihat Operator dan dapat difilter berdasarkan role, modul, aksi, akun, dan tanggal.
6. Pengaturan Log: Operator menentukan lama penyimpanan log (bawaan 30 hari). Log yang lebih lama dihapus otomatis.

Tambahan pada **B. Modul Layanan Kunjungan / Tamu**:

- Form Pengajuan: pengunjung dapat mengunggah foto atau scan surat resmi (opsional; PDF/JPG/PNG, maksimal 5 MB) dan menerima pengingat untuk membawa surat asli saat berkunjung.
- Verifikasi Admin: admin dapat mengunduh surat yang diunggah.

## 4. Teks siap pakai: Bab III (Kebutuhan Nonfungsional dan Batasan)

**Tambahan butir 2 (Keamanan Dasar):** pembatasan akses berbasis role dijaga di sisi server, sehingga pengguna yang mengetik alamat menu di luar role-nya ditolak (HTTP 403). Percobaan login dan pengiriman formulir publik dibatasi jumlahnya per menit. Setiap formulir publik dilengkapi kolom jebakan (*honeypot*) terhadap pengiriman otomatis.

**Tambahan butir 4 (Perlindungan Data Pribadi):** log aktivitas hanya menyimpan nama kolom yang berubah, bukan isi datanya. Untuk layanan, log memuat kode pengajuan, bukan nama atau nomor telepon pengunjung. Percobaan login dengan akun yang tidak dikenal tidak menyimpan nama yang diketik.

**Tambahan batasan sistem:** (5) Pengelolaan akun terpusat: akun hanya dibuat oleh Operator dan password hanya dapat diatur ulang oleh Operator, karena sistem tidak memakai email. Pengelola tidak dapat mengubah akun atau password sendiri.

## 5. Diagram yang diperbarui

| Diagram | Berkas | Keterangan |
|---|---|---|
| ERD | `docs/erd.mmd` (versi 4) | 19 entitas, sesuai database. Tambahan: Log Aktivitas, Pengaturan, atribut `username`, `peran`, `aktif` pada Admin, dan `file_surat` pada Kunjungan. Buka di https://mermaid.live. Dibuat ulang dengan `python tools/buat-erd.py docs/erd.mmd`. |
| Use case role dan log | `docs/usecase-role-dan-log.puml` | Aktor Pengunjung, Pengelola, dan Operator. Tambahkan sebagai use case baru di Bab III. |
| Use case lama (uc1 sampai uc6) | folder diagram Anda | Ganti aktor "Admin" menjadi "Pengelola" atau "Operator" sesuai modul. Use case Kunjungan (uc3) tambah "Mengunggah surat resmi (opsional)" dan "Mengunduh surat resmi". |
| Activity diagram | folder diagram Anda | Activity diagram 2 (pengelolaan konten): langkah login diganti "memasukkan username atau email dan password", dan setelah login "menampilkan menu sesuai role". |

## 6. Tabel keputusan sekolah (Bab III bagian 7)

Isi baris Learning Room dan English Day pada kolom "Keputusan Sekolah": **dihapus dari menu** (revisi sekolah).

## 7. Bahan Bab IV (pengujian)

Pengujian otomatis aplikasi: 141 kasus uji lulus. Contoh kasus untuk tabel black-box:

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Login dengan username benar | Masuk ke dashboard |
| 2 | Login dengan email benar | Masuk ke dashboard |
| 3 | Login dengan password salah | Ditolak dengan pesan "Username/email atau password salah." dan tercatat di log |
| 4 | Login dengan akun nonaktif | Ditolak |
| 5 | Pengelola Galeri membuka alamat menu Kunjungan | HTTP 403 (ditolak) |
| 6 | Pengelola mengakses Kelola Akun atau Log | HTTP 403 (ditolak) |
| 7 | Akun dengan role Galeri dan Kunjungan | Sidebar menampilkan gabungan kedua menu |
| 8 | Operator menurunkan role dirinya sendiri | Ditolak dengan pesan |
| 9 | Operator menonaktifkan satu-satunya operator aktif | Ditolak dengan pesan |
| 10 | Pengelola mengubah berita | Log mencatat akun, role "Pengelola Berita & Prestasi", aksi "Ubah", dan nama kolom yang berubah |
| 11 | Isi berita diubah | Isi tidak tampil di log, hanya nama kolom |
| 12 | Pengunjung mengajukan kunjungan | Log mencatat "Pengunjung", kode pengajuan, tanpa nama atau nomor HP |
| 13 | Unggah surat berformat selain PDF/JPG/PNG atau di atas 5 MB | Ditolak dengan pesan |
| 14 | Unduh surat tanpa login | Diarahkan ke halaman login |
| 15 | Operator mengubah masa simpan log menjadi 7 hari | Log yang lebih lama dari 7 hari langsung dihapus |

## 8. Hal yang perlu disampaikan di bagian saran

- Tampilan belum diuji dengan banyak perangkat nyata (HP berbagai ukuran), sebaiknya diuji sebelum serah terima.
- Akun diberikan melalui operator dengan password sementara. Sebaiknya pengguna meminta operator mengganti password secara berkala.
- Hosting dan domain belum diputuskan sekolah, sehingga data masih berada di komputer pengembang.
