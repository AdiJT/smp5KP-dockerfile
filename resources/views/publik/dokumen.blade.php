@extends('layouts.publik')

@section('title', 'Dokumen &amp; Tautan')

@section('content')
  <main>
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Akademik</span><span>/</span><span>Dokumen &amp; Tautan</span></div>
        <h1>Dokumen &amp; Tautan</h1>
        <p class="lead">Dokumen akademik yang dapat diunduh, tautan ke platform belajar, dan layanan Tata Usaha dalam satu halaman.</p>
      </div>
    </section>

    <section class="section">
      <div class="container stack-24">
        <section class="card" id="dokumen" style="padding:0">
          <div class="panel-head"><h2>Dokumen Akademik</h2><span class="badge badge-neutral">Tahun Ajaran 2026/2027</span></div>
          <div class="doc-row">
            <span class="doc-ext">PDF</span>
            <div class="grow"><strong>Kurikulum Operasional Satuan Pendidikan (KOSP)</strong><div class="tiny muted">Diperbarui 15 Juli 2026 &bull; 2,4 MB</div></div>
            <a class="btn btn-outline btn-sm" href="#" data-soon="Unduh dokumen">Unduh</a>
          </div>
          <div class="doc-row">
            <span class="doc-ext">PDF</span>
            <div class="grow"><strong>Kalender Pendidikan 2026/2027</strong><div class="tiny muted">Diperbarui 10 Juli 2026 &bull; 640 KB</div></div>
            <a class="btn btn-outline btn-sm" href="#" data-soon="Unduh dokumen">Unduh</a>
          </div>
          <div class="doc-row">
            <span class="doc-ext xls">XLS</span>
            <div class="grow"><strong>Jadwal Pelajaran Semester Ganjil</strong><div class="tiny muted">Diperbarui 20 Juli 2026 &bull; 180 KB</div></div>
            <a class="btn btn-outline btn-sm" href="#" data-soon="Unduh dokumen">Unduh</a>
          </div>
          <div class="doc-row">
            <span class="doc-ext">PDF</span>
            <div class="grow"><strong>Jadwal Sumatif Akhir Semester (SAS) Ganjil</strong><div class="tiny muted">Diperbarui 1 November 2026 &bull; 320 KB</div></div>
            <a class="btn btn-outline btn-sm" href="#" data-soon="Unduh dokumen">Unduh</a>
          </div>
        </section>

        <section id="tautan">
          <div class="section-head" style="margin-bottom:16px"><div><div class="eyebrow">Tautan</div><h2 class="mt-8">Platform &amp; Layanan</h2></div></div>
          <div class="grid grid-3">
            <div class="card link-card">
              <span class="tag">Learning Room &bull; tautan luar</span>
              <h3>Learning Room Guru</h3>
              <p class="small muted">Masuk ke kelas daring sebagai guru.</p>
              <a class="card-link" href="https://teacher.learningroom.id/" target="_blank" rel="noopener">Buka</a>
            </div>
            <div class="card link-card">
              <span class="tag">Learning Room &bull; tautan luar</span>
              <h3>Learning Room Siswa</h3>
              <p class="small muted">Masuk ke kelas daring sebagai siswa. Kendala akun hubungi wali kelas.</p>
              <a class="card-link" href="https://student.learningroom.id/" target="_blank" rel="noopener">Buka</a>
            </div>
            <div class="card link-card">
              <span class="tag">Program sekolah</span>
              <h3>English Day</h3>
              <p class="small muted">Materi presentasi English Day untuk smartphone dan laptop.</p>
              <a class="card-link" href="#" data-soon="Materi English Day">Lihat materi</a>
            </div>
            <div class="card link-card">
              <span class="tag">Tata Usaha</span>
              <h3>Cetak Kwitansi</h3>
              <p class="small muted">Formulir permintaan cetak kwitansi pembayaran sekolah.</p>
              <a class="card-link" href="#" data-soon="Formulir Cetak Kwitansi">Isi formulir</a>
            </div>
            <div class="card link-card">
              <span class="tag">Tata Usaha</span>
              <h3>Peminjaman Sarana</h3>
              <p class="small muted">Surat peminjaman kini diganti pengajuan online.</p>
              <a class="card-link" href="{{ route('reservasi.index') }}">Ajukan reservasi</a>
            </div>
            <div class="card link-card">
              <span class="tag">Literasi</span>
              <h3>Mading Siswa</h3>
              <p class="small muted">Karya tulis dan kreativitas siswa.</p>
              <a class="card-link" href="{{ route('berita.index') }}">Lihat karya</a>
            </div>
          </div>
        </section>

        <section id="media">
          <div class="section-head" style="margin-bottom:16px"><div><div class="eyebrow">Media</div><h2 class="mt-8">Video &amp; Media Sekolah</h2></div></div>
          <div class="grid grid-3">
            <div class="card"><div class="media ratio-16-9">Video: Profil sekolah</div><h3 class="mt-16">Profil SMPN 5 Kupang</h3><p class="small muted">Dari kanal YouTube sekolah.</p></div>
            <div class="card"><div class="media ratio-16-9">Audio: Mars sekolah</div><h3 class="mt-16">Mars SMPN 5 Kupang</h3><p class="small muted">Dengarkan mars sekolah kita.</p></div>
            <div class="card"><div class="media ratio-16-9">Media: Model 3D</div><h3 class="mt-16">3D Model for Earth</h3><p class="small muted">Media pembelajaran IPA interaktif.</p></div>
          </div>
        </section>
      </div>
    </section>
  </main>
@endsection
