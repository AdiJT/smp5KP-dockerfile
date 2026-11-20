@extends('layouts.publik')

@section('title', 'Pendaftaran Kegiatan Sekolah')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Layanan</span><span>/</span><span>Pendaftaran Kegiatan</span></div>
        <h1>Pendaftaran Kegiatan Sekolah</h1>
        <p class="lead">Ikuti kegiatan sekolah yang terbuka untuk siswa, orang tua, atau masyarakat. Kuota dihitung dari peserta yang dikonfirmasi admin.</p>
      </div>
    </section>

    <section class="section">
      <div class="container agenda-layout">
        <div class="card" style="padding:0">
          <div class="panel-head"><h2>Kegiatan Mendatang</h2></div>

          @forelse ($kegiatan as $k)
            @php($persen = $k->kuota ? min(100, round($k->terisi / $k->kuota * 100)) : 100)
            <div class="event-card">
              <div class="date-block"><strong>{{ $k->tanggal->format('j') }}</strong><span>{{ $k->tanggal->translatedFormat('M') }}</span></div>
              <div>
                <h3>{{ $k->nama_kegiatan }}</h3>
                <div class="meta">{{ $k->lokasi }}@if ($k->waktu()) &bull; {{ $k->waktu() }}@endif</div>
                @if ($k->deskripsi)<p class="tiny muted mt-8">{{ $k->deskripsi }}</p>@endif
                <div class="row mt-8">
                  @if ($k->penuh())<span class="badge badge-danger">Kuota penuh</span>@else<span class="badge badge-success">Terbuka</span>@endif
                </div>
              </div>
              <div class="quota">
                <div class="spread tiny"><span>Kuota</span><strong>{{ $k->terisi }}/{{ $k->kuota }}</strong></div>
                <div class="progress mt-8"><span style="width:{{ $persen }}%"></span></div>
                @if ($k->penuh())
                  <button class="btn btn-outline btn-sm btn-block mt-8" type="button" disabled>Kuota penuh</button>
                @else
                  <a class="btn btn-outline btn-sm btn-block mt-8" href="{{ route('kegiatan.index', ['kegiatan' => $k->id]) }}#formulir">Daftar</a>
                @endif
              </div>
            </div>
          @empty
            <p class="small muted" style="padding:20px">Belum ada kegiatan yang dibuka. Silakan cek kembali nanti.</p>
          @endforelse
        </div>

        @php($bisaDipilih = $kegiatan->reject->penuh())
        <form class="card" id="formulir" method="POST" action="{{ route('kegiatan.store') }}">
          @csrf
          @include('partials.honeypot')
          <h2 style="font-size:20px">Formulir Pendaftaran</h2>
          <p class="small muted mt-8">Field bertanda <span class="req">*</span> wajib diisi.</p>

          @if ($errors->any())
            <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="mt-24">
            <div class="field {{ $errors->has('kegiatan_id') ? 'invalid' : '' }}">
              <label for="kegiatan_id">Kegiatan <span class="req">*</span></label>
              <select id="kegiatan_id" name="kegiatan_id" required @disabled($bisaDipilih->isEmpty())>
                <option value="">{{ $bisaDipilih->isEmpty() ? 'Tidak ada kegiatan yang dibuka' : 'Pilih kegiatan' }}</option>
                @foreach ($bisaDipilih as $k)
                  <option value="{{ $k->id }}" @selected((string) old('kegiatan_id', request('kegiatan')) === (string) $k->id)>{{ $k->nama_kegiatan }} ({{ $k->tanggal->translatedFormat('j M Y') }})</option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('kegiatan_id') }}</div>
            </div>
            <div class="field {{ $errors->has('nama') ? 'invalid' : '' }}">
              <label for="nama">Nama Peserta <span class="req">*</span></label>
              <input id="nama" name="nama" type="text" maxlength="150" value="{{ old('nama') }}" placeholder="Contoh: Maria Goreti" required autocomplete="name">
              <div class="error-text">{{ $errors->first('nama') }}</div>
            </div>
            <div class="field {{ $errors->has('asal_instansi') ? 'invalid' : '' }}">
              <label for="asal_instansi">Instansi / Keterangan</label>
              <input id="asal_instansi" name="asal_instansi" type="text" maxlength="150" value="{{ old('asal_instansi') }}" placeholder="Contoh: Orang tua siswa kelas IX A">
              <div class="error-text">{{ $errors->first('asal_instansi') }}</div>
            </div>
            <div class="field {{ $errors->has('no_hp') ? 'invalid' : '' }}">
              <label for="no_hp">Nomor WhatsApp <span class="req">*</span></label>
              <input id="no_hp" name="no_hp" type="tel" inputmode="tel" maxlength="20" value="{{ old('no_hp') }}" placeholder="08xx xxxx xxxx" required autocomplete="tel">
              <div class="hint">Hanya dilihat admin.</div>
              <div class="error-text">{{ $errors->first('no_hp') }}</div>
            </div>
            <div class="field {{ $errors->has('setuju') ? 'invalid' : '' }}">
              <div class="check">
                <input id="setuju" name="setuju" type="checkbox" value="1" @checked(old('setuju')) required>
                <label for="setuju">Saya memahami pendaftaran dikonfirmasi admin dan kuota dapat berubah.</label>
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
            <button class="btn btn-primary" type="submit" @disabled($bisaDipilih->isEmpty())>Kirim Pendaftaran</button>
            <a class="btn btn-text" href="{{ route('beranda') }}">Batal</a>
          </div>
          <p class="form-note">Setelah dikirim, Anda akan menerima kode untuk mengecek status pendaftaran.</p>
        </form>
      </div>
    </section>
  </main>
@endsection
