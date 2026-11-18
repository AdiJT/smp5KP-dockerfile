@extends('layouts.admin')

@section('title', 'Kegiatan')
@section('judul', 'Kegiatan')
@section('subjudul', 'Kelola kegiatan sekolah, kuota, dan konfirmasi peserta.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        @error('hapus')
          <div class="note-box note-danger" role="alert" style="margin:0 0 20px">{{ $message }}</div>
        @enderror

        <section class="card" style="padding:0">
          <div class="panel-head">
            <h2>Daftar Kegiatan</h2>
            <a class="btn btn-primary" href="{{ route('admin.kegiatan.create') }}">+ Buat Kegiatan</a>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr><th>Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Kuota</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($kegiatan as $k)
                  @php($persen = $k->kuota ? min(100, round($k->terisi / $k->kuota * 100)) : 100)
                  <tr>
                    <td data-label="Kegiatan">{{ $k->nama_kegiatan }}</td>
                    <td data-label="Tanggal">{{ $k->tanggal->translatedFormat('j M Y') }}</td>
                    <td data-label="Lokasi">{{ $k->lokasi }}</td>
                    <td data-label="Kuota">
                      <div class="spread tiny"><span>{{ $k->terisi }}/{{ $k->kuota }}</span><span>{{ $persen }}%</span></div>
                      <div class="progress mt-8" style="min-width:120px"><span style="width:{{ $persen }}%"></span></div>
                    </td>
                    <td data-label="Status">
                      @if ($k->tanggal->isPast() && ! $k->tanggal->isToday())<span class="badge badge-neutral">Selesai</span>
                      @elseif ($k->penuh())<span class="badge badge-danger">Penuh</span>
                      @else<span class="badge badge-success">Terbuka</span>@endif
                    </td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.kegiatan.peserta', $k) }}">Peserta{{ $k->menunggu ? ' ('.$k->menunggu.' baru)' : '' }}</a>
                        <a href="{{ route('admin.kegiatan.edit', $k) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.kegiatan.destroy', $k) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada kegiatan. Klik "Buat Kegiatan" untuk menambahkan.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $kegiatan->links('vendor.pagination.publik') }}
@endsection
