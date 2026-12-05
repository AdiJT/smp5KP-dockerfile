"""Bangun docs/diagram/erd/erd-chen.mmd (notasi Chen, Mermaid) dari daftar entitas = struktur tabel di migration.

Pakai:  python tools/buat-erd.py docs/diagram/erd/erd-chen.mmd
Paste isi erd.mmd ke https://mermaid.live untuk dilihat atau diekspor ke PNG/SVG.
"""
import sys

# kode, nama tampil, sisi ('kanan' = konten, 'kiri' = layanan), atribut
ENT = [
    ('ADM', 'Admin', 'tengah', ['id_admin', 'nama', 'username', 'email (opsional)', 'password', 'peran (operator/pengelola)', 'aktif']),
    ('PRF', 'Profil Sekolah', 'kanan', ['id_profil', 'nama_sekolah', 'npsn', 'akreditasi', 'nama_kepala_sekolah', 'foto_kepala_sekolah', 'foto_gedung', 'foto_latar', 'judul_beranda', 'teks_beranda', 'peta_embed', 'youtube_url', 'mars_audio', 'wa_operator', 'sambutan', 'sejarah', 'visi', 'misi', 'struktur_organisasi', 'alamat', 'telepon', 'email']),
    ('GUR', 'Guru / Staf', 'kanan', ['id_guru', 'nip', 'nama_guru', 'kategori', 'jabatan', 'mapel', 'foto', 'aktif', 'urutan']),
    ('BRT', 'Berita', 'kanan', ['id_berita', 'judul', 'slug', 'kategori', 'ringkasan', 'isi', 'gambar', 'tanggal', 'status', 'sorotan', 'tautan', 'tampil_galeri']),
    ('PRS', 'Prestasi', 'kanan', ['id_prestasi', 'nama_prestasi', 'peraih', 'tingkat', 'tahun', 'deskripsi', 'foto', 'tautan', 'tampil_galeri']),
    ('GAL', 'Galeri', 'kanan', ['id_galeri', 'judul', 'kategori', 'foto']),
    ('SLD', 'Slide Beranda', 'kanan', ['id_slide', 'foto', 'keterangan', 'urutan', 'fokus_x', 'fokus_y']),
    ('PGM', 'Pengumuman', 'kanan', ['id_pengumuman', 'teks', 'tautan', 'tampil_sampai', 'aktif']),
    ('DOK', 'Dokumen & Tautan', 'kanan', ['id_dokumen', 'judul', 'kategori', 'tipe (file/tautan)', 'file_url']),
    ('SPM', 'Info SPMB', 'kanan', ['id_spmb', 'tahun_ajaran', 'status', 'kuota', 'link_portal', 'persyaratan']),
    ('JSP', 'Jadwal SPMB', 'kanan', ['id_jadwal', 'tahap', 'tanggal_mulai', 'tanggal_selesai', 'keterangan']),
    ('LMB', 'Lomba', 'kiri', ['id_lomba', 'nama_lomba', 'kategori', 'deskripsi', 'tanggal_buka', 'deadline', 'kuota']),
    ('KGT', 'Kegiatan', 'kiri', ['id_kegiatan', 'nama_kegiatan', 'deskripsi', 'tanggal', 'jam_mulai', 'jam_selesai', 'lokasi', 'kuota']),
    ('SAR', 'Sarana & Barang', 'kiri', ['id_sarana', 'nama_sarana', 'kode_barang', 'kategori', 'spesifikasi', 'kapasitas', 'jumlah', 'status']),
    ('DLM', 'Pendaftaran Lomba', 'kiri', ['id_daftar_lomba', 'kode_unik', 'jenis_peserta', 'nama_tim', 'nama', 'asal_instansi', 'kelas', 'no_hp', 'judul_karya', 'file_karya', 'nama_file_asli', 'setuju_data', 'status', 'catatan_panitia', 'juara']),
    ('DKG', 'Pendaftaran Kegiatan', 'kiri', ['id_daftar_kegiatan', 'kode_unik', 'nama', 'asal_instansi', 'no_hp', 'setuju_data', 'status', 'catatan_admin']),
    ('RSV', 'Reservasi Sarana', 'kiri', ['id_reservasi', 'kode_unik', 'nama', 'asal_peminjam', 'jabatan', 'unit', 'no_hp', 'tanggal', 'tanggal_kembali', 'jam_mulai', 'jam_selesai', 'keperluan', 'setuju_data', 'status', 'catatan_admin', 'surat_diparaf_pada', 'dikembalikan_pada', 'nama_pemberi', 'jabatan_pemberi', 'nama_kepala_tu']),
    ('ITM', 'Item Peminjaman', 'kiri', ['id_item', 'jumlah']),
    ('ALM', 'Anggota Lomba', 'kiri', ['id_anggota', 'nama', 'kelas']),
    ('RWY', 'Riwayat Peminjaman', 'kiri', ['id_riwayat', 'kode_unik', 'disetujui_pada', 'disetujui_oleh', 'status', 'dikembalikan_pada', 'nama', 'jabatan', 'unit', 'no_hp', 'jenis', 'rincian', 'tanggal_pinjam', 'tanggal_kembali', 'jam_mulai', 'jam_selesai', 'keperluan', 'nama_pemberi', 'jabatan_pemberi', 'nama_kepala_tu']),
    ('KUN', 'Kunjungan', 'kiri', ['id_kunjungan', 'kode_unik', 'nama', 'instansi', 'no_hp', 'jenis_kunjungan', 'tanggal', 'keperluan', 'file_surat', 'nama_file_surat', 'setuju_data', 'status', 'catatan_admin']),
    ('LOG', 'Log Aktivitas', 'kanan', ['id_log', 'nama_akun', 'peran', 'aksi', 'modul', 'objek', 'kolom', 'ip', 'waktu']),
    ('PGT', 'Pengaturan', 'kanan', ['kunci', 'nilai']),
]

REL = [
    ('R1', 'Mengelola Konten'), ('R2', 'Menulis'), ('R3', 'Memiliki'),
    ('R4', 'Mengelola Layanan'), ('R5', 'Memiliki'), ('R6', 'Memiliki'), ('R7', 'Dipinjam'), ('R11', 'Memuat'),
    ('R8', 'Memverifikasi'),
    ('R9', 'Menghasilkan'), ('R12', 'Diarsipkan'), ('R13', 'Beranggotakan'), ('R10', 'Mengatur'),
]

# (kiri, kardinalitas, kanan) persis seperti gaya ERD lama
# Relasi KONSEP (hak akses, tanpa kolom kunci asing di database) digambar putus-putus; selain itu = ada FK.
KONSEPTUAL = {'R1', 'R4', 'R10'}

GARIS = [
    ('ADM', '1', 'R1'), ('R1', '1', 'PRF'), ('R1', 'N', 'GUR'), ('R1', 'N', 'PRS'), ('R1', 'N', 'GAL'), ('R1', 'N', 'SLD'),
    ('R1', 'N', 'PGM'), ('R1', 'N', 'SPM'), ('R1', 'N', 'DOK'),
    ('ADM', '1', 'R2'), ('R2', 'N', 'BRT'),
    ('SPM', '1', 'R3'), ('R3', 'N', 'JSP'),
    ('R4', '1', 'ADM'), ('LMB', 'N', 'R4'), ('KGT', 'N', 'R4'), ('SAR', 'N', 'R4'),
    ('LMB', '1', 'R5'), ('DLM', 'N', 'R5'),
    ('KGT', '1', 'R6'), ('DKG', 'N', 'R6'),
    ('SAR', '1', 'R7'), ('ITM', 'N', 'R7'),
    ('RSV', '1', 'R11'), ('R11', 'N', 'ITM'),
    ('RSV', '1', 'R12'), ('R12', '1', 'RWY'),
    ('DLM', '1', 'R13'), ('R13', 'N', 'ALM'),
    ('R8', '1', 'ADM'), ('KUN', 'N', 'R8'), ('DLM', 'N', 'R8'), ('DKG', 'N', 'R8'), ('RSV', 'N', 'R8'),
    ('ADM', '1', 'R9'), ('R9', 'N', 'LOG'),
    ('ADM', '1', 'R10'), ('R10', 'N', 'PGT'),
]

o = ['%%{init: {"flowchart": {"nodeSpacing": 12, "rankSpacing": 150, "padding": 6, "curve": "basis"}}}%%',
     'flowchart LR',
     '    %% ==========================================',
     '    %% ERD v6 - sesuai database terbaru (migration Laravel), 21 entitas = 21 tabel, 11 kunci asing',
     '    %% Perubahan dari v5:',
     '    %%   - Entitas baru Slide Beranda (slide_beranda): foto penggeser di beranda, dikelola Operator (relasi konsep)',
     '    %%   - Profil Sekolah: tambah youtube_url, mars_audio, wa_operator (nomor WhatsApp operator untuk pengunjung yang lupa kode)',
     '    %%   - Berita dan Prestasi: tambah tautan (tautan terkait) dan tampil_galeri (foto ikut tampil di Galeri)',
     '    %%   - Reservasi Sarana: tambah dikembalikan_pada (penanda sudah dikembalikan, membebaskan stok)',
     '    %%   - Admin: email menjadi opsional (login tetap lewat username)',
     '    %% Perubahan dari v4:',
     '    %%   - Entitas baru Item Peminjaman (reservasi_item): satu peminjaman memuat sampai 5 sarana/barang beserta jumlahnya',
     '    %%   - Sarana & Barang: tambah kode_barang, spesifikasi, jumlah (stok); relasi Digunakan diganti Dipinjam (ke Item Peminjaman)',
     '    %%   - Reservasi Sarana: tambah jabatan dan tanggal_kembali (untuk surat peminjaman); jam menjadi opsional',
     '    %%   - Profil Sekolah: tambah foto_gedung, foto_latar, judul_beranda, teks_beranda, peta_embed (tampilan beranda dan peta)',
     '    %%   - Berita: tambah sorotan; Pendaftaran Lomba: tambah kelas (berkas karya opsional)',
     '    %% Perubahan dari v3:',
     '    %%   - Admin: tambah username, peran (operator atau pengelola, boleh lebih dari satu), aktif',
     '    %%   - Entitas baru Log Aktivitas (dihasilkan Admin; aktivitas pengunjung tercatat dengan user_id kosong)',
     '    %%   - Entitas baru Pengaturan (lama penyimpanan log, diatur operator)',
     '    %%   - Kunjungan: tambah file_surat dan nama_file_surat (surat resmi, opsional)',
     '    %% Perubahan dari v2: Peserta/Pengunjung/Pemohon dilebur ke tabel layanan; Memverifikasi = kolom diverifikasi_oleh.',
     '    %% Garis penuh = relasi dengan kunci asing (FK) di database. Garis putus-putus = relasi konsep (hak akses, tanpa FK).',
     '    %% Tata letak: Admin di tengah, kanan = konten, kiri = layanan.',
     '    %% ==========================================',
     '', '    %% ENTITAS (Kotak)']
o += [f'    {k}["{n}"]' for k, n, _, _ in ENT]
o += ['', '    %% RELASI (Belah Ketupat)']
o += [f'    {k}{{"{n}"}}' for k, n in REL]
o += ['', '    %% ATRIBUT']
for k, n, _, atr in ENT:
    o.append(f'    %% {n}')
    o += [f'    {k}{i}("{a}")' for i, a in enumerate(atr, 1)]
o += ['', '    %% HUBUNGAN ENTITAS - RELASI (kardinalitas)']
o += [f'    {a} -. {c} .- {b}' if ({a, b} & KONSEPTUAL) else f'    {a} ---|{c}| {b}' for a, c, b in GARIS]
o += ['', '    %% HUBUNGAN ENTITAS - ATRIBUT']
for k, n, sisi, atr in ENT:
    for i in range(1, len(atr) + 1):
        # sisi kiri dibalik (atribut --- entitas) agar atribut tampil di luar, seperti v2
        o.append(f'    {k}{i} --- {k}' if sisi == 'kiri' else f'    {k} --- {k}{i}')

kode = [k for k, *_ in ENT] + [k for k, _ in REL]
assert len(set(kode)) == len(kode)
assert all(a in kode and b in kode for a, _, b in GARIS)
for p in sys.argv[1:]:
    open(p, 'w', encoding='utf-8', newline='\n').write('\n'.join(o) + '\n')
print(len(o), 'baris')
