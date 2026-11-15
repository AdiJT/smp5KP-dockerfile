@extends('layouts.publik')

@section('title', 'Juara 1 Lomba Cerdas Cermat')

@section('content')
  <main>
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><a href="{{ route('berita.index') }}">Berita</a><span>/</span><span>Prestasi</span></div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <article class="article">
          <div class="row"><span class="badge badge-info">Prestasi</span><span class="tiny muted">12 Oktober 2026</span></div>
          <h1 class="mt-16">SMPN 5 Kupang Raih Juara 1 Lomba Cerdas Cermat Tingkat Kota</h1>
          <div class="row mt-16 tiny muted">
            <span>oleh Humas SMPN 5 Kupang</span><span>&bull;</span><span>3 menit baca</span>
          </div>
          <div class="media ratio-16-9 mt-24">Foto: Tim LCC menerima piala</div>
          <p class="tiny muted mt-8">Tim LCC SMPN 5 Kupang saat menerima piala di Kota Kupang.</p>

          <p>Tim Lomba Cerdas Cermat (LCC) SMP Negeri 5 Kota Kupang berhasil meraih juara pertama pada ajang LCC tingkat Kota Kupang yang digelar di Aula Dinas Pendidikan Kota Kupang, Sabtu (12/10).</p>
          <p>Kemenangan ini diraih setelah tim melewati babak penyisihan, semifinal, dan final yang diikuti oleh 18 sekolah menengah pertama negeri dan swasta.</p>

          <h2>Persiapan selama tiga bulan</h2>
          <p>Persiapan dilakukan sejak Juli 2026. Tim berlatih dua kali seminggu dengan pendampingan guru Bahasa Indonesia, Matematika, dan IPA.</p>
          <blockquote>&ldquo;Kemenangan ini adalah hasil kerja tim, bukan satu orang.&rdquo;</blockquote>
          <p>Selain latihan materi, tim juga berlatih menjawab cepat dan menjaga ketenangan saat sesi rebutan.</p>
          <ul>
            <li>Babak penyisihan</li>
            <li>Semifinal</li>
            <li>Final</li>
          </ul>

          <div class="row mt-32">
            <span class="tag">Prestasi</span>
            <span class="tag">LCC</span>
            <span class="tag">Kota Kupang</span>
          </div>
          <div class="row mt-24">
            <span class="small muted">Bagikan:</span>
            <a class="btn btn-outline btn-sm" href="#" data-soon="Bagikan ke WhatsApp">WhatsApp</a>
            <a class="btn btn-outline btn-sm" href="#" data-soon="Bagikan ke Facebook">Facebook</a>
            <button class="btn btn-outline btn-sm" type="button" data-soon="Salin tautan">Salin tautan</button>
          </div>
        </article>

        <div class="mt-32" style="max-width:960px;margin-left:auto;margin-right:auto">
          <h2>Berita Terkait</h2>
          <div class="grid grid-3 mt-24">
            <article class="card news-card">
              <div class="media ratio-16-9">Foto: SPMB</div>
              <div class="meta"><span>8 Oktober 2026</span></div>
              <h3>Informasi SPMB 2027/2028: Jadwal, Jalur, dan Persyaratan</h3>
              <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
            </article>
            <article class="card news-card">
              <div class="media ratio-16-9">Foto: Workshop</div>
              <div class="meta"><span>2 Oktober 2026</span></div>
              <h3>Workshop Literasi Digital untuk Guru dan Siswa</h3>
              <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
            </article>
            <article class="card news-card">
              <div class="media ratio-16-9">Foto: Olimpiade</div>
              <div class="meta"><span>20 September 2026</span></div>
              <h3>Siswa SMPN 5 Kupang Lolos Olimpiade Sains Tingkat Provinsi</h3>
              <a class="card-link" href="{{ route('berita.show') }}">Baca selengkapnya</a>
            </article>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
