@extends('layouts.admin')

@php($baru = ! $galeri->exists)
@section('title', $baru ? 'Unggah Foto' : 'Edit Foto')
@section('judul', $baru ? 'Unggah Foto' : 'Edit Foto')
@section('subjudul', 'Foto fasilitas sekolah dimasukkan ke kategori Fasilitas.')

@section('content')
        <form class="card" method="POST" enctype="multipart/form-data"
              action="{{ $baru ? route('admin.galeri.store') : route('admin.galeri.update', $galeri) }}" style="max-width:640px">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="field {{ $errors->has('judul') ? 'invalid' : '' }}">
            <label for="judul">Judul <span class="req">*</span></label>
            <input id="judul" name="judul" type="text" maxlength="150" value="{{ old('judul', $galeri->judul) }}" required>
            <div class="error-text">{{ $errors->first('judul') }}</div>
          </div>

          <div class="field {{ $errors->has('kategori') ? 'invalid' : '' }}">
            <label for="kategori">Kategori <span class="req">*</span></label>
            <select id="kategori" name="kategori" required>
              @foreach (\App\Models\Galeri::KATEGORI as $k)
                <option value="{{ $k }}" @selected(old('kategori', $galeri->kategori) === $k)>{{ $k }}</option>
              @endforeach
            </select>
            <div class="error-text">{{ $errors->first('kategori') }}</div>
          </div>

          <div class="field {{ $errors->has('foto') ? 'invalid' : '' }}">
            <label for="foto">Foto @if ($baru)<span class="req">*</span>@endif</label>
            @unless ($baru)
              <img src="{{ $galeri->fotoUrl() }}" alt="Foto saat ini" style="max-width:240px;border-radius:8px">
            @endunless
            <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png" @required($baru)>
            <div class="hint">JPG atau PNG, maksimal 5 MB.{{ $baru ? '' : ' Pilih file baru hanya jika ingin mengganti.' }} Jangan unggah foto siswa tanpa izin.</div>
            <div class="error-text">{{ $errors->first('foto') }}</div>
          </div>

          <div class="row">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.galeri.index') }}">Batal</a>
          </div>
        </form>
@endsection
