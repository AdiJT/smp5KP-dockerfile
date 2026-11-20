@extends('layouts.publik')

@section('title', 'Ajukan Kunjungan')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Layanan</span><span>/</span><span>Kunjungan Tamu</span></div>
        <h1>Ajukan Kunjungan</h1>
        <p class="lead">Isi formulir berikut untuk mengajukan jadwal kunjungan ke sekolah. Tidak perlu membuat akun.</p>
      </div>
    </section>

    <section class="section">
      <div class="container split-form">
        <form class="card" method="POST" action="{{ route('kunjungan.store') }}" enctype="multipart/form-data">
          @csrf
          @include('partials.honeypot')
          <h2 style="font-size:20px">Data Pengunjung</h2>
          <p class="small muted mt-8">Field bertanda <span class="req">*</span> wajib diisi.</p>

          @if ($errors->any())
            <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="mt-24">
            <div class="field {{ $errors->has('nama') ? 'invalid' : '' }}">
              <label for="nama">Nama Lengkap <span class="req">*</span></label>
              <input id="nama" name="nama" type="text" maxlength="150" value="{{ old('nama') }}" placeholder="Contoh: Yohanes Tefa" required autocomplete="name">
              <div class="error-text">{{ $errors->first('nama') }}</div>
            </div>
            <div class="field {{ $errors->has('instansi') ? 'invalid' : '' }}">
              <label for="instansi">Instansi / Asal <span class="req">*</span></label>
              <input id="instansi" name="instansi" type="text" maxlength="150" value="{{ old('instansi') }}" placeholder="Contoh: Dinas Pendidikan Kota Kupang" required autocomplete="organization">
              <div class="error-text">{{ $errors->first('instansi') }}</div>
            </div>
            <div class="field {{ $errors->has('jenis_kunjungan') ? 'invalid' : '' }}">
              <label for="jenis_kunjungan">Jenis Kunjungan <span class="req">*</span></label>
              <select id="jenis_kunjungan" name="jenis_kunjungan" required>
                <option value="">Pilih jenis kunjungan</option>
                @foreach (\App\Models\Kunjungan::JENIS as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(old('jenis_kunjungan') === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('jenis_kunjungan') }}</div>
            </div>
            <div class="field {{ $errors->has('no_hp') ? 'invalid' : '' }}">
              <label for="no_hp">Nomor WhatsApp <span class="req">*</span></label>
              <input id="no_hp" name="no_hp" type="tel" inputmode="tel" maxlength="20" value="{{ old('no_hp') }}" placeholder="08xx xxxx xxxx" required autocomplete="tel">
              <div class="hint">Hanya dilihat admin, untuk konfirmasi jadwal.</div>
              <div class="error-text">{{ $errors->first('no_hp') }}</div>
            </div>
            <div class="field {{ $errors->has('tanggal') ? 'invalid' : '' }}">
              <label for="tanggal">Tanggal Kunjungan <span class="req">*</span></label>
              <input id="tanggal" name="tanggal" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('tanggal') }}" required>
              <div class="hint">Paling cepat besok. Jadwal final ditentukan admin.</div>
              <div class="error-text">{{ $errors->first('tanggal') }}</div>
            </div>
            <div class="field {{ $errors->has('keperluan') ? 'invalid' : '' }}">
              <label for="keperluan">Keperluan <span class="req">*</span></label>
              <textarea id="keperluan" name="keperluan" maxlength="300" placeholder="Jelaskan tujuan kunjungan Anda" required data-counter="hitungKeperluan">{{ old('keperluan') }}</textarea>
              <div class="spread"><div class="hint">Maksimal 300 karakter.</div><div class="hint" id="hitungKeperluan">0/300</div></div>
              <div class="error-text">{{ $errors->first('keperluan') }}</div>
            </div>
            <div class="field {{ $errors->has('surat') ? 'invalid' : '' }}">
              <label for="surat">Foto / Scan Surat Resmi <span class="tiny muted">(opsional)</span></label>
              <input id="surat" name="surat" type="file" accept=".pdf,.jpg,.jpeg,.png">
              <div class="hint">PDF, JPG, atau PNG, maksimal 5 MB. Hanya dilihat admin, membantu mempercepat verifikasi.</div>
              <div class="error-text">{{ $errors->first('surat') }}</div>
            </div>
            <div class="note-box note-warning" style="margin:0 0 16px">{{ \App\Models\Kunjungan::PENGINGAT_SURAT }}</div>
            <div class="field {{ $errors->has('setuju') ? 'invalid' : '' }}">
              <div class="check">
                <input id="setuju" name="setuju" type="checkbox" value="1" @checked(old('setuju')) required>
                <label for="setuju">Saya menyatakan data yang diisi benar.</label>
              </div>
              <div class="error-text">{{ $errors->first('setuju') }}</div>
            </div>
            <div class="field {{ $errors->has('setuju_data') ? 'invalid' : '' }}">
              <div class="check">
                <input id="setuju_data" name="setuju_data" type="checkbox" value="1" @checked(old('setuju_data')) required>
                <label for="setuju_data">Saya setuju data pribadi saya hanya digunakan untuk keperluan layanan ini, sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.</label>
              </div>
              <div class="error-text">{{ $errors->first('setuju_data') }}</div>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Kirim Pengajuan</button>
            <a class="btn btn-text" href="{{ route('beranda') }}">Batal</a>
          </div>
          <p class="form-note">Setelah dikirim, Anda akan menerima kode unik untuk mengecek status pengajuan.</p>
        </form>

        <aside class="stack-24">
          <div class="card">
            <h3>Alur Pengajuan</h3>
            <div class="stepper mt-16">
              <div class="step active"><span class="step-num">1</span><div><strong>Isi formulir</strong><span>Lengkapi data kunjungan.</span></div></div>
              <div class="step"><span class="step-num">2</span><div><strong>Verifikasi admin</strong><span>Maksimal 1&times;24 jam kerja.</span></div></div>
              <div class="step"><span class="step-num">3</span><div><strong>Cek status</strong><span>Gunakan kode pengajuan.</span></div></div>
            </div>
          </div>
          <div class="card">
            <h3>Jam Layanan</h3>
            <p class="small mt-8">Senin&ndash;Jumat, 08.00&ndash;14.00 WITA</p>
            <p class="small muted">Sabtu&ndash;Minggu dan hari libur nasional tutup.</p>
          </div>
          @if ($profil->email || $profil->telepon)
            <div class="card">
              <h3>Butuh bantuan?</h3>
              @if ($profil->telepon)<p class="small mt-8">Telepon: {{ $profil->telepon }}</p>@endif
              @if ($profil->email)<p class="small mt-8">Email: {{ $profil->email }}</p>@endif
            </div>
          @endif
        </aside>
      </div>
    </section>
  </main>
@endsection
