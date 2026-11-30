@extends('layouts.admin')

@section('title', 'Pendaftar Lomba')
@section('judul', $lomba->nama_lomba)
@section('subjudul', 'Periksa karya, beri status, dan input juara.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        <a class="btn btn-text" href="{{ route('admin.lomba.index') }}">&larr; Kembali ke daftar lomba</a>

        <div class="tabs mt-16" role="tablist" aria-label="Filter status pendaftaran">
          <a class="tab {{ request('status') ? '' : 'active' }}" href="{{ route('admin.lomba.pendaftar', $lomba) }}">Semua</a>
          @foreach (['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'revisi' => 'Revisi', 'ditolak' => 'Ditolak'] as $nilai => $label)
            <a class="tab {{ request('status') === $nilai ? 'active' : '' }}" href="{{ route('admin.lomba.pendaftar', [$lomba, 'status' => $nilai]) }}">{{ $label }}</a>
          @endforeach
        </div>

        <section class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Kode</th><th>Peserta</th><th>Asal Sekolah</th><th>{{ config('smpn5.karya_lomba') ? 'Karya' : 'Kelas' }}</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($pendaftar as $p)
                  <tr>
                    <td data-label="Kode"><span class="table-code">{{ $p->kode_unik }}</span></td>
                    <td data-label="Peserta">{{ $p->labelPeserta() }}@if ($p->adalahTim())<div class="tiny muted">Ketua: {{ $p->nama }}</div>@endif</td>
                    <td data-label="Asal Sekolah">{{ $p->asal_instansi }}</td>
                    <td data-label="{{ config('smpn5.karya_lomba') ? 'Karya' : 'Kelas' }}">{{ config('smpn5.karya_lomba') ? $p->judul_karya : $p->kelas }}</td>
                    <td data-label="Status">@include('partials.status-badge', ['status' => $p->status]){{ $p->juara ? ' '.$p->juara : '' }}</td>
                    <td data-label="Aksi"><div class="table-actions"><a href="{{ route('admin.pendaftaran-lomba.show', $p) }}">{{ $p->status === 'menunggu' ? 'Verifikasi' : 'Lihat' }}</a></div></td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada pendaftar.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
@endsection
