@extends('layouts.publik')

@section('title', 'Guru & Staf')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Guru &amp; Staf</span></div>
        <h1>Guru &amp; Staf</h1>
        <p class="lead">Kenali tenaga pendidik dan kependidikan yang mendampingi siswa setiap hari.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        @if ($guru->isEmpty())
          <div class="card center" style="padding:40px"><h3>Data guru dan staf belum tersedia</h3></div>
        @else
          <div class="filters">
            <div class="search">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
              <input id="cariGuru" type="search" placeholder="Cari nama atau jabatan..." aria-label="Cari guru atau staf">
            </div>
            <div class="chips" id="filterGuru">
              <button class="chip active" data-kategori="semua" type="button">Semua</button>
              @foreach (\App\Models\GuruStaf::KATEGORI as $nilai => $label)
                <button class="chip" data-kategori="{{ $nilai }}" type="button">{{ $label }}</button>
              @endforeach
            </div>
          </div>

          <div class="grid grid-4" id="daftarGuru">
            @foreach ($guru as $g)
              <article class="card person-card" data-kategori="{{ $g->kategori }}">
                @if ($g->foto)
                  <div class="portrait has-img"><img src="{{ $g->fotoUrl() }}" alt="{{ $g->nama_guru }}" loading="lazy"></div>
                @else
                  <div class="portrait {{ ['', 'alt', 'alt2'][$loop->index % 3] }}">{{ $g->inisial() }}</div>
                @endif
                <strong>{{ $g->nama_guru }}</strong>
                <span>{{ $g->jabatan }}</span>
                @if ($g->mapel)<span class="tiny">{{ $g->mapel }}</span>@endif
              </article>
            @endforeach
          </div>
        @endif
      </div>
    </section>
  </main>
@endsection
