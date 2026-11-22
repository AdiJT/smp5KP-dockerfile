@extends('layouts.admin')

@section('title', 'Log History')
@section('judul', 'Log History')
@section('subjudul', 'Riwayat perubahan: siapa, dengan role apa, dan apa yang diubah. Hanya terlihat oleh operator.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <section class="card">
          <form class="cek-form" method="POST" action="{{ route('admin.log.pengaturan') }}" style="align-items:flex-end">
            @csrf @method('PUT')
            <div class="field {{ $errors->has('log_simpan_hari') ? 'invalid' : '' }}" style="margin:0;max-width:260px">
              <label for="log_simpan_hari">Simpan log selama (hari)</label>
              <input id="log_simpan_hari" name="log_simpan_hari" type="number" min="1" max="365" value="{{ old('log_simpan_hari', $masaSimpan) }}" required>
              <div class="error-text">{{ $errors->first('log_simpan_hari') }}</div>
            </div>
            <button class="btn btn-outline" type="submit">Simpan</button>
          </form>
          <p class="hint mt-8">Log yang lebih lama dari {{ $masaSimpan }} hari dihapus otomatis (dicek saat ada aktivitas baru). Sekarang tersimpan {{ $total }} catatan. Yang dicatat hanya nama kolom yang berubah, bukan isinya.</p>
        </section>

        <section class="card mt-16">
          <form method="POST" action="{{ route('admin.log.bersihkan') }}" onsubmit="return confirm('Hapus SEMUA {{ $total }} catatan log sekarang? Ini tidak bisa dibatalkan.')">
            @csrf @method('DELETE')
            <h3>Hapus Semua Log</h3>
            <p class="small muted mt-8">Menghapus seluruh catatan sekarang juga, tidak menunggu masa simpan, dan tidak bisa dibatalkan. Hanya satu catatan baru yang tersisa: bahwa log dibersihkan. Hanya Operator yang bisa melakukannya.</p>
            <div class="row mt-16" style="align-items:flex-end;flex-wrap:wrap">
              <div class="field {{ $errors->has('konfirmasi') ? 'invalid' : '' }}" style="margin:0;max-width:260px">
                <label for="konfirmasi">Ketik <strong>HAPUS</strong> untuk melanjutkan</label>
                <input id="konfirmasi" name="konfirmasi" type="text" autocomplete="off" required>
                <div class="error-text">{{ $errors->first('konfirmasi') }}</div>
              </div>
              <button class="btn btn-danger" type="submit">Hapus Semua Log</button>
            </div>
          </form>
        </section>

        <section class="card mt-16" style="padding:0">
          <form class="filter-bar" method="GET" action="{{ route('admin.log.index') }}">
            <div class="field">
              <label for="peran">Role</label>
              <select id="peran" name="peran">
                <option value="">Semua</option>
                @foreach ($daftarPeran as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(request('peran') === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label for="modul">Modul</label>
              <select id="modul" name="modul">
                <option value="">Semua</option>
                @foreach ($daftarModul as $m)
                  <option value="{{ $m }}" @selected(request('modul') === $m)>{{ $m }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label for="aksi">Aksi</label>
              <select id="aksi" name="aksi">
                <option value="">Semua</option>
                @foreach (\App\Models\LogAktivitas::AKSI as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(request('aksi') === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label for="akun">Akun</label>
              <input id="akun" name="akun" type="search" value="{{ request('akun') }}" placeholder="username">
            </div>
            <div class="field {{ $errors->has('dari') ? 'invalid' : '' }}">
              <label for="dari">Dari tanggal</label>
              <input id="dari" name="dari" type="date" value="{{ request('dari') }}">
            </div>
            <div class="field {{ $errors->has('sampai') ? 'invalid' : '' }}">
              <label for="sampai">Sampai</label>
              <input id="sampai" name="sampai" type="date" value="{{ request('sampai') }}">
              <div class="error-text">{{ $errors->first('sampai') }}</div>
            </div>
            <button class="btn btn-primary" type="submit">Terapkan</button>
            <a class="btn btn-text" href="{{ route('admin.log.index') }}">Reset</a>
          </form>

          <div class="table-wrap">
            <table>
              <thead><tr><th>Waktu</th><th>Akun</th><th>Role</th><th>Aksi</th><th>Modul</th><th>Data</th><th>Kolom berubah</th></tr></thead>
              <tbody>
                @forelse ($log as $l)
                  @php($warna = ['tambah' => 'badge-success', 'ubah' => 'badge-info', 'hapus' => 'badge-danger', 'verifikasi' => 'badge-warning', 'login' => 'badge-neutral', 'login_gagal' => 'badge-danger'][$l->aksi] ?? 'badge-neutral')
                  <tr>
                    <td data-label="Waktu">{{ $l->created_at->translatedFormat('j M Y, H.i') }}</td>
                    <td data-label="Akun">{{ $l->nama_akun }}@if ($l->ip)<div class="tiny muted">{{ $l->ip }}</div>@endif</td>
                    <td data-label="Role">{{ $l->namaPeran() }}</td>
                    <td data-label="Aksi"><span class="badge {{ $warna }}">{{ \App\Models\LogAktivitas::AKSI[$l->aksi] ?? $l->aksi }}</span></td>
                    <td data-label="Modul">{{ $l->modul }}</td>
                    <td data-label="Data">{{ $l->objek ?? '-' }}</td>
                    <td data-label="Kolom berubah">{{ $l->kolom ?? '-' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="7" class="muted">Belum ada catatan{{ request()->query() ? ' yang cocok dengan filter' : '' }}.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        {{ $log->links('vendor.pagination.publik') }}
@endsection
