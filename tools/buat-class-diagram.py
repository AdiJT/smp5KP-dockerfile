"""Bangun class diagram (PlantUML .puml dan Mermaid .mmd) langsung dari kode aplikasi.

Sumber:
  - app/Models, app/Support, app/Http/Controllers, app/Http/Requests : kelas, metode publik, trait, dan 'use'
  - php tools/struktur-db.php                                       : kolom tabel (atribut) dan kunci asing (asosiasi)

Pakai (dari folder proyek):  python tools/buat-class-diagram.py
Hasil: docs/diagram/class/class-*.puml dan class-*.mmd
  .puml -> https://www.plantuml.com/plantuml   .mmd -> https://mermaid.live
"""
import json, os, re, subprocess, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
KELUAR = os.path.join(ROOT, 'docs', 'diagram', 'class')

# ---------------------------------------------------------------- struktur database
proses = subprocess.run(['php', 'tools/struktur-db.php'], cwd=ROOT, capture_output=True, text=True, encoding='utf-8')
baris_json = [b for b in proses.stdout.splitlines() if b.startswith('{')]
if not baris_json:
    sys.exit('Gagal membaca struktur database:\n' + proses.stdout[-500:] + proses.stderr[-500:])
DB = json.loads(baris_json[-1])

# ---------------------------------------------------------------- baca kelas PHP
SEMBUNYI = {'__construct', 'booted', 'casts', 'newFactory'}
KOLOM_TEKNIS = {'created_at', 'updated_at', 'remember_token', 'email_verified_at'}


def sederhana(tipe):
    """Tipe kembalian PHP -> teks singkat yang aman untuk PlantUML dan Mermaid."""
    if not tipe:
        return ''
    tipe = tipe.lstrip('?').split('\\')[-1]
    return tipe.replace('|', '/')


def baca_kelas(path):
    s = open(path, encoding='utf-8').read()
    m = re.search(r'^(?:abstract\s+|final\s+)?(class|trait)\s+(\w+)', s, re.M)
    jenis, nama = m.group(1), m.group(2)
    kepala, badan = s[:m.start()], s[m.start():]
    impor = re.findall(r'^use\s+([\w\\]+);', kepala, re.M)
    sifat = []
    for daftar in re.findall(r'^\s+use\s+([\w\\, ]+);', badan, re.M):
        sifat += [x.strip() for x in daftar.split(',') if x.strip()]
    sifat = [t for t in sifat if any(i.endswith('\\' + t) and i.startswith('App\\') for i in impor)]
    tabel = re.search(r"\$table\s*=\s*'(\w+)'", badan)
    turunan = re.search(r'extends\s+(Model|Authenticatable)', badan)
    ketemu = list(re.finditer(r'(public|protected|private)\s+(static\s+)?function\s+(\w+)\s*\(([^)]*)\)(?:\s*:\s*([\w\\|?]+))?', badan))
    metode = []
    for i, k in enumerate(ketemu):
        akhir = ketemu[i + 1].start() if i + 1 < len(ketemu) else len(badan)
        isi = badan[k.end():akhir]
        if k.group(1) != 'public' or k.group(3) in SEMBUNYI or k.group(3).startswith('__'):
            continue
        metode.append({
            'nama': k.group(3), 'statis': bool(k.group(2)), 'param': re.findall(r'\$(\w+)', k.group(4)), 'ret': sederhana(k.group(5)),
            'relasi': bool(re.search(r'\$this->(hasMany|hasOne|belongsTo|belongsToMany)\(', isi)),
        })
    if tabel:
        nama_tabel = tabel.group(1)
    elif turunan:  # tanpa $table: nama bawaan Laravel (snake_case jamak), mis. User -> users
        nama_tabel = re.sub(r'(?<!^)(?=[A-Z])', '_', nama).lower() + 's'
    else:
        nama_tabel = None
    return {'nama': nama, 'jenis': jenis, 'tabel': nama_tabel, 'sifat': sifat, 'metode': metode, 'impor': impor,
            'namespace': (re.search(r'^namespace\s+([\w\\]+);', kepala, re.M) or [None, ''])[1]}


def semua(folder):
    hasil = {}
    for dasar, _, berkas in os.walk(os.path.join(ROOT, folder)):
        for b in sorted(berkas):
            if b.endswith('.php'):
                k = baca_kelas(os.path.join(dasar, b))
                hasil[k['namespace'] + '\\' + k['nama']] = k
    return hasil


MODEL = semua('app/Models')            # termasuk trait di Models/Concerns
SUPPORT = semua('app/Support')
CTRL = semua('app/Http/Controllers')
REQ = semua('app/Http/Requests')
KELAS = {**MODEL, **SUPPORT, **CTRL, **REQ}


def cari(nama_pendek, kumpulan):
    cocok = [k for k in kumpulan.values() if k['nama'] == nama_pendek]
    assert len(cocok) == 1, (nama_pendek, len(cocok))
    return cocok[0]


# ---------------------------------------------------------------- tipe atribut dari nama kolom
def tipe_kolom(a):
    if a.startswith(('tanggal', 'tampil_sampai', 'deadline')):
        return 'date'
    if a.startswith('jam'):
        return 'time'
    if a in ('jadwal_konfirmasi', 'dikembalikan_pada'):
        return 'datetime'
    if a in ('aktif', 'setuju_data', 'sorotan', 'tampil_galeri'):
        return 'boolean'
    if a in ('kuota', 'kapasitas', 'tahun', 'urutan', 'jumlah', 'fokus_x', 'fokus_y', 'id'):
        return 'int'
    if a in ('isi', 'sejarah', 'visi', 'misi', 'sambutan', 'persyaratan', 'deskripsi', 'keperluan', 'struktur_organisasi'):
        return 'text'
    return 'string'


def atribut(kelas):
    tabel = kelas['tabel']
    if not tabel:
        return []
    keluar = []
    for c in DB['kolom'][tabel]:
        if c in KOLOM_TEKNIS or c.endswith('_id') or c == 'diverifikasi_oleh':
            continue
        keluar.append((c, tipe_kolom(c)))
    if tabel == 'users':
        keluar = [(c, t) for c, t in keluar if c != 'name'] + [('name', 'string')]
    return keluar


# ---------------------------------------------------------------- asosiasi dari kunci asing database
LABEL_FK = {('berita', 'user_id'): 'menulis', ('jadwal_spmb', 'spmb_id'): 'memiliki', ('log_aktivitas', 'user_id'): 'menghasilkan',
            ('pendaftaran_lomba', 'lomba_id'): 'memiliki', ('pendaftaran_kegiatan', 'kegiatan_id'): 'memiliki',
            ('reservasi_item', 'sarana_id'): 'dipinjam', ('reservasi_item', 'reservasi_id'): 'memuat', ('riwayat_peminjaman', 'reservasi_id'): 'diarsipkan', ('anggota_lomba', 'pendaftaran_lomba_id'): 'beranggotakan'}
TABEL_KE_KELAS = {k['tabel']: k['nama'] for k in MODEL.values() if k['tabel']}


def asosiasi(himpunan):
    """(induk, mult induk, mult anak, anak, label) untuk tiap kunci asing yang kedua ujungnya ada di diagram."""
    hasil = []
    for tabel, kolom, induk_tabel in DB['fk']:
        anak, induk = TABEL_KE_KELAS[tabel], TABEL_KE_KELAS[induk_tabel]
        if anak in himpunan and induk in himpunan:
            label = 'memverifikasi' if kolom == 'diverifikasi_oleh' else LABEL_FK[(tabel, kolom)]
            hasil.append((induk, '0..1' if DB['boleh_kosong'][tabel][kolom] else '1', '0..1' if tabel == 'riwayat_peminjaman' else '0..*', anak, label))
    return hasil


# ---------------------------------------------------------------- penulis PlantUML dan Mermaid
STEREO = {'model': 'model', 'trait': 'trait', 'layanan': 'service', 'pengendali': 'controller', 'request': 'request'}


def ringkas(param):
    return ', '.join(param[:3] + (['...'] if len(param) > 3 else []))


class Diagram:
    def __init__(self, nama, judul, komentar, arah_lr=True):
        self.nama, self.judul, self.komentar, self.arah_lr = nama, judul, komentar, arah_lr
        self.kelas = []     # (alias, label, stereotipe, atribut, metode)
        self.garis = []     # (a, b, jenis, mult_a, mult_b, label)
        self.catatan = []   # (kelas, teks)

    def tambah(self, kelas, stereo, alias=None, label=None, dengan_atribut=True):
        alias = alias or kelas['nama']
        metode = [m for m in kelas['metode'] if not m['relasi']]
        self.kelas.append((alias, label or kelas['nama'], stereo, atribut(kelas) if dengan_atribut else [], metode))

    def hubungan(self, a, b, jenis, ma='', mb='', label=''):
        self.garis.append((a, b, jenis, ma, mb, label))

    # ---- PlantUML
    def puml(self):
        o = ['@startuml', "' " + self.komentar]
        if self.arah_lr:
            o.append('left to right direction')
        o += ['skinparam shadowing false', 'skinparam defaultFontName Arial', 'skinparam defaultFontSize 12', 'skinparam classAttributeIconSize 0',
              'skinparam ArrowColor Black', 'skinparam ArrowFontSize 11', 'skinparam nodesep 30', 'skinparam ranksep 70',
              'skinparam class {', '  BackgroundColor White', '  BorderColor Black', '}', 'skinparam note {', '  BackgroundColor White', '  BorderColor Black', '}', '',
              f'title {self.judul}', '']
        for alias, label, stereo, atr, met in self.kelas:
            kepala = f'class "{label}" as {alias} <<{stereo}>>' if label != alias else f'class {alias} <<{stereo}>>'
            o.append(kepala + ' {')
            o += [f'  + {n} : {t}' for n, t in atr]
            if atr and met:
                o.append('  --')
            for m in met:
                o.append('  + ' + ('{static} ' if m['statis'] else '') + f"{m['nama']}({ringkas(m['param'])})" + (f" : {m['ret']}" if m['ret'] else ''))
            o.append('}')
        o.append('')
        for a, b, jenis, ma, mb, label in self.garis:
            panah = {'asosiasi': '--', 'konsep': '..', 'bergantung': '..>'}[jenis]
            sisi_a = f' "{ma}"' if ma else ''
            sisi_b = f' "{mb}"' if mb else ''
            o.append(f'{a}{sisi_a} {panah}{sisi_b} {b}' + (f' : {label}' if label else ''))
        for kelas, teks in self.catatan:
            o.append(f'note right of {kelas}')
            o += ['  ' + t for t in teks.split('\n')]
            o.append('end note')
        o.append('@enduml')
        return '\n'.join(o) + '\n'

    # ---- Mermaid (hitam-putih; tanpa karakter khusus di anggota kelas)
    def mmd(self):
        tema = ('%%{init: {"theme": "base", "themeVariables": {"background": "#ffffff", "primaryColor": "#ffffff", "primaryTextColor": "#000000", '
                '"primaryBorderColor": "#000000", "lineColor": "#000000", "secondaryColor": "#ffffff", "tertiaryColor": "#ffffff", "fontSize": "14px"}}}%%')
        o = [tema, 'classDiagram', '    %% ' + self.komentar]
        for alias, label, stereo, atr, met in self.kelas:
            if label != alias:
                o.append(f'    class {alias}["{label}"]')
            o.append(f'    class {alias} {{')
            o.append(f'        <<{stereo}>>')
            o += [f'        +{t} {n}' for n, t in atr]
            for m in met:
                o.append(f"        +{m['nama']}({ringkas(m['param'])})" + ('$' if m['statis'] else '') + (f" {m['ret']}" if m['ret'] else ''))
            o.append('    }')
        for a, b, jenis, ma, mb, label in self.garis:
            panah = {'asosiasi': '--', 'konsep': '..', 'bergantung': '..>'}[jenis]
            sisi_a = f' "{ma}"' if ma else ''
            sisi_b = f' "{mb}"' if mb else ''
            o.append(f'    {a}{sisi_a} {panah}{sisi_b} {b}' + (f' : {label}' if label else ''))
        for kelas, teks in self.catatan:
            o.append(f'    note for {kelas} "{teks.replace(chr(10), "<br/>")}"')
        return '\n'.join(o) + '\n'


def tulis(d):
    os.makedirs(KELUAR, exist_ok=True)
    for ekst, isi in (('puml', d.puml()), ('mmd', d.mmd())):
        with open(os.path.join(KELUAR, f'{d.nama}.{ekst}'), 'w', encoding='utf-8', newline='\n') as f:
            f.write(isi)
    print(f'{d.nama}: {len(d.kelas)} kelas, {len(d.garis)} garis')


# ================================================================ DIAGRAM 1: konten (CMS)
KONTEN = ['User', 'ProfilSekolah', 'GuruStaf', 'Berita', 'Prestasi', 'Galeri', 'SlideBeranda', 'Pengumuman', 'Spmb', 'JadwalSpmb', 'Dokumen', 'Pengaturan', 'LogAktivitas']
d1 = Diagram('class-konten', 'Class Diagram - Modul Konten, Akun, dan Log',
             'Kelas model Eloquent (semua turunan Illuminate\\Database\\Eloquent\\Model). Atribut = kolom tabel; garis penuh = kunci asing; garis putus-putus = hak kelola (tanpa kunci asing).')
for n in KONTEN:
    d1.tambah(cari(n, MODEL), 'model')
for induk, mi, ma, anak, label in asosiasi(set(KONTEN)):
    d1.hubungan(induk, anak, 'asosiasi', mi, ma, label)
for n in ('ProfilSekolah', 'GuruStaf', 'Prestasi', 'Galeri', 'SlideBeranda', 'Pengumuman', 'Spmb', 'Dokumen', 'Pengaturan'):
    d1.hubungan('User', n, 'konsep', label='mengelola')
d1.catatan.append(('User', 'Operator dan pengelola role mengelola kelas konten\nsesuai role (dijaga middleware CekPeran).\nOperator hanya satu.'))
tulis(d1)

# ================================================================ DIAGRAM 2: layanan
LAYANAN = ['User', 'Lomba', 'PendaftaranLomba', 'AnggotaLomba', 'Kegiatan', 'PendaftaranKegiatan', 'Kunjungan', 'ReservasiSarana', 'ReservasiItem', 'RiwayatPeminjaman', 'Sarana']
SERVIS = ['Ketersediaan', 'SuratDocx', 'GrafikLayanan']
d2 = Diagram('class-layanan', 'Class Diagram - Modul Layanan (Kunjungan, Lomba, Kegiatan, Peminjaman)',
             'Kelas model layanan, trait PunyaKodeUnik, dan kelas pendukung. Panah putus-putus = ketergantungan (use) yang dibaca dari kode.')
for n in LAYANAN:
    d2.tambah(cari(n, MODEL), 'model')
d2.tambah(cari('PunyaKodeUnik', MODEL), 'trait', dengan_atribut=False)
for n in SERVIS:
    d2.tambah(cari(n, SUPPORT), 'service', dengan_atribut=False)
for induk, mi, ma, anak, label in asosiasi(set(LAYANAN)):
    d2.hubungan(induk, anak, 'asosiasi', mi, ma, label)
for n in LAYANAN:
    if 'PunyaKodeUnik' in cari(n, MODEL)['sifat']:
        d2.hubungan(n, 'PunyaKodeUnik', 'bergantung', label='memakai')
dalam = set(LAYANAN)
for n in SERVIS:
    for i in cari(n, SUPPORT)['impor']:
        pendek = i.split('\\')[-1]
        if i.startswith('App\\Models\\') and pendek in dalam:
            d2.hubungan(n, pendek, 'bergantung', label='memakai')
tulis(d2)

# ================================================================ DIAGRAM 3: pengendali layanan
PUBLIK = ['KunjunganController', 'LombaController', 'KegiatanController', 'ReservasiController', 'PengajuanController', 'SuratPeminjamanController']
ADMIN = ['KunjunganController', 'LombaController', 'KegiatanController', 'ReservasiController', 'SaranaController', 'PengaturanSuratController']


def ctrl(nama, admin):
    cocok = [k for k in CTRL.values() if k['nama'] == nama and k['namespace'].endswith('\\Admin') == admin]
    assert len(cocok) == 1, (nama, admin)
    return cocok[0]


def buat_pengendali(nama_berkas, judul, komentar, daftar, admin):
    d = Diagram(nama_berkas, judul, komentar)
    pakai_req, pakai_model, pakai_servis = {}, {}, {}
    for n in daftar:
        k = ctrl(n, admin)
        alias = ('Admin' if admin else '') + n
        d.tambah(k, 'controller', alias=alias, label=('Admin.' if admin else '') + n, dengan_atribut=False)
        for i in k['impor']:
            pendek = i.split('\\')[-1]
            if i.startswith('App\\Http\\Requests\\'):
                pakai_req.setdefault(pendek, []).append(alias)
            elif i.startswith('App\\Models\\') and pendek in MODEL_PENTING:
                pakai_model.setdefault(pendek, []).append(alias)
            elif i.startswith('App\\Support\\') and pendek in SUPPORT_PENTING:
                pakai_servis.setdefault(pendek, []).append(alias)
    for r in sorted(pakai_req):
        d.tambah(cari(r, REQ), 'request', dengan_atribut=False)
    for m in sorted(pakai_model):
        d.tambah(cari(m, MODEL), 'model', dengan_atribut=False)
    for s in sorted(pakai_servis):
        d.tambah(cari(s, SUPPORT), 'service', dengan_atribut=False)
    for kumpulan in (pakai_req, pakai_model, pakai_servis):
        for sasaran, daftar_ctrl in sorted(kumpulan.items()):
            for c in daftar_ctrl:
                d.hubungan(c, sasaran, 'bergantung', label='memakai')
    return d


MODEL_PENTING = {'Kunjungan', 'PendaftaranLomba', 'PendaftaranKegiatan', 'ReservasiSarana', 'Sarana', 'Lomba', 'Kegiatan'}
SUPPORT_PENTING = {'Ketersediaan', 'SuratDocx'}
tulis(buat_pengendali('class-pengendali-publik', 'Class Diagram - Pengendali Halaman Publik (Layanan)',
                      'Pengendali halaman publik layanan, Form Request-nya, model, dan kelas pendukung yang dipakai (dibaca dari pernyataan use di kode).', PUBLIK, False))
tulis(buat_pengendali('class-pengendali-admin', 'Class Diagram - Pengendali Panel Admin (Layanan)',
                      'Pengendali panel admin layanan dan sarana, Form Request-nya, model, dan kelas pendukung yang dipakai (dibaca dari pernyataan use di kode).', ADMIN, True))

# ---------------------------------------------------------------- pemeriksaan: semua model tergambar di diagram konten atau layanan
tergambar = set(KONTEN) | set(LAYANAN) | {'PunyaKodeUnik'}
semua_model = {k['nama'] for k in MODEL.values()}
assert semua_model <= tergambar, f'Model yang belum tergambar: {sorted(semua_model - tergambar)}'
print('Semua', len(semua_model) - 1, 'model + trait tergambar.')
