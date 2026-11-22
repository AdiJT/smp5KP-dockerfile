@extends('layouts.publik')

@section('title', 'Berita & Prestasi')

@section('content')
  <main id="konten">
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
          @if ($prestasi->isEmpty())
            <div class="card center" style="padding:40px"><h3>Belum ada prestasi</h3></div>
          @else
            <div class="filters">
              <div class="chips" aria-label="Filter tahun prestasi">
                <button class="chip active" type="button" data-pr-year="semua">Semua tahun</button>
                @foreach ($prestasi->pluck('tahun')->unique() as $tahun)
                  <button class="chip" type="button" data-pr-year="{{ $tahun }}">{{ $tahun }}</button>
                @endforeach
              </div>
              <div class="chips" aria-label="Filter tingkat prestasi">
                <button class="chip active" type="button" data-pr-level="semua">Semua tingkat</button>
                @foreach (\App\Models\Prestasi::TINGKAT as $nilai => $label)
                  <button class="chip" type="button" data-pr-level="{{ $nilai }}">{{ $label }}</button>
                @endforeach
              </div>
            </div>
            <div class="card" style="padding:0">
              @foreach ($prestasi as $p)
                <a class="agenda-item" href="{{ route('prestasi.show', $p) }}" data-pr data-year="{{ $p->tahun }}" data-level="{{ $p->tingkat }}" style="padding:16px 20px;color:inherit">
                  <div class="date-block tahun"><strong>{{ $p->tahun }}</strong><span>{{ $p->namaTingkat() }}</span></div>
                  <div><h3>{{ $p->nama_prestasi }}</h3><p class="small muted">{{ $p->peraih }}</p></div>
                  @if ($p->fotoUrl())
                    <img class="prestasi-foto" src="{{ $p->fotoUrl() }}" alt="Foto {{ $p->nama_prestasi }}" loading="lazy">
                  @endif
                </a>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </section>
  </main>
@endsection
