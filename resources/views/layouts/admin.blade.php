<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') &mdash; Panel Admin SMPN 5 Kupang</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
  @php($menu = fn ($nama) => request()->routeIs($nama) ? 'side-link active' : 'side-link')
  <div class="admin-shell">
    <aside class="sidebar" id="sidebar">
      <a class="brand" href="{{ route('dashboard') }}">
        <img class="crest" src="{{ asset('assets/img/logo.png') }}" alt="Logo SMP Negeri 5 Kota Kupang">
        <span><span class="brand-name">SMPN 5 Kupang</span><span class="brand-sub">Panel Admin</span></span>
      </a>
      <div class="side-group">
        <div class="side-label">Utama</div>
        <a class="{{ $menu('dashboard') }}" href="{{ route('dashboard') }}">Dashboard</a>
      </div>
      <div class="side-group">
        <div class="side-label">Konten</div>
        <a class="{{ $menu('admin.profil') }}" href="{{ route('admin.profil') }}">Profil Sekolah</a>
        <a class="{{ $menu('admin.guru.*') }}" href="{{ route('admin.guru.index') }}">Guru &amp; Staf</a>
        <a class="{{ $menu('admin.berita.*') }}" href="{{ route('admin.berita.index') }}">Berita</a>
        <a class="{{ $menu('admin.prestasi.*') }}" href="{{ route('admin.prestasi.index') }}">Prestasi</a>
        <a class="{{ $menu('admin.galeri.*') }}" href="{{ route('admin.galeri.index') }}">Galeri</a>
        <a class="{{ $menu('admin.spmb') }}" href="{{ route('admin.spmb') }}">Pengumuman &amp; SPMB</a>
        <a class="{{ $menu('admin.dokumen.*') }}" href="{{ route('admin.dokumen.index') }}">Dokumen &amp; Tautan</a>
      </div>
      <div class="side-group">
        <div class="side-label">Layanan</div>
        <a class="{{ $menu('admin.kunjungan') }}" href="{{ route('admin.kunjungan') }}">Kunjungan</a>
        <a class="{{ $menu('admin.lomba') }}" href="{{ route('admin.lomba') }}">Lomba</a>
        <a class="{{ $menu('admin.reservasi') }}" href="{{ route('admin.reservasi') }}">Reservasi</a>
        <a class="{{ $menu('admin.sarana') }}" href="{{ route('admin.sarana') }}">Sarana</a>
        <a class="{{ $menu('admin.kegiatan') }}" href="{{ route('admin.kegiatan') }}">Kegiatan</a>
      </div>
      <div class="side-group">
        <div class="side-label">Sistem</div>
        <a class="{{ $menu('admin.akun') }}" href="{{ route('admin.akun') }}">Akun Admin</a>
      </div>
      <form class="side-bottom" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="side-link" type="submit" style="width:100%;border:0;background:none;cursor:pointer;font:inherit;text-align:left"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg> Keluar</button>
      </form>
    </aside>
    <div class="admin-main">
      <header class="topbar">
        <div class="topbar-left">
          <button class="icon-btn menu-btn" id="sideToggle" aria-label="Buka menu admin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
          <div><h1>@yield('judul')</h1><div class="sub">@yield('subjudul')</div></div>
        </div>
        <div class="topbar-actions">
          <a class="btn btn-text small" href="{{ route('beranda') }}">Lihat situs</a>
          <div class="user-chip">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            <span class="user-meta"><strong>{{ auth()->user()->name }}</strong><span>Admin</span></span>
          </div>
        </div>
      </header>
      <main class="admin-content">
        @hasSection('demo')
          <div class="note-box note-warning" role="note" style="margin:0 0 20px"><strong>Prototipe tampilan.</strong> Fitur ini belum menyimpan data: tabel, angka, dan tombol di halaman ini hanya contoh.</div>
        @endif
        @yield('content')
      </main>
    </div>
  </div>

  @yield('luar')
  <div class="overlay" id="overlay"></div>
  <script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
