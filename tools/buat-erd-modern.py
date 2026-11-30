"""Bangun docs/diagram/erd/erd-modern.mmd (notasi crow's foot, Mermaid erDiagram) dari ENT di tools/buat-erd.py.

Pakai:  python tools/buat-erd-modern.py docs/diagram/erd/erd-modern.mmd
Paste isi ke https://mermaid.live. Garis penuh = FK di database; putus-putus = relasi konsep (hak akses, tanpa FK).
"""
import ast, re, sys

ent = None
for node in ast.parse(open('tools/buat-erd.py', encoding='utf-8').read()).body:
    if isinstance(node, ast.Assign) and getattr(node.targets[0], 'id', '') == 'ENT':
        ent = ast.literal_eval(node.value)

NAMA = {'ADM': 'ADMIN', 'PRF': 'PROFIL_SEKOLAH', 'GUR': 'GURU_STAF', 'BRT': 'BERITA', 'PRS': 'PRESTASI', 'GAL': 'GALERI',
        'PGM': 'PENGUMUMAN', 'DOK': 'DOKUMEN', 'SPM': 'SPMB', 'JSP': 'JADWAL_SPMB', 'LMB': 'LOMBA', 'KGT': 'KEGIATAN',
        'SAR': 'SARANA', 'ITM': 'RESERVASI_ITEM', 'DLM': 'PENDAFTARAN_LOMBA', 'DKG': 'PENDAFTARAN_KEGIATAN', 'RSV': 'RESERVASI_SARANA',
        'KUN': 'KUNJUNGAN', 'LOG': 'LOG_AKTIVITAS', 'PGT': 'PENGATURAN', 'SLD': 'SLIDE_BERANDA', 'RWY': 'RIWAYAT_PEMINJAMAN', 'ALM': 'ANGGOTA_LOMBA'}
# kolom kunci asing yang ditambahkan per entitas: (nama kolom, tabel induk)
FK = {'BRT': [('user_id', 'ADM')], 'JSP': [('spmb_id', 'SPM')], 'DLM': [('lomba_id', 'LMB'), ('diverifikasi_oleh', 'ADM')],
      'DKG': [('kegiatan_id', 'KGT'), ('diverifikasi_oleh', 'ADM')], 'RSV': [('diverifikasi_oleh', 'ADM')], 'ITM': [('reservasi_id', 'RSV'), ('sarana_id', 'SAR')],
      'KUN': [('diverifikasi_oleh', 'ADM')], 'LOG': [('user_id', 'ADM')], 'RWY': [('reservasi_id', 'RSV')], 'ALM': [('pendaftaran_lomba_id', 'DLM')]}
# relasi: (induk, notasi, anak, label); notasi crow's foot. '..' = konsep tanpa FK
REL = [('ADM', '|o--o{', 'BRT', 'menulis'), ('SPM', '||--o{', 'JSP', 'memiliki'), ('LMB', '||--o{', 'DLM', 'memiliki'),
       ('KGT', '||--o{', 'DKG', 'memiliki'), ('SAR', '||--o{', 'ITM', 'dipinjam'), ('RSV', '||--o{', 'ITM', 'memuat'),
       ('ADM', '|o--o{', 'KUN', 'memverifikasi'), ('ADM', '|o--o{', 'DLM', 'memverifikasi'),
       ('ADM', '|o--o{', 'DKG', 'memverifikasi'), ('ADM', '|o--o{', 'RSV', 'memverifikasi'),
       ('ADM', '|o--o{', 'LOG', 'menghasilkan'), ('RSV', '|o--o|', 'RWY', 'diarsipkan'), ('DLM', '||--o{', 'ALM', 'beranggotakan')]
REL += [('ADM', '||..o{', k, 'mengelola') for k in ('PRF', 'GUR', 'PRS', 'GAL', 'SLD', 'PGM', 'SPM', 'DOK', 'LMB', 'KGT', 'SAR', 'PGT')]

def tipe(a):
    if a.startswith(('tanggal', 'tampil_sampai', 'deadline')) or a in ('waktu',): return 'datetime' if a == 'waktu' else 'date'
    if a.startswith('jam') or a in ('dikembalikan_pada', 'diingatkan_pada', 'disetujui_pada'): return 'time' if a.startswith('jam') else 'datetime'
    if a in ('aktif', 'setuju_data', 'sorotan', 'tampil_galeri'): return 'boolean'
    if a in ('kuota', 'kapasitas', 'tahun', 'urutan', 'jumlah', 'fokus_x', 'fokus_y'): return 'int'
    if a in ('isi', 'sejarah', 'visi', 'misi', 'sambutan', 'persyaratan', 'deskripsi', 'keperluan', 'struktur_organisasi', 'rincian'): return 'text'
    return 'string'

# hitam-putih, tata letak vertikal (atas ke bawah) untuk dimasukkan ke laporan
TEMA = ('%%{init: {"theme": "base", "themeVariables": {"background": "#ffffff", "primaryColor": "#ffffff", "primaryTextColor": "#000000", '
        '"primaryBorderColor": "#000000", "lineColor": "#000000", "secondaryColor": "#ffffff", "tertiaryColor": "#ffffff", '
        '"attributeBackgroundColorOdd": "#ffffff", "attributeBackgroundColorEven": "#ffffff", "fontSize": "14px"}}}%%')
o = [TEMA, 'erDiagram']  # tanpa 'direction': Mermaid membacanya sebagai entitas; arah bawaan sudah atas-ke-bawah
for k, _, _, atr in ent:
    o.append(f'    {NAMA[k]} {{')
    for a in atr:
        a = re.sub(r' \(.*\)', '', a)
        if a.startswith('id_'): o.append(f'        int {a} PK')
        elif a == 'kunci': o.append(f'        string {a} PK')
        else: o.append(f'        {tipe(a)} {a}' + (' UK' if a in ('kode_unik', 'username', 'slug') else ''))
    for c, induk in FK.get(k, []):
        o.append(f'        int {c} FK')
    o.append('    }')
# relasi konsep (putus-putus) hanya ikut jika diminta: python tools/buat-erd-modern.py --konsep file.mmd
semua = '--konsep' in sys.argv
for p, n, a, l in REL:
    if '..' in n and not semua:
        continue
    o.append(f'    {NAMA[p]} {n} {NAMA[a]} : {l}')
for p in [x for x in sys.argv[1:] if not x.startswith('--')]:
    open(p, 'w', encoding='utf-8', newline='\n').write('\n'.join(o) + '\n')
print(len(o), 'baris')
