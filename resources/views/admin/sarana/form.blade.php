@extends('layouts.admin')

@php($baru = ! $sarana->exists)
@section('title', $baru ? 'Tambah Sarana / Barang' : 'Edit Sarana / Barang')
@section('judul', $baru ? 'Tambah Sarana / Barang' : 'Edit Sarana / Barang')
@section('subjudul', 'Yang berstatus Tersedia muncul di form peminjaman publik dan tercetak di surat peminjaman.')

@section('content')
        <form class="card" method="POST" action="{{ $baru ? route('admin.sarana.store') : route('admin.sarana.update', $sarana) }}" style="max-width:640px">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="field {{ $errors->has('nama_sarana') ? 'invalid' : '' }}">
            <label for="nama_sarana">Nama Sarana / Barang <span class="req">*</span></label>
            <input id="nama_sarana" name="nama_sarana" type="text" maxlength="150" value="{{ old('nama_sarana', $sarana->nama_sarana) }}" placeholder="Contoh: Aula Serbaguna atau Proyektor" required>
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

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('kode_barang') ? 'invalid' : '' }}">
              <label for="kode_barang">Kode Barang</label>
              <input id="kode_barang" name="kode_barang" type="text" maxlength="50" value="{{ old('kode_barang', $sarana->kode_barang) }}" placeholder="Contoh: INV-PRJ-001">
              <div class="hint">Dicetak di surat peminjaman. Harus unik. Boleh kosong.</div>
              <div class="error-text">{{ $errors->first('kode_barang') }}</div>
            </div>
            <div class="field {{ $errors->has('jumlah') ? 'invalid' : '' }}">
              <label for="jumlah">Jumlah Tersedia</label>
              <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', $sarana->jumlah ?? 1) }}">
              <div class="hint">Stok barang yang bisa dipinjam. Ruang selalu 1.</div>
              <div class="error-text">{{ $errors->first('jumlah') }}</div>
            </div>
          </div>

          <div class="field {{ $errors->has('spesifikasi') ? 'invalid' : '' }}">
            <label for="spesifikasi">Spesifikasi</label>
            <input id="spesifikasi" name="spesifikasi" type="text" maxlength="255" value="{{ old('spesifikasi', $sarana->spesifikasi) }}" placeholder="Contoh: Epson EB-X05, 3300 lumen">
            <div class="hint">Dicetak di kolom Spesifikasi pada surat peminjaman.</div>
            <div class="error-text">{{ $errors->first('spesifikasi') }}</div>
          </div>

          <div class="field {{ $errors->has('wajib_jam') ? 'invalid' : '' }}">
            <div class="check">
              <input id="wajib_jam" name="wajib_jam" type="checkbox" value="1" @checked(old('wajib_jam', $sarana->wajib_jam))>
              <label for="wajib_jam">Wajib isi jam pemakaian</label>
            </div>
            <div class="hint">Centang untuk ruang atau tempat (aula, kelas, lapangan) agar pemohon wajib mengisi jam mulai dan selesai. Jam otomatis jadi wajib begitu sarana ini dipilih di form peminjaman.</div>
            <div class="error-text">{{ $errors->first('wajib_jam') }}</div>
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
