@extends('layouts.publik')

@section('title', 'Berita & Prestasi')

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
              @if ($berita->isEmpty())
                <div class="card center" style="padding:40px"><h3>Belum ada berita</h3><p class="small muted mt-8">Coba kata kunci atau kategori lain.</p></div>
              @else
                <div class="grid grid-3">
                  @foreach ($berita as $b)
                    <article class="card news-card">
                      @if ($b->gambar)
                        <div class="media ratio-16-9 has-img"><img src="{{ $b->gambarUrl() }}" alt="{{ $b->judul }}" loading="lazy"></div>
                      @else
                        <div class="media ratio-16-9">{{ $b->kategori }}</div>
                      @endif
                      <div class="meta"><span>{{ $b->tanggal->translatedFormat('j F Y') }}</span><span>&bull;</span><span>{{ $b->kategori }}</span></div>
                      <h3>{{ $b->judul }}</h3>
                      @if ($b->ringkasan)<p>{{ $b->ringkasan }}</p>@endif
                      <a class="card-link" href="{{ route('berita.show', $b) }}">Baca selengkapnya</a>
                    </article>
                  @endforeach
                </div>
                {{ $berita->links('vendor.pagination.publik') }}
              @endif
            </div>

            <aside>
              <div class="card">
                <div class="sidebar-box">
                  <h3>Cari berita</h3>
                  <form class="search" style="max-width:none" method="GET" action="{{ route('berita.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita..." aria-label="Cari berita">
                  </form>
                </div>
                <div class="sidebar-box">
                  <h3>Kategori</h3>
                  <div class="sidebar-list">
                    <a href="{{ route('berita.index') }}">Semua</a>
                    @foreach (\App\Models\Berita::KATEGORI as $k)
                      <a href="{{ route('berita.index', ['kategori' => $k]) }}">{{ $k }} <span>{{ $jumlahKategori[$k] ?? 0 }}</span></a>
                    @endforeach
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
