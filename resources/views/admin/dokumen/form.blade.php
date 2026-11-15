@extends('layouts.admin')

@php
  $baru = ! $dokumen->exists;
  $file = $dokumen->tipe === 'file';
  $nama = $file ? 'Dokumen' : 'Tautan';
@endphp
@section('title', ($baru ? 'Tambah ' : 'Edit ').$nama)
@section('judul', ($baru ? 'Tambah ' : 'Edit ').$nama)
@section('subjudul', $file ? 'Dokumen tampil di halaman Akademik dan bisa diunduh siapa saja.' : 'Tautan tampil sebagai kartu di halaman Akademik.')

@section('content')
        <form class="card" method="POST" enctype="multipart/form-data"
              action="{{ $baru ? route('admin.dokumen.store') : route('admin.dokumen.update', $dokumen) }}" style="max-width:640px">
          @csrf
          @unless ($baru) @method('PUT') @endunless
          <input type="hidden" name="tipe" value="{{ $dokumen->tipe }}">

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="field {{ $errors->has('judul') ? 'invalid' : '' }}">
            <label for="judul">{{ $file ? 'Judul dokumen' : 'Nama tautan' }} <span class="req">*</span></label>
            <input id="judul" name="judul" type="text" maxlength="200" value="{{ old('judul', $dokumen->judul) }}" required>
            <div class="error-text">{{ $errors->first('judul') }}</div>
          </div>

          <div class="field {{ $errors->has('kategori') ? 'invalid' : '' }}">
            <label for="kategori">{{ $file ? 'Kategori' : 'Kelompok' }} <span class="req">*</span></label>
            <input id="kategori" name="kategori" type="text" maxlength="100" list="saran-kategori" value="{{ old('kategori', $dokumen->kategori) }}" required>
            <datalist id="saran-kategori">
              @foreach ($file ? ['Kurikulum', 'Kalender', 'Jadwal', 'Surat'] : ['Learning Room', 'Program sekolah', 'Tata Usaha', 'Literasi'] as $s)
                <option value="{{ $s }}">
              @endforeach
            </datalist>
            <div class="error-text">{{ $errors->first('kategori') }}</div>
          </div>

          @if ($file)
            <div class="field {{ $errors->has('berkas') ? 'invalid' : '' }}">
              <label for="berkas">Berkas @if ($baru)<span class="req">*</span>@endif</label>
              @unless ($baru)<div class="small muted">Saat ini: {{ basename($dokumen->file_url) }} ({{ $dokumen->ukuran() ?? '-' }})</div>@endunless
              <input id="berkas" name="berkas" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx" @required($baru)>
              <div class="hint">PDF, Word, atau Excel, maksimal 5 MB.{{ $baru ? '' : ' Pilih berkas baru hanya jika ingin mengganti.' }}</div>
              <div class="error-text">{{ $errors->first('berkas') }}</div>
            </div>
          @else
            <div class="field {{ $errors->has('alamat') ? 'invalid' : '' }}">
              <label for="alamat">Alamat tautan <span class="req">*</span></label>
              <input id="alamat" name="alamat" type="url" maxlength="500" value="{{ old('alamat', $dokumen->file_url) }}" placeholder="https://..." required>
              <div class="error-text">{{ $errors->first('alamat') }}</div>
            </div>
          @endif

          <div class="row">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.dokumen.index') }}">Batal</a>
          </div>
        </form>
@endsection
