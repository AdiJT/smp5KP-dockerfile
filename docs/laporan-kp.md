**LAPORAN KERJA PRAKTEK  
**

**Perancangan Sistem Informasi Profil, Publikasi, dan Layanan Administrasi Berbasis Web (Web Profile & Service System) pada SMPN 5 Kota Kupang**

(Logo Universitas Nusa Cendana)

Disusun Oleh:

**1. Nama Mahasiswa (NIM)**

**2. Dst………………………**

**  
  
  
Program Studi Ilmu Komputer  
Fakultas Sains dan Teknik  
Universitas Nusa Cendana  
Tahun**

**  
**

# HALAMAN PENGESAHAN

Judul :  
Nama Mahasiswa : 1. ………………. (NIM)

> 2\. ………………. (NIM)
>
> 3\. Dst.

Semester/Angkatan :  
Fakultas :  
Program Studi :

**Selesai diperiksa dan disetujui**

**Nama Kota, Tanggal, Bulan, Tahun**

Dosen Pembimbing KP Koordinator Program Studi

> **<u>(Nama Lengkap & Gelar)</u>** **<u>(Nama Lengkap & Gelar)</u>**

**NIP.** **NIP.**

**  
**

# SURAT KETERANGAN SELESAI MELAKSANAKAN KERJA PRAKTEK

(Contoh Surat bisa dilihat di lampiran panduan ini)

**ABSTRAK**

Kata kunci: sistem informasi, website sekolah, profil sekolah, publikasi, CMS, layanan administrasi.

**ABSTRACT**

# KATA PENGANTAR

(Bagian ini berisi ucapan syukur, tujuan penulisan laporan, serta pihak-pihak yang telah membantu selama pelaksanaan KP).

# DAFTAR ISI

# DAFTAR GAMBAR

(Berisi daftar gambar dalam laporan jika ada).

# DAFTAR TABEL

(Berisi daftar tabel dalam laporan).

# BAB I PENDAHULUAN

## 1.1 Latar Belakang

Perkembangan teknologi informasi saat ini memberikan peluang bagi lembaga pendidikan untuk menyampaikan informasi secara lebih cepat, mudah, dan luas kepada masyarakat. Website sekolah menjadi salah satu media yang dapat dimanfaatkan untuk memperkenalkan profil sekolah, menyampaikan informasi penting, serta mempublikasikan berbagai kegiatan dan prestasi siswa. Oleh karena itu, pemanfaatan teknologi informasi melalui website diharapkan dapat mendukung peningkatan kualitas pelayanan informasi dan promosi sekolah secara digital.

SMPN 5 Kupang sebenarnya telah memiliki website resmi dengan alamat smpnegeri5kupang.sch.id yang dibangun menggunakan Google Sites oleh Tim TIK OSIS pada tahun 2022. Namun, berdasarkan penelusuran yang kami lakukan pada November 2026, website tersebut belum dimanfaatkan secara optimal. Dari 15 halaman yang tersedia, 7 halaman hanya berisi judul tanpa konten (antara lain Jadwal, File Kurikulum, Staf, dan Mading Online), sementara berita terakhir yang dipublikasikan berasal dari tahun 2024. Website juga belum menyajikan informasi penting seperti sejarah sekolah, profil kepala sekolah, struktur organisasi, data sarana prasarana, data guru yang lengkap, maupun informasi Sistem Penerimaan Murid Baru (SPMB, sebelumnya dikenal sebagai PPDB).

Kondisi tersebut menunjukkan bahwa permasalahan utama bukan pada ketiadaan media informasi, melainkan pada pengelolaan konten yang tidak berkelanjutan. Website yang dikelola oleh siswa berisiko terhenti pembaruannya ketika pengelolanya lulus, dan Google Sites tidak menyediakan panel pengelolaan yang terstruktur bagi guru atau operator sekolah. Akibatnya, masyarakat, khususnya calon murid dan orang tua, masih kesulitan memperoleh informasi resmi yang lengkap dan terkini, sehingga informasi tetap banyak disampaikan melalui media fisik atau pesan percakapan. Sebagai contoh, terdapat pengalaman anggota kelompok kami saat ingin mendaftarkan adik nya namun mengalami kesulitan mendapatkan informasi penerimaan murid baru tanpa melalui pihak yang memiliki akses langsung ke sekolah.

Selain masalah publikasi, website yang ada belum mendukung layanan interaktif. Layanan digital yang tersedia hanya berupa tautan Google Form untuk cetak kwitansi dan berkas surat peminjaman di Google Drive, sedangkan halaman Pengunjung Perpustakaan belum berisi apa pun. Berdasarkan observasi awal, proses administrasi seperti pencatatan buku tamu, pengajuan pemakaian sarana/ruang, serta pendataan peserta lomba maupun kegiatan masih dilakukan secara manual. Hal ini berpotensi menyebabkan penumpukan berkas, kehilangan data, serta lambatnya proses verifikasi oleh pihak sekolah.

Melihat kondisi tersebut, kami berinisiatif membantu SMPN 5 Kupang dengan merancang ulang website sekolah menjadi sistem informasi profil, publikasi, dan layanan berbasis web. Sistem dibangun menggunakan framework Laravel dan basis data MySQL, serta dilengkapi Content Management System (CMS) sehingga guru atau operator sekolah dapat mengelola konten secara mandiri tanpa keahlian pemrograman. Website dirancang untuk menyajikan profil sekolah, data guru dan staf, sarana prasarana, berita kegiatan, prestasi siswa, serta pengumuman penting termasuk informasi SPMB. Selain itu, sistem dilengkapi dengan 4 (empat) fitur layanan terintegrasi:

1.  Pendaftaran Kunjungan/Tamu: Memfasilitasi pengunjung atau instansi luar yang ingin berkunjung agar dapat mengajukan jadwal secara online dan memantau statusnya.

2.  Pendaftaran Lomba & Unggah Karya: Memfasilitasi peserta untuk mendaftar lomba yang diadakan sekolah, mengunggah berkas karya, dan melihat hasil verifikasi dari panitia.

3.  Reservasi Sarana: Memfasilitasi guru/komite untuk mengajukan pemakaian ruang atau alat sekolah secara terpusat, sehingga jadwal yang telah disetujui dapat ditampilkan pada kalender pemakaian sarana.

4.  Pendaftaran Kegiatan Sekolah: Memungkinkan masyarakat atau siswa untuk mendaftar pada kegiatan sekolah (seperti open house atau sosialisasi) dengan pengelolaan kuota peserta yang terukur.

Agar sistem tidak mengalami kondisi yang sama dengan website sebelumnya, perancangan juga memperhatikan aspek keberlanjutan, yaitu penunjukan operator dari pihak sekolah, penyediaan buku panduan, serta pelatihan pengelolaan sebelum serah terima. Melalui sistem terintegrasi ini, kami berharap dapat memberikan kontribusi nyata kepada SMPN 5 Kupang dalam meningkatkan keterbukaan informasi, mempermudah pengelolaan publikasi, serta menjadikan layanan administrasi sekolah lebih efisien dan terpusat.

## 1.2 Rumusan Masalah

Berdasarkan latar belakang di atas, rumusan masalah dalam kegiatan ini adalah:

1.  Bagaimana merancang website sekolah yang informasinya lengkap serta dapat dikelola secara mandiri dan berkelanjutan oleh guru atau operator SMPN 5 Kupang?

2.  Bagaimana menyajikan informasi resmi sekolah, termasuk profil, berita, prestasi, dan informasi SPMB, agar mudah diakses oleh masyarakat?

3.  Bagaimana mendigitalisasi layanan kunjungan tamu, pendaftaran lomba, reservasi sarana, dan pendaftaran kegiatan sekolah agar lebih terpusat dan mudah diverifikasi?

## 1.3 Batasan Masalah

Batasan masalah menjelaskan ruang lingkup pembahasan dalam laporan Kerja Praktek agar tidak terlalu luas dan tetap fokus pada tujuan yang ingin dicapai. Bagian ini memuat pembatasan aspek-aspek tertentu, seperti fitur sistem, area penelitian, atau metode yang digunakan. Dengan adanya batasan masalah, diharapkan pembahasan menjadi lebih terarah dan mendalam.

## 1.4 Lokasi dan Waktu

Subbab ini menjelaskan secara rinci tempat pelaksanaan Kerja Praktek, termasuk nama instansi, alamat, serta unit atau bagian tempat mahasiswa melaksanakan kegiatan. Selain itu, dicantumkan pula periode waktu pelaksanaan KP, mulai dari tanggal mulai hingga selesai, sehingga memberikan gambaran durasi kegiatan yang dilakukan.

## 1.5 Tujuan dan Manfaat

### 1.5.1 Tujuan

1.  Merancang dan membangun sistem informasi profil, publikasi, dan layanan berbasis web pada SMPN 5 Kupang menggunakan framework Laravel dan MySQL.

2.  Menyediakan CMS yang sederhana sehingga guru atau operator dapat memperbarui konten website tanpa bergantung pada pihak luar.

3.  Menyajikan informasi sekolah yang lengkap dan terkini, termasuk informasi SPMB, dalam satu website resmi.

4.  Menyediakan empat layanan digital (kunjungan tamu, pendaftaran lomba, reservasi sarana, dan pendaftaran kegiatan) yang dilengkapi fitur pelacakan status pengajuan.

### 1.5.2 Manfaat

- **Bagi SMPN 5 Kupang:** memiliki website resmi yang terkelola, mengurangi pencatatan manual, serta data pengajuan layanan tersimpan secara terpusat dan mudah ditelusuri.

- **Bagi masyarakat, calon murid, dan orang tua:** memperoleh informasi resmi sekolah dan SPMB dengan mudah kapan saja, serta dapat mengajukan layanan dan memantau statusnya secara online.

- **Bagi guru dan staf:** mempermudah publikasi kegiatan dan prestasi, serta mempercepat proses verifikasi pengajuan layanan.

- **Bagi mahasiswa:** menerapkan ilmu rekayasa perangkat lunak dan pengembangan web pada kasus nyata, serta memperoleh pengalaman bekerja sama dengan mitra.

## 1.6 Metode Pengumpulan Data

Metode pengumpulan data menjelaskan teknik yang digunakan dalam memperoleh data dan informasi yang diperlukan selama pelaksanaan Kerja Praktek. Metode yang umum digunakan antara lain:

- Observasi: pengamatan langsung terhadap aktivitas atau sistem yang berjalan di instansi.

- Wawancara: pengumpulan data melalui tanya jawab dengan pihak terkait.

- Dokumentasi: pengumpulan data dari dokumen, arsip, atau laporan yang tersedia.  
  Penjelasan metode harus disesuaikan dengan kebutuhan dan relevansi terhadap permasalahan yang dikaji.

## 1.7 Sistematika Penulisan

Sistematika penulisan menjelaskan susunan atau struktur laporan Kerja Praktek secara keseluruhan, mulai dari BAB I hingga BAB V. Bagian ini memberikan gambaran isi setiap bab secara ringkas, sehingga memudahkan pembaca dalam memahami alur pembahasan laporan. Umumnya terdiri dari:

- **BAB I Pendahuluan**: berisi latar belakang, rumusan masalah, tujuan, dan sistematika penulisan.

- **BAB II Landasan Teori**: memuat teori-teori yang mendukung pembahasan.

- **BAB III Analisis dan Perancangan Sistem**: berisi analisis sistem dan rancangan solusi.

- **BAB IV Implementasi Sistem**: menjelaskan hasil implementasi dan pengujian sistem.

- **BAB V Penutup**: berisi kesimpulan dan saran.

# BAB II LANDASAN TEORI

## 2.1 Konsep Dasar

Subbab ini memuat landasan teori yang menjadi dasar dalam pelaksanaan dan penyusunan laporan Kerja Praktek (KP). Teori-teori yang disajikan harus relevan dengan topik atau permasalahan yang diangkat, baik berupa konsep, definisi, metode, maupun prinsip-prinsip yang mendukung penyelesaian masalah. Sumber teori dapat berasal dari buku, jurnal ilmiah, maupun referensi terpercaya lainnya. Penyajian teori diharapkan mampu memberikan pemahaman yang jelas serta menjadi acuan dalam analisis dan perancangan sistem pada bab selanjutnya.

## 2.2 *Software* Pendukung

Subbab ini menjelaskan perangkat lunak (*software*) yang digunakan dalam pelaksanaan Kerja Praktek, khususnya dalam pengembangan atau analisis sistem. Penjelasan mencakup nama *software*, fungsi, serta alasan penggunaannya dalam mendukung penyelesaian tugas atau proyek KP. *Software* yang dijelaskan dapat berupa bahasa pemrograman, *framework*, *database, tools* desain, maupun aplikasi pendukung lainnya. Uraian pada bagian ini bertujuan untuk memberikan gambaran mengenai teknologi yang digunakan serta relevansinya terhadap sistem yang dikembangkan.

# BAB III ANALISIS DAN PERANCANGAN SISTEM

## 3.1 Alat dan Bahan

Subbab ini menjelaskan perangkat yang digunakan dalam pelaksanaan KP, meliputi perangkat keras (*hardware*) dan perangkat lunak (*software*). Uraian mencakup jenis serta fungsi perangkat dalam mendukung pengembangan atau analisis sistem.

## 3.2 Analisis Sistem Lama

**1. Analisis Sistem Berjalan**

SMPN 5 Kupang telah memiliki website di alamat smpnegeri5kupang.sch.id yang dibangun menggunakan Google Sites oleh Tim TIK OSIS (copyright 2022). Hasil penelusuran terhadap seluruh halaman website pada November 2026 dirangkum sebagai berikut:

| **No** | **Menu / Halaman**                  | **Kondisi Saat Ini**                                                                                                        |
|--------|-------------------------------------|-----------------------------------------------------------------------------------------------------------------------------|
| 1      | Beranda                             | Sambutan singkat, 1 berita terkini (Hari Pendidikan 2024), bagian Kabar Sekolah dan Video, alamat, email, dan media sosial. |
| 2      | Test                                | Halaman uji coba tanpa isi yang tampil di menu utama.                                                                       |
| 3      | File Kurikulum                      | Hanya judul, tanpa berkas.                                                                                                  |
| 4      | Visi dan Misi                       | Berisi visi dan 8 misi; masih memuat "Nilai US/UN" yang sudah tidak berlaku dan terdapat salah ketik.                       |
| 5      | Literasi                            | Hanya judul (halaman induk).                                                                                                |
| 6      | Literasi \> Mading Online           | Hanya judul.                                                                                                                |
| 7      | Literasi \> Pengunjung Perpustakaan | Hanya judul; belum ada buku tamu perpustakaan.                                                                              |
| 8      | Literasi \> Learning Room           | Tautan ke platform learningroom.id (guru dan siswa); kontak bantuan memakai nomor WhatsApp pribadi.                         |
| 9      | Berita                              | 4 berita; terbaru tahun 2024.                                                                                               |
| 10     | Jadwal                              | Hanya judul.                                                                                                                |
| 11     | English Day                         | Tautan ke materi Google Slides.                                                                                             |
| 12     | Staf                                | Hanya judul.                                                                                                                |
| 13     | Staf \> Nankatsu                    | 8 foto staf dengan nama panggilan, tanpa jabatan.                                                                           |
| 14     | Adm. TU                             | Tombol unduh surat peminjaman (Google Drive).                                                                               |
| 15     | Adm. TU \> Cetak Kwitansi           | Formulir Google Form.                                                                                                       |

Kelemahan sistem berjalan:

1.  7 dari 15 halaman tidak berisi konten, dan halaman uji coba ("Test") tampil di menu utama.

2.  Konten tidak diperbarui sejak 2024, sedangkan keterangan copyright masih tahun 2022.

3.  Tidak tersedia informasi SPMB, sejarah sekolah, profil kepala sekolah, struktur organisasi, sarana prasarana, dan data guru yang lengkap.

4.  Prestasi siswa hanya tersebar di halaman berita, tanpa halaman khusus.

5.  Layanan interaktif terbatas pada Google Form dan berkas Google Drive yang terpisah-pisah; data tidak terpusat dan pengaju tidak dapat memantau status pengajuan.

6.  Pengelolaan bergantung pada Tim TIK OSIS (siswa) sehingga berisiko terhenti ketika pengelola lulus; tidak ada panel admin yang terstruktur dan pembagian hak akses.

Kelemahan tersebut menjadi dasar kebutuhan sistem baru yang diuraikan pada bagian berikutnya. Fitur website lama yang masih digunakan akan dikonfirmasi kepada pihak sekolah (lihat bagian 7).

## 3.3 Analisis Sistem Baru

**2. Deskripsi Umum Sistem**

Sistem ini dirancang sebagai platform terintegrasi yang memadukan fungsi Company Profile (Web Profil Sekolah) dengan Sistem Informasi Layanan. Sistem bertujuan untuk mempublikasikan informasi sekolah secara digital serta mendigitalisasi 4 layanan administrasi dasar yang selama ini mungkin masih manual.

Sistem terbagi menjadi dua antarmuka utama:

1.  Halaman Publik (Frontend): Diakses oleh pengunjung, siswa, atau guru untuk melihat profil sekolah dan mengajukan layanan.

2.  Panel Admin (Backend/CMS): Diakses oleh operator/guru untuk mengelola konten web dan memverifikasi pengajuan layanan.

**3. Kebutuhan Fungsional (Functional Requirements)**

A. Modul Web Profil & CMS (Content Management System)

1.  Manajemen Profil Sekolah: Admin dapat mengedit konten statis (Sejarah, Visi Misi, Struktur Organisasi, Profil Kepala Sekolah).

2.  Manajemen Guru & Staf: Admin dapat menambah, mengedit, dan menghapus data guru/staf (Nama, Jabatan, Foto).

3.  Manajemen Fasilitas & Galeri: Admin dapat mengunggah dan menghapus foto fasilitas serta galeri kegiatan sekolah.

4.  Manajemen Berita & Prestasi: Admin dapat mempublikasikan berita artikel sekolah dan daftar prestasi siswa.

5.  Manajemen Pengumuman & Informasi SPMB: Admin dapat mempublikasikan pengumuman penting, termasuk persyaratan, jadwal, dan tautan ke portal SPMB resmi Dinas Pendidikan.

6.  Halaman Publik: Pengunjung dapat melihat seluruh informasi profil, berita, prestasi, pengumuman (termasuk SPMB), dan kontak sekolah secara responsif (mobile-friendly).

B. Modul Layanan Kunjungan / Tamu

6.  Form Pengajuan: Pengunjung mengisi form (Nama, Instansi, Tanggal, Keperluan).

7.  Verifikasi Admin: Admin dapat menyetujui/menolak pengajuan dan menginput jadwal konfirmasi.

8.  Cek Status: Pengunjung dapat melacak status pengajuan menggunakan kode unik.

C. Modul Pendaftaran Lomba

9.  Manajemen Lomba: Admin dapat membuat data lomba (Nama Lomba, Kategori, Deadline).

10. Pendaftaran & Upload: Peserta mendaftar dan mengunggah berkas karya (format PDF/Gambar, maksimal 5MB).

11. Verifikasi & Penilaian: Admin dapat mengubah status (Diterima/Revisi/Ditolak) dan menginput juara secara manual.

12. Cek Status: Peserta dapat melihat status pendaftaran (menggunakan kode pendaftaran unik) dan catatan dari panitia.

D. Modul Reservasi Sarana

13. Pengajuan Sarana: Guru/Komite mengajukan pemakaian ruang/alat (Pilih Sarana, Tanggal, Jam, Keperluan).

14. Verifikasi Admin: Admin mengecek ketersediaan secara manual (tanpa validasi bentrok otomatis) lalu menyetujui/menolak.

15. Kalender Pemakaian Sarana: Jadwal sarana yang disetujui otomatis tampil di halaman kalender pemakaian sarana pada halaman publik.

16. Cek Status: Pengaju dapat melihat status pengajuan menggunakan kode unik.

E. Modul Pendaftaran Kegiatan Sekolah

16. Manajemen Kegiatan: Admin membuat acara sekolah beserta batas maksimal kuota peserta.

17. Pendaftaran Peserta: Pengunjung/siswa mendaftar melalui form yang disediakan.

18. Verifikasi & Kuota: Admin mengelola daftar peserta. Kuota berkurang otomatis saat status peserta dikonfirmasi.

19. Cek Status: Peserta dapat melihat status konfirmasi pendaftaran menggunakan kode unik.

**4. Kebutuhan Non-Fungsional (Non-Functional Requirements)**

1.  Platform & Responsivitas: Berbasis web dan wajib responsif (nyaman diakses via *smartphone* maupun *desktop*).

2.  Keamanan Dasar: Password admin di-hash, pembatasan sesi login, proteksi CSRF bawaan Laravel, serta validasi berkas unggahan berdasarkan ekstensi dan tipe isi (MIME) dengan batas ukuran 5MB (hanya PDF/JPG/PNG). Berkas disimpan di luar folder publik dengan nama acak.

3.  Kemudahan Penggunaan (Usability): Antarmuka admin (CMS) dirancang sederhana karena akan dikelola oleh guru/operator sekolah untuk kemudahan.

4.  Perlindungan Data Pribadi: Data pribadi pengaju dan peserta (termasuk siswa di bawah umur) dikumpulkan seperlunya, disertai persetujuan pengguna, dan hanya dapat diakses oleh admin, mengacu pada UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.

5.  Keberlanjutan Pengelolaan: Disediakan buku panduan admin dan pelatihan bagi operator yang ditunjuk sekolah agar website dapat terus diperbarui setelah serah terima.

6.  Teknologi: Framework Laravel (PHP) + MySQL.

**5. Batasan Sistem (System Constraints)**

1.  Tanpa Notifikasi Otomatis: Status pengajuan/verifikasi tidak dikirim via Email/WhatsApp otomatis, melainkan harus dicek mandiri oleh pengguna melalui halaman "Cek Status".

2.  Tanpa E-Ticket/QR Code: Konfirmasi agenda sekolah hanya berupa status di web.

3.  Logika Reservasi Sederhana: Tidak ada sistem *auto-booking* atau pencegahan bentrok jadwal yang kompleks; admin memiliki kendali penuh untuk menolak jika jadwal tumpang tindih.

4.  Informasi SPMB Bersifat Publikasi: Proses pendaftaran murid baru tetap dilakukan melalui sistem resmi Dinas Pendidikan; website hanya menyajikan informasi dan tautan.

**6. Rencana Tahapan Pengembangan (Prototyping Process Model)**  
Sesuai dengan model pengembangan perangkat lunak *Prototyping* yang digunakan, proyek ini akan dijalankan melalui siklus berulang (*iterative*) dengan tahapan sebagai berikut:

1.  Communication (Komunikasi):  
    Mengumpulkan data melalui observasi dan wawancara dengan pihak SMPN 5 Kota Kupang. Tahap ini menghasilkan pemahaman awal mengenai permasalahan, kebutuhan informasi web profil, serta 4 layanan operasional yang akan didigitalisasi.

2.  Planning (Perencanaan):  
    Menyusun pemodelan teknis sistem secara cepat. Tahap ini mencakup pembuatan *Use Case Diagram*, *Flowchart*, dan *Entity Relationship Diagram* (ERD) sebagai fondasi logika sistem dan struktur database.

3.  Modeling Design (Desain Model):  
    Merancang desain antarmuka pengguna (UI/UX) atau *prototype* untuk halaman publik dan panel admin. Desain ini kemudian dievaluasi bersama pihak sekolah agar mudah dipahami sebelum masuk ke tahap *coding*.

4.  Construction of Prototype (Konstruksi Prototipe):  
    Tahap *coding* (penulisan kode program). Membangun halaman publik, panel admin (CMS), serta fitur transaksional (Kunjungan, Lomba, Reservasi, Agenda) menggunakan *stack* teknologi yang telah ditentukan (Laravel + MySQL) berdasarkan desain yang telah disetujui.

5.  Deployment, Delivery & Feedback (Penerapan & Umpan Balik):  
    Sistem diuji coba langsung oleh pihak sekolah (*Black-box Testing dan User Acceptance Testing dengan kuesioner System Usability Scale/SUS*). Jika ada masukan atau revisi, proses akan beriterasi kembali ke tahap *Quick Plan/Modeling*. Jika sistem sudah sesuai, akan dilakukan pelatihan (*training*) kepada guru/operator, lalu ditutup dengan penyerahan sistem (*handover*) untuk siap digunakan.

## 3.4 Perancangan *Input* dan *Output*

**2. Metode**

Prototyping Process Model

<img src="media/image1.png" style="width:6.5in;height:0.96806in" />

1\. Communication (Komunikasi)  
Melakukan observasi dan wawancara dengan pihak SMPN 5 Kupang untuk mengumpulkan kebutuhan informasi web profil dan masalah operasional layanan (kunjungan, lomba, reservasi, kegiatan), termasuk evaluasi terhadap website sekolah yang sudah ada.

2\. Planning (Perencanaan)  
Menyusun pemodelan teknis sistem, meliputi pembuatan *Use Case Diagram*, *Flowchart*, dan *Entity Relationship Diagram (ERD)* sebagai fondasi logika dan struktur database.

3\. Modeling Design (Desain model)  
Merancang desain antarmuka (UI/UX) atau *prototype* (menggunakan Figma/Stitch) untuk halaman publik dan admin, agar mudah dipahami oleh pihak sekolah sebelum masuk ke tahap *coding*.

4\. Construction of Prototype (Konstruksi)  
Tahap *coding* (implementasi). Membangun aplikasi web sesuai desain yang telah disetujui, mencakup halaman profil, CMS, dan fitur 4 layanan menggunakan framework Laravel (PHP) dan basis data MySQL.

5\. Deployment, Delivery & Feedback (Evaluasi)  
Sistem diuji dengan Black-box Testing dan User Acceptance Testing (UAT) bersama pihak sekolah, disertai kuesioner System Usability Scale (SUS). Jika ada masukan atau revisi, proses akan beriterasi kembali ke tahap desain/sistem. Jika sudah disetujui, sistem diserahkan sepenuhnya (*Finish*).

**Entity Relationship Diagram:**

<img src="media/image2.png" style="width:7.10556in;height:8.51042in" />

**Use Case:**<img src="media/image3.png" style="width:6.68182in;height:6.78676in" /><img src="media/image4.png" style="width:6.5in;height:6.21458in" />

**Activity Diagram:**

**-** Activity diagram 1

<img src="media/image5.png" style="width:6.84849in;height:8.05721in" />

**-**Activity Diagram  
<img src="media/image6.png" style="width:6.79149in;height:4.48485in" />

# BAB IV IMPLEMENTASI SISTEM

## 4.1 Implementasi Sistem

Subbab ini menjelaskan proses implementasi sistem yang telah dilakukan, meliputi penerapan hasil perancangan ke dalam bentuk sistem yang dapat digunakan. Uraian dapat disertai tampilan sistem serta penjelasan fungsi utama yang telah diimplementasikan.

## 4.2 Implementasi Program

Subbab ini menjelaskan program atau kode yang dikembangkan dalam sistem. Penjelasan mencakup struktur program, fungsi utama, serta bagian penting dari kode yang mendukung jalannya sistem.

# BAB V PENUTUP

## 5.1 Kesimpulan

Subbab ini berisi ringkasan hasil pelaksanaan Kerja Praktek berdasarkan tujuan yang telah ditetapkan. Kesimpulan disusun secara jelas dan mencerminkan hasil analisis serta implementasi yang telah dilakukan.

## 5.2 Saran

Subbab ini memuat saran yang ditujukan untuk pengembangan sistem di masa mendatang maupun perbaikan terhadap pelaksanaan Kerja Praktek. Saran disusun secara logis dan relevan dengan hasil yang diperoleh.

# DAFTAR PUSTAKA

Bagian ini memuat seluruh referensi yang digunakan dalam penyusunan laporan. Sumber pustaka harus berasal dari bahan yang dipublikasikan dan dapat diakses oleh umum seperti buku, jurnal, maupun sumber ilmiah lainnya. Penulisan daftar pustaka menggunakan gaya IEEE, sebagaimana yang dapat dihasilkan melalui aplikasi manajemen referensi seperti Zotero atau Mendeley.

# LAMPIRAN

1.  Kartu Monitoring dengan Dosen Pembimbing KP

**KARTU MONITORING KERJA PRAKTEK (KP)  
(Dosen Pembimbing)**

> Nama Mahasiswa :
>
> NIM :
>
> Program Studi :
>
> Judul KP :
>
> Dosen Pembimbing :

| No  | Tanggal | Materi Konsultasi | Catatan/Masukan Dosen | Tanda Tangan |
|-----|---------|-------------------|-----------------------|--------------|
|     |         |                   |                       |              |
|     |         |                   |                       |              |
|     |         |                   |                       |              |
|     |         |                   |                       |              |
|     |         |                   |                       |              |
|     |         |                   |                       |              |
|     |         |                   |                       |              |
|     |         |                   |                       |              |

> **Catatan:** Minimal **5 (lima) kali** pertemuan wajib dilakukan.
>
> Dosen Pembimbing KP
>
> (\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_)
>
> NIP.

2.  Kartu Monitoring dengan Instansi tempat KP

> **KARTU MONITORING KERJA PRAKTEK (KP)  
> (Penanggung Jawab Lapangan/Instansi)**
>
> Nama Mahasiswa :
>
> NIM :
>
> Instansi :
>
> Penanggung Jawab :
>
> Jabatan :
>
> Periode KP :

| No  | Tanggal | Kegiatan | Evaluasi/Catatan Pembimbing | Tanda Tangan |
|-----|---------|----------|-----------------------------|--------------|
|     |         |          |                             |              |
|     |         |          |                             |              |
|     |         |          |                             |              |
|     |         |          |                             |              |
|     |         |          |                             |              |
|     |         |          |                             |              |
|     |         |          |                             |              |

> **Catatan**: Minimal **5 (lima) kali** monitoring wajib dilakukan.
>
> Penanggung Jawab
>
> (\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_)
>
> NIP.

3.  Form Penilaian dari Instansi

<img src="media/image7.jpeg" style="width:1.24375in;height:0.99653in" />KEMENTERIAN PENDIDIKAN TINGGI,

SAINS, DAN TEKNOLOGI

> UNIVERSITAS NUSA CENDANA
>
> FAKULTAS SAINS DAN TEKNIK
>
> **PROGRAM STUDI ILMU KOMPUTER**

Jln. Adisucipto - Penfui, Kotakpos 104 Kupang 85001 NTT

E-mail : [<u>info.fst@undana.ac.id</u>](mailto:info.fst@undana.ac.id) Telp. (0380)-881597, Fax. (0380) -881557

**FORM** **PENILAIAN KERJA PRAKTEK**

**DARI LOKASI KERJA PRAKTEK**

Nama Anggota : 1. \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ NIM : \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

2\. \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ NIM : \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

3\. \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_ NIM : \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

Hari / Tanggal : ...............................................

Judul Laporan KP : \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

<table>
<colgroup>
<col style="width: 7%" />
<col style="width: 56%" />
<col style="width: 12%" />
<col style="width: 10%" />
<col style="width: 13%" />
</colgroup>
<thead>
<tr class="header">
<th><strong>NO</strong></th>
<th><strong>KOMPONEN PENILAIAN</strong></th>
<th><strong>BOBOT (B)</strong></th>
<th><strong>NILAI (N)</strong></th>
<th><strong>B x N</strong></th>
</tr>
</thead>
<tbody>
<tr class="odd">
<td>1</td>
<td><p><strong>ASPEK <em>SOFT SKILL</em></strong></p>
<ol type="A">
<li><p>Kemampuan dalam mengetahui hal-hal baru di lokasi Kerja Praktek</p></li>
<li><p>Kemampuan menyampaikan pendapat</p></li>
<li><p>Kemampuan kerjasama</p></li>
</ol></td>
<td><p>20%</p>
<p>15%</p>
<p>15%</p></td>
<td></td>
<td></td>
</tr>
<tr class="even">
<td>2</td>
<td><p><strong>ASPEK KEPRIBADIAN ATAU ETIKA</strong></p>
<ol type="A">
<li><p>Sopan santun</p></li>
<li><p>Disiplin</p></li>
<li><p>Kesungguhan</p></li>
<li><p>Kehadiran</p></li>
<li><p>Tanggung jawab</p></li>
</ol></td>
<td><p>10%</p>
<p>10%</p>
<p>10%</p>
<p>10%</p>
<p>10%</p></td>
<td></td>
<td></td>
</tr>
<tr class="odd">
<td colspan="4"><strong>JUMLAH</strong></td>
<td></td>
</tr>
</tbody>
</table>

Saran : \_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

Kupang, …… ……………………

Penilai,

\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_\_

**CATATAN:**

1.  Nilai diisi lengkap tiap sub komponen oleh penilai dengan angka 0 – 100.

2.  Mohon diberikan stempel/cap lembaga.

3.  Mohon lembar penilaian ini dikirim kembali ke Program studi Ilmu Komputer, FST, UNDANA dalam Amplop tertutup.

4\. Contoh surat keterangan selesai melaksanakan KP

<img src="media/image8.jpeg" style="width:6in;height:8.00022in" />

**7. Catatan dan Daftar Pertanyaan Wawancara**

A. Catatan: Fitur Website Lama yang Perlu Dikonfirmasi

Fitur berikut sudah ada di website lama tetapi belum tercakup dalam kebutuhan sistem baru. Kolom "Keputusan Sekolah" diisi saat wawancara (dipindahkan, cukup ditautkan, atau dihapus).

| **Fitur**                | **Kondisi Saat Ini**         | **Usulan Awal**                                                      | **Keputusan Sekolah** |
|--------------------------|------------------------------|----------------------------------------------------------------------|-----------------------|
| Learning Room            | Tautan ke learningroom.id    | Dipertahankan sebagai tautan di menu                                 |                       |
| English Day              | Materi Google Slides         | Dijadikan berita kegiatan atau tautan                                |                       |
| File Kurikulum           | Kosong                       | Fitur unduhan dokumen di CMS (jika dibutuhkan)                       |                       |
| Jadwal                   | Kosong                       | Digabung dengan kalender kegiatan, atau dihapus                      |                       |
| Mading Online            | Kosong                       | Kategori berita/karya siswa, atau dihapus                            |                       |
| Pengunjung Perpustakaan  | Kosong                       | Digabung dengan Modul Kunjungan Tamu (jenis kunjungan: perpustakaan) |                       |
| Surat Pinjaman (Adm. TU) | Berkas Google Drive          | Diintegrasikan dengan Modul Reservasi Sarana                         |                       |
| Cetak Kwitansi (Adm. TU) | Google Form aktif            | Tetap ditautkan; alur dan penggunanya ditanyakan                     |                       |
| Staf \> Nankatsu         | Galeri foto staf             | Diganti Manajemen Guru & Staf                                        |                       |
| Visi dan Misi            | Masih memuat US/UN           | Dipindahkan dengan isi yang diperbarui sekolah                       |                       |
| Banner SAS               | Tautan s.id tanpa penjelasan | Dijadikan pengumuman di CMS jika masih berlaku                       |                       |

B. Daftar Pertanyaan Wawancara

B1. Website Lama dan Pengelolaan

1.  Siapa yang membuat dan mengelola website saat ini? Mengapa website tidak diperbarui sejak 2024?

2.  Siapa yang akan ditunjuk sebagai operator/admin sistem baru (guru atau staf TU, bukan siswa)? Berapa orang?

3.  Kapan pelatihan operator dapat dijadwalkan, dan buku panduan dibutuhkan dalam bentuk apa (cetak/PDF/video)?

4.  Konten apa yang paling sering ingin dipublikasikan, dan seberapa sering?

B2. Domain dan Hosting

1.  Siapa yang memegang akses pengelolaan domain smpnegeri5kupang.sch.id?

2.  Apakah sekolah memiliki anggaran hosting untuk aplikasi Laravel + MySQL? Dari sumber dana apa, dan siapa yang menanggung perpanjangan setiap tahun?

3.  Siapa yang akan memegang akun hosting dan domain setelah serah terima?

4.  Apakah website Google Sites lama akan digantikan sepenuhnya, atau tetap berjalan selama masa transisi?

B3. Validasi Kebutuhan Layanan

1.  Kunjungan tamu: bagaimana alur saat ini, dan berapa kira-kira jumlah kunjungan per bulan?

2.  Lomba: seberapa sering sekolah menyelenggarakan lomba sendiri, dan apakah pesertanya juga dari luar sekolah?

3.  Reservasi sarana: sarana apa saja yang dapat dipinjam, siapa yang boleh mengajukan, dan apakah sering terjadi bentrok jadwal? Apakah terkait dengan surat pinjaman yang sudah ada?

4.  Kegiatan sekolah: kegiatan apa saja yang memerlukan pendaftaran peserta (open house, sosialisasi, dan lainnya)?

5.  Dari keempat layanan tersebut, mana yang paling dibutuhkan untuk diprioritaskan?

B4. SPMB

1.  Apakah pendaftaran SPMB SMPN 5 Kupang sepenuhnya melalui sistem Dinas Pendidikan Kota Kupang?

2.  Informasi apa yang paling sering ditanyakan orang tua dan calon murid terkait SPMB?

B5. Data dan Konten

1.  Data guru/staf apa saja yang boleh dipublikasikan (foto, jabatan, mata pelajaran, NIP)?

2.  Apakah ada kebijakan izin publikasi foto siswa?

3.  Siapa yang dapat menyediakan bahan konten awal (sejarah, struktur organisasi, data sarana, daftar prestasi)?
