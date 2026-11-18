@extends('layouts.admin')

@section('title', 'Sarana')
@section('judul', 'Sarana')
@section('subjudul', 'Daftar ruang dan alat yang dapat direservasi.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        @error('hapus')
          <div class="note-box note-danger" role="alert" style="margin:0 0 20px">{{ $message }}</div>
        @enderror

        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Daftar Sarana</h2>
            <p class="small muted">{{ $sarana->count() }} sarana. Hanya yang berstatus Tersedia dapat dipilih pemohon.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('admin.sarana.create') }}">+ Tambah Sarana</a>
        </div>

        <section class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Nama Sarana</th><th>Kategori</th><th>Kapasitas</th><th>Status</th><th>Reservasi</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($sarana as $s)
                  <tr>
                    <td data-label="Nama Sarana">{{ $s->nama_sarana }}</td>
                    <td data-label="Kategori">{{ \App\Models\Sarana::KATEGORI[$s->kategori] ?? $s->kategori }}</td>
                    <td data-label="Kapasitas">{{ $s->kapasitas ?? '-' }}</td>
                    <td data-label="Status"><span class="badge {{ $s->status === 'tersedia' ? 'badge-success' : 'badge-warning' }}">{{ \App\Models\Sarana::STATUS[$s->status] ?? $s->status }}</span></td>
                    <td data-label="Reservasi">{{ $s->reservasi_count }}</td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.sarana.edit', $s) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.sarana.destroy', $s) }}" onsubmit="return confirm('Hapus sarana ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada sarana. Tambahkan sarana agar pemohon bisa mengajukan reservasi.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
@endsection
