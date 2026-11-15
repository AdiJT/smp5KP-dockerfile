@extends('layouts.admin')

@section('title', 'Berita')
@section('judul', 'Berita')
@section('subjudul', 'Kelola artikel dan kabar sekolah.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Daftar Berita</h2>
            <p class="small muted">{{ $berita->total() }} artikel.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('admin.berita.create') }}">+ Tulis Berita</a>
        </div>

        <section class="card" style="padding:0">
          <form class="filter-bar" method="GET" action="{{ route('admin.berita.index') }}">
            <div class="field grow">
              <label for="cariBerita">Cari</label>
              <input id="cariBerita" name="q" type="search" value="{{ request('q') }}" placeholder="Cari judul berita...">
            </div>
            <div class="field">
              <label for="statusBerita">Status</label>
              <select id="statusBerita" name="status">
                <option value="">Semua status</option>
                <option value="terbit" @selected(request('status') === 'terbit')>Terbit</option>
                <option value="draf" @selected(request('status') === 'draf')>Draf</option>
              </select>
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
          </form>

          <div class="table-wrap">
            <table>
              <thead>
                <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($berita as $b)
                  <tr>
                    <td data-label="Judul">{{ $b->judul }}</td>
                    <td data-label="Kategori">{{ $b->kategori }}</td>
                    <td data-label="Status">
                      <span class="badge {{ $b->status === 'terbit' ? 'badge-success' : 'badge-neutral' }}">{{ ucfirst($b->status) }}</span>
                    </td>
                    <td data-label="Penulis">{{ $b->penulis?->name ?? '-' }}</td>
                    <td data-label="Tanggal">{{ $b->tanggal->translatedFormat('j M Y') }}</td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.berita.edit', $b) }}">Edit</a>
                        @if ($b->status === 'terbit')
                          <a href="{{ route('berita.show', $b) }}" target="_blank" rel="noopener">Lihat</a>
                        @endif
                        <form method="POST" action="{{ route('admin.berita.destroy', $b) }}" onsubmit="return confirm('Hapus berita ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada berita. Klik "Tulis Berita" untuk membuat yang pertama.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $berita->links('vendor.pagination.publik') }}
@endsection
