@extends('layouts.publik')

@section('title', $prestasi->nama_prestasi)
@section('description', \Illuminate\Support\Str::limit($prestasi->deskripsi ?: $prestasi->nama_prestasi.' - '.$prestasi->peraih, 155))

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><a href="{{ route('berita.index') }}#prestasi">Prestasi</a><span>/</span><span>{{ $prestasi->nama_prestasi }}</span></div>
        <div class="row"><span class="badge badge-success">{{ $prestasi->namaTingkat() }}</span><span class="tiny muted">{{ $prestasi->tahun }}</span></div>
        <h1 class="mt-16">{{ $prestasi->nama_prestasi }}</h1>
        <p class="lead">{{ $prestasi->peraih }}</p>
      </div>
    </section>

    <section class="section">
      <div class="container split-form">
        <article>
          @if ($prestasi->foto)
            <div class="media ratio-16-9 has-img"><img src="{{ $prestasi->fotoUrl() }}" alt="{{ $prestasi->nama_prestasi }}"></div>
          @endif
          @if (filled($prestasi->deskripsi))
            <div class="mt-24" style="display:grid;gap:16px">
              @foreach (preg_split('/\R{2,}/', trim($prestasi->deskripsi)) as $p)
                <p>{!! \App\Support\Teks::bertautan($p) !!}</p>
              @endforeach
            </div>
          @endif
          @if (filled($prestasi->tautan))
            <p class="mt-24"><a class="btn btn-outline" href="{{ $prestasi->tautan }}" target="_blank" rel="noopener noreferrer nofollow">Buka tautan terkait &#8599;</a></p>
          @endif

          <div class="row mt-32">
            <a class="btn btn-outline" href="{{ route('berita.index') }}#prestasi">Kembali ke Prestasi</a>
            <a class="btn btn-text" href="{{ route('berita.index') }}">Lihat Berita Lain</a>
          </div>
        </article>

        <aside class="stack-24">
          <section class="card">
            <h3>Detail Prestasi</h3>
            <dl class="inline mt-16">
              <div><dt>Siswa / Tim</dt><dd>{{ $prestasi->peraih }}</dd></div>
              <div><dt>Tingkat</dt><dd>{{ $prestasi->namaTingkat() }}</dd></div>
              <div><dt>Tahun</dt><dd>{{ $prestasi->tahun }}</dd></div>
            </dl>
          </section>
          @if ($terkait->isNotEmpty())
            <section class="card">
              <h3>Prestasi Lainnya</h3>
              <div class="stack mt-16">
                @foreach ($terkait as $t)
                  <a class="card-link" href="{{ route('prestasi.show', $t) }}">{{ $t->nama_prestasi }}</a>
                @endforeach
              </div>
            </section>
          @endif
        </aside>
      </div>
    </section>
  </main>
@endsection
