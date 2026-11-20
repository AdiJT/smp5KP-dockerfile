@extends('layouts.admin')

@section('title', 'Guru & Staf')
@section('judul', 'Guru & Staf')
@section('subjudul', 'Kelola data tenaga pendidik dan kependidikan.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        @if (count($ganda))
          <div class="note-box note-danger" role="alert" style="margin:0 0 20px">
            <strong>{{ count($ganda) }} data kemungkinan ganda</strong> (nama atau NIP sama). Ditandai <span class="badge badge-warning">Ganda</span> di daftar.
            @if (request('ganda'))
              <a class="card-link" style="display:inline" href="{{ route('admin.guru.index') }}">Tampilkan semua</a>
            @else
              <a class="card-link" style="display:inline" href="{{ route('admin.guru.index', ['ganda' => 1]) }}">Tampilkan hanya yang ganda</a>
            @endif
          </div>
        @endif

        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Daftar Guru &amp; Staf</h2>
            <p class="small muted">{{ $guru->total() }} orang terdaftar.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('admin.guru.create') }}">+ Tambah</a>
        </div>

        <section class="card" style="padding:0">
          <form class="filter-bar" method="GET" action="{{ route('admin.guru.index') }}">
            <div class="field grow">
              <label for="cariGuruAdmin">Cari</label>
              <input id="cariGuruAdmin" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama atau jabatan...">
            </div>
            <div class="field">
              <label for="kategoriGuru">Kategori</label>
              <select id="kategoriGuru" name="kategori">
                <option value="">Semua</option>
                @foreach (\App\Models\GuruStaf::KATEGORI as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(request('kategori') === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
          </form>

          <div class="table-wrap">
            <table>
              <thead>
                <tr><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($guru as $g)
                  <tr>
                    <td data-label="Nama">{{ $g->nama_guru }}@if (in_array($g->id, $ganda, true)) <span class="badge badge-warning">Ganda</span>@endif</td>
                    <td data-label="NIP"><span class="table-code">{{ $g->nip ?: '-' }}</span></td>
                    <td data-label="Jabatan">{{ $g->jabatan }}</td>
                    <td data-label="Kategori">{{ \App\Models\GuruStaf::KATEGORI[$g->kategori] ?? $g->kategori }}</td>
                    <td data-label="Status"><span class="badge {{ $g->aktif ? 'badge-success' : 'badge-neutral' }}">{{ $g->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.guru.edit', $g) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.guru.destroy', $g) }}" onsubmit="return confirm('Hapus data ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada data. Klik "Tambah" untuk mengisi.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $guru->links('vendor.pagination.publik') }}
@endsection
