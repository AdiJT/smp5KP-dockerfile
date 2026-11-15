@extends('layouts.admin')

@section('title', 'Galeri')
@section('judul', 'Galeri')
@section('subjudul', 'Kelola foto kegiatan, fasilitas, dan prestasi sekolah.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Foto Galeri</h2>
            <p class="small muted">{{ $galeri->total() }} foto &mdash; tampil di halaman galeri publik.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('admin.galeri.create') }}">+ Unggah Foto</a>
        </div>

        <div class="chips" style="margin-bottom:20px">
          <a class="chip {{ request('kategori') ? '' : 'active' }}" href="{{ route('admin.galeri.index') }}">Semua</a>
          @foreach (\App\Models\Galeri::KATEGORI as $k)
            <a class="chip {{ request('kategori') === $k ? 'active' : '' }}" href="{{ route('admin.galeri.index', ['kategori' => $k]) }}">{{ $k }}</a>
          @endforeach
        </div>

        @if ($galeri->isEmpty())
          <div class="card center" style="padding:40px"><h3>Belum ada foto</h3><p class="small muted mt-8">Klik "Unggah Foto" untuk menambahkan.</p></div>
        @else
          <div class="grid grid-3">
            @foreach ($galeri as $g)
              <figure class="card">
                <div class="media ratio-4-3 has-img"><img src="{{ $g->fotoUrl() }}" alt="{{ $g->judul }}" loading="lazy"></div>
                <figcaption class="spread mt-16">
                  <div><strong>{{ $g->judul }}</strong><div class="tiny muted">{{ $g->kategori }} &bull; {{ $g->created_at->translatedFormat('j M Y') }}</div></div>
                  <div class="table-actions">
                    <a href="{{ route('admin.galeri.edit', $g) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.galeri.destroy', $g) }}" onsubmit="return confirm('Hapus foto ini?')">
                      @csrf @method('DELETE')
                      <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                    </form>
                  </div>
                </figcaption>
              </figure>
            @endforeach
          </div>
        @endif

        {{ $galeri->links('vendor.pagination.publik') }}
@endsection
