@extends('layouts.admin')

@section('title', 'Prestasi')
@section('judul', 'Prestasi')
@section('subjudul', 'Kelola capaian siswa dan sekolah.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Daftar Prestasi</h2>
            <p class="small muted">{{ $prestasi->total() }} prestasi tercatat.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('admin.prestasi.create') }}">+ Tambah</a>
        </div>

        <section class="card" style="padding:0">
          <form class="filter-bar" method="GET" action="{{ route('admin.prestasi.index') }}">
            <div class="field grow">
              <label for="cariPrestasi">Cari</label>
              <input id="cariPrestasi" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama prestasi atau siswa...">
            </div>
            <div class="field">
              <label for="tahunPrestasi">Tahun</label>
              <input id="tahunPrestasi" name="tahun" type="number" value="{{ request('tahun') }}" placeholder="Semua">
            </div>
            <div class="field">
              <label for="tingkatPrestasi">Tingkat</label>
              <select id="tingkatPrestasi" name="tingkat">
                <option value="">Semua</option>
                @foreach (\App\Models\Prestasi::TINGKAT as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(request('tingkat') === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
          </form>

          <div class="table-wrap">
            <table>
              <thead>
                <tr><th>Prestasi</th><th>Siswa / Tim</th><th>Tingkat</th><th>Tahun</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($prestasi as $p)
                  <tr>
                    <td data-label="Prestasi">{{ $p->nama_prestasi }}</td>
                    <td data-label="Siswa / Tim">{{ $p->peraih }}</td>
                    <td data-label="Tingkat">{{ $p->namaTingkat() }}</td>
                    <td data-label="Tahun">{{ $p->tahun }}</td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.prestasi.edit', $p) }}">Edit</a>
                        <a href="{{ route('prestasi.show', $p) }}" target="_blank" rel="noopener">Lihat</a>
                        <form method="POST" action="{{ route('admin.prestasi.destroy', $p) }}" onsubmit="return confirm('Hapus prestasi ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="muted">Belum ada prestasi. Klik "Tambah" untuk mengisi.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $prestasi->links('vendor.pagination.publik') }}
@endsection
