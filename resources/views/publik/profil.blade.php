@extends('layouts.publik')

@section('title', 'Profil Sekolah')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Profil</span></div>
        <div class="eyebrow">Tentang Kami</div>
        <h1 class="mt-8">Profil Sekolah</h1>
        <p class="lead">Mengenal lebih dekat sejarah, visi, misi, dan struktur organisasi {{ $profil->nama_sekolah }}.</p>
      </div>
    </section>

    <section class="section">
      <div class="container profile-layout">
        <nav class="side-nav card" aria-label="Bagian profil">
          <a class="active" href="#sejarah">Sejarah</a>
          <a href="#visi-misi">Visi &amp; Misi</a>
          <a href="#struktur">Struktur Organisasi</a>
          <a href="#fasilitas">Fasilitas</a>
          <a href="#lokasi">Lokasi</a>
        </nav>

        <div>
          <section class="content-section" id="sejarah">
            <h2>Sejarah</h2>
            @if (filled($profil->sejarah))
              @foreach (preg_split('/\R{2,}/', trim($profil->sejarah)) as $p)
                <p>{!! nl2br(e($p)) !!}</p>
              @endforeach
            @else
              <p class="muted">Sejarah sekolah belum diisi.</p>
            @endif
          </section>

          <section class="content-section" id="visi-misi">
            <h2>Visi &amp; Misi</h2>
            @if (filled($profil->visi))
              <div class="quote-card">
                <div class="eyebrow">Visi</div>
                <p class="mt-8">&ldquo;{{ $profil->visi }}&rdquo;</p>
              </div>
            @endif
            @if ($profil->daftarMisi())
              <h3 class="mt-32">Misi</h3>
              {{-- Tanpa nomor otomatis: tampil persis seperti yang diketik pengelola (satu baris = satu paragraf). --}}
              @foreach ($profil->daftarMisi() as $misi)
                <p class="mt-8">{{ $misi }}</p>
              @endforeach
            @endif
            @if (blank($profil->visi) && ! $profil->daftarMisi())
              <p class="muted">Visi dan misi belum diisi.</p>
            @endif
          </section>

          <section class="content-section" id="struktur">
            <h2>Struktur Organisasi</h2>
            @if ($profil->struktur_organisasi)
              <img src="{{ $profil->urlFoto('struktur_organisasi') }}" alt="Struktur organisasi {{ $profil->nama_sekolah }}" style="max-width:100%;border-radius:12px;border:1px solid var(--border)">
            @else
              <p class="muted">Gambar struktur organisasi belum diunggah.</p>
            @endif
          </section>

          <section class="content-section" id="fasilitas">
            <h2>Fasilitas</h2>
            @if ($fasilitas->isEmpty())
              <p class="muted">Foto fasilitas belum tersedia.</p>
            @else
              <div class="grid grid-3">
                @foreach ($fasilitas as $f)
                  <div class="card">
                    <div class="media ratio-4-3 has-img"><img src="{{ $f->fotoUrl() }}" alt="{{ $f->judul }}" loading="lazy"></div>
                    <h3 class="mt-16">{{ $f->judul }}</h3>
                  </div>
                @endforeach
              </div>
            @endif
            <a class="btn btn-outline mt-24" href="{{ route('galeri', ['kategori' => 'Fasilitas']) }}">Lihat Fasilitas &amp; Galeri</a>
          </section>

          <section class="content-section" id="lokasi">
            <h2>Lokasi</h2>
            <div class="mt-16">@include('partials.lokasi')</div>
          </section>
        </div>
      </div>
    </section>
  </main>
@endsection
