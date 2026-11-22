@extends('layouts.admin')

@section('title', 'Dokumen & Tautan')
@section('judul', 'Dokumen & Tautan')
@section('subjudul', 'Kelola dokumen unduhan dan tautan platform di halaman Akademik.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Dokumen Unduhan</h2>
            <p class="small muted">PDF, Word, atau Excel. Maksimal 5 MB per berkas. Dokumen bisa diunduh siapa saja.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('admin.dokumen.create', ['tipe' => 'file']) }}">+ Unggah Dokumen</a>
        </div>

        <section class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Judul</th><th>Kategori</th><th>Jenis</th><th>Ukuran</th><th>Diperbarui</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($berkas as $d)
                  <tr>
                    <td data-label="Judul">{{ $d->judul }}</td>
                    <td data-label="Kategori">{{ $d->kategori }}</td>
                    <td data-label="Jenis">{{ $d->ekstensi() }}</td>
                    <td data-label="Ukuran">{{ $d->ukuran() ?? '-' }}</td>
                    <td data-label="Diperbarui">{{ $d->updated_at->translatedFormat('j M Y') }}</td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.dokumen.edit', $d) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.dokumen.destroy', $d) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada dokumen.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        <div class="spread" style="margin:32px 0 24px">
          <div>
            <h2 style="font-size:20px">Tautan Platform</h2>
            <p class="small muted">Tautan ke platform luar dan formulir yang sudah dipakai sekolah.</p>
          </div>
          <a class="btn btn-outline" href="{{ route('admin.dokumen.create', ['tipe' => 'tautan']) }}">+ Tambah Tautan</a>
        </div>

        <section class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Nama</th><th>Kelompok</th><th>Alamat Tautan</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($tautan as $d)
                  <tr>
                    <td data-label="Nama">{{ $d->judul }}</td>
                    <td data-label="Kelompok">{{ $d->kategori }}</td>
                    <td data-label="Alamat Tautan"><span class="table-code">{{ \Illuminate\Support\Str::limit($d->file_url, 50) }}</span></td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.dokumen.edit', $d) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.dokumen.destroy', $d) }}" onsubmit="return confirm('Hapus tautan ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="muted">Belum ada tautan.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
@endsection
