<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') &mdash; SMP Negeri 5 Kota Kupang</title>
  <meta name="author" content="Program Studi Ilmu Komputer, Universitas Nusa Cendana">
  <meta name="description" content="@yield('description', 'Informasi sekolah, prestasi siswa, dan layanan administrasi SMP Negeri 5 Kota Kupang.')">
  @hasSection('robots')<meta name="robots" content="@yield('robots')">@endif
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="SMP Negeri 5 Kota Kupang">
  <meta property="og:title" content="@yield('title') &mdash; SMP Negeri 5 Kota Kupang">
  <meta property="og:description" content="@yield('description', 'Informasi sekolah, prestasi siswa, dan layanan administrasi SMP Negeri 5 Kota Kupang.')">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="@yield('og_image', asset('assets/img/logo.png'))">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body data-pjax @if ($profil->foto_latar) class="punya-latar" style="--latar: url('{{ $profil->urlFoto('foto_latar') }}')" @endif>
  <a class="skip-link" href="#konten">Lewati ke konten utama</a>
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
            <a href="{{ route('dokumen') }}#tautan">Tautan Platform</a>
          </div>
        </details>
        <details class="nav-drop">
          <summary class="{{ $aktif('kunjungan.*', 'lomba.*', 'reservasi.*', 'kegiatan.*', 'pengajuan.*') }}">Layanan <svg class="caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
          <div class="drop">
            <a href="{{ route('kunjungan.create') }}">Kunjungan Tamu</a>
            <a href="{{ route('lomba.index') }}">Pendaftaran Lomba</a>
            <a href="{{ route('reservasi.index') }}">Sarana &amp; Barang</a>
            <a href="{{ route('kegiatan.index') }}">Pendaftaran Kegiatan</a>
            @if (config('smpn5.kalender_reservasi'))<a href="{{ route('reservasi.index') }}#kalender">Kalender Pemakaian Sarana</a>@endif
          </div>
        </details>
      </nav>
      <div class="header-actions">
        <a class="btn btn-text small" href="{{ route('login') }}">Login</a>
        <a class="btn btn-outline" href="{{ route('cek-status') }}">Cek Status</a>
        <a class="btn btn-primary" href="{{ route('beranda') }}#layanan">Ajukan Layanan</a>
      </div>
      <a class="btn btn-text small header-masuk" href="{{ route('login') }}">Login</a>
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
      <a href="{{ route('reservasi.index') }}">Sarana &amp; Barang</a>
      <a href="{{ route('kegiatan.index') }}">Pendaftaran Kegiatan</a>
      <div class="mobile-actions">
        <a class="btn btn-outline btn-block" href="{{ route('cek-status') }}">Cek Status</a>
        <a class="btn btn-primary btn-block" href="{{ route('beranda') }}#layanan">Ajukan Layanan</a>
        <a class="btn btn-text btn-block" href="{{ route('login') }}">Login Panel Admin</a>
      </div>
    </div>
  </header>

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
            <a href="{{ route('reservasi.index') }}">Sarana &amp; Barang</a>
            <a href="{{ route('kegiatan.index') }}">Pendaftaran Kegiatan</a>
            @if (config('smpn5.kalender_reservasi'))<a href="{{ route('reservasi.index') }}#kalender">Kalender Pemakaian Sarana</a>@endif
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
        <span>Dikembangkan bersama Mahasiswa Program Studi Ilmu Komputer, Universitas Nusa Cendana</span>
      </div>
    </div>
  </footer>
  @if ($profil->mars_audio)
    {{-- Permanen: tidak ikut diganti saat pindah halaman, jadi Mars terus berbunyi. --}}
    <audio id="marsAudio" src="{{ $profil->urlFoto('mars_audio') }}" preload="none" data-permanen></audio>
    <button type="button" id="marsMengambang" class="mars-mengambang" data-permanen data-mars-tombol data-putar="&#9654; Putar Mars" data-jeda="&#10073;&#10073; Jeda Mars" aria-pressed="false" hidden>&#9654; Putar Mars</button>
  @endif
  <script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
