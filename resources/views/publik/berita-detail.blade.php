@extends('layouts.publik')

@section('title', $berita->judul)
@section('description', \Illuminate\Support\Str::limit($berita->ringkasan ?: strip_tags($berita->isi), 155))
@if ($berita->gambar)@section('og_image', $berita->gambarUrl() ? url($berita->gambarUrl()) : asset('assets/img/logo.png'))@endif

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><a href="{{ route('berita.index') }}">Berita</a><span>/</span><span>{{ $berita->kategori }}</span></div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <article class="article">
          <div class="row"><span class="badge badge-info">{{ $berita->kategori }}</span><span class="tiny muted">{{ $berita->tanggal->translatedFormat('j F Y') }}</span></div>
          <h1 class="mt-16">{{ $berita->judul }}</h1>
          @if ($berita->penulis)
            <div class="row mt-16 tiny muted"><span>oleh {{ $berita->penulis->name }}</span></div>
          @endif
          @if ($berita->gambar)
            <div class="media ratio-16-9 has-img mt-24"><img src="{{ $berita->gambarUrl() }}" alt="{{ $berita->judul }}"></div>
          @endif

          @foreach ($berita->paragraf() as $p)
            <p>{!! \App\Support\Teks::bertautan($p) !!}</p>
          @endforeach
          @if (filled($berita->tautan))
            <p class="mt-24"><a class="btn btn-outline" href="{{ $berita->tautan }}" target="_blank" rel="noopener noreferrer nofollow">Buka tautan terkait &#8599;</a></p>
          @endif
        </article>

        @if ($terkait->isNotEmpty())
          <div class="mt-32" style="max-width:960px;margin-left:auto;margin-right:auto">
            <h2>Berita Lainnya</h2>
            <div class="grid grid-3 mt-24">
              @foreach ($terkait as $b)
                <article class="card news-card">
                  @if ($b->gambar)
                    <div class="media ratio-16-9 has-img"><img src="{{ $b->gambarUrl() }}" alt="{{ $b->judul }}" loading="lazy"></div>
                  @else
                    <div class="media ratio-16-9">{{ $b->kategori }}</div>
                  @endif
                  <div class="meta"><span>{{ $b->tanggal->translatedFormat('j F Y') }}</span></div>
                  <h3>{{ $b->judul }}</h3>
                  <a class="card-link" href="{{ route('berita.show', $b) }}">Baca selengkapnya</a>
                </article>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    </section>
  </main>
@endsection
