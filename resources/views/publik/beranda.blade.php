@extends('layouts.publik')

@section('title', 'Beranda')

@section('content')
  <main id="konten">
    @if ($sorotan->isNotEmpty())
    <section class="section" id="sorotan" style="padding-bottom:0">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Sorotan</div>
            <h2 class="mt-8">Berita Terkini</h2>
          </div>
        </div>
        <div class="grid grid-3">
          @foreach ($sorotan as $b)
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
      </div>
    </section>
    @endif

    <section class="hero{{ $profil->foto_latar ? ' hero-foto' : '' }}" @if ($profil->foto_latar) style="--latar: url('{{ $profil->urlFoto('foto_latar') }}')" @endif>
      <img class="hero-logo" src="{{ asset('assets/img/logo.png') }}" alt="" aria-hidden="true">
      <div class="container split">
        <div>
          <div class="eyebrow">Selamat datang</div>
          <h1 class="mt-8">{{ $profil->judulBeranda() }}</h1>
          <p class="lead">{{ $profil->teksBeranda() }}</p>
          <div class="hero-actions">
            <a class="btn btn-accent" href="{{ route('beranda') }}#layanan">Ajukan Layanan</a>
            <a class="btn btn-outline" href="{{ route('profil') }}">Lihat Profil Sekolah</a>
            @if ($profil->mars_audio)
              <button class="btn btn-outline" type="button" id="marsTombol" data-mars-tombol data-putar="&#9654; Putar Mars" data-jeda="&#10073;&#10073; Jeda Mars" aria-pressed="false">&#9654; Putar Mars</button>
            @endif
          </div>
          @if ($profil->akreditasi || $profil->npsn)
          <p class="trust">{{ collect([$profil->akreditasi ? 'Akreditasi '.$profil->akreditasi : null, $profil->npsn ? 'NPSN '.$profil->npsn : null])->filter()->implode(' • ') }}</p>
          @endif
        </div>
        <div class="hero-media{{ $profil->foto_gedung ? ' punya-foto' : '' }}">
          @if ($profil->foto_gedung)
            <div class="media ratio-4-3 has-img"><img src="{{ $profil->urlFoto('foto_gedung') }}" alt="Gedung {{ $profil->nama_sekolah }}"></div>
          @else
          <div class="media ratio-4-3">
            <div>
              <svg class="media-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4"/></svg>
              Foto: Gedung sekolah
            </div>
          </div>
          @endif
          <div class="floating-card">
            <div><strong>SPMB 2027/2028</strong><span>Jadwal, jalur, dan persyaratan pendaftaran</span></div>
            <a class="btn btn-text" href="{{ route('spmb') }}">Lihat informasi</a>
          </div>
        </div>
      </div>
    </section>
    @if (filled($teksBerjalan))
    <div class="running-text" role="marquee" aria-label="Pengumuman berjalan" style="--durasi: {{ max(15, (int) (mb_strlen($teksBerjalan) / 6)) }}s">
      <div class="running-track"><span>{{ $teksBerjalan }}</span></div>
    </div>
    @endif

    @include('partials.slide-beranda')

    <section class="section" style="background:var(--surface);border-block:1px solid var(--border)">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Publikasi</div>
            <h2 class="mt-8">Berita Terbaru</h2>
          </div>
          <a class="btn btn-text" href="{{ route('berita.index') }}">Lihat semua berita</a>
        </div>
        <div class="grid grid-3">
          @forelse ($berita as $b)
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
          @empty
            <p class="muted">Belum ada berita.</p>
          @endforelse
        </div>

        @if ($prestasi->isNotEmpty())
          <div class="section-head" id="prestasi-terbaru" style="margin-top:40px">
            <div>
              <div class="eyebrow">Pencapaian</div>
              <h2 class="mt-8">Prestasi Terbaru</h2>
            </div>
            <a class="btn btn-text" href="{{ route('berita.index') }}#prestasi">Lihat semua prestasi</a>
          </div>
          <div class="card" style="padding:0">
            @foreach ($prestasi as $p)
              <a class="agenda-item" href="{{ route('prestasi.show', $p) }}" style="padding:16px 20px;color:inherit">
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
    </section>

    <section class="section" id="layanan">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Layanan Digital</div>
            <h2 class="mt-8">Ajukan layanan tanpa datang ke sekolah</h2>
          </div>
        </div>
        <div class="grid grid-4">
          <article class="card service-card">
            <div class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg></div>
            <h3>Kunjungan Tamu</h3>
            <p class="small muted">Ajukan jadwal kunjungan ke sekolah.</p>
            <a class="card-link" href="{{ route('kunjungan.create') }}">Ajukan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </article>
          <article class="card service-card">
            <div class="icon-tile amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4Z"/><path d="M7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/></svg></div>
            <h3>Pendaftaran Lomba</h3>
            <p class="small muted">Daftarkan karya dan ikuti lomba sekolah.</p>
            <a class="card-link" href="{{ route('lomba.index') }}">Ajukan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </article>
          <article class="card service-card">
            <div class="icon-tile blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4"/></svg></div>
            <h3>Sarana &amp; Barang</h3>
            <p class="small muted">Pinjam aula, ruang, atau barang sekolah.</p>
            <a class="card-link" href="{{ route('reservasi.index') }}">Ajukan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </article>
          <article class="card service-card">
            <div class="icon-tile green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg></div>
            <h3>Pendaftaran Kegiatan</h3>
            <p class="small muted">Ikuti kegiatan sekolah dengan kuota terbatas.</p>
            <a class="card-link" href="{{ route('kegiatan.index') }}">Ajukan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="agenda">
      <div class="container split">
        <div>
          <div class="eyebrow">Kalender Sekolah</div>
          <h2 class="mt-8">Kegiatan &amp; Pemakaian Sarana</h2>
          <div class="mt-16">
            <div class="agenda-item">
              <div class="date-block"><strong>25</strong><span>Nov</span></div>
              <div><h3>Upacara Peringatan Hari Guru</h3><div class="row mt-8"><span class="badge badge-success">Kegiatan</span><span class="tiny muted">Aula Serbaguna</span></div></div>
            </div>
            <div class="agenda-item">
              <div class="date-block"><strong>20</strong><span>Nov</span></div>
              <div><h3>Peminjaman Aula &mdash; Rapat Komite Sekolah</h3><div class="row mt-8"><span class="badge badge-info">Pemakaian Sarana</span><span class="tiny muted">Aula Serbaguna</span></div></div>
            </div>
            <div class="agenda-item">
              <div class="date-block"><strong>15</strong><span>Des</span></div>
              <div><h3>Class Meeting Semester Ganjil</h3><div class="row mt-8"><span class="badge badge-success">Kegiatan</span><span class="tiny muted">Lapangan sekolah</span></div></div>
            </div>
          </div>
        </div>
        @if (filled($profil->sambutan) || filled($profil->nama_kepala_sekolah))
        <div class="card">
          <div class="eyebrow">Sambutan Kepala Sekolah</div>
          <div class="row mt-16" style="align-items:flex-start">
            @if ($profil->foto_kepala_sekolah)
              <div class="portrait has-img" style="width:96px;height:120px;aspect-ratio:auto;flex-shrink:0"><img src="{{ $profil->urlFoto('foto_kepala_sekolah') }}" alt="{{ $profil->nama_kepala_sekolah }}"></div>
            @endif
            <div>
              @if (filled($profil->sambutan))
                @php($panjang = \Illuminate\Support\Str::length($profil->sambutan) > 150)
                <p class="small{{ $panjang ? ' sambutan-ringkas' : '' }}" id="sambutanTeks">&ldquo;{{ $profil->sambutan }}&rdquo;</p>
                @if ($panjang)<button class="btn btn-text btn-sm" type="button" id="sambutanTombol" aria-expanded="false" aria-controls="sambutanTeks" data-buka="Baca selengkapnya" data-tutup="Sembunyikan">Baca selengkapnya</button>@endif
              @endif
              @if (filled($profil->nama_kepala_sekolah))<div class="mt-16"><strong class="small">{{ $profil->nama_kepala_sekolah }}</strong><div class="tiny muted">Kepala Sekolah</div></div>@endif
            </div>
          </div>
          <a class="card-link" href="{{ route('profil') }}">Lihat profil sekolah</a>
        </div>
        @endif
      </div>
    </section>

    <section class="section" id="video">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Video</div>
            <h2 class="mt-8">Video Sekolah</h2>
          </div>
        </div>
        <div class="video-grid">
          @foreach ($profil->daftarVideoEmbed() as $video)
            <div class="video-embed">
              <iframe src="{{ $video }}" title="Video YouTube {{ $profil->nama_sekolah }} {{ $loop->iteration }}" loading="lazy" allow="encrypted-media; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <section class="section" id="lokasi" style="background:var(--surface);border-block:1px solid var(--border)">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Lokasi</div>
            <h2 class="mt-8">Kunjungi Sekolah Kami</h2>
          </div>
        </div>
        @include('partials.lokasi')
      </div>
    </section>

    <section class="section-tight">
      <div class="container">
        <div class="cta-band">
          <div>
            <h2 style="font-size:24px">Butuh informasi cepat?</h2>
            <p>Cek status pengajuan kunjungan, lomba, reservasi, atau pendaftaran kegiatan dengan kode unik Anda.</p>
          </div>
          <a class="btn btn-light" href="{{ route('cek-status') }}">Cek Status</a>
        </div>
      </div>
    </section>
  </main>
@endsection
