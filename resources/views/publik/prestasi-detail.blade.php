@extends('layouts.publik')

@section('title', 'Juara 1 Lomba Cerdas Cermat')

@section('content')
  <main>
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><a href="{{ route('berita.index') }}#prestasi">Prestasi</a><span>/</span><span>Juara 1 LCC</span></div>
        <div class="row"><span class="badge badge-success">Juara 1</span><span class="tiny muted">1 Oktober 2026 &bull; Tingkat Kota</span></div>
        <h1 class="mt-16">Juara 1 Lomba Cerdas Cermat Tingkat Kota</h1>
        <p class="lead">Tim LCC SMP Negeri 5 Kota Kupang menyisihkan perwakilan dari 18 SMP setelah melalui tiga babak.</p>
      </div>
    </section>

    <section class="section">
      <div class="container split-form">
        <article>
          <div class="media ratio-16-9">Foto: Tim LCC</div>
          <div class="mt-24" style="display:grid;gap:16px">
            <p>Tim LCC SMP Negeri 5 Kota Kupang meraih juara pertama pada Lomba Cerdas Cermat tingkat Kota Kupang yang digelar di Aula Dinas Pendidikan. Kompetisi diikuti oleh 18 sekolah dan berlangsung dalam tiga babak: penyisihan, semifinal, dan final.</p>
            <p>Pada babak final, tim sekolah berhasil menjawab seluruh soal rebutan dengan tepat setelah unggul pada sesi soal wajib. Persiapan dilakukan selama dua bulan dengan latihan rutin dua kali seminggu.</p>
            <p>Kepala sekolah menyampaikan apresiasi kepada siswa dan guru pembimbing. Prestasi ini menjadi motivasi untuk terus meningkatkan budaya literasi dan belajar aktif di sekolah.</p>
          </div>

          <h2 class="mt-32" style="font-size:22px">Anggota Tim</h2>
          <div class="grid grid-3 mt-16">
            <div class="card"><h3>Maria Goreti</h3><p class="small muted">Kelas IX A</p></div>
            <div class="card"><h3>Yohanes Tefa</h3><p class="small muted">Kelas IX B</p></div>
            <div class="card"><h3>Elisabeth R. Peni</h3><p class="small muted">Kelas IX C</p></div>
          </div>

          <div class="row mt-32">
            <a class="btn btn-outline" href="{{ route('berita.index') }}#prestasi">Kembali ke Prestasi</a>
            <a class="btn btn-text" href="{{ route('berita.index') }}">Lihat Berita Lain</a>
          </div>
        </article>

        <aside class="stack-24">
          <section class="card">
            <h3>Detail Prestasi</h3>
            <dl class="inline mt-16">
              <div><dt>Tingkat</dt><dd>Kota Kupang</dd></div>
              <div><dt>Tanggal</dt><dd>1 Oktober 2026</dd></div>
              <div><dt>Penyelenggara</dt><dd>Dinas Pendidikan Kota Kupang</dd></div>
              <div><dt>Pembimbing</dt><dd>Yuliana B. Lada, S.Pd.</dd></div>
              <div><dt>Status</dt><dd><span class="badge badge-success">Publish</span></dd></div>
            </dl>
          </section>
          <section class="card">
            <h3>Prestasi Terkait</h3>
            <div class="stack mt-16">
              <a class="card-link" href="{{ route('berita.index') }}#prestasi">Lolos Olimpiade Sains Tingkat Provinsi</a>
              <a class="card-link" href="{{ route('berita.index') }}#prestasi">Juara 2 Lomba Puisi Bulan Bahasa</a>
              <a class="card-link" href="{{ route('berita.index') }}#prestasi">Juara 3 Turnamen Bola Voli Pelajar</a>
            </div>
          </section>
        </aside>
      </div>
    </section>
  </main>
@endsection
