<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') &mdash; SMP Negeri 5 Kota Kupang</title>
  <meta name="description" content="Informasi sekolah, prestasi siswa, dan layanan administrasi SMP Negeri 5 Kota Kupang.">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
  @php($aktif = fn (...$nama) => request()->routeIs(...$nama) ? 'active' : '')
  <header class="site-header">
    @if ($banner)
    <div class="announce"><div class="container">
      <span class="badge badge-warning">Pengumuman</span>
      <span>{{ $banner->teks }}</span>
      @if ($banner->tautan)<a href="{{ $banner->tautan }}">Selengkapnya</a>@endif
    </div></div>
    @endif
    <div class="container header-inner">
      <a class="brand" href="{{ route('beranda') }}">
        <img class="crest" src="{{ asset('assets/img/logo.png') }}" alt="Logo SMP Negeri 5 Kota Kupang">
        <span><span class="brand-name">SMP Negeri 5 Kota Kupang</span><span class="brand-sub">Kota Kupang, Nusa Tenggara Timur</span></span>
      </a>
      <nav class="nav" aria-label="Navigasi utama">
        <a class="{{ $aktif('beranda') }}" href="{{ route('beranda') }}">Beranda</a>
        <details class="nav-drop">
          <summary class="{{ $aktif('profil', 'guru-staf', 'galeri') }}">Profil <svg class="caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
          <div class="drop">
            <a href="{{ route('profil') }}">Profil Sekolah</a>
            <a href="{{ route('profil') }}#visi-misi">Visi &amp; Misi</a>
            <a href="{{ route('guru-staf') }}">Guru &amp; Staf</a>
            <a href="{{ route('galeri') }}">Galeri</a>
          </div>
        </details>
        <a class="{{ $aktif('berita.*', 'prestasi.*') }}" href="{{ route('berita.index') }}">Berita &amp; Prestasi</a>
        <a class="{{ $aktif('spmb') }}" href="{{ route('spmb') }}">SPMB</a>
        <details class="nav-drop">
          <summary class="{{ $aktif('dokumen') }}">Akademik <svg class="caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
          <div class="drop">
            <a href="{{ route('dokumen') }}#dokumen">Dokumen &amp; Kurikulum</a>
            <a href="{{ route('dokumen') }}#tautan">Learning Room</a>
            <a href="{{ route('dokumen') }}#tautan">English Day</a>
          </div>
        </details>
        <details class="nav-drop">
          <summary class="{{ $aktif('kunjungan.*', 'lomba.*', 'reservasi.*', 'kegiatan.*', 'pengajuan.*') }}">Layanan <svg class="caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
          <div class="drop">
            <a href="{{ route('kunjungan.create') }}">Kunjungan Tamu</a>
            <a href="{{ route('lomba.index') }}">Pendaftaran Lomba</a>
            <a href="{{ route('reservasi.index') }}">Reservasi Sarana</a>
            <a href="{{ route('kegiatan.index') }}">Pendaftaran Kegiatan</a>
            <a href="{{ route('reservasi.index') }}#kalender">Kalender Pemakaian Sarana</a>
          </div>
        </details>
      </nav>
      <div class="header-actions">
        <a class="btn btn-text small" href="{{ route('login') }}">Masuk</a>
        <a class="btn btn-outline" href="{{ route('cek-status') }}">Cek Status</a>
        <a class="btn btn-primary" href="{{ route('kunjungan.create') }}">Ajukan Layanan</a>
      </div>
      <button class="hamburger" id="menuToggle" aria-label="Buka menu" aria-expanded="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    </div>
    <div class="mobile-nav" id="mobileNav">
      <a href="{{ route('beranda') }}">Beranda</a>
      <a href="{{ route('profil') }}">Profil Sekolah</a>
      <a href="{{ route('guru-staf') }}">Guru &amp; Staf</a>
      <a href="{{ route('galeri') }}">Galeri</a>
      <a href="{{ route('berita.index') }}">Berita &amp; Prestasi</a>
      <a href="{{ route('spmb') }}">SPMB</a>
      <a href="{{ route('dokumen') }}">Dokumen &amp; Tautan</a>
      <a href="{{ route('kunjungan.create') }}">Kunjungan Tamu</a>
      <a href="{{ route('lomba.index') }}">Pendaftaran Lomba</a>
      <a href="{{ route('reservasi.index') }}">Reservasi Sarana</a>
      <a href="{{ route('kegiatan.index') }}">Pendaftaran Kegiatan</a>
      <div class="mobile-actions">
        <a class="btn btn-outline btn-block" href="{{ route('cek-status') }}">Cek Status</a>
        <a class="btn btn-primary btn-block" href="{{ route('kunjungan.create') }}">Ajukan Layanan</a>
        <a class="btn btn-text btn-block" href="{{ route('login') }}">Masuk Panel Admin</a>
      </div>
    </div>
  </header>

  @hasSection('demo')
  <div class="container"><div class="note-box note-warning" role="note" style="margin:16px 0 0"><strong>Prototipe tampilan.</strong> Fitur ini belum menyimpan data: formulir, kode, dan daftar di halaman ini hanya contoh.</div></div>
  @endif
  @yield('content')

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a class="brand" href="{{ route('beranda') }}"><img class="crest" src="{{ asset('assets/img/logo.png') }}" alt="Logo SMP Negeri 5 Kota Kupang"><span><span class="brand-name">SMP Negeri 5 Kota Kupang</span><span class="brand-sub">Kota Kupang, Nusa Tenggara Timur</span></span></a>
          <p class="small muted mt-16">{{ $profil->alamat }}@if ($profil->telepon)<br>Telp. {{ $profil->telepon }}@endif @if ($profil->email)<br>{{ $profil->email }}@endif<br>smpnegeri5kupang.sch.id</p>
        </div>
        <div>
          <div class="footer-title">Tautan Cepat</div>
          <div class="footer-links">
            <a href="{{ route('profil') }}">Profil</a>
            <a href="{{ route('berita.index') }}">Berita &amp; Prestasi</a>
            <a href="{{ route('galeri') }}">Galeri</a>
            <a href="{{ route('spmb') }}">Informasi SPMB</a>
            <a href="{{ route('dokumen') }}">Dokumen &amp; Tautan</a>
          </div>
        </div>
        <div>
          <div class="footer-title">Layanan</div>
          <div class="footer-links">
            <a href="{{ route('kunjungan.create') }}">Kunjungan Tamu</a>
            <a href="{{ route('lomba.index') }}">Pendaftaran Lomba</a>
            <a href="{{ route('reservasi.index') }}">Reservasi Sarana</a>
            <a href="{{ route('kegiatan.index') }}">Pendaftaran Kegiatan</a>
            <a href="{{ route('reservasi.index') }}#kalender">Kalender Pemakaian Sarana</a>
          </div>
        </div>
        <div>
          <div class="footer-title">Ikuti Kami</div>
          <div class="footer-links">
            <a href="https://www.instagram.com/smpnegeri5kupang" target="_blank" rel="noopener">Instagram</a>
            <a href="https://www.facebook.com/smpnegeri5kupang" target="_blank" rel="noopener">Facebook</a>
            <a href="https://www.youtube.com/channel/UCqFI5MzB6pjWHWjmUjy6tvw" target="_blank" rel="noopener">YouTube</a>
            <a href="https://www.tiktok.com/@smpn.5.kupang" target="_blank" rel="noopener">TikTok</a>
            <a href="{{ route('cek-status') }}">Cek Status Pengajuan</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} UPTD SMP Negeri 5 Kota Kupang</span>
      </div>
    </div>
  </footer>
  <script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
