@extends('layouts.admin')

@section('title', 'Lomba')
@section('judul', 'Lomba')
@section('subjudul', 'Kelola lomba, periksa karya peserta, dan input juara.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        @error('hapus')
          <div class="note-box note-danger" role="alert" style="margin:0 0 20px">{{ $message }}</div>
        @enderror

        <section class="card" style="padding:0">
          <div class="panel-head">
            <h2>Daftar Lomba</h2>
            <a class="btn btn-primary" href="{{ route('admin.lomba.create') }}">+ Buat Lomba</a>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Nama Lomba</th><th>Kategori</th><th>Pendaftaran</th><th>Pendaftar</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($lomba as $l)
                  <tr>
                    <td data-label="Nama Lomba">{{ $l->nama_lomba }}</td>
                    <td data-label="Kategori">{{ $l->namaKategori() }}</td>
                    <td data-label="Pendaftaran">{{ $l->tanggal_buka?->translatedFormat('j M') ?? 'Sekarang' }} &ndash; {{ $l->deadline->translatedFormat('j M Y') }}</td>
                    <td data-label="Pendaftar">{{ $l->pendaftaran_count }}{{ $l->kuota ? ' / '.$l->kuota : '' }}</td>
                    <td data-label="Status">
                      @if ($l->deadline->lt(today()))<span class="badge badge-neutral">Ditutup</span>
                      @elseif ($l->tanggal_buka && $l->tanggal_buka->gt(today()))<span class="badge badge-warning">Belum dibuka</span>
                      @else<span class="badge badge-success">Dibuka</span>@endif
                    </td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.lomba.pendaftar', $l) }}">Pendaftar{{ $l->menunggu ? ' ('.$l->menunggu.' baru)' : '' }}</a>
                        <a href="{{ route('admin.lomba.edit', $l) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.lomba.destroy', $l) }}" onsubmit="return confirm('Hapus lomba ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada lomba. Klik "Buat Lomba" untuk menambahkan.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $lomba->links('vendor.pagination.publik') }}
@endsection
