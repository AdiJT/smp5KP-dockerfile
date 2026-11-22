@extends('layouts.admin')

@section('title', 'Kelola Akun')
@section('judul', 'Kelola Akun')
@section('subjudul', 'Hanya operator yang dapat membuat dan mengubah akun, termasuk password.')

@section('content')
        @if ($errors->has('akun'))
          <div class="note-box note-danger" role="alert" style="margin:0 0 20px">{{ $errors->first('akun') }}</div>
        @endif
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="spread" style="margin-bottom:24px">
          <div>
            <h2 style="font-size:20px">Daftar Akun</h2>
            <p class="small muted">{{ $akun->where('aktif', true)->count() }} akun aktif dari {{ $akun->count() }}.</p>
          </div>
          <a class="btn btn-primary" href="{{ route('admin.akun.create') }}">+ Tambah Akun</a>
        </div>

        <section class="card" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                @foreach ($akun as $a)
                  <tr>
                    <td data-label="Nama">{{ $a->name }}@if ($a->is(auth()->user())) <span class="tiny muted">(Anda)</span>@endif</td>
                    <td data-label="Username"><span class="table-code">{{ $a->username }}</span></td>
                    <td data-label="Email">{{ $a->email ?: '-' }}</td>
                    <td data-label="Role">{{ $a->namaPeran() }}</td>
                    <td data-label="Status"><span class="badge {{ $a->aktif ? 'badge-success' : 'badge-neutral' }}">{{ $a->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td data-label="Aksi"><div class="table-actions">
                      <a href="{{ route('admin.akun.edit', $a) }}">Edit</a>
                      @unless ($a->adalahOperator() || $a->is(auth()->user()))
                        <form method="POST" action="{{ route('admin.akun.destroy', $a) }}" onsubmit="return confirm('Hapus akun {{ $a->username }}? Akun tidak bisa dikembalikan. Berita dan riwayat yang pernah dibuatnya tetap ada.')">
                          @csrf @method('DELETE')
                          <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                        </form>
                      @endunless
                    </div></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </section>
@endsection
