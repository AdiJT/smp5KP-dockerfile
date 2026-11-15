@extends('layouts.publik')

@section('title', 'Berita &amp; Prestasi')

@section('content')
  <main>
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Berita &amp; Prestasi</span></div>
        <h1>Berita &amp; Prestasi</h1>
        <p class="lead">Kabar terbaru dan capaian siswa SMP Negeri 5 Kota Kupang.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="tabs" role="tablist" aria-label="Berita dan prestasi">
          <button class="tab active" type="button" data-tab-target="panel-berita">Berita</button>
          <button class="tab" type="button" data-tab-target="panel-prestasi">Prestasi</button>
        </div>

        <div id="panel-berita" data-panel>
          <div class="news-layout">
            <div>
              <article class="card featured" style="padding:0;overflow:hidden">
                <div class="media ratio-16-10" style="border:0;border-radius:0;height:100%">Foto: Tim LCC</div>
                <div style="padding:24px">
                  <div class="row"><span class="badge badge-info">Prestasi</span><span class="tiny muted">12 Oktober 2026</span></div>
                  <h2 class="mt-16" style="font-size:26px">SMPN 5 Kupang Raih Juara 1 Lomba Cerdas Cermat Tingkat Kota</h2>
                  <p class="small muted mt-8">Tim LCC sekolah berhasil menyisihkan perwakilan dari 18 SMP di Kota Kupang setelah melalui tiga babak.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </div>
              </article>

              <div class="grid grid-3 mt-32">
                <article class="card news-card" data-news-page="1">
                  <div class="media ratio-16-9">Foto: SPMB</div>
                  <div class="meta"><span>8 Oktober 2026</span><span>&bull;</span><span>Pengumuman</span></div>
                  <h3>Informasi SPMB 2027/2028: Jadwal, Jalur, dan Persyaratan</h3>
                  <p>Pendaftaran melalui portal resmi Dinas Pendidikan Kota Kupang dengan empat jalur.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
                <article class="card news-card" data-news-page="1">
                  <div class="media ratio-16-9">Foto: Workshop</div>
                  <div class="meta"><span>2 Oktober 2026</span><span>&bull;</span><span>Kegiatan</span></div>
                  <h3>Workshop Literasi Digital untuk Guru dan Siswa</h3>
                  <p>Pelatihan dua hari membahas perpustakaan digital dan keamanan daring.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
                <article class="card news-card" data-news-page="1">
                  <div class="media ratio-16-9">Foto: Bulan Bahasa</div>
                  <div class="meta"><span>28 September 2026</span><span>&bull;</span><span>Kegiatan</span></div>
                  <h3>Peringatan Bulan Bahasa dan Seni 2026</h3>
                  <p>Lomba puisi, pidato, dan pameran karya siswa memeriahkan bulan bahasa.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
                <article class="card news-card" data-news-page="2">
                  <div class="media ratio-16-9">Foto: Olimpiade Sains</div>
                  <div class="meta"><span>20 September 2026</span><span>&bull;</span><span>Prestasi</span></div>
                  <h3>Siswa SMPN 5 Kupang Lolos Olimpiade Sains Tingkat Provinsi</h3>
                  <p>Dua siswa melaju ke tingkat provinsi pada bidang matematika dan IPA.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
                <article class="card news-card" data-news-page="2">
                  <div class="media ratio-16-9">Foto: Jumat Bersih</div>
                  <div class="meta"><span>12 September 2026</span><span>&bull;</span><span>Mading Siswa</span></div>
                  <h3>Gerakan Sekolah Bersih: Aksi Jumat Pagi</h3>
                  <p>Seluruh kelas bergotong royong membersihkan ruang belajar dan halaman.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
                <article class="card news-card" data-news-page="2">
                  <div class="media ratio-16-9">Foto: Studi Tiru</div>
                  <div class="meta"><span>5 September 2026</span><span>&bull;</span><span>Kegiatan</span></div>
                  <h3>Kunjungan Studi Tiru dari SMP Negeri 2 Ende</h3>
                  <p>Diskusi praktik baik pengelolaan perpustakaan dan layanan administrasi.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
                <article class="card news-card" data-news-page="3">
                  <div class="media ratio-16-9">Foto: Pramuka</div>
                  <div class="meta"><span>29 Agustus 2026</span><span>&bull;</span><span>Kegiatan</span></div>
                  <h3>Pelatihan Pramuka Penggalang Tingkat Gugus</h3>
                  <p>Anggota Pramuka berlatih keterampilan tali, kompas, dan pertolongan pertama.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
                <article class="card news-card" data-news-page="3">
                  <div class="media ratio-16-9">Foto: Sumpah Pemuda</div>
                  <div class="meta"><span>28 Agustus 2026</span><span>&bull;</span><span>English Day</span></div>
                  <h3>English Day: Speech Contest Hari Sumpah Pemuda di Sekolah</h3>
                  <p>Upacara dan pentas seni budaya mengangkat tema persatuan generasi muda.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
                <article class="card news-card" data-news-page="3">
                  <div class="media ratio-16-9">Foto: Dinas Pendidikan</div>
                  <div class="meta"><span>21 Agustus 2026</span><span>&bull;</span><span>Pengumuman</span></div>
                  <h3>Kunjungan Dinas Pendidikan Kota Kupang</h3>
                  <p>Monitoring sarana belajar dan layanan administrasi sekolah berjalan lancar.</p>
                  <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
                </article>
              </div>

              <nav class="pagination" aria-label="Halaman berita">
                <button class="page-btn active" type="button" data-news-go="1">1</button>
                <button class="page-btn" type="button" data-news-go="2">2</button>
                <button class="page-btn" type="button" data-news-go="3">3</button>
                <button class="page-btn" type="button" data-news-go="next">Berikutnya</button>
              </nav>
            </div>

            <aside>
              <div class="card">
                <div class="sidebar-box">
                  <h3>Cari berita</h3>
                  <div class="search" style="max-width:none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input type="search" placeholder="Cari berita..." aria-label="Cari berita">
                  </div>
                </div>
                <div class="sidebar-box">
                  <h3>Kategori</h3>
                  <div class="sidebar-list">
                    <a href="#">Kegiatan <span>18</span></a>
                    <a href="#">Prestasi <span>12</span></a>
                    <a href="#">Pengumuman <span>7</span></a>
                    <a href="#">Mading Siswa <span>5</span></a>
                    <a href="#">English Day <span>4</span></a>
                  </div>
                </div>
                <div class="sidebar-box">
                  <h3>Arsip</h3>
                  <div class="sidebar-list">
                    <a href="#">Oktober 2026 <span>6</span></a>
                    <a href="#">September 2026 <span>8</span></a>
                    <a href="#">Agustus 2026 <span>5</span></a>
                  </div>
                </div>
              </div>
            </aside>
          </div>
        </div>

        <div id="panel-prestasi" data-panel hidden>
          <div class="filters">
            <div class="chips" aria-label="Filter tahun prestasi">
              <button class="chip active" type="button" data-pr-year="semua">Semua tahun</button>
              <button class="chip" type="button" data-pr-year="2026">2026</button>
              <button class="chip" type="button" data-pr-year="2025">2025</button>
              <button class="chip" type="button" data-pr-year="2024">2024</button>
            </div>
            <div class="chips" aria-label="Filter tingkat prestasi">
              <button class="chip active" type="button" data-pr-level="semua">Semua tingkat</button>
              <button class="chip" type="button" data-pr-level="kecamatan">Kecamatan</button>
              <button class="chip" type="button" data-pr-level="kota">Kota</button>
              <button class="chip" type="button" data-pr-level="provinsi">Provinsi</button>
              <button class="chip" type="button" data-pr-level="nasional">Nasional</button>
            </div>
          </div>
          <div class="card" style="padding:0">
            <a class="agenda-item" href="{{ route('prestasi.show') }}" data-pr data-year="2026" data-level="kota" style="padding:16px 20px;color:inherit">
              <div class="date-block"><strong>1</strong><span>Okt</span></div>
              <div><h3>Juara 1 Lomba Cerdas Cermat Tingkat Kota</h3><p class="small muted">Tim LCC &mdash; Kota Kupang</p></div>
              <span class="badge badge-success" style="margin-left:auto">Juara 1</span>
            </a>
            <a class="agenda-item" href="{{ route('prestasi.show') }}" data-pr data-year="2026" data-level="provinsi" style="padding:16px 20px;color:inherit">
              <div class="date-block"><strong>20</strong><span>Sep</span></div>
              <div><h3>Lolos Olimpiade Sains Tingkat Provinsi</h3><p class="small muted">Matematika dan IPA &mdash; Provinsi NTT</p></div>
              <span class="badge badge-info" style="margin-left:auto">Finalis</span>
            </a>
            <a class="agenda-item" href="{{ route('prestasi.show') }}" data-pr data-year="2026" data-level="kota" style="padding:16px 20px;color:inherit">
              <div class="date-block"><strong>14</strong><span>Agt</span></div>
              <div><h3>Juara 2 Lomba Puisi Bulan Bahasa</h3><p class="small muted">Elisabeth R. Peni &mdash; Kota Kupang</p></div>
              <span class="badge badge-success" style="margin-left:auto">Juara 2</span>
            </a>
            <a class="agenda-item" href="{{ route('prestasi.show') }}" data-pr data-year="2026" data-level="kecamatan" style="padding:16px 20px;color:inherit">
              <div class="date-block"><strong>5</strong><span>Mei</span></div>
              <div><h3>Juara 3 Turnamen Bola Voli Pelajar</h3><p class="small muted">Tim Putra &mdash; Kecamatan</p></div>
              <span class="badge badge-success" style="margin-left:auto">Juara 3</span>
            </a>
            <a class="agenda-item" href="{{ route('prestasi.show') }}" data-pr data-year="2025" data-level="provinsi" style="padding:16px 20px;color:inherit">
              <div class="date-block"><strong>18</strong><span>Nov</span></div>
              <div><h3>Juara 2 Olimpiade Matematika Provinsi</h3><p class="small muted">Yosef A. Manu &mdash; Provinsi NTT</p></div>
              <span class="badge badge-success" style="margin-left:auto">Juara 2</span>
            </a>
            <a class="agenda-item" href="{{ route('prestasi.show') }}" data-pr data-year="2024" data-level="nasional" style="padding:16px 20px;color:inherit">
              <div class="date-block"><strong>9</strong><span>Sep</span></div>
              <div><h3>Finalis Festival Robotik Pelajar Nasional</h3><p class="small muted">Tim Robotik &mdash; Nasional</p></div>
              <span class="badge badge-info" style="margin-left:auto">Finalis</span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
