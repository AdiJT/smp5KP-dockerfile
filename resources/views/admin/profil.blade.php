@extends('layouts.admin')

@section('title', 'Profil Sekolah')
@section('judul', 'Profil Sekolah')
@section('subjudul', 'Kelola informasi umum sekolah.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="admin-grid">
          <form class="card" method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <h2 style="font-size:20px">Informasi Sekolah</h2>
            <p class="small muted mt-8">Perubahan di sini akan tampil di halaman profil publik, beranda, dan footer.</p>

            @if ($errors->any())
              <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah.</div>
            @endif

            <div class="grid grid-2 mt-24">
              <div class="field {{ $errors->has('nama_sekolah') ? 'invalid' : '' }}">
                <label for="nama_sekolah">Nama Sekolah <span class="req">*</span></label>
                <input id="nama_sekolah" name="nama_sekolah" type="text" maxlength="150" value="{{ old('nama_sekolah', $profil->nama_sekolah) }}" required>
                <div class="error-text">{{ $errors->first('nama_sekolah') }}</div>
              </div>
              <div class="field {{ $errors->has('npsn') ? 'invalid' : '' }}">
                <label for="npsn">NPSN</label>
                <input id="npsn" name="npsn" type="text" maxlength="20" value="{{ old('npsn', $profil->npsn) }}">
                <div class="error-text">{{ $errors->first('npsn') }}</div>
              </div>
              <div class="field {{ $errors->has('akreditasi') ? 'invalid' : '' }}">
                <label for="akreditasi">Akreditasi</label>
                <input id="akreditasi" name="akreditasi" type="text" maxlength="30" value="{{ old('akreditasi', $profil->akreditasi) }}" placeholder="mis. A">
                <div class="error-text">{{ $errors->first('akreditasi') }}</div>
              </div>
              <div class="field {{ $errors->has('nama_kepala_sekolah') ? 'invalid' : '' }}">
                <label for="nama_kepala_sekolah">Kepala Sekolah</label>
                <input id="nama_kepala_sekolah" name="nama_kepala_sekolah" type="text" maxlength="150" value="{{ old('nama_kepala_sekolah', $profil->nama_kepala_sekolah) }}">
                <div class="error-text">{{ $errors->first('nama_kepala_sekolah') }}</div>
              </div>
            </div>

            <div class="field {{ $errors->has('alamat') ? 'invalid' : '' }}">
              <label for="alamat">Alamat</label>
              <input id="alamat" name="alamat" type="text" maxlength="255" value="{{ old('alamat', $profil->alamat) }}">
              <div class="error-text">{{ $errors->first('alamat') }}</div>
            </div>
            <div class="grid grid-2">
              <div class="field {{ $errors->has('telepon') ? 'invalid' : '' }}">
                <label for="telepon">Telepon</label>
                <input id="telepon" name="telepon" type="text" maxlength="20" value="{{ old('telepon', $profil->telepon) }}" placeholder="Kosongkan jika belum ada nomor resmi">
                <div class="error-text">{{ $errors->first('telepon') }}</div>
              </div>
              <div class="field {{ $errors->has('email') ? 'invalid' : '' }}">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="150" value="{{ old('email', $profil->email) }}">
                <div class="error-text">{{ $errors->first('email') }}</div>
              </div>
            </div>

            <div class="field {{ $errors->has('sambutan') ? 'invalid' : '' }}">
              <label for="sambutan">Sambutan Kepala Sekolah</label>
              <textarea id="sambutan" name="sambutan" maxlength="2000">{{ old('sambutan', $profil->sambutan) }}</textarea>
              <div class="hint">Tampil di beranda. Singkat saja, satu sampai tiga kalimat.</div>
              <div class="error-text">{{ $errors->first('sambutan') }}</div>
            </div>

            <div class="field {{ $errors->has('peta_embed') ? 'invalid' : '' }}">
              <label for="peta_embed">Tautan Peta Google Maps (opsional)</label>
              <textarea id="peta_embed" name="peta_embed" rows="3" placeholder="https://www.google.com/maps/embed?pb=...">{{ old('peta_embed', $profil->peta_embed) }}</textarea>
              <div class="hint">Di Google Maps: cari sekolah, klik <strong>Bagikan</strong>, tab <strong>Sematkan peta</strong>, lalu <strong>Salin HTML</strong> dan tempel di sini (kode iframe atau alamat <code>src</code>-nya). Kosong = peta dicari otomatis dari nama dan alamat sekolah, yang bisa kurang tepat.</div>
              <div class="error-text">{{ $errors->first('peta_embed') }}</div>
            </div>

            <div class="field {{ $errors->has('youtube_url') ? 'invalid' : '' }}">
              <label for="youtube_url">Video YouTube di Beranda (maksimal 3, opsional)</label>
              <textarea id="youtube_url" name="youtube_url" rows="3" maxlength="1500" placeholder="https://www.youtube.com/watch?v=...&#10;https://youtu.be/...&#10;https://www.youtube.com/watch?v=...">{{ old('youtube_url', $profil->youtube_url) }}</textarea>
              <div class="hint">Tempel tautan video atau playlist YouTube sekolah, <strong>satu tautan per baris</strong> (maksimal 3). Kosong = beranda otomatis menampilkan video terbaru dari kanal YouTube sekolah.</div>
              <div class="error-text">{{ $errors->first('youtube_url') }}</div>
            </div>

            <div class="field {{ $errors->has('mars_audio') ? 'invalid' : '' }}">
              <label for="mars_audio">Mars Sekolah (berkas MP3)</label>
              @if ($profil->mars_audio)
                <audio controls preload="none" src="{{ $profil->urlFoto('mars_audio') }}" style="width:100%;max-width:360px"></audio>
                <label class="check"><input type="checkbox" name="hapus[]" value="mars_audio"> Hapus Mars ini (berlaku setelah Simpan Perubahan)</label>
              @endif
              <input id="mars_audio" name="mars_audio" type="file" accept=".mp3,audio/mpeg">
              <div class="hint">MP3, maksimal 10 MB. Jika diisi, beranda menampilkan tombol &ldquo;Putar Mars&rdquo;. Kosong = tombol tidak tampil.</div>
              <div class="error-text">{{ $errors->first('mars_audio') }}</div>
            </div>

            <div class="field {{ $errors->has('judul_beranda') ? 'invalid' : '' }}">
              <label for="judul_beranda">Judul Beranda</label>
              <input id="judul_beranda" name="judul_beranda" type="text" maxlength="150" value="{{ old('judul_beranda', $profil->judul_beranda) }}" placeholder="{{ \App\Models\ProfilSekolah::JUDUL_BERANDA_BAWAAN }}">
              <div class="hint">Judul besar di bagian atas beranda. Kosongkan untuk memakai teks bawaan.</div>
              <div class="error-text">{{ $errors->first('judul_beranda') }}</div>
            </div>
            <div class="field {{ $errors->has('teks_beranda') ? 'invalid' : '' }}">
              <label for="teks_beranda">Kalimat di Bawah Judul Beranda</label>
              <textarea id="teks_beranda" name="teks_beranda" rows="2" maxlength="300" placeholder="{{ \App\Models\ProfilSekolah::TEKS_BERANDA_BAWAAN }}">{{ old('teks_beranda', $profil->teks_beranda) }}</textarea>
              <div class="hint">Maksimal 300 karakter. Kosongkan untuk memakai teks bawaan.</div>
              <div class="error-text">{{ $errors->first('teks_beranda') }}</div>
            </div>

            <div class="field {{ $errors->has('foto_latar') ? 'invalid' : '' }}">
              <label for="foto_latar">Foto Latar Beranda (bagian atas, di belakang tulisan "Selamat datang")</label>
              @if ($profil->foto_latar)
                <img src="{{ $profil->urlFoto('foto_latar') }}" alt="Foto latar saat ini" style="max-width:280px;border-radius:8px">
                <label class="check"><input type="checkbox" name="hapus[]" value="foto_latar"> Hapus foto ini (berlaku setelah Simpan Perubahan)</label>
              @endif
              <input id="foto_latar" name="foto_latar" type="file" accept=".jpg,.jpeg,.png">
              <div class="hint">JPG atau PNG, maksimal 5 MB. Foto mendatar beresolusi tinggi paling bagus (misalnya 1920&times;1080). Foto otomatis digelapkan agar tulisan tetap jelas. Jika kosong, latar polos.</div>
              <div class="error-text">{{ $errors->first('foto_latar') }}</div>
            </div>

            <div class="field {{ $errors->has('foto_gedung') ? 'invalid' : '' }}">
              <label for="foto_gedung">Foto Gedung Sekolah (tampil di beranda)</label>
              @if ($profil->foto_gedung)
                <img src="{{ $profil->urlFoto('foto_gedung') }}" alt="Foto gedung saat ini" style="max-width:280px;border-radius:8px">
                <label class="check"><input type="checkbox" name="hapus[]" value="foto_gedung"> Hapus foto ini (berlaku setelah Simpan Perubahan)</label>
              @endif
              <input id="foto_gedung" name="foto_gedung" type="file" accept=".jpg,.jpeg,.png">
              <div class="hint">JPG atau PNG, maksimal 5 MB. Disarankan foto mendatar (perbandingan 4:3). Jika kosong, beranda menampilkan kotak placeholder.</div>
              <div class="error-text">{{ $errors->first('foto_gedung') }}</div>
            </div>

            <div class="field {{ $errors->has('foto_kepala_sekolah') ? 'invalid' : '' }}">
              <label for="foto_kepala_sekolah">Foto Kepala Sekolah</label>
              @if ($profil->foto_kepala_sekolah)
                <img src="{{ $profil->urlFoto('foto_kepala_sekolah') }}" alt="Foto saat ini" style="max-width:120px;border-radius:8px">
                <label class="check"><input type="checkbox" name="hapus[]" value="foto_kepala_sekolah"> Hapus foto ini (berlaku setelah Simpan Perubahan)</label>
              @endif
              <input id="foto_kepala_sekolah" name="foto_kepala_sekolah" type="file" accept=".jpg,.jpeg,.png">
              <div class="hint">JPG atau PNG, maksimal 5 MB.</div>
              <div class="error-text">{{ $errors->first('foto_kepala_sekolah') }}</div>
            </div>

            <div class="field {{ $errors->has('sejarah') ? 'invalid' : '' }}">
              <label for="sejarah">Sejarah</label>
              <textarea id="sejarah" name="sejarah" style="min-height:200px">{{ old('sejarah', $profil->sejarah) }}</textarea>
              <div class="hint">Teks biasa. Beri satu baris kosong untuk paragraf baru.</div>
              <div class="error-text">{{ $errors->first('sejarah') }}</div>
            </div>
            <div class="field {{ $errors->has('visi') ? 'invalid' : '' }}">
              <label for="visi">Visi</label>
              <textarea id="visi" name="visi" maxlength="1000">{{ old('visi', $profil->visi) }}</textarea>
              <div class="error-text">{{ $errors->first('visi') }}</div>
            </div>
            <div class="field {{ $errors->has('misi') ? 'invalid' : '' }}">
              <label for="misi">Misi</label>
              <textarea id="misi" name="misi" rows="8">{{ old('misi', $profil->misi) }}</textarea>
              <div class="hint">Satu baris satu butir misi. Tidak ada nomor otomatis: ketik sendiri nomornya (misalnya &quot;1. ...&quot;) bila ingin bernomor.</div>
              <div class="error-text">{{ $errors->first('misi') }}</div>
            </div>

            <div class="field {{ $errors->has('struktur_organisasi') ? 'invalid' : '' }}">
              <label for="struktur_organisasi">Gambar Struktur Organisasi</label>
              @if ($profil->struktur_organisasi)
                <img src="{{ $profil->urlFoto('struktur_organisasi') }}" alt="Struktur saat ini" style="max-width:280px;border-radius:8px">
                <label class="check"><input type="checkbox" name="hapus[]" value="struktur_organisasi"> Hapus gambar ini (berlaku setelah Simpan Perubahan)</label>
              @endif
              <input id="struktur_organisasi" name="struktur_organisasi" type="file" accept=".jpg,.jpeg,.png">
              <div class="hint">JPG atau PNG, maksimal 5 MB. Pilih file baru hanya jika ingin mengganti.</div>
              <div class="error-text">{{ $errors->first('struktur_organisasi') }}</div>
            </div>

            <div class="form-actions">
              <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
              <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
            </div>
          </form>

          <aside class="stack-24">
            <section class="card">
              <h3>Pratinjau Publik</h3>
              <p class="small muted mt-8">Halaman profil menampilkan sejarah, visi dan misi, struktur organisasi, dan fasilitas.</p>
              <a class="btn btn-outline btn-block mt-16" href="{{ route('profil') }}" target="_blank" rel="noopener">Lihat Halaman Profil</a>
            </section>
            <section class="card">
              <h3>Terakhir diubah</h3>
              <p class="small muted mt-8">{{ $profil->updated_at ? $profil->updated_at->translatedFormat('j F Y, H.i') : 'Belum pernah disimpan' }}</p>
            </section>
          </aside>
        </div>
@endsection
