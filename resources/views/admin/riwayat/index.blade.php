@extends('layouts.admin')

@section('title', 'Riwayat Peminjaman')
@section('judul', 'Riwayat Peminjaman')
@section('subjudul', 'Arsip peminjaman sarana dan barang yang pernah disetujui, tersimpan dalam berkas spreadsheet.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        <div class="spread" style="margin-bottom:20px;gap:12px;flex-wrap:wrap">
          <p class="small muted" style="max-width:640px">Berkas spreadsheet diperbarui otomatis setiap ada persetujuan, pengembalian, atau pembatalan, dan tetap menyimpan riwayat walau pengajuannya sudah dihapus. Berisi data pribadi peminjam: simpan dan bagikan seperlunya.</p>
          <a class="btn btn-primary" href="{{ route('admin.riwayat.unduh') }}">Unduh Spreadsheet (.xlsx)</a>
        </div>

        <div class="tabs" role="tablist" aria-label="Filter status riwayat">
          <a class="tab {{ request('status') ? '' : 'active' }}" href="{{ route('admin.riwayat.index') }}">Semua <span class="tab-count">{{ $jumlah->sum() }}</span></a>
          @foreach (\App\Models\RiwayatPeminjaman::STATUS as $nilai => $label)
            <a class="tab {{ request('status') === $nilai ? 'active' : '' }}" href="{{ route('admin.riwayat.index', ['status' => $nilai]) }}">{{ $label }} <span class="tab-count">{{ $jumlah[$nilai] ?? 0 }}</span></a>
          @endforeach
        </div>

        <section class="card" style="padding:0">
          <form class="filter-bar" method="GET" action="{{ route('admin.riwayat.index') }}">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="field grow">
              <label for="cariRiwayat">Cari</label>
              <input id="cariRiwayat" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama, unit, kode, atau barang...">
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
            <a class="btn btn-text" href="{{ route('admin.riwayat.index') }}">Reset</a>
          </form>

          <div class="table-wrap">
            <table>
              <thead><tr><th>Kode</th><th>Disetujui</th><th>Peminjam</th><th>Sarana / Barang</th><th>Jadwal</th><th>Penandatangan</th><th>Status</th></tr></thead>
              <tbody>
                @forelse ($riwayat as $b)
                  <tr>
                    <td data-label="Kode"><span class="table-code">{{ $b->kode_unik }}</span></td>
                    <td data-label="Disetujui">{{ $b->disetujui_pada->translatedFormat('j M Y, H.i') }}@if ($b->disetujui_oleh)<div class="tiny muted">oleh {{ $b->disetujui_oleh }}</div>@endif</td>
                    <td data-label="Peminjam">{{ $b->nama }}@if ($b->jabatan || $b->unit)<div class="tiny muted">{{ collect([$b->jabatan, $b->unit])->filter()->implode(', ') }}</div>@endif<div class="tiny muted">{{ $b->no_hp }}</div></td>
                    <td data-label="Sarana / Barang"><span class="badge badge-info">{{ $b->jenis }}</span> {{ $b->rincian }}</td>
                    <td data-label="Jadwal">{{ $b->tanggal_pinjam->translatedFormat('j M Y') }}@if (! $b->tanggal_kembali->isSameDay($b->tanggal_pinjam)) &ndash; {{ $b->tanggal_kembali->translatedFormat('j M Y') }}@endif @if ($b->jam())<div class="tiny muted">{{ $b->jam() }}</div>@endif</td>
                    <td data-label="Penandatangan"><div class="tiny">Pemberi: {{ $b->nama_pemberi ?: '-' }}</div><div class="tiny">Kepala TU: {{ $b->nama_kepala_tu ?: '-' }}</div></td>
                    <td data-label="Status"><span class="badge {{ $b->status === 'dikembalikan' ? 'badge-success' : ($b->status === 'dibatalkan' ? 'badge-danger' : 'badge-warning') }}">{{ \App\Models\RiwayatPeminjaman::STATUS[$b->status] ?? $b->status }}</span>@if ($b->dikembalikan_pada)<div class="tiny muted">{{ $b->dikembalikan_pada->translatedFormat('j M Y, H.i') }}</div>@endif</td>
                  </tr>
                @empty
                  <tr><td colspan="7" class="muted">Belum ada peminjaman yang disetujui.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $riwayat->links('vendor.pagination.publik') }}

        @if (auth()->user()->adalahOperator() && $jumlah->sum())
          <form class="card mt-24" method="POST" action="{{ route('admin.riwayat.bersihkan') }}" onsubmit="return confirm('Hapus SEMUA {{ $jumlah->sum() }} baris riwayat secara permanen?')">
            @csrf @method('DELETE')
            <p class="small muted">Menghapus seluruh arsip riwayat dan mengosongkan berkas spreadsheet. Tidak bisa dikembalikan, jadi unduh spreadsheet dulu bila masih diperlukan. Data pengajuan dan stok tidak berubah.</p>
            <button class="btn btn-danger mt-16" type="submit">Bersihkan Riwayat</button>
          </form>
        @endif
@endsection
