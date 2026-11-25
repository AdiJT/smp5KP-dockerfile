"""Siapkan template surat peminjaman dari berkas Word sekolah (docs/Surat Peminjaman.docx).

Tata letak, kop, logo, dan tabel TIDAK diubah. Yang dilakukan hanya mengganti titik-titik isian dengan penanda {{TOKEN}}
agar aplikasi bisa mengisinya otomatis, menambah kode pengajuan, dan menambah baris ke-5 pada tabel barang.

Pakai:  python tools/buat-template-surat.py "docs/Surat Peminjaman.docx" resources/templates/surat-peminjaman.docx
"""
import re
import sys
import zipfile

sumber, tujuan = sys.argv[1], sys.argv[2]
zin = zipfile.ZipFile(sumber)
xml = zin.read('word/document.xml').decode('utf-8')


def ganti_satu(pola, pengganti, teks, kali=1, bendera=re.S):
    hasil, n = re.subn(pola, pengganti, teks, count=kali, flags=bendera)
    assert n == kali, (pola, n)
    return hasil


# 1. Kode pengajuan di bawah judul: paragraf kosong rata tengah tepat setelah "BUKTI PEMINJAMAN BARANG".
i = xml.index('BUKTI PEMINJAMAN BARANG')
j = xml.index('<w:p ', xml.index('</w:p>', i))  # paragraf berikutnya
k = xml.index('</w:p>', j)
par = xml[j:k]
par2 = re.sub(r'<w:b/><w:sz w:val="24"/>', '<w:sz w:val="22"/>', par, count=1)
par2 = re.sub(r'<w:t xml:space="preserve"> </w:t>', '<w:t xml:space="preserve">Kode Pengajuan: {{KODE}}</w:t>', par2, count=1)
assert par2 != par
xml = xml[:j] + par2 + xml[k:]

# 2. Keperluan (3 paragraf titik-titik): isi di paragraf pertama, paragraf kedua dihapus, ketiga berisi tanggal + "oleh".
xml = ganti_satu(r'(<w:t xml:space="preserve">keperluan</w:t>|<w:t>keperluan</w:t>)(.*?)<w:t xml:space="preserve"> \. \. \. \. \. \. </w:t>',
                 lambda m: m.group(1) + m.group(2) + '<w:t xml:space="preserve"> {{KEPERLUAN}}</w:t>', xml)
xml = ganti_satu(r'<w:p [^>]*>(?:(?!</w:p>).)*?<w:t xml:space="preserve">\. \.  \. \. [^<]*</w:t></w:r></w:p>', '', xml)
xml = ganti_satu(r'<w:t xml:space="preserve">\. \. \. \. [^<]*oleh </w:t>', '<w:t xml:space="preserve">pada {{RENTANG}}, oleh </w:t>', xml)

# 3. Dua titik-titik pertama = pemberi pinjaman (penanggung jawab sarana); tiga berikutnya = nama, jabatan, nomor WA peminjam.
titik = list(re.finditer(r'<w:t xml:space="preserve">: \. \. [^<]*</w:t>', xml))
assert len(titik) == 5, len(titik)  # 2 untuk pemberi pinjaman + nama, jabatan, nomor WA peminjam
for m, token in ((titik[4], '{{PEMINJAM_WA}}'), (titik[3], '{{PEMINJAM_JABATAN}}'), (titik[2], '{{PEMINJAM_NAMA}}'),
                 (titik[1], '{{PEMBERI_JABATAN}}'), (titik[0], '{{PEMBERI_NAMA}}')):  # dari belakang agar indeks tidak bergeser
    xml = xml[:m.start()] + f'<w:t xml:space="preserve">: {token}</w:t>' + xml[m.end():]

# 4. Tabel barang: token tiap sel pada 4 baris, lalu baris ke-5 (salinan baris ke-4).
t0 = re.search(r'<w:tbl>.*?</w:tbl>', xml, re.S)
tabel = t0.group(0)
baris = re.findall(r'<w:tr[ >].*?</w:tr>', tabel, re.S)
assert len(baris) == 5, len(baris)  # judul + 4 baris
KOLOM = ['KODE', 'NAMA', 'SPEK', 'JUMLAH', 'KEMBALI']


def isi_baris(tr, n):
    sel = re.findall(r'<w:tc>.*?</w:tc>', tr, re.S)
    assert len(sel) == 6
    baru = tr
    for kolom, tc in zip(KOLOM, sel[1:]):
        tc2 = ganti_satu(r'<w:t xml:space="preserve"> </w:t>', f'<w:t xml:space="preserve">{{{{B{n}_{kolom}}}}}</w:t>', tc)
        baru = baru.replace(tc, tc2, 1)
    return baru


tabel_baru = tabel
for n in range(1, 5):
    tabel_baru = tabel_baru.replace(baris[n], isi_baris(baris[n], n), 1)
baris5 = isi_baris(baris[4], 5)
baris5 = re.sub(r'<w:t xml:space="preserve">4\. </w:t>', '<w:t xml:space="preserve">5. </w:t>', baris5, count=1)
tabel_baru = tabel_baru.replace('</w:tbl>', baris5 + '</w:tbl>')
xml = xml.replace(tabel, tabel_baru, 1)

# 5. Tanda tangan: nama Kepala TU (kolom 2), tanggal di kolom 3 (menggantikan karakter rusak setelah "Kupang").
ttd = list(re.finditer(r'<w:tbl>.*?</w:tbl>', xml, re.S))[1]
blok = ttd.group(0)
blok2 = blok
sel = re.findall(r'<w:tc>.*?</w:tc>', blok, re.S)
assert len(sel) == 3
titik_panjang = '<w:t>. . . . . . . . . . . . . . . . . . . . . . . .</w:t>'
assert titik_panjang in sel[1]
sel1 = sel[1].replace(titik_panjang, '<w:t xml:space="preserve">{{KEPALA_TU}}</w:t>', 1)
sel2 = ganti_satu(r'(<w:t>Kupang</w:t></w:r><w:proofErr w:type="spellEnd"/><w:r(?: [^>]*)?>(?:<w:rPr>(?:(?!</w:rPr>).)*</w:rPr>)?)<w:t>[^<]</w:t>',
                  lambda m: m.group(1) + '<w:t xml:space="preserve">, {{TANGGAL_SURAT}}</w:t>', sel[2])
# Kolom 1 (Pemberi Pinjaman): nama pemberi pinjaman. Kolom 3: sebelumnya "Kepala Tata Usaha" lagi (berulang dengan kolom 2),
# diganti "Peminjam" + nama peminjam. Kolom 2 tetap "Mengetahui, Kepala Tata Usaha" + nama Kepala TU.
sel0 = sel[0].replace(titik_panjang, '<w:t xml:space="preserve">{{PEMBERI_NAMA}}</w:t>', 1)
assert titik_panjang in sel2 and '<w:t>Kepala</w:t>' in sel2 and ' Tata Usaha</w:t>' in sel2
sel2 = (sel2.replace('<w:t>Kepala</w:t>', '<w:t>Peminjam</w:t>', 1)
        .replace('<w:t xml:space="preserve"> Tata Usaha</w:t>', '<w:t xml:space="preserve"></w:t>', 1)
        .replace(titik_panjang, '<w:t xml:space="preserve">{{PEMINJAM_NAMA}}</w:t>', 1))
blok2 = blok2.replace(sel[0], sel0, 1).replace(sel[1], sel1, 1).replace(sel[2], sel2, 1)
xml = xml.replace(blok, blok2, 1)

# Tulis docx baru: semua berkas disalin, hanya document.xml yang berubah.
with zipfile.ZipFile(tujuan, 'w', zipfile.ZIP_DEFLATED) as zout:
    for item in zin.infolist():
        if item.filename.endswith('/'):
            continue
        data = zin.read(item.filename)
        if item.filename == 'word/document.xml':
            data = xml.encode('utf-8')
        zout.writestr(item.filename, data)

tokens = sorted(set(re.findall(r'\{\{[A-Z0-9_]+\}\}', xml)))
print('Template dibuat:', tujuan)
print('Token:', ' '.join(tokens))
