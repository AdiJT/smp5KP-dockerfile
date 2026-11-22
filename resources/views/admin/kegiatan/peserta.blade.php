@extends('layouts.admin')

@section('title', 'Peserta Kegiatan')
@section('judul', $kegiatan->nama_kegiatan)
@section('subjudul', 'Konfirmasi peserta menambah hitungan kuota. Menolak peserta terkonfirmasi menguranginya.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        @error('kuota')
          <div class="note-box note-danger" role="alert" style="margin:0 0 20px">{{ $message }}</div>
        @enderror

        @php($terisi = $kegiatan->jumlahTerisi())
        <a class="btn btn-text" href="{{ route('admin.kegiatan.index') }}">&larr; Kembali ke daftar kegiatan</a>
        <section class="card mt-16">
          <div class="spread">
            <div class="small">{{ $kegiatan->tanggal->translatedFormat('l, j F Y') }} &bull; {{ $kegiatan->lokasi }}@if ($kegiatan->waktu()) &bull; {{ $kegiatan->waktu() }}@endif</div>
            <strong>Kuota {{ $terisi }}/{{ $kegiatan->kuota }}</strong>
          </div>
          <div class="progress mt-8"><span style="width:{{ $kegiatan->kuota ? min(100, round($terisi / $kegiatan->kuota * 100)) : 100 }}%"></span></div>
        </section>

        <section class="card mt-16" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Kode</th><th>Nama</th><th>Instansi</th><th>No. WhatsApp</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($peserta as $p)
                  <tr>
                    <td data-label="Kode"><span class="table-code">{{ $p->kode_unik }}</span></td>
                    <td data-label="Nama">{{ $p->nama }}</td>
                    <td data-label="Instansi">{{ $p->asal_instansi ?: '-' }}</td>
                    <td data-label="No. WhatsApp">{{ $p->no_hp }}</td>
                    <td data-label="Status">@include('partials.status-badge', ['status' => $p->status])</td>
                    <td data-label="Aksi">
                      <form class="table-actions" method="POST" action="{{ route('admin.pendaftaran-kegiatan.verifikasi', $p) }}">
                        @csrf @method('PUT')
                        @if ($p->status !== 'dikonfirmasi')
                          <button class="btn btn-text btn-sm" type="submit" name="aksi" value="konfirmasi">Konfirmasi</button>
                        @endif
                        @if ($p->status !== 'ditolak')
                          <button class="btn btn-text btn-sm danger" type="submit" name="aksi" value="tolak">Tolak</button>
                        @endif
                      </form>
                      @if ($p->bisaDihapusOleh(auth()->user()))
                        <form class="table-actions" method="POST" action="{{ route('admin.pendaftaran-kegiatan.hapus', $p) }}" onsubmit="return confirm('Hapus pendaftaran {{ $p->kode_unik }} secara permanen?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada pendaftar.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
@endsection
