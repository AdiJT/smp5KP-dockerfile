@extends('layouts.admin')

@section('title', 'Pengajuan Peminjaman')
@section('judul', 'Pengajuan Peminjaman')
@section('subjudul', 'Periksa ketersediaan secara manual sebelum menyetujui.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        @include('partials.jatuh-tempo')
        <div class="tabs" role="tablist" aria-label="Filter status reservasi">
          <a class="tab {{ request('status') ? '' : 'active' }}" href="{{ route('admin.reservasi.index') }}">Semua <span class="tab-count">{{ $jumlah->sum() }}</span></a>
          @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $nilai => $label)
            <a class="tab {{ request('status') === $nilai ? 'active' : '' }}" href="{{ route('admin.reservasi.index', ['status' => $nilai]) }}">{{ $label }} <span class="tab-count">{{ $jumlah[$nilai] ?? 0 }}</span></a>
          @endforeach
        </div>

        <section class="card" style="padding:0">
          <form class="filter-bar" method="GET" action="{{ route('admin.reservasi.index') }}">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="field grow">
              <label for="cariReservasi">Cari</label>
              <input id="cariReservasi" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama, unit, atau kode...">
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
            <a class="btn btn-text" href="{{ route('admin.reservasi.index') }}">Reset</a>
          </form>

          <div class="table-wrap">
            <table>
              <thead><tr><th>Kode</th><th>Pemohon</th><th>Sarana / Barang</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($reservasi as $r)
                  <tr>
                    <td data-label="Kode"><span class="table-code">{{ $r->kode_unik }}</span></td>
                    <td data-label="Pemohon">{{ $r->nama }}@if ($r->asal_peminjam)<div class="tiny"><strong>{{ \App\Models\ReservasiSarana::ASAL[$r->asal_peminjam] }}</strong></div>@endif @if ($r->unit)<div class="tiny muted">{{ $r->unit }}</div>@endif</td>
                    <td data-label="Sarana / Barang">{{ $r->namaSarana() }}</td>
                    <td data-label="Jadwal">{{ $r->rentang() }}@if ($r->waktu())<div class="tiny muted">{{ $r->waktu() }}</div>@endif</td>
                    <td data-label="Status">@include('partials.status-badge', ['status' => $r->status])@if ($r->dikembalikan_pada)<div class="tiny muted">Sudah dikembalikan</div>@elseif ($r->status === 'disetujui' && ! $r->surat_diparaf_pada)<div class="tiny muted">Paraf ditunggu s.d. {{ $r->batasParaf()->translatedFormat('j M') }}</div>@endif</td>
                    <td data-label="Aksi"><div class="table-actions"><a href="{{ route('admin.reservasi.show', $r) }}">{{ $r->status === 'menunggu' ? 'Verifikasi' : 'Lihat' }}</a></div></td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="muted">Belum ada pengajuan reservasi.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $reservasi->links('vendor.pagination.publik') }}
@endsection
