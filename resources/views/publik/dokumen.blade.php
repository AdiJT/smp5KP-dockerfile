@extends('layouts.publik')

@section('title', 'Dokumen & Tautan')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Akademik</span><span>/</span><span>Dokumen &amp; Tautan</span></div>
        <h1>Dokumen &amp; Tautan</h1>
        <p class="lead">Dokumen akademik yang dapat diunduh, tautan ke platform belajar, dan layanan Tata Usaha dalam satu halaman.</p>
      </div>
    </section>

    <section class="section">
      <div class="container stack-24">
        <section class="card" id="dokumen" style="padding:0">
          <div class="panel-head"><h2>Dokumen Akademik</h2></div>
          @forelse ($berkas as $d)
            <div class="doc-row">
              <span class="doc-ext {{ str_starts_with($d->ekstensi(), 'XL') ? 'xls' : '' }}">{{ $d->ekstensi() }}</span>
              <div class="grow"><strong>{{ $d->judul }}</strong><div class="tiny muted">{{ $d->kategori }} &bull; Diperbarui {{ $d->updated_at->translatedFormat('j F Y') }}@if ($d->ukuran()) &bull; {{ $d->ukuran() }}@endif</div></div>
              <a class="btn btn-outline btn-sm" href="{{ $d->alamat() }}" target="_blank" rel="noopener">Unduh</a>
            </div>
          @empty
            <p class="small muted" style="padding:16px 20px">Belum ada dokumen.</p>
          @endforelse
        </section>

        <section id="tautan">
          <div class="section-head" style="margin-bottom:16px"><div><div class="eyebrow">Tautan</div><h2 class="mt-8">Platform &amp; Layanan</h2></div></div>
          @if ($tautan->isEmpty())
            <p class="small muted">Belum ada tautan.</p>
          @else
            <div class="grid grid-3">
              @foreach ($tautan as $d)
                <div class="card link-card">
                  <span class="tag">{{ $d->kategori }}</span>
                  <h3>{{ $d->judul }}</h3>
                  <a class="card-link" href="{{ $d->alamat() }}" target="_blank" rel="noopener">Buka</a>
                </div>
              @endforeach
            </div>
          @endif
        </section>
      </div>
    </section>
  </main>
@endsection
