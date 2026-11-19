# Panduan Aplikasi Web SMPN 5 Kota Kupang

Panduan pemakaian untuk pengunjung dan pengelola. Bagian 1 untuk pengunjung (tanpa login), bagian 2 cara masuk, bagian 3 cara pakai per role.

## 1. Untuk pengunjung (tanpa login)

Pengunjung **tidak perlu login atau mendaftar akun**.

**Halaman informasi:** Profil, Guru & Staf, Berita, Prestasi, Galeri, SPMB (info, jadwal, tautan portal resmi), Dokumen & Tautan.

**Empat layanan.** Cara pakainya sama:
1. Buka layanan yang dituju: Kunjungan, Kegiatan, Lomba, atau Reservasi Sarana.
2. Isi formulir, centang persetujuan data pribadi, kirim.
3. Layar sukses menampilkan **kode unik** (contoh `KJG-8F3K29XQ`). **Catat atau foto kode ini.** Kode tidak dikirim lewat email atau WhatsApp.
4. Buka **Cek Status**, masukkan kode, lalu lihat status beserta catatan dan jadwal dari pengelola.

| Layanan | Yang perlu diperhatikan |
|---|---|
| Kunjungan | Surat resmi boleh diunggah (PDF/JPG/PNG, maks 5 MB), opsional. **Bawa surat asli** saat datang. Jadwal pasti ada di Cek Status setelah disetujui. |
| Kegiatan | Ada kuota. Kursi dihitung saat pendaftaran **dikonfirmasi** pengelola. |
| Lomba | Unggah karya (PDF/JPG/PNG, maks 5 MB). Jika status **Revisi**, buka form revisi di halaman Lomba dengan kode dan **4 digit terakhir no. HP**, lalu unggah ulang. Juara tampil di Cek Status. |
| Reservasi | Kalender di halaman Reservasi menampilkan jadwal yang sudah disetujui (tanpa nama pemesan). Pengajuan belum tentu disetujui: pengelola memeriksa bentrok secara manual. |

Batasan: pengiriman form dibatasi jumlahnya per menit. Kalau ditolak karena terlalu banyak percobaan, tunggu satu menit. Sistem **tidak** mengirim notifikasi, jadi pengunjung perlu membuka Cek Status sendiri.

## 2. Masuk ke panel admin

1. Buka `/login`.
2. Isi **Username atau Email** dan password.
3. **Dashboard** menampilkan role Anda dan kartu pintasan menu. Menu di sisi kiri menyesuaikan role. Menu di luar role tidak tampil, dan kalau alamatnya diketik langsung, ditolak (halaman 403).
4. Keluar dengan tombol Keluar.

Aturan akun:
- Akun **dibuat dan di-reset password-nya hanya oleh Operator**. Pengelola tidak bisa mengganti akun atau password sendiri. Lupa password: minta ke Operator.
- Akun tidak dihapus, hanya dinonaktifkan. Akun nonaktif langsung keluar dan tidak bisa login.
- Hanya ada **satu Operator**, yaitu akun email sekolah. Operator tidak bisa menambah Operator lain, hanya memberi role pengelola. Satu akun pengelola boleh punya lebih dari satu role, menunya jadi gabungan.
- Login berhasil dan gagal tercatat di Log History.

## 3. Cara pakai per role

| Role | Menu yang bisa dibuka |
|---|---|
| Operator | Semua menu, ditambah Kelola Akun, Log History, Profil Sekolah, Guru & Staf |
| Pengelola Berita & Prestasi | Berita, Prestasi |
| Pengelola Galeri | Galeri (termasuk foto Fasilitas) |
| Pengelola SPMB & Pengumuman | Pengumuman & SPMB |
| Pengelola Akademik | Dokumen & Tautan |
| Pengelola Kunjungan | Kunjungan |
| Pengelola Kegiatan | Kegiatan dan peserta |
| Pengelola Lomba | Lomba dan pendaftar |
| Pengelola Reservasi & Sarana | Reservasi, Sarana |

Aturan umum: foto JPG/PNG maksimal 5 MB, kolom bertanda `*` wajib diisi, dan setiap tambah, ubah, hapus, serta verifikasi **tercatat di Log History** (nama kolom, bukan isi data).

### 3.1 Operator

Satu-satunya role yang mengelola akun, profil, guru, dan log. Bisa membuka semua menu lain.

**Kelola Akun** (menu Sistem):
1. **Tambah akun**: isi nama, username (huruf, angka, strip, garis bawah, tanpa spasi), email, password sementara beserta konfirmasinya, centang role pengelola (minimal satu, tanpa pilihan Operator), dan status aktif.
2. **Ubah role pengelola**: buka akun, ubah centang role, simpan.
3. **Reset password**: buka akun, isi password baru, simpan, lalu beri tahu pemiliknya. Sarankan penggantian berkala.
4. **Nonaktifkan** akun yang tidak dipakai lagi (tidak ada tombol hapus).
5. Akun Operator tidak bisa diubah role dan statusnya, dan Operator tidak bisa menaikkan akun lain menjadi Operator. Yang bisa diubah pada akun Operator hanya data dan password.

**Profil Sekolah**: satu form berisi nama, NPSN, akreditasi, kepala sekolah beserta fotonya, sambutan, sejarah, visi, misi, struktur organisasi, alamat, telepon, dan email. Datanya dipakai di beranda, halaman profil, dan footer. Setelah simpan, cek halaman publik.

**Guru & Staf**: tambah, ubah, hapus. Isi nama, kategori (Pimpinan/Guru/Staf), jabatan, mapel, urutan tampil, foto, dan aktif. **NIP hanya tampil di admin**, tidak di halaman publik.

**Log History**: daftar aktivitas dengan filter role, modul, aksi, akun, dan tanggal. Di sini juga mengatur **lama penyimpanan log** (bawaan 30 hari, bisa 1 sampai 365). Log yang lebih lama dihapus otomatis.

### 3.2 Pengelola Berita & Prestasi
- **Berita**: Tambah, lalu isi judul, kategori (Kegiatan/Prestasi/Pengumuman/Mading Siswa), ringkasan (opsional), isi, tanggal, gambar utama, dan status. **Draf** = belum tampil di situs, **Terbit** = tampil.
- **Prestasi**: nama prestasi, nama siswa/tim, tingkat (Kecamatan/Kota/Provinsi/Nasional), tahun, deskripsi, foto.

### 3.3 Pengelola Galeri
**Galeri**: unggah foto dengan judul dan kategori (Kegiatan, Fasilitas, Prestasi). Foto berkategori **Fasilitas** tampil sebagai fasilitas sekolah.

### 3.4 Pengelola SPMB & Pengumuman
Satu halaman **Pengumuman & SPMB** berisi tiga bagian:
- **Banner pengumuman**: teks maks 120 karakter, tautan opsional (diawali `https://` atau `/`), tampil sampai tanggal tertentu, aktif atau tidak.
- **Info SPMB**: tahun ajaran (format `2027/2028`), status (Segera dibuka / Pendaftaran dibuka / Pendaftaran ditutup), kuota, tautan portal resmi Dinas, persyaratan.
- **Jadwal**: tahap, tanggal mulai, tanggal selesai (opsional), keterangan.

SPMB di aplikasi ini **hanya informasi dan tautan**, bukan pendaftaran.

### 3.5 Pengelola Akademik
**Dokumen & Tautan**: isi judul dan kategori, lalu pilih unggah berkas atau isi alamat tautan. Tampil di halaman publik Dokumen.

### 3.6 Pengelola Kunjungan
1. Buka **Kunjungan**, saring berdasarkan status kalau perlu.
2. Klik pengajuan untuk melihat rincian (nama, instansi, keperluan, tanggal).
3. Kalau ada surat, klik unduh. Surat tersimpan privat dan hanya bisa diunduh setelah login.
4. **Setujui**: isi **Jadwal Konfirmasi** (wajib). **Tolak**: catatan alasan wajib.
5. Hasilnya muncul di Cek Status pengunjung. Nama pengelola yang memverifikasi tercatat di halaman rincian.

### 3.7 Pengelola Kegiatan
1. **Kegiatan**, lalu Tambah: nama, deskripsi, tanggal, jam mulai dan selesai, lokasi, **kuota**.
2. Buka **Peserta** pada kegiatan itu. Untuk tiap pendaftar, pilih **Konfirmasi** atau **Tolak**.
3. Kuota berkurang hanya saat **Konfirmasi**. Kalau kuota penuh, konfirmasi berikutnya ditolak sistem. Kuota tidak bisa diturunkan di bawah jumlah peserta yang sudah dikonfirmasi.

### 3.8 Pengelola Lomba
1. **Lomba**, lalu Tambah: nama, kategori (Akademik/Non-akademik), deskripsi, tanggal buka dan tutup, kuota.
2. Buka daftar pendaftar, lalu klik satu pendaftar. Unduh karyanya (berkas privat).
3. **Penilaian**: pilih status Menunggu / Diterima / **Revisi** / Ditolak. Catatan wajib untuk Revisi dan Ditolak. Isi **Juara** manual setelah penilaian (misalnya "Juara 1").
4. Status **Revisi**: peserta mengunggah ulang karyanya dengan kode dan 4 digit HP. Periksa lagi dan nilai ulang.
5. Lomba tidak bisa dihapus selama masih ada pendaftar.

### 3.9 Pengelola Reservasi & Sarana
**Sarana** (daftar yang dapat dipinjam): nama, kategori (Ruang/Alat), kapasitas, status (Tersedia / Dalam perbaikan). Sarana yang masih punya reservasi tidak bisa dihapus.

**Reservasi**:
1. Buka pengajuan. Halaman rincian menampilkan **jadwal lain yang sudah disetujui** untuk sarana itu.
2. **Periksa bentrok secara manual** (sistem tidak menolak otomatis), lalu centang "Saya sudah memeriksa ketersediaan".
3. **Setujui** atau **Tolak**. Catatan alasan wajib saat menolak, misalnya jadwal bentrok.
4. Yang disetujui tampil di kalender publik tanpa nama dan keperluan.

## 4. Arti status

| Status | Arti |
|---|---|
| Menunggu | Baru diajukan, belum diperiksa |
| Disetujui / Diterima / Dikonfirmasi | Lolos verifikasi (istilahnya beda per layanan) |
| Revisi | Hanya Lomba: peserta diminta mengunggah ulang |
| Ditolak | Tidak lolos, alasan ada di catatan |

## 5. Keamanan dan data pribadi

- Data pengunjung (nama, instansi, no. HP, surat, karya) hanya bisa dilihat pengelola yang login. Log tidak menyimpan isinya.
- Jangan membagikan password. Jangan memakai satu akun bersama-sama supaya log bisa dilacak per orang.
- Jangan membuka data pengunjung di tempat umum atau menyalinnya ke aplikasi lain.
- Berkas unggahan disimpan di folder privat. Admin mengunduhnya lewat tombol di halaman rincian, bukan lewat tautan publik.

## 6. Pertanyaan umum

| Masalah | Jawaban |
|---|---|
| Menu tidak ada, atau halaman 403 | Role akun belum mencakup menu itu. Minta Operator menambahkan role. |
| Lupa password | Hubungi Operator untuk reset. |
| Gagal unggah foto | Maksimal 5 MB, hanya JPG/PNG. |
| Berita belum tampil | Cek statusnya: harus **Terbit**, bukan Draf. |
| Pengunjung lupa kode | Kode tidak bisa dipulihkan otomatis. Pengelola dapat mencarinya di daftar pengajuan lewat nama pengirim. |
| "Terlalu banyak percobaan" | Tunggu satu menit, lalu ulangi. |
