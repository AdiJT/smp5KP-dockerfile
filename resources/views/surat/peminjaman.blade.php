<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Surat Peminjaman {{ $r->kode_unik }}</title>
  <style>
    @page { size: 215mm 330mm; margin: 12mm 18mm; } /* F4, sama dengan template sekolah */
    * { box-sizing: border-box; }
    body { margin: 0; background: #e8ebf0; font-family: "Times New Roman", Times, serif; font-size: 12pt; color: #000; line-height: 1.45; }
    .toolbar { position: sticky; top: 0; z-index: 5; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding: 10px 16px; background: #1B3A7A; color: #fff; font-family: Arial, sans-serif; font-size: 14px; }
    .toolbar button, .toolbar a { background: #FFC928; color: #1C2B33; border: 0; border-radius: 8px; padding: 9px 16px; font: 700 14px Arial, sans-serif; text-decoration: none; cursor: pointer; }
    .toolbar a.sekunder { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.6); font-weight: 400; }
    .toolbar .info { flex: 1; min-width: 200px; opacity: .9; }
    .kertas { width: 215mm; max-width: 100%; margin: 16px auto; padding: 14mm 18mm; background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,.18); }
    .kop { display: flex; align-items: center; gap: 14px; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; }
    .kop img { width: 78px; height: 78px; object-fit: contain; flex-shrink: 0; }
    .kop .teks { flex: 1; text-align: center; line-height: 1.25; }
    .kop .k1, .kop .k2 { font-size: 12pt; font-weight: 700; }
    .kop .k3 { font-size: 14pt; font-weight: 700; }
    .kop .alamat { font-size: 10pt; margin-top: 3px; }
    h1 { text-align: center; font-size: 13pt; text-decoration: underline; margin: 6px 0 2px; }
    .nomor { text-align: center; font-size: 10.5pt; margin-bottom: 14px; }
    table.data { border-collapse: collapse; margin: 2px 0 8px; }
    table.data td { padding: 1px 0; vertical-align: top; }
    table.data td:first-child { width: 130px; }
    table.data td:nth-child(2) { width: 14px; }
    .titik { letter-spacing: 1px; }
    table.barang { width: 100%; border-collapse: collapse; margin: 8px 0 12px; font-size: 11pt; }
    table.barang th, table.barang td { border: 1px solid #000; padding: 5px 6px; vertical-align: top; }
    table.barang th { text-align: center; font-weight: 700; }
    table.barang td.c { text-align: center; }
    table.barang tr.kosong td { height: 26px; }
    table.ttd { width: 100%; border-collapse: collapse; margin-top: 18px; text-align: center; }
    table.ttd td { width: 33.33%; vertical-align: top; padding: 0 4px; }
    .ruang-ttd { height: 70px; }
    .garis-nama { border-bottom: 1px dotted #000; min-height: 1.3em; }
    p { margin: 0 0 8px; text-align: justify; }
    @media print {
      body { background: #fff; }
      .toolbar { display: none; }
      .kertas { margin: 0; padding: 0; width: auto; box-shadow: none; }
    }
    @media (max-width: 700px) { .kertas { padding: 10mm 6mm; font-size: 11pt; } .kop img { width: 56px; height: 56px; } }
  </style>
</head>
<body>
  <div class="toolbar">
    <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    @if ($admin)
      <a class="sekunder" href="{{ route('admin.reservasi.show', $r) }}">&larr; Kembali ke rincian</a>
    @else
      <a class="sekunder" href="{{ route('cek-status') }}">Cek Status</a>
    @endif
    <span class="info">Cetak surat ini, minta paraf resmi, lalu bawa saat mengambil barang. Di HP, pilih "Simpan sebagai PDF" pada jendela cetak.</span>
  </div>

  <main class="kertas">
    <div class="kop">
      <img src="{{ asset('assets/img/logo.png') }}" alt="Logo sekolah">
      <div class="teks">
        <div class="k1">{{ $teks['kop_1'] }}</div>
        <div class="k2">{{ $teks['kop_2'] }}</div>
        <div class="k3">{{ $teks['kop_3'] }}</div>
        <div class="alamat">{{ $teks['kop_alamat'] }}</div>
      </div>
    </div>

    <h1>{{ $teks['judul'] }}</h1>
    <div class="nomor">Kode Pengajuan: <strong>{{ $r->kode_unik }}</strong> &nbsp;&bull;&nbsp; Status: {{ ['menunggu' => 'Menunggu persetujuan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'][$r->status] ?? $r->status }}</div>

    <p>{{ $teks['pembuka'] }}</p>
    <table class="data">
      <tr><td>Nama Lengkap</td><td>:</td><td class="titik">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td></tr>
      <tr><td>Jabatan</td><td>:</td><td class="titik">. . . . . . . . . . . . . . . . . . . . . . . . . . . . . . . .</td></tr>
    </table>

    <p>{{ $teks['pernyataan'] }} <strong>{{ $r->keperluan }}</strong>, pada {{ $r->rentang() }}@if ($r->waktu()) ({{ $r->waktu() }})@endif, oleh:</p>
    <table class="data">
      <tr><td>Nama Lengkap</td><td>:</td><td><strong>{{ $r->nama }}</strong></td></tr>
      <tr><td>Jabatan</td><td>:</td><td>{{ $r->jabatan ?: '-' }}@if ($r->unit), {{ $r->unit }}@endif</td></tr>
    </table>

    <p style="margin-bottom:2px">Berupa:</p>
    <table class="barang">
      <thead>
        <tr><th style="width:34px">No.</th><th style="width:90px">Kode Barang</th><th>Nama Barang</th><th>Spesifikasi</th><th style="width:56px">Jumlah</th><th style="width:118px">Tanggal Pengembalian</th></tr>
      </thead>
      <tbody>
        @foreach ($r->item as $i => $baris)
          <tr>
            <td class="c">{{ $i + 1 }}.</td>
            <td>{{ $baris->sarana->kode_barang ?: '-' }}</td>
            <td>{{ $baris->sarana->nama_sarana }}</td>
            <td>{{ $baris->sarana->spesifikasi ?: '-' }}</td>
            <td class="c">{{ $baris->jumlah }}</td>
            <td class="c" style="white-space:nowrap">{{ ($r->tanggal_kembali ?? $r->tanggal)->translatedFormat('j F Y') }}</td>
          </tr>
        @endforeach
        @for ($i = $r->item->count(); $i < 4; $i++)
          <tr class="kosong"><td class="c">{{ $i + 1 }}.</td><td></td><td></td><td></td><td></td><td></td></tr>
        @endfor
      </tbody>
    </table>

    <p>{{ $teks['penutup'] }}</p>

    <table class="ttd">
      <tr>
        <td>&nbsp;<br>Pemberi Pinjaman<div class="ruang-ttd"></div><div class="garis-nama">&nbsp;</div></td>
        <td>Mengetahui,<br>Kepala Tata Usaha<div class="ruang-ttd"></div><div class="garis-nama">{{ $teks['nama_kepala_tu'] ?: ' ' }}</div></td>
        <td>{{ $teks['kota'] }}, {{ $r->created_at->translatedFormat('j F Y') }}<br>Peminjam<div class="ruang-ttd"></div><div class="garis-nama"><strong>{{ $r->nama }}</strong></div></td>
      </tr>
    </table>
  </main>
</body>
</html>
