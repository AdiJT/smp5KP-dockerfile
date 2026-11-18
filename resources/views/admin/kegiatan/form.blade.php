@extends('layouts.admin')

@php($baru = ! $kegiatan->exists)
@section('title', $baru ? 'Buat Kegiatan' : 'Edit Kegiatan')
@section('judul', $baru ? 'Buat Kegiatan' : 'Edit Kegiatan')
@section('subjudul', 'Kegiatan dengan tanggal hari ini atau setelahnya langsung tampil di halaman publik.')

@section('content')
        <form class="card" method="POST" action="{{ $baru ? route('admin.kegiatan.store') : route('admin.kegiatan.update', $kegiatan) }}" style="max-width:720px">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="field {{ $errors->has('nama_kegiatan') ? 'invalid' : '' }}">
            <label for="nama_kegiatan">Nama Kegiatan <span class="req">*</span></label>
            <input id="nama_kegiatan" name="nama_kegiatan" type="text" maxlength="200" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" placeholder="Contoh: Peringatan Hari Guru" required>
            <div class="error-text">{{ $errors->first('nama_kegiatan') }}</div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('tanggal') ? 'invalid' : '' }}">
              <label for="tanggal">Tanggal <span class="req">*</span></label>
              <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', $kegiatan->tanggal?->format('Y-m-d')) }}" required>
              <div class="error-text">{{ $errors->first('tanggal') }}</div>
            </div>
            <div class="field {{ $errors->has('lokasi') ? 'invalid' : '' }}">
              <label for="lokasi">Lokasi <span class="req">*</span></label>
              <input id="lokasi" name="lokasi" type="text" maxlength="150" value="{{ old('lokasi', $kegiatan->lokasi) }}" placeholder="Contoh: Aula Serbaguna" required>
              <div class="error-text">{{ $errors->first('lokasi') }}</div>
            </div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('jam_mulai') ? 'invalid' : '' }}">
              <label for="jam_mulai">Jam mulai</label>
              <input id="jam_mulai" name="jam_mulai" type="time" value="{{ old('jam_mulai', $kegiatan->jam_mulai ? substr($kegiatan->jam_mulai, 0, 5) : '') }}">
              <div class="error-text">{{ $errors->first('jam_mulai') }}</div>
            </div>
            <div class="field {{ $errors->has('jam_selesai') ? 'invalid' : '' }}">
              <label for="jam_selesai">Jam selesai</label>
              <input id="jam_selesai" name="jam_selesai" type="time" value="{{ old('jam_selesai', $kegiatan->jam_selesai ? substr($kegiatan->jam_selesai, 0, 5) : '') }}">
              <div class="error-text">{{ $errors->first('jam_selesai') }}</div>
            </div>
          </div>

          <div class="field {{ $errors->has('kuota') ? 'invalid' : '' }}">
            <label for="kuota">Kuota Peserta <span class="req">*</span></label>
            <input id="kuota" name="kuota" type="number" min="1" value="{{ old('kuota', $kegiatan->kuota) }}" placeholder="Contoh: 40" required>
            <div class="hint">Kuota dihitung dari peserta berstatus dikonfirmasi.</div>
            <div class="error-text">{{ $errors->first('kuota') }}</div>
          </div>

          <div class="field {{ $errors->has('deskripsi') ? 'invalid' : '' }}">
            <label for="deskripsi">Keterangan</label>
            <textarea id="deskripsi" name="deskripsi" maxlength="2000" placeholder="Contoh: Peserta siswa, orang tua, dan guru.">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
            <div class="error-text">{{ $errors->first('deskripsi') }}</div>
          </div>

          <div class="row">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.kegiatan.index') }}">Batal</a>
          </div>
        </form>
@endsection
