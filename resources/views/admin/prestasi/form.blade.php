@extends('layouts.admin')

@php($baru = ! $prestasi->exists)
@section('title', $baru ? 'Tambah Prestasi' : 'Edit Prestasi')
@section('judul', $baru ? 'Tambah Prestasi' : 'Edit Prestasi')
@section('subjudul', 'Tulis peringkat di nama prestasi, mis. "Juara 1 Lomba Cerdas Cermat".')

@section('content')
        <form class="card" method="POST" enctype="multipart/form-data"
              action="{{ $baru ? route('admin.prestasi.store') : route('admin.prestasi.update', $prestasi) }}" style="max-width:720px">
          @csrf
          @unless ($baru) @method('PUT') @endunless

          @if ($errors->any())
            <div class="note-box note-danger" role="alert" style="margin:0 0 20px">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <section class="form-section" id="data" aria-labelledby="h-data">
            <div class="form-section-head"><h2 id="h-data">Data Prestasi</h2><p class="small muted">Siapa meraih apa, di tingkat mana, dan tahun berapa.</p></div>
          <div class="field {{ $errors->has('nama_prestasi') ? 'invalid' : '' }}">
            <label for="nama_prestasi">Nama prestasi <span class="req">*</span></label>
            <input id="nama_prestasi" name="nama_prestasi" type="text" maxlength="200" value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}" required>
            <div class="error-text">{{ $errors->first('nama_prestasi') }}</div>
          </div>

          <div class="field {{ $errors->has('peraih') ? 'invalid' : '' }}">
            <label for="peraih">Siswa / tim <span class="req">*</span></label>
            <input id="peraih" name="peraih" type="text" maxlength="200" value="{{ old('peraih', $prestasi->peraih) }}" required>
            <div class="hint">Cukup nama dan kelas. Untuk siswa di bawah umur, pastikan sekolah mengizinkan nama dipublikasikan.</div>
            <div class="error-text">{{ $errors->first('peraih') }}</div>
          </div>

          <div class="grid-2-sm">
            <div class="field {{ $errors->has('tingkat') ? 'invalid' : '' }}">
              <label for="tingkat">Tingkat <span class="req">*</span></label>
              <select id="tingkat" name="tingkat" required>
                @foreach (\App\Models\Prestasi::TINGKAT as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(old('tingkat', $prestasi->tingkat) === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('tingkat') }}</div>
            </div>
            <div class="field {{ $errors->has('tahun') ? 'invalid' : '' }}">
              <label for="tahun">Tahun <span class="req">*</span></label>
              <input id="tahun" name="tahun" type="number" min="1980" value="{{ old('tahun', $prestasi->tahun) }}" required>
              <div class="error-text">{{ $errors->first('tahun') }}</div>
            </div>
          </div>

          </section>

          <section class="form-section" id="rincian" aria-labelledby="h-rincian">
            <div class="form-section-head"><h2 id="h-rincian">Keterangan, Foto, dan Tautan</h2><p class="small muted">Opsional; tampil di halaman detail prestasi.</p></div>
          <div class="field {{ $errors->has('deskripsi') ? 'invalid' : '' }}">
            <label for="deskripsi">Keterangan</label>
            <textarea id="deskripsi" name="deskripsi" style="min-height:160px">{{ old('deskripsi', $prestasi->deskripsi) }}</textarea>
            <div class="hint">Teks biasa. Beri satu baris kosong untuk paragraf baru.</div>
            <div class="error-text">{{ $errors->first('deskripsi') }}</div>
          </div>

          <div class="field {{ $errors->has('foto') ? 'invalid' : '' }}">
            <label for="foto">Foto</label>
            @if ($prestasi->foto)
              <img src="{{ $prestasi->fotoUrl() }}" alt="Foto saat ini" style="max-width:240px;border-radius:8px">
            @endif
            <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png">
            <div class="hint">JPG atau PNG, maksimal 5 MB.{{ $prestasi->foto ? ' Pilih file baru hanya jika ingin mengganti.' : '' }}</div>
            <div class="error-text">{{ $errors->first('foto') }}</div>
          </div>

          <label class="check" style="margin-bottom:6px">
            <input type="checkbox" name="tampil_galeri" value="1" @checked(old('tampil_galeri', $prestasi->tampil_galeri))> Tampilkan <strong>fotonya</strong> di Galeri
          </label>
          <div class="hint" style="margin:0 0 20px">Hanya fotonya yang tampil di halaman Galeri (kategori Prestasi). Kalau foto diklik, pengunjung dibawa ke halaman prestasi ini. Berlaku bila prestasi punya foto.</div>

          <div class="field {{ $errors->has('tautan') ? 'invalid' : '' }}">
            <label for="tautan">Tautan Terkait</label>
            <input id="tautan" name="tautan" type="url" maxlength="500" value="{{ old('tautan', $prestasi->tautan) }}" placeholder="https://...">
            <div class="hint">Opsional, mis. video atau berita tentang prestasi ini. Tampil sebagai tombol &ldquo;Buka tautan terkait&rdquo;. Alamat yang diketik langsung di keterangan juga otomatis menjadi tautan.</div>
            <div class="error-text">{{ $errors->first('tautan') }}</div>
          </div>
          </section>

          <div class="form-actions melekat">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline" href="{{ route('admin.prestasi.index') }}">Batal</a>
          </div>
        </form>
@endsection
