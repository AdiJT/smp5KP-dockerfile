@extends('layouts.publik')

@section('title', 'Beranda')

@section('content')
  <main>
    <section class="hero">
      <div class="container split">
        <div>
          <div class="eyebrow">Selamat datang</div>
          <h1 class="mt-8">Belajar, Berkarya, dan Berprestasi di SMPN 5 Kupang</h1>
          <p class="lead">Informasi sekolah, prestasi siswa, dan layanan administrasi dalam satu tempat.</p>
          <div class="hero-actions">
            <a class="btn btn-accent" href="{{ route('kunjungan.create') }}">Ajukan Layanan</a>
            <a class="btn btn-outline" href="{{ route('profil') }}">Lihat Profil Sekolah</a>
          </div>
          <p class="trust">Akreditasi A &nbsp;&bull;&nbsp; NPSN 5030xxxx</p>
        </div>
        <div class="hero-media">
          <div class="media ratio-4-3">
            <div>
              <svg class="media-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4"/></svg>
              Foto: Gedung sekolah
            </div>
          </div>
          <div class="floating-card">
            <div><strong>SPMB 2027/2028</strong><span>Jadwal, jalur, dan persyaratan pendaftaran</span></div>
            <a class="btn btn-text" href="{{ route('spmb') }}">Lihat informasi</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Layanan Digital</div>
            <h2 class="mt-8">Ajukan layanan tanpa datang ke sekolah</h2>
          </div>
        </div>
        <div class="grid grid-4">
          <article class="card service-card">
            <div class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg></div>
            <h3>Kunjungan Tamu</h3>
            <p class="small muted">Ajukan jadwal kunjungan ke sekolah.</p>
            <a class="card-link" href="{{ route('kunjungan.create') }}">Ajukan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </article>
          <article class="card service-card">
            <div class="icon-tile amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4Z"/><path d="M7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/></svg></div>
            <h3>Pendaftaran Lomba</h3>
            <p class="small muted">Daftarkan karya dan ikuti lomba sekolah.</p>
            <a class="card-link" href="{{ route('lomba.index') }}">Ajukan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </article>
          <article class="card service-card">
            <div class="icon-tile blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4"/></svg></div>
            <h3>Reservasi Sarana</h3>
            <p class="small muted">Ajukan pemakaian aula, ruang, atau alat.</p>
            <a class="card-link" href="{{ route('reservasi.index') }}">Ajukan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </article>
          <article class="card service-card">
            <div class="icon-tile green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg></div>
            <h3>Pendaftaran Kegiatan</h3>
            <p class="small muted">Ikuti kegiatan sekolah dengan kuota terbatas.</p>
            <a class="card-link" href="{{ route('kegiatan.index') }}">Ajukan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </article>
        </div>
      </div>
    </section>

    <section class="section-tight">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Akses Cepat</div>
            <h2 class="mt-8">Akademik &amp; Layanan Tata Usaha</h2>
          </div>
          <a class="btn btn-text" href="{{ route('dokumen') }}">Semua dokumen &amp; tautan</a>
        </div>
        <div class="grid grid-4">
          <a class="card link-card" href="{{ route('dokumen') }}#tautan"><span class="tag">Tautan luar</span><h3>Learning Room</h3><p class="small muted">Platform belajar daring untuk guru dan siswa.</p></a>
          <a class="card link-card" href="{{ route('dokumen') }}#tautan"><span class="tag">Program sekolah</span><h3>English Day</h3><p class="small muted">Materi dan kegiatan English Day.</p></a>
          <a class="card link-card" href="{{ route('dokumen') }}#dokumen"><span class="tag">Unduhan</span><h3>Dokumen &amp; Kurikulum</h3><p class="small muted">Kurikulum, kalender pendidikan, jadwal pelajaran.</p></a>
          <a class="card link-card" href="{{ route('dokumen') }}#tautan"><span class="tag">Tata Usaha</span><h3>Cetak Kwitansi</h3><p class="small muted">Permintaan cetak kwitansi pembayaran.</p></a>
        </div>
      </div>
    </section>

    <section class="section" style="background:var(--surface);border-block:1px solid var(--border)">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Publikasi</div>
            <h2 class="mt-8">Berita Terbaru</h2>
          </div>
          <a class="btn btn-text" href="{{ route('berita.index') }}">Lihat semua berita</a>
        </div>
        <div class="grid grid-3">
          <article class="card news-card">
            <div class="media ratio-16-9">Foto: Tim LCC</div>
            <div class="meta"><span>12 Oktober 2026</span><span>&bull;</span><span>Prestasi</span></div>
            <h3>SMPN 5 Kupang Raih Juara 1 Lomba Cerdas Cermat Tingkat Kota</h3>
            <p>Tim LCC sekolah berhasil menyisihkan perwakilan dari 18 SMP di Kota Kupang.</p>
            <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
          </article>
          <article class="card news-card">
            <div class="media ratio-16-9">Foto: SPMB</div>
            <div class="meta"><span>8 Oktober 2026</span><span>&bull;</span><span>Pengumuman</span></div>
            <h3>Informasi SPMB 2027/2028: Jadwal, Jalur, dan Persyaratan</h3>
            <p>Pendaftaran melalui portal resmi Dinas Pendidikan Kota Kupang dengan empat jalur.</p>
            <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
          </article>
          <article class="card news-card">
            <div class="media ratio-16-9">Foto: Workshop</div>
            <div class="meta"><span>2 Oktober 2026</span><span>&bull;</span><span>Kegiatan</span></div>
            <h3>Workshop Literasi Digital untuk Guru dan Siswa</h3>
            <p>Pelatihan dua hari membahas pemanfaatan perpustakaan digital dan keamanan daring.</p>
            <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="agenda">
      <div class="container split">
        <div>
          <div class="eyebrow">Kalender Sekolah</div>
          <h2 class="mt-8">Kegiatan &amp; Pemakaian Sarana</h2>
          <div class="mt-16">
            <div class="agenda-item">
              <div class="date-block"><strong>25</strong><span>Nov</span></div>
              <div><h3>Upacara Peringatan Hari Guru</h3><div class="row mt-8"><span class="badge badge-success">Kegiatan</span><span class="tiny muted">Aula Serbaguna</span></div></div>
            </div>
            <div class="agenda-item">
              <div class="date-block"><strong>20</strong><span>Nov</span></div>
              <div><h3>Peminjaman Aula &mdash; Rapat Komite Sekolah</h3><div class="row mt-8"><span class="badge badge-info">Pemakaian Sarana</span><span class="tiny muted">Aula Serbaguna</span></div></div>
            </div>
            <div class="agenda-item">
              <div class="date-block"><strong>15</strong><span>Des</span></div>
              <div><h3>Class Meeting Semester Ganjil</h3><div class="row mt-8"><span class="badge badge-success">Kegiatan</span><span class="tiny muted">Lapangan sekolah</span></div></div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="eyebrow">Sambutan Kepala Sekolah</div>
          <div class="row mt-16" style="align-items:flex-start">
            <div class="portrait" style="width:72px;height:90px;aspect-ratio:auto;font-size:20px">KS</div>
            <div>
              <p class="small">&ldquo;Kami membuka pintu bagi setiap siswa, orang tua, dan mitra untuk tumbuh bersama SMPN 5 Kupang.&rdquo;</p>
              <div class="mt-16"><strong class="small">Nama Kepala Sekolah, M.Pd.</strong><div class="tiny muted">Kepala Sekolah</div></div>
            </div>
          </div>
          <a class="card-link" href="{{ route('profil') }}">Lihat profil sekolah</a>
        </div>
      </div>
    </section>

    <section class="section-tight">
      <div class="container">
        <div class="cta-band">
          <div>
            <h2 style="font-size:24px">Butuh informasi cepat?</h2>
            <p>Cek status pengajuan kunjungan, lomba, reservasi, atau pendaftaran kegiatan dengan kode unik Anda.</p>
          </div>
          <a class="btn btn-light" href="{{ route('cek-status') }}">Cek Status</a>
        </div>
      </div>
    </section>
  </main>
@endsection
