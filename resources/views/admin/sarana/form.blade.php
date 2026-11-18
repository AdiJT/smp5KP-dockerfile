@extends('layouts.admin')

@php($baru = ! $sarana->exists)
@section('title', $baru ? 'Tambah Sarana' : 'Edit Sarana')
@section('judul', $baru ? 'Tambah Sarana' : 'Edit Sarana')
@section('subjudul', 'Sarana berstatus Tersedia muncul di form reservasi publik.')

@section('content')
        <form class="card" method="POST" action="{{ $baru ? route('admin.sarana.store') : route('admin.sarana.update', $sarana) }}" style="max-width:640px">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="field {{ $errors->has('nama_sarana') ? 'invalid' : '' }}">
            <label for="nama_sarana">Nama Sarana <span class="req">*</span></label>
            <input id="nama_sarana" name="nama_sarana" type="text" maxlength="150" value="{{ old('nama_sarana', $sarana->nama_sarana) }}" placeholder="Contoh: Aula Serbaguna" required>
            <div class="error-text">{{ $errors->first('nama_sarana') }}</div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('kategori') ? 'invalid' : '' }}">
              <label for="kategori">Kategori <span class="req">*</span></label>
              <select id="kategori" name="kategori" required>
                @foreach (\App\Models\Sarana::KATEGORI as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(old('kategori', $sarana->kategori) === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('kategori') }}</div>
            </div>
            <div class="field {{ $errors->has('kapasitas') ? 'invalid' : '' }}">
              <label for="kapasitas">Kapasitas</label>
              <input id="kapasitas" name="kapasitas" type="number" min="1" value="{{ old('kapasitas', $sarana->kapasitas) }}" placeholder="Jumlah orang (untuk ruang)">
              <div class="error-text">{{ $errors->first('kapasitas') }}</div>
            </div>
          </div>

          <div class="field {{ $errors->has('status') ? 'invalid' : '' }}">
            <label for="status">Status <span class="req">*</span></label>
            <select id="status" name="status" required>
              @foreach (\App\Models\Sarana::STATUS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('status', $sarana->status) === $nilai)>{{ $label }}</option>
              @endforeach
            </select>
            <div class="error-text">{{ $errors->first('status') }}</div>
          </div>

          <div class="row">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.sarana.index') }}">Batal</a>
          </div>
        </form>
@endsection
