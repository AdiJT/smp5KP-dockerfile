@extends('layouts.admin')

@php($baru = ! $lomba->exists)
@section('title', $baru ? 'Buat Lomba' : 'Edit Lomba')
@section('judul', $baru ? 'Buat Lomba' : 'Edit Lomba')
@section('subjudul', 'Lomba tampil di halaman pendaftaran publik selama periode pendaftaran.')

@section('content')
        <form class="card" method="POST" action="{{ $baru ? route('admin.lomba.store') : route('admin.lomba.update', $lomba) }}" style="max-width:720px">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="field {{ $errors->has('nama_lomba') ? 'invalid' : '' }}">
            <label for="nama_lomba">Nama Lomba <span class="req">*</span></label>
            <input id="nama_lomba" name="nama_lomba" type="text" maxlength="200" value="{{ old('nama_lomba', $lomba->nama_lomba) }}" placeholder="Contoh: Lomba Poster Digital" required>
            <div class="error-text">{{ $errors->first('nama_lomba') }}</div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('kategori') ? 'invalid' : '' }}">
              <label for="kategori">Kategori <span class="req">*</span></label>
              <select id="kategori" name="kategori" required>
                @foreach (\App\Models\Lomba::KATEGORI as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(old('kategori', $lomba->kategori) === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('kategori') }}</div>
            </div>
            <div class="field {{ $errors->has('kuota') ? 'invalid' : '' }}">
              <label for="kuota">Kuota Peserta</label>
              <input id="kuota" name="kuota" type="number" min="1" value="{{ old('kuota', $lomba->kuota) }}" placeholder="Kosongkan jika tanpa batas">
              <div class="error-text">{{ $errors->first('kuota') }}</div>
            </div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('tanggal_buka') ? 'invalid' : '' }}">
              <label for="tanggal_buka">Pendaftaran dibuka</label>
              <input id="tanggal_buka" name="tanggal_buka" type="date" value="{{ old('tanggal_buka', $lomba->tanggal_buka?->format('Y-m-d')) }}">
              <div class="hint">Kosongkan jika langsung dibuka.</div>
              <div class="error-text">{{ $errors->first('tanggal_buka') }}</div>
            </div>
            <div class="field {{ $errors->has('deadline') ? 'invalid' : '' }}">
              <label for="deadline">Pendaftaran ditutup <span class="req">*</span></label>
              <input id="deadline" name="deadline" type="date" value="{{ old('deadline', $lomba->deadline?->format('Y-m-d')) }}" required>
              <div class="error-text">{{ $errors->first('deadline') }}</div>
            </div>
          </div>

          <div class="field {{ $errors->has('deskripsi') ? 'invalid' : '' }}">
            <label for="deskripsi">Deskripsi / Ketentuan</label>
            <textarea id="deskripsi" name="deskripsi" maxlength="2000">{{ old('deskripsi', $lomba->deskripsi) }}</textarea>
            <div class="error-text">{{ $errors->first('deskripsi') }}</div>
          </div>

          <div class="row">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.lomba.index') }}">Batal</a>
          </div>
        </form>
@endsection
