@extends('layouts.admin')

@php($baru = ! $guru->exists)
@section('title', $baru ? 'Tambah Guru/Staf' : 'Edit Guru/Staf')
@section('judul', $baru ? 'Tambah Guru/Staf' : 'Edit Guru/Staf')
@section('subjudul', 'NIP hanya terlihat oleh admin; halaman publik tidak menampilkannya.')

@section('content')
        <form class="card" method="POST" enctype="multipart/form-data"
              action="{{ $baru ? route('admin.guru.store') : route('admin.guru.update', $guru) }}" style="max-width:720px">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="field {{ $errors->has('nama_guru') ? 'invalid' : '' }}">
            <label for="nama_guru">Nama lengkap (beserta gelar) <span class="req">*</span></label>
            <input id="nama_guru" name="nama_guru" type="text" maxlength="150" value="{{ old('nama_guru', $guru->nama_guru) }}" required>
            <div class="error-text">{{ $errors->first('nama_guru') }}</div>
            @if ($errors->has('nama_guru') && str_contains($errors->first('nama_guru'), 'sudah ada') || old('tetap_simpan'))
              <label class="check" style="margin-top:8px"><input type="checkbox" name="tetap_simpan" value="1" @checked(old('tetap_simpan'))> Tetap simpan (ini orang yang berbeda, namanya kebetulan sama)</label>
            @endif
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('kategori') ? 'invalid' : '' }}">
              <label for="kategori">Kategori <span class="req">*</span></label>
              <select id="kategori" name="kategori" required>
                @foreach (\App\Models\GuruStaf::KATEGORI as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(old('kategori', $guru->kategori) === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('kategori') }}</div>
            </div>
            <div class="field {{ $errors->has('jabatan') ? 'invalid' : '' }}">
              <label for="jabatan">Jabatan <span class="req">*</span></label>
              <input id="jabatan" name="jabatan" type="text" maxlength="150" value="{{ old('jabatan', $guru->jabatan) }}" placeholder="mis. Guru Matematika" required>
              <div class="error-text">{{ $errors->first('jabatan') }}</div>
            </div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('nip') ? 'invalid' : '' }}">
              <label for="nip">NIP</label>
              <input id="nip" name="nip" type="text" maxlength="30" value="{{ old('nip', $guru->nip) }}">
              <div class="error-text">{{ $errors->first('nip') }}</div>
            </div>
            <div class="field {{ $errors->has('mapel') ? 'invalid' : '' }}">
              <label for="mapel">Mata pelajaran</label>
              <input id="mapel" name="mapel" type="text" maxlength="100" value="{{ old('mapel', $guru->mapel) }}">
              <div class="error-text">{{ $errors->first('mapel') }}</div>
            </div>
          </div>

          <div class="field {{ $errors->has('urutan') ? 'invalid' : '' }}">
            <label for="urutan">Nomor urut tampil</label>
            <input id="urutan" name="urutan" type="number" min="0" max="9999" value="{{ old('urutan', $guru->urutan) }}">
            <div class="hint">Angka kecil tampil lebih dulu di dalam kategorinya. Kosongkan jika tidak perlu.</div>
            <div class="error-text">{{ $errors->first('urutan') }}</div>
          </div>

          <div class="field {{ $errors->has('foto') ? 'invalid' : '' }}">
            <label for="foto">Foto</label>
            @if ($guru->foto)
              <img src="{{ $guru->fotoUrl() }}" alt="Foto saat ini" style="max-width:160px;border-radius:8px">
            @endif
            <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png">
            <div class="hint">JPG atau PNG, maksimal 5 MB. Tanpa foto, tampil inisial nama. Pastikan sekolah mengizinkan foto dipublikasikan.</div>
            <div class="error-text">{{ $errors->first('foto') }}</div>
          </div>

          <label class="check" style="margin-bottom:20px">
            <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $guru->aktif))> Tampilkan di halaman publik
          </label>

          <div class="row">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.guru.index') }}">Batal</a>
          </div>
        </form>
@endsection
