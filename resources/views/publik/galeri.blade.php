@extends('layouts.publik')

@section('title', 'Galeri')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Galeri</span></div>
        <h1>Galeri Sekolah</h1>
        <p class="lead">Dokumentasi kegiatan, fasilitas, dan capaian siswa SMP Negeri 5 Kota Kupang.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="filters">
          <div class="chips">
            <a class="chip {{ request('kategori') ? '' : 'active' }}" href="{{ route('galeri') }}">Semua</a>
            @foreach (\App\Models\Galeri::KATEGORI as $k)
              <a class="chip {{ request('kategori') === $k ? 'active' : '' }}" href="{{ route('galeri', ['kategori' => $k]) }}">{{ $k }}</a>
            @endforeach
          </div>
        </div>

        @if ($galeri->isEmpty())
          <div class="card center" style="padding:40px"><h3>Belum ada foto</h3></div>
        @else
          <div class="grid grid-3 gallery-grid">
            @foreach ($galeri as $g)
              <figure class="card">
                @if ($g['tautan']) <a class="galeri-tautan" href="{{ $g['tautan'] }}" title="Buka: {{ $g['judul'] }}"> @endif
                <div class="media ratio-4-3 has-img"><img src="{{ $g['foto'] }}" alt="{{ $g['judul'] }}" loading="lazy"></div>
                <figcaption class="mt-16"><strong>{{ $g['judul'] }}</strong><p class="small muted">{{ $g['kategori'] }} &mdash; {{ $g['waktu']->translatedFormat('j F Y') }}</p></figcaption>
                @if ($g['tautan']) </a> @endif
              </figure>
            @endforeach
          </div>
          {{ $galeri->links('vendor.pagination.publik') }}
        @endif
      </div>
    </section>
  </main>
@endsection
