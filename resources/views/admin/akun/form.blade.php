@extends('layouts.admin')

@php($baru = ! $akun->exists)
@section('title', $baru ? 'Tambah Akun' : 'Edit Akun')
@section('judul', $baru ? 'Tambah Akun' : 'Edit Akun')
@section('subjudul', 'Menu yang tampil untuk akun ini mengikuti role yang dicentang.')

@section('content')
        <form class="card" method="POST" action="{{ $baru ? route('admin.akun.store') : route('admin.akun.update', $akun) }}" style="max-width:720px" autocomplete="off">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="field {{ $errors->has('name') ? 'invalid' : '' }}">
            <label for="name">Nama Lengkap <span class="req">*</span></label>
            <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $akun->name) }}" required>
            <div class="error-text">{{ $errors->first('name') }}</div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('username') ? 'invalid' : '' }}">
              <label for="username">Username <span class="req">*</span></label>
              <input id="username" name="username" type="text" maxlength="50" value="{{ old('username', $akun->username) }}" placeholder="mis. humas" required>
              <div class="hint">Huruf, angka, tanda hubung, atau garis bawah.</div>
              <div class="error-text">{{ $errors->first('username') }}</div>
            </div>
            <div class="field {{ $errors->has('email') ? 'invalid' : '' }}">
              <label for="email">Email (opsional)</label>
              <input id="email" name="email" type="email" maxlength="150" value="{{ old('email', $akun->email) }}">
              <div class="hint">Boleh dikosongkan. Login tetap bisa memakai username.</div>
              <div class="error-text">{{ $errors->first('email') }}</div>
            </div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('password') ? 'invalid' : '' }}">
              <label for="password">{{ $baru ? 'Password Sementara' : 'Password Baru' }} @if ($baru)<span class="req">*</span>@endif</label>
              <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" @required($baru)>
              <div class="hint">{{ $baru ? 'Minimal 8 karakter. Berikan langsung kepada pemilik akun.' : 'Kosongkan jika tidak diganti. Isi untuk me-reset password.' }}</div>
              <div class="error-text">{{ $errors->first('password') }}</div>
            </div>
            <div class="field">
              <label for="password_confirmation">Ulangi Password</label>
              <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password">
            </div>
          </div>

          @if ($akun->adalahOperator())
            <div class="note-box note-info" style="margin:0 0 20px">Akun ini adalah <strong>Operator</strong> (satu-satunya). Role dan statusnya tidak dapat diubah. Anda hanya bisa mengubah data dan password.</div>
          @else
            <div class="field {{ $errors->has('peran') || $errors->has('peran.*') ? 'invalid' : '' }}">
              <label>Role <span class="req">*</span></label>
              @php($dipilih = old('peran', $akun->peran ?? []))
              <div class="grid-2-sm">
                @foreach (\App\Models\User::peranBisaDiberikan() as $nilai => $label)
                  <label class="check"><input type="checkbox" name="peran[]" value="{{ $nilai }}" @checked(in_array($nilai, $dipilih, true))> {{ $label }}</label>
                @endforeach
              </div>
              <div class="hint">Pilih satu atau lebih. Setiap role hanya membuka menu miliknya. Role Operator tidak bisa diberikan karena hanya ada satu Operator.</div>
              <div class="error-text">{{ $errors->first('peran') ?: $errors->first('peran.*') }}</div>
            </div>

            <label class="check" style="margin-bottom:20px">
              <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $akun->aktif))> Akun aktif (bisa login)
            </label>
          @endif

          <div class="row">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.akun.index') }}">Batal</a>
          </div>
        </form>
@endsection
