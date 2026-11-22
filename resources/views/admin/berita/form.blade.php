@extends('layouts.admin')

@php($baru = ! $berita->exists)
@section('title', $baru ? 'Tulis Berita' : 'Edit Berita')
@section('judul', $baru ? 'Tulis Berita' : 'Edit Berita')
@section('subjudul', 'Berita berstatus Draf tidak tampil di situs sampai diubah ke Terbit.')

@section('content')
        <form class="card" method="POST" enctype="multipart/form-data"
              action="{{ $baru ? route('admin.berita.store') : route('admin.berita.update', $berita) }}" style="max-width:820px">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <section class="form-section" id="isi-berita" aria-labelledby="h-isi-berita">
            <div class="form-section-head"><h2 id="h-isi-berita">Isi Berita</h2><p class="small muted">Judul, kategori, dan isi tulisan.</p></div>
          <div class="field {{ $errors->has('judul') ? 'invalid' : '' }}">
            <label for="judul">Judul <span class="req">*</span></label>
            <input id="judul" name="judul" type="text" maxlength="200" value="{{ old('judul', $berita->judul) }}" required>
            <div class="error-text">{{ $errors->first('judul') }}</div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('kategori') ? 'invalid' : '' }}">
              <label for="kategori">Kategori <span class="req">*</span></label>
              <select id="kategori" name="kategori" required>
                @foreach (\App\Models\Berita::KATEGORI as $k)
                  <option value="{{ $k }}" @selected(old('kategori', $berita->kategori) === $k)>{{ $k }}</option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('kategori') }}</div>
            </div>
            <div class="field {{ $errors->has('tanggal') ? 'invalid' : '' }}">
              <label for="tanggal">Tanggal <span class="req">*</span></label>
              <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', $berita->tanggal?->format('Y-m-d')) }}" required>
              <div class="error-text">{{ $errors->first('tanggal') }}</div>
            </div>
          </div>

          <div class="field {{ $errors->has('ringkasan') ? 'invalid' : '' }}">
            <label for="ringkasan">Ringkasan</label>
            <textarea id="ringkasan" name="ringkasan" maxlength="300" style="min-height:80px">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
            <div class="hint">Satu atau dua kalimat, tampil di daftar berita.</div>
            <div class="error-text">{{ $errors->first('ringkasan') }}</div>
          </div>

          <div class="field {{ $errors->has('isi') ? 'invalid' : '' }}">
            <label for="isi">Isi Berita <span class="req">*</span></label>
            <textarea id="isi" name="isi" style="min-height:260px" required>{{ old('isi', $berita->isi) }}</textarea>
            <div class="hint">Tulis teks biasa. Beri satu baris kosong untuk memulai paragraf baru.</div>
            <div class="error-text">{{ $errors->first('isi') }}</div>
          </div>

          </section>

          <section class="form-section" id="media" aria-labelledby="h-media">
            <div class="form-section-head"><h2 id="h-media">Gambar dan Tautan</h2><p class="small muted">Gambar utama dan tautan terkait (opsional).</p></div>
          <div class="field {{ $errors->has('gambar') ? 'invalid' : '' }}">
            <label for="gambar">Gambar Utama</label>
            @if ($berita->gambar)
              <img src="{{ $berita->gambarUrl() }}" alt="Gambar saat ini" style="max-width:240px;border-radius:8px">
            @endif
            <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png">
            <div class="hint">JPG atau PNG, maksimal 5 MB.{{ $berita->gambar ? ' Pilih file baru hanya jika ingin mengganti.' : '' }}</div>
            <div class="error-text">{{ $errors->first('gambar') }}</div>
          </div>

          <label class="check" style="margin-bottom:6px">
            <input type="checkbox" name="tampil_galeri" value="1" @checked(old('tampil_galeri', $berita->tampil_galeri))> Tampilkan <strong>fotonya</strong> di Galeri
          </label>
          <div class="hint" style="margin:0 0 20px">Hanya gambarnya yang tampil di halaman Galeri, kategori Prestasi bila kategori berita Prestasi, selain itu Kegiatan. Kalau gambar diklik, pengunjung dibawa ke berita ini. Berlaku bila berita berstatus Terbit dan punya gambar.</div>

          <div class="field {{ $errors->has('tautan') ? 'invalid' : '' }}">
            <label for="tautan">Tautan Terkait</label>
            <input id="tautan" name="tautan" type="url" maxlength="500" value="{{ old('tautan', $berita->tautan) }}" placeholder="https://...">
            <div class="hint">Opsional, mis. video YouTube atau sumber berita. Tampil sebagai tombol &ldquo;Buka tautan terkait&rdquo; di bawah berita. Alamat yang diketik langsung di isi berita juga otomatis menjadi tautan.</div>
            <div class="error-text">{{ $errors->first('tautan') }}</div>
          </div>
          </section>

          <section class="form-section" id="publikasi" aria-labelledby="h-publikasi">
            <div class="form-section-head"><h2 id="h-publikasi">Publikasi</h2><p class="small muted">Atur kapan dan di mana berita tampil.</p></div>
          <div class="field {{ $errors->has('status') ? 'invalid' : '' }}">
            <label for="status">Status</label>
            <select id="status" name="status">
              <option value="draf" @selected(old('status', $berita->status) === 'draf')>Draf (belum tampil)</option>
              <option value="terbit" @selected(old('status', $berita->status) === 'terbit')>Terbit (tampil di situs)</option>
            </select>
            <div class="error-text">{{ $errors->first('status') }}</div>
          </div>

          <label class="check" style="margin-bottom:20px">
            <input type="checkbox" name="sorotan" value="1" @checked(old('sorotan', $berita->sorotan))> Tampilkan sebagai <strong>Sorotan</strong> di bagian paling atas beranda
          </label>
          <div class="hint" style="margin:-12px 0 20px">Hanya berita berstatus Terbit yang tampil. Maksimal 3 sorotan terbaru ditampilkan.</div>

          </section>

          <div class="form-actions melekat">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.berita.index') }}">Batal</a>
          </div>
        </form>
@endsection
