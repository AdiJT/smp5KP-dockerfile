@extends('layouts.admin')

@section('title', 'Kunjungan Tamu')
@section('judul', 'Kunjungan Tamu')
@section('subjudul', 'Terima atau tolak pengajuan kunjungan sesuai tanggal yang diajukan.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        <div class="tabs" role="tablist" aria-label="Filter status kunjungan">
          <a class="tab {{ request('status') ? '' : 'active' }}" href="{{ route('admin.kunjungan.index') }}">Semua <span class="tab-count">{{ $jumlah->sum() }}</span></a>
          @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $nilai => $label)
            <a class="tab {{ request('status') === $nilai ? 'active' : '' }}" href="{{ route('admin.kunjungan.index', ['status' => $nilai]) }}">{{ $label }} <span class="tab-count">{{ $jumlah[$nilai] ?? 0 }}</span></a>
          @endforeach
        </div>

        <section class="card" style="padding:0">
          <form class="filter-bar" method="GET" action="{{ route('admin.kunjungan.index') }}">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="field grow">
              <label for="cariKunjungan">Cari</label>
              <input id="cariKunjungan" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama, instansi, atau kode...">
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
            <a class="btn btn-text" href="{{ route('admin.kunjungan.index') }}">Reset</a>
          </form>

          <div class="table-wrap">
            <table>
              <thead>
                <tr><th>Kode</th><th>Nama</th><th>Instansi</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($kunjungan as $k)
                  <tr>
                    <td data-label="Kode"><span class="table-code">{{ $k->kode_unik }}</span></td>
                    <td data-label="Nama">{{ $k->nama }}</td>
                    <td data-label="Instansi">{{ $k->instansi }}</td>
                    <td data-label="Tanggal">{{ $k->tanggal->translatedFormat('j M Y') }}</td>
                    <td data-label="Status">@include('partials.status-badge', ['status' => $k->status])</td>
                    <td data-label="Aksi"><div class="table-actions"><a href="{{ route('admin.kunjungan.show', $k) }}">{{ $k->status === 'menunggu' ? 'Verifikasi' : 'Lihat' }}</a></div></td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada pengajuan kunjungan.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $kunjungan->links('vendor.pagination.publik') }}
@endsection
