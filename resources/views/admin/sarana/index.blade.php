@extends('layouts.admin')

@section('title', 'Sarana & Barang')
@section('judul', 'Sarana & Barang')
@section('subjudul', 'Daftar ruang dan barang yang dapat dipinjam.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        @error('hapus')
          <div class="note-box note-danger" role="alert" style="margin:0 0 20px">{{ $message }}</div>
        @enderror

        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Daftar Sarana &amp; Barang</h2>
            <p class="small muted">{{ $sarana->count() }} sarana. Hanya yang berstatus Tersedia dapat dipilih pemohon.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('admin.sarana.create') }}">+ Tambah</a>
        </div>

        @if (auth()->user()->adalahOperator())
          <form class="card" method="POST" action="{{ route('admin.sarana.batas') }}" style="margin-bottom:24px">
            @csrf @method('PUT')
            <h3 style="font-size:16px">Batas Lama Peminjaman <span class="small muted">(hanya Operator)</span></h3>
            <p class="small muted mt-8">Lama pinjam dihitung dari tanggal pinjam sampai tanggal kembali. Pengajuan yang melebihi batas ditolak otomatis di formulir.</p>
            <div class="grid grid-3 mt-16" style="align-items:end">
              <div class="field {{ $errors->has('maks_hari_alat') ? 'invalid' : '' }}">
                <label for="maks_hari_alat">Barang (hari)</label>
                <input id="maks_hari_alat" name="maks_hari_alat" type="number" min="1" max="365" value="{{ old('maks_hari_alat', $maksHari['alat']) }}" required>
                <div class="error-text">{{ $errors->first('maks_hari_alat') }}</div>
              </div>
              <div class="field {{ $errors->has('maks_hari_ruang') ? 'invalid' : '' }}">
                <label for="maks_hari_ruang">Ruang / tempat (hari)</label>
                <input id="maks_hari_ruang" name="maks_hari_ruang" type="number" min="1" max="365" value="{{ old('maks_hari_ruang', $maksHari['ruang']) }}" required>
                <div class="error-text">{{ $errors->first('maks_hari_ruang') }}</div>
              </div>
              <div><button class="btn btn-primary" type="submit">Simpan Batas</button></div>
            </div>
          </form>
        @endif

        <section class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Nama</th><th>Kode</th><th>Kategori</th><th>Stok</th><th>Tersedia hari ini</th><th>Status</th><th>Peminjaman</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($sarana as $s)
                  <tr>
                    <td data-label="Nama">{{ $s->nama_sarana }}@if ($s->spesifikasi)<div class="tiny muted">{{ $s->spesifikasi }}</div>@endif</td>
                    <td data-label="Kode"><span class="table-code">{{ $s->kode_barang ?: '-' }}</span></td>
                    <td data-label="Kategori">{{ \App\Models\Sarana::KATEGORI[$s->kategori] ?? $s->kategori }}</td>
                    <td data-label="Stok">{{ $s->kategori === 'ruang' ? ($s->kapasitas ? $s->kapasitas.' orang' : '-') : $s->jumlah }}</td>
                    <td data-label="Tersedia hari ini">{{ $s->kategori === 'ruang' ? ($ruangDipakai[$s->id] ? 'Dipakai hari ini' : 'Kosong hari ini') : $tersedia[$s->id]['tersisa'].' dari '.$s->jumlah }}</td>
                    <td data-label="Status"><span class="badge {{ $s->status === 'tersedia' ? 'badge-success' : 'badge-warning' }}">{{ \App\Models\Sarana::STATUS[$s->status] ?? $s->status }}</span></td>
                    <td data-label="Peminjaman">{{ $s->item_count }}</td>
                    <td data-label="Aksi">
                      <div class="table-actions">
                        <a href="{{ route('admin.sarana.edit', $s) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.sarana.destroy', $s) }}" onsubmit="return confirm('Hapus data ini?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="8" class="muted">Belum ada sarana atau barang. Tambahkan agar pemohon bisa mengajukan peminjaman.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
@endsection
