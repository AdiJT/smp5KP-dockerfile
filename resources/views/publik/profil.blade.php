@extends('layouts.publik')

@section('title', 'Profil Sekolah')

@section('content')
  <main>
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Profil</span></div>
        <div class="eyebrow">Tentang Kami</div>
        <h1 class="mt-8">Profil Sekolah</h1>
        <p class="lead">Mengenal lebih dekat sejarah, visi, misi, dan struktur organisasi SMP Negeri 5 Kota Kupang.</p>
      </div>
    </section>

    <section class="section">
      <div class="container profile-layout">
        <nav class="side-nav card" aria-label="Bagian profil">
          <a class="active" href="#sejarah">Sejarah</a>
          <a href="#visi-misi">Visi &amp; Misi</a>
          <a href="#struktur">Struktur Organisasi</a>
          <a href="#fasilitas">Fasilitas</a>
        </nav>

        <div>
          <section class="content-section" id="sejarah">
            <h2>Sejarah</h2>
            <div class="split" style="gap:32px">
              <div>
                <p>SMP Negeri 5 Kota Kupang berdiri pada tahun 1985 dan terus berkembang menjadi salah satu sekolah menengah pertama negeri di Kota Kupang. Sejak awal, sekolah ini berkomitmen memberikan pendidikan yang merata bagi anak-anak di lingkungan sekitar.</p>
                <p>Seiring waktu, jumlah peserta didik, tenaga pendidik, dan sarana pembelajaran terus bertambah. Kini sekolah membuka diri sebagai pusat kegiatan akademik maupun non-akademik bagi masyarakat.</p>
              </div>
              <div>
                <div class="media ratio-4-3">Foto: Gedung sekolah, dokumentasi awal</div>
                <div class="tiny muted mt-8">Gedung sekolah, dokumentasi awal</div>
              </div>
            </div>
          </section>

          <section class="content-section" id="visi-misi">
            <h2>Visi &amp; Misi</h2>
            <div class="quote-card">
              <div class="eyebrow">Visi</div>
              <p class="mt-8">&ldquo;Menghasilkan tamatan yang beriman dan bertakwa, berprestasi, terampil, dan berdaya saing tinggi serta berbudi pekerti yang luhur.&rdquo;</p>
            </div>
            <h3 class="mt-32">Misi</h3>
            <ol class="mt-8">
              <li>Unggul dalam disiplin.</li>
              <li>Unggul dalam perolehan nilai US/UN.</li>
              <li>Unggul dalam perolehan nilai ulangan.</li>
              <li>Unggul dalam lomba kesenian dan olahraga prestasi.</li>
              <li>Unggul dalam kegiatan keagamaan dan sosial kemasyarakatan.</li>
              <li>Unggul dalam Lomba Cerdas Cermat / LAMOJARI.</li>
              <li>Unggul dalam LPIR/PIR.</li>
              <li>Unggul dalam 7K.</li>
            </ol>
            <p class="tiny muted mt-16">Sumber: website sekolah saat ini. Misi nomor 2 masih menyebut US/UN dan perlu diperbarui oleh sekolah melalui panel admin.</p>
          </section>

          <section class="content-section" id="struktur">
            <h2>Struktur Organisasi</h2>
            <div class="org-chart">
              <div class="org-box"><strong>Kepala Sekolah</strong><span>Nama Kepala Sekolah, M.Pd.</span></div>
              <div class="org-line"></div>
              <div class="org-row">
                <div class="org-box"><strong>Wakil Kepala Kurikulum</strong><span>Paulus A. Neno, S.Pd.</span></div>
                <div class="org-box"><strong>Wakil Kepala Kesiswaan</strong><span>Yuliana B. Lada, S.Pd.</span></div>
                <div class="org-box"><strong>Wakil Kepala Sarana</strong><span>Andreas K. Bau, S.Pd.</span></div>
              </div>
              <div class="org-line"></div>
              <div class="org-row">
                <div class="org-box"><strong>Bendahara Sekolah</strong><span>Theresia M. Laka, S.Pd.</span></div>
                <div class="org-box"><strong>Guru BK</strong><span>Elisabeth R. Peni, S.Pd.</span></div>
                <div class="org-box"><strong>Koordinator Tata Usaha</strong><span>Mateus B. Ate, S.Kom.</span></div>
              </div>
            </div>
            <p class="tiny muted mt-16 center">Struktur organisasi SMP Negeri 5 Kota Kupang tahun ajaran 2026/2027</p>
          </section>

          <section class="content-section" id="fasilitas">
            <h2>Fasilitas</h2>
            <div class="grid grid-3">
              <div class="card">
                <div class="media ratio-4-3">Foto: Perpustakaan</div>
                <h3 class="mt-16">Perpustakaan</h3>
                <p class="small muted">Koleksi buku pelajaran, fiksi, dan ruang baca digital.</p>
              </div>
              <div class="card">
                <div class="media ratio-4-3">Foto: Laboratorium IPA</div>
                <h3 class="mt-16">Laboratorium IPA</h3>
                <p class="small muted">Praktikum fisika, biologi, dan kimia dengan alat dasar.</p>
              </div>
              <div class="card">
                <div class="media ratio-4-3">Foto: Aula</div>
                <h3 class="mt-16">Aula Serbaguna</h3>
                <p class="small muted">Ruang pertemuan untuk kegiatan sekolah dan komite.</p>
              </div>
            </div>
            <a class="btn btn-outline mt-24" href="{{ route('galeri') }}">Lihat Fasilitas &amp; Galeri</a>
          </section>
        </div>
      </div>
    </section>
  </main>
@endsection
