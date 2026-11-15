@extends('layouts.admin')

@section('title', 'Dokumen &amp; Tautan')
@section('judul', 'Dokumen &amp; Tautan')
@section('subjudul', 'Kelola dokumen unduhan dan tautan layanan di halaman Akademik.')

@section('content')
        <!-- shortcut: tabel statis, tombol hanya menampilkan toast; sambungkan ke backend saat Construction -->
        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Dokumen Unduhan</h2>
            <p class="small muted">Hanya PDF, XLS/XLSX, DOC/DOCX. Maksimal 5 MB per berkas.</p>
          </div>
          <button class="btn btn-primary" type="button" data-toast="Form unggah dokumen dibuka (demo).">+ Unggah Dokumen</button>
        </div>

        <section class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Judul</th><th>Kategori</th><th>Ukuran</th><th>Diperbarui</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                <tr>
                  <td data-label="Judul">Kurikulum Operasional Satuan Pendidikan (KOSP)</td>
                  <td data-label="Kategori">Kurikulum</td>
                  <td data-label="Ukuran">2,4 MB</td>
                  <td data-label="Diperbarui">15 Jul 2026</td>
                  <td data-label="Status"><span class="badge badge-success">Tampil</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Edit dokumen (demo).">Edit</button></div></td>
                </tr>
                <tr>
                  <td data-label="Judul">Kalender Pendidikan 2026/2027</td>
                  <td data-label="Kategori">Kalender</td>
                  <td data-label="Ukuran">640 KB</td>
                  <td data-label="Diperbarui">10 Jul 2026</td>
                  <td data-label="Status"><span class="badge badge-success">Tampil</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Edit dokumen (demo).">Edit</button></div></td>
                </tr>
                <tr>
                  <td data-label="Judul">Jadwal Pelajaran Semester Ganjil</td>
                  <td data-label="Kategori">Jadwal</td>
                  <td data-label="Ukuran">180 KB</td>
                  <td data-label="Diperbarui">20 Jul 2026</td>
                  <td data-label="Status"><span class="badge badge-success">Tampil</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Edit dokumen (demo).">Edit</button></div></td>
                </tr>
                <tr>
                  <td data-label="Judul">Jadwal Sumatif Akhir Semester (SAS) Ganjil</td>
                  <td data-label="Kategori">Jadwal</td>
                  <td data-label="Ukuran">320 KB</td>
                  <td data-label="Diperbarui">1 Nov 2026</td>
                  <td data-label="Status"><span class="badge badge-success">Tampil</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Edit dokumen (demo).">Edit</button></div></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <div class="spread" style="margin:32px 0 24px">
          <div>
            <h2 style="font-size:20px">Tautan Layanan</h2>
            <p class="small muted">Tautan ke platform luar dan formulir yang sudah dipakai sekolah.</p>
          </div>
          <button class="btn btn-outline" type="button" data-toast="Form tambah tautan dibuka (demo).">+ Tambah Tautan</button>
        </div>

        <section class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Nama</th><th>Kelompok</th><th>Alamat Tautan</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                <tr>
                  <td data-label="Nama">Learning Room Guru</td>
                  <td data-label="Kelompok">Learning Room</td>
                  <td data-label="Alamat Tautan"><span class="table-code">teacher.learningroom.id</span></td>
                  <td data-label="Status"><span class="badge badge-success">Tampil</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Edit tautan (demo).">Edit</button></div></td>
                </tr>
                <tr>
                  <td data-label="Nama">Learning Room Siswa</td>
                  <td data-label="Kelompok">Learning Room</td>
                  <td data-label="Alamat Tautan"><span class="table-code">student.learningroom.id</span></td>
                  <td data-label="Status"><span class="badge badge-success">Tampil</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Edit tautan (demo).">Edit</button></div></td>
                </tr>
                <tr>
                  <td data-label="Nama">English Day</td>
                  <td data-label="Kelompok">Program sekolah</td>
                  <td data-label="Alamat Tautan"><span class="table-code">docs.google.com/presentation/…</span></td>
                  <td data-label="Status"><span class="badge badge-success">Tampil</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Edit tautan (demo).">Edit</button></div></td>
                </tr>
                <tr>
                  <td data-label="Nama">Cetak Kwitansi</td>
                  <td data-label="Kelompok">Tata Usaha</td>
                  <td data-label="Alamat Tautan"><span class="table-code">docs.google.com/forms/…</span></td>
                  <td data-label="Status"><span class="badge badge-success">Tampil</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Edit tautan (demo).">Edit</button></div></td>
                </tr>
                <tr>
                  <td data-label="Nama">Surat Pinjaman (lama)</td>
                  <td data-label="Kelompok">Tata Usaha</td>
                  <td data-label="Alamat Tautan"><span class="table-code">drive.google.com/…</span></td>
                  <td data-label="Status"><span class="badge badge-neutral">Disembunyikan</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-toast="Diganti Modul Reservasi Sarana (demo).">Info</button></div></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
@endsection
