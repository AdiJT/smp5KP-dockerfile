@extends('layouts.publik')

@section('title', 'Pendaftaran Lomba')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Layanan</span><span>/</span><span>Pendaftaran Lomba</span></div>
        <h1>Pendaftaran Lomba</h1>
        <p class="lead">Daftarkan diri atau tim Anda{{ config('smpn5.karya_lomba') ? ', lalu unggah berkas karya' : '' }}. Tidak perlu membuat akun.</p>
      </div>
    </section>

    <section class="section">
      <div class="container split-form">
        <form class="card" method="POST" action="{{ route('lomba.store') }}" enctype="multipart/form-data">
          @csrf
          @include('partials.honeypot')
          <h2 style="font-size:20px">Data Peserta</h2>
          <p class="small muted mt-8">Field bertanda <span class="req">*</span> wajib diisi.</p>

          @if ($errors->any())
            <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah. Berkas perlu dipilih ulang.</div>
          @endif

          <div class="mt-24">
            <div class="field {{ $errors->has('lomba_id') ? 'invalid' : '' }}">
              <label for="lomba_id">Pilih Lomba <span class="req">*</span></label>
              <select id="lomba_id" name="lomba_id" required @disabled($lomba->isEmpty())>
                <option value="">{{ $lomba->isEmpty() ? 'Belum ada lomba yang dibuka' : 'Pilih lomba' }}</option>
                @foreach ($lomba as $l)
                  <option value="{{ $l->id }}" @selected((string) old('lomba_id') === (string) $l->id) @disabled($l->penuh())>
                    {{ $l->nama_lomba }} ({{ $l->namaKategori() }}, tutup {{ $l->deadline->translatedFormat('j M Y') }}){{ $l->penuh() ? ' - kuota penuh' : '' }}
                  </option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('lomba_id') }}</div>
            </div>
            @php($tim = old('jenis_peserta') === 'tim')
            <div class="field {{ $errors->has('jenis_peserta') ? 'invalid' : '' }}">
              <label>Jenis Peserta <span class="req">*</span></label>
              <div class="tab-jenis" role="radiogroup" aria-label="Jenis peserta" data-jenis-peserta>
                <label class="tab-jenis-opsi {{ $tim ? '' : 'aktif' }}"><input type="radio" name="jenis_peserta" value="tunggal" @checked(! $tim)><span>Peserta tunggal</span></label>
                <label class="tab-jenis-opsi {{ $tim ? 'aktif' : '' }}"><input type="radio" name="jenis_peserta" value="tim" @checked($tim)><span>Tim</span></label>
              </div>
              <div class="error-text">{{ $errors->first('jenis_peserta') }}</div>
            </div>
            <div class="field {{ $errors->has('nama') ? 'invalid' : '' }}">
              <label for="nama"><span data-label-nama>{{ $tim ? 'Nama Ketua / Perwakilan Tim' : 'Nama Peserta' }}</span> <span class="req">*</span></label>
              <input id="nama" name="nama" type="text" maxlength="150" value="{{ old('nama') }}" placeholder="Contoh: Maria Goreti" required autocomplete="name">
              <div class="error-text">{{ $errors->first('nama') }}</div>
            </div>
            <div data-tim @if (! $tim) hidden @endif>
              <div class="field {{ $errors->has('nama_tim') ? 'invalid' : '' }}">
                <label for="nama_tim">Nama Tim <span class="req">*</span></label>
                <input id="nama_tim" name="nama_tim" type="text" maxlength="150" value="{{ old('nama_tim') }}" placeholder="Contoh: Tim Garuda" @required($tim) @disabled(! $tim)>
                <div class="error-text">{{ $errors->first('nama_tim') }}</div>
              </div>
              <div class="field {{ $errors->has('anggota') ? 'invalid' : '' }}">
                <label>Anggota Tim <span class="req">*</span></label>
                <div class="hint">Isi satu per satu, di luar ketua. Kelas setiap anggota boleh berbeda. Maksimal {{ \App\Http\Requests\PendaftaranLombaRequest::MAKS_ANGGOTA }} anggota.</div>
                <div class="anggota-daftar" data-anggota-daftar>
                  @foreach ((array) old('anggota', []) as $i => $a)
                    <div class="anggota-baris" data-anggota-baris>
                      <div>
                        <input type="text" name="anggota[{{ $i }}][nama]" maxlength="150" value="{{ $a['nama'] ?? '' }}" placeholder="Nama anggota" aria-label="Nama anggota" required @disabled(! $tim)>
                        <div class="error-text">{{ $errors->first("anggota.$i.nama") }}</div>
                      </div>
                      <div>
                        <input type="text" name="anggota[{{ $i }}][kelas]" maxlength="20" value="{{ $a['kelas'] ?? '' }}" placeholder="Kelas, mis. VII B" aria-label="Kelas anggota" required @disabled(! $tim)>
                        <div class="error-text">{{ $errors->first("anggota.$i.kelas") }}</div>
                      </div>
                      <button class="btn btn-outline btn-sm" type="button" data-anggota-hapus aria-label="Hapus anggota">Hapus</button>
                    </div>
                  @endforeach
                </div>
                <button class="btn btn-outline btn-sm mt-8" type="button" data-anggota-tambah data-maks="{{ \App\Http\Requests\PendaftaranLombaRequest::MAKS_ANGGOTA }}">+ Tambah Anggota</button>
                <div class="error-text">{{ $errors->first('anggota') }}</div>
                <template data-anggota-templat>
                  <div class="anggota-baris" data-anggota-baris>
                    <div><input type="text" name="anggota[__i__][nama]" maxlength="150" placeholder="Nama anggota" aria-label="Nama anggota" required></div>
                    <div><input type="text" name="anggota[__i__][kelas]" maxlength="20" placeholder="Kelas, mis. VII B" aria-label="Kelas anggota" required></div>
                    <button class="btn btn-outline btn-sm" type="button" data-anggota-hapus aria-label="Hapus anggota">Hapus</button>
                  </div>
                </template>
              </div>
            </div>
            <div class="field {{ $errors->has('asal_instansi') ? 'invalid' : '' }}">
              <label for="asal_instansi">Asal Sekolah <span class="req">*</span></label>
              <input id="asal_instansi" name="asal_instansi" type="text" maxlength="150" value="{{ old('asal_instansi') }}" placeholder="Contoh: SMP Negeri 5 Kota Kupang" required>
              <div class="error-text">{{ $errors->first('asal_instansi') }}</div>
            </div>
            <div class="field {{ $errors->has('kelas') ? 'invalid' : '' }}">
              <label for="kelas"><span data-label-kelas>{{ $tim ? 'Kelas Ketua' : 'Kelas' }}</span> <span class="req">*</span></label>
              <input id="kelas" name="kelas" type="text" maxlength="20" value="{{ old('kelas') }}" placeholder="Contoh: VIII A" required>
              <div class="error-text">{{ $errors->first('kelas') }}</div>
            </div>
            <div class="field {{ $errors->has('no_hp') ? 'invalid' : '' }}">
              <label for="no_hp">Nomor WhatsApp <span class="req">*</span></label>
              <input id="no_hp" name="no_hp" type="tel" inputmode="tel" maxlength="20" value="{{ old('no_hp') }}" placeholder="08xx xxxx xxxx" required autocomplete="tel">
              <div class="hint">Hanya dilihat panitia.{{ config('smpn5.karya_lomba') ? ' 4 digit terakhirnya dipakai untuk unggah ulang bila diminta revisi.' : '' }}</div>
              <div class="error-text">{{ $errors->first('no_hp') }}</div>
            </div>
            @if (config('smpn5.karya_lomba'))
            <div class="field {{ $errors->has('judul_karya') ? 'invalid' : '' }}">
              <label for="judul_karya">Judul Karya <span class="req">*</span></label>
              <input id="judul_karya" name="judul_karya" type="text" maxlength="200" value="{{ old('judul_karya') }}" placeholder="Contoh: Literasi di Sekolah Kami" required>
              <div class="error-text">{{ $errors->first('judul_karya') }}</div>
            </div>
            <div class="field {{ $errors->has('berkas') ? 'invalid' : '' }}">
              <label for="berkas">Berkas Karya <span class="req">*</span></label>
              <input id="berkas" name="berkas" type="file" accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="hint">PDF, JPG, atau PNG, maksimal 5 MB. Hanya panitia yang dapat membuka berkas ini.</div>
              <div class="error-text">{{ $errors->first('berkas') }}</div>
            </div>
            <div class="field {{ $errors->has('setuju') ? 'invalid' : '' }}">
              <div class="check">
                <input id="setuju" name="setuju" type="checkbox" value="1" @checked(old('setuju')) required>
                <label for="setuju">Saya menyatakan karya ini milik saya dan data yang diisi benar.</label>
              </div>
              <div class="error-text">{{ $errors->first('setuju') }}</div>
            </div>
            @endif
            <div class="field {{ $errors->has('setuju_data') ? 'invalid' : '' }}">
              <div class="check">
                <input id="setuju_data" name="setuju_data" type="checkbox" value="1" @checked(old('setuju_data')) required>
                <label for="setuju_data">Saya setuju data pribadi saya hanya digunakan untuk keperluan layanan ini, sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.</label>
              </div>
              <div class="error-text">{{ $errors->first('setuju_data') }}</div>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit" @disabled($lomba->isEmpty())>Kirim Pendaftaran</button>
            <a class="btn btn-text" href="{{ route('beranda') }}">Batal</a>
          </div>
          <p class="form-note">Setelah dikirim, Anda akan menerima kode untuk mengecek status{{ config('smpn5.karya_lomba') ? ' dan mengunggah ulang berkas bila diminta revisi' : '' }}.</p>
        </form>

        <aside class="stack-24">
          <div class="card">
            <h3>Lomba Dibuka</h3>
            @forelse ($lomba as $l)
              <div class="mt-16">
                <strong class="small">{{ $l->nama_lomba }}</strong>
                <div class="tiny muted">{{ $l->namaKategori() }} &bull; tutup {{ $l->deadline->translatedFormat('j F Y') }}@if ($l->kuota) &bull; sisa {{ max(0, $l->kuota - $l->jumlahPendaftar()) }} dari {{ $l->kuota }} kuota @endif</div>
                @if ($l->deskripsi)<p class="tiny muted mt-8">{{ $l->deskripsi }}</p>@endif
              </div>
            @empty
              <p class="small muted mt-8">Belum ada lomba yang dibuka.</p>
            @endforelse
          </div>
          <div class="card">
            <h3>Alur Pendaftaran</h3>
            <div class="stepper mt-16">
              <div class="step active"><span class="step-num">1</span><div><strong>{{ config('smpn5.karya_lomba') ? 'Isi data dan unggah karya' : 'Isi data pendaftaran' }}</strong><span>{{ config('smpn5.karya_lomba') ? 'PDF, JPG, atau PNG maks. 5 MB.' : 'Nama, sekolah, kelas, dan WhatsApp.' }}</span></div></div>
              <div class="step"><span class="step-num">2</span><div><strong>Verifikasi panitia</strong><span>Status: Diterima{{ config('smpn5.karya_lomba') ? ', Revisi,' : '' }} atau Ditolak.</span></div></div>
              <div class="step"><span class="step-num">3</span><div><strong>Cek status</strong><span>Gunakan kode pendaftaran.</span></div></div>
            </div>
          </div>
          <div class="card">
            <h3>Ketentuan</h3>
            <ul class="small muted mt-8" style="padding-left:18px">
              <li>Peserta boleh berasal dari sekolah lain.</li>
              @if (config('smpn5.karya_lomba'))<li>Berkas yang tidak sesuai akan diminta revisi lewat halaman Cek Status.</li>@endif
              <li>Keputusan panitia bersifat final.</li>
            </ul>
          </div>
        </aside>
      </div>
    </section>
  </main>
@endsection
