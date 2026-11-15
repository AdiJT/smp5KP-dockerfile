@extends('layouts.publik')

@section('title', 'Informasi SPMB 2027/2028')

@section('content')
  <main>
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>SPMB</span></div>
        <h1>SPMB 2027/2028</h1>
        <p class="lead">Sistem Penerimaan Murid Baru (SPMB, sebelumnya PPDB) SMP Negeri 5 Kota Kupang. Pendaftaran dilakukan melalui portal resmi Dinas Pendidikan Kota Kupang; halaman ini merangkum jadwal, jalur, dan persyaratannya.</p>
        <div class="row mt-24">
          <span class="badge badge-warning">Segera dibuka</span>
          <span class="tiny muted">Juni 2027 &bull; Kuota contoh 256 murid</span>
          <a class="btn btn-primary btn-sm" href="#" data-soon="Portal SPMB Dinas Pendidikan Kota Kupang">Buka Portal SPMB Resmi</a>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container split-form">
        <div class="stack-24">
          <div class="note-box note-warning" style="margin-top:0">Website sekolah <strong>tidak menerima pendaftaran SPMB</strong>. Seluruh pendaftaran, seleksi, dan pengumuman hasil mengikuti sistem resmi Dinas Pendidikan Kota Kupang.</div>
          <section class="card" style="padding:0">
            <div class="panel-head"><h2>Jadwal SPMB</h2><span class="badge badge-neutral">Tahun Ajaran 2027/2028 &bull; data contoh</span></div>
            <div class="table-wrap">
              <table>
                <thead><tr><th>Tahap</th><th>Tanggal</th><th>Keterangan</th></tr></thead>
                <tbody>
                  <tr><td data-label="Tahap">Pengumuman dan sosialisasi</td><td data-label="Tanggal">20&ndash;31 Mei 2027</td><td data-label="Keterangan">Informasi jalur dan kuota</td></tr>
                  <tr><td data-label="Tahap">Pendaftaran daring</td><td data-label="Tanggal">1&ndash;12 Juni 2027</td><td data-label="Keterangan">Melalui portal SPMB Dinas Pendidikan Kota Kupang</td></tr>
                  <tr><td data-label="Tahap">Verifikasi berkas</td><td data-label="Tanggal">13&ndash;20 Juni 2027</td><td data-label="Keterangan">Di sekolah, sesuai jadwal per jalur</td></tr>
                  <tr><td data-label="Tahap">Pengumuman hasil</td><td data-label="Tanggal">25 Juni 2027</td><td data-label="Keterangan">Diumumkan di portal dan papan sekolah</td></tr>
                  <tr><td data-label="Tahap">Daftar ulang</td><td data-label="Tanggal">26&ndash;30 Juni 2027</td><td data-label="Keterangan">Membawa berkas asli</td></tr>
                </tbody>
              </table>
            </div>
          </section>

          <section class="card">
            <h2 style="font-size:20px">Jalur Pendaftaran</h2>
            <div class="grid grid-2 mt-24">
              <div>
                <h3>Jalur Domisili</h3>
                <p class="small muted">Untuk calon murid yang berdomisili di wilayah yang ditetapkan Dinas (domisili minimal 1 tahun). Kuota minimal 40%.</p>
              </div>
              <div>
                <h3>Jalur Afirmasi</h3>
                <p class="small muted">Untuk murid dari keluarga tidak mampu dan penyandang disabilitas. Kuota minimal 20%.</p>
              </div>
              <div>
                <h3>Jalur Prestasi</h3>
                <p class="small muted">Berdasarkan nilai rapor, prestasi akademik, atau non-akademik. Kuota mengikuti juknis Dinas.</p>
              </div>
              <div>
                <h3>Jalur Mutasi</h3>
                <p class="small muted">Untuk anak dari orang tua/wali yang pindah tugas, serta anak guru. Kuota maksimal 5%.</p>
              </div>
            </div>
          </section>

          <section class="card">
            <h2 style="font-size:20px">Persyaratan Umum</h2>
            <ul class="small muted mt-16" style="padding-left:20px; display:grid; gap:8px">
              <li>Fotokopi akta kelahiran dan Kartu Keluarga.</li>
              <li>Fotokopi rapor kelas IV&ndash;VI atau ijazah SD.</li>
              <li>Surat keterangan lulus dari SD/MI.</li>
              <li>Pas foto berwarna ukuran 3&times;4 sebanyak dua lembar.</li>
              <li>Berkas pendukung sesuai jalur (sertifikat prestasi, surat keterangan domisili, atau kartu bantuan sosial).</li>
            </ul>
          </section>

          <section class="card">
            <h2 style="font-size:20px">Alur Pendaftaran</h2>
            <div class="stack mt-16">
              <div class="agenda-item"><div class="date-block"><strong>1</strong><span>Daftar</span></div><div><h3>Daftar di portal SPMB Dinas</h3><p class="small muted">Isi data diri dan unggah berkas.</p></div></div>
              <div class="agenda-item"><div class="date-block"><strong>2</strong><span>Verifikasi</span></div><div><h3>Datang ke sekolah</h3><p class="small muted">Bawa berkas asli sesuai jadwal jalur.</p></div></div>
              <div class="agenda-item"><div class="date-block"><strong>3</strong><span>Hasil</span></div><div><h3>Cek pengumuman</h3><p class="small muted">Lihat hasil seleksi di portal atau papan sekolah.</p></div></div>
              <div class="agenda-item"><div class="date-block"><strong>4</strong><span>Daftar Ulang</span></div><div><h3>Konfirmasi penerimaan</h3><p class="small muted">Lakukan daftar ulang sebelum batas waktu.</p></div></div>
            </div>
          </section>
        </div>

        <aside class="stack-24">
          <section class="card">
            <h3>Butuh Bantuan?</h3>
            <p class="small muted mt-8">Panitia SPMB sekolah siap membantu pada hari kerja, 08.00&ndash;14.00 WITA.</p>
            <div class="stack mt-16">
              <a class="btn btn-outline btn-block" href="#" data-soon="Kontak panitia SPMB">Hubungi Panitia</a>
              <a class="btn btn-outline btn-block" href="#" data-soon="Unduh juknis SPMB">Unduh Juknis SPMB</a>
            </div>
          </section>
          <section class="card">
            <h3>Informasi Sekolah</h3>
            <dl class="inline mt-16">
              <div><dt>NPSN</dt><dd>5030xxxx</dd></div>
              <div><dt>Akreditasi</dt><dd>A</dd></div>
              <div><dt>Alamat</dt><dd>Jl. Frans Seda, Kelapa Lima, Kota Kupang</dd></div>
              <div><dt>Email</dt><dd>smpnegeri5kupang.80@gmail.com</dd></div>
            </dl>
          </section>
        </aside>
      </div>
    </section>
  </main>
@endsection
