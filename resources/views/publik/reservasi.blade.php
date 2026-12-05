@extends('layouts.publik')

@section('title', 'Reservasi Sarana')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Layanan</span><span>/</span><span>Peminjaman Sarana &amp; Barang</span></div>
        <h1>Peminjaman Sarana &amp; Barang</h1>
        <p class="lead">Ajukan peminjaman ruang atau barang sekolah, lalu cetak surat peminjaman yang terisi otomatis. @if (config('smpn5.kalender_reservasi'))Periksa <a class="card-link" style="display:inline" href="#kalender">Kalender Pemakaian Sarana</a> terlebih dahulu agar jadwal tidak bentrok.@endif</p>
      </div>
    </section>

    <section class="section">
      <div class="container split-form">
        <form class="card" method="POST" action="{{ route('reservasi.store') }}" data-ketersediaan-url="{{ route('reservasi.ketersediaan') }}" data-jadwal-url="{{ route('reservasi.jadwal-ruang') }}">
          @csrf
          @include('partials.honeypot')
          <h2 style="font-size:20px">Data Peminjam</h2>
          <p class="small muted mt-8">Field bertanda <span class="req">*</span> wajib diisi. Setelah dikirim, Anda mendapat surat peminjaman yang bisa dicetak untuk dimintakan paraf.</p>

          @if ($errors->any())
            <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="mt-24">
            <div class="field {{ $errors->has('nama') ? 'invalid' : '' }}">
              <label for="nama">Nama Lengkap <span class="req">*</span></label>
              <input id="nama" name="nama" type="text" maxlength="150" value="{{ old('nama') }}" placeholder="Contoh: Paulus Neno" required autocomplete="name">
              <div class="error-text">{{ $errors->first('nama') }}</div>
            </div>
            <fieldset class="field {{ $errors->has('asal_peminjam') ? 'invalid' : '' }}" style="border:0;padding:0;margin-inline:0">
              <legend class="small"><strong>Asal Peminjam <span class="req">*</span></strong></legend>
              @foreach (\App\Models\ReservasiSarana::ASAL as $nilai => $label)
                <div class="check mt-8">
                  <input id="asal_{{ $nilai }}" name="asal_peminjam" type="radio" value="{{ $nilai }}" @checked(old('asal_peminjam') === $nilai) required>
                  <label for="asal_{{ $nilai }}">{{ $label }}</label>
                </div>
              @endforeach
              <div class="error-text">{{ $errors->first('asal_peminjam') }}</div>
            </fieldset>
            <div class="field {{ $errors->has('jabatan') ? 'invalid' : '' }}">
              <label for="jabatan">Jabatan <span class="req">*</span></label>
              <input id="jabatan" name="jabatan" type="text" maxlength="100" value="{{ old('jabatan') }}" placeholder="Contoh: Ketua Komite / Guru / Ketua OSIS" required>
              <div class="error-text">{{ $errors->first('jabatan') }}</div>
            </div>
            <div class="field {{ $errors->has('unit') ? 'invalid' : '' }}">
              <label for="unit">Instansi / Unit</label>
              <input id="unit" name="unit" type="text" maxlength="150" value="{{ old('unit') }}" placeholder="Contoh: Komite Sekolah">
              <div class="hint">{{ config('smpn5.kalender_reservasi') ? 'Tampil di kalender publik jika disetujui. Nama Anda tidak ditampilkan.' : 'Hanya dilihat pengelola.' }}</div>
              <div class="error-text">{{ $errors->first('unit') }}</div>
            </div>
            <div class="field {{ $errors->has('no_hp') ? 'invalid' : '' }}">
              <label for="no_hp">Nomor WhatsApp <span class="req">*</span></label>
              <input id="no_hp" name="no_hp" type="tel" inputmode="tel" maxlength="20" value="{{ old('no_hp') }}" placeholder="08xx xxxx xxxx" required autocomplete="tel">
              <div class="hint">Hanya dilihat admin. 4 digit terakhirnya dipakai untuk membuka kembali surat peminjaman lewat Cek Status.</div>
              <div class="error-text">{{ $errors->first('no_hp') }}</div>
            </div>
          </div>

          <h2 style="font-size:20px" class="mt-32">Yang Dipinjam</h2>
          @php($jenisAwal = old('jenis', 'barang'))
          <div class="tab-jenis" role="radiogroup" aria-label="Jenis peminjaman">
            <label class="tab-jenis-opsi"><input type="radio" name="jenis" value="barang" @checked($jenisAwal === 'barang')><span>Barang</span></label>
            <label class="tab-jenis-opsi"><input type="radio" name="jenis" value="sarana" @checked($jenisAwal === 'sarana')><span>Sarana (ruang / tempat)</span></label>
          </div>
          @if ($errors->has('jenis') || $errors->has('item') || $errors->has('item.*') || $errors->has('jumlah.*'))
            <div class="note-box note-danger" role="alert">{{ $errors->first('jenis') ?: ($errors->first('item') ?: collect($errors->get('item.*'))->merge($errors->get('jumlah.*'))->flatten()->first()) }}</div>
          @endif

          <div data-panel="barang" @if ($jenisAwal !== 'barang') hidden @endif>
            <p class="small muted mt-16">Isi jumlah pada barang yang dibutuhkan (maksimal {{ $maksItem }} jenis barang). Angka "tersisa" mengikuti tanggal yang Anda pilih di bawah.</p>
            @if ($barang->isEmpty())
              <p class="small muted mt-16">Belum ada barang yang bisa dipinjam.</p>
            @else
              <div class="katalog mt-16">
                @foreach ($barang as $b)
                  <div class="kartu-barang" data-kartu data-stok="{{ $b->jumlah }}">
                    <div class="kartu-judul">{{ $b->nama_sarana }}</div>
                    @if ($b->kode_barang)<div class="tiny muted">Kode {{ $b->kode_barang }}</div>@endif
                    @if ($b->spesifikasi)<p class="small muted">{{ $b->spesifikasi }}</p>@endif
                    <div class="kartu-stok small" data-info aria-live="polite">Stok {{ $b->jumlah }}</div>
                    <div class="stepper-jumlah">
                      <button class="btn btn-outline btn-sm" type="button" data-kurang aria-label="Kurangi {{ $b->nama_sarana }}">&minus;</button>
                      <input type="number" min="0" max="{{ $b->jumlah }}" step="1" name="jumlah[{{ $b->id }}]" value="{{ old('jumlah.'.$b->id, 0) }}" data-jml aria-label="Jumlah {{ $b->nama_sarana }}">
                      <button class="btn btn-outline btn-sm" type="button" data-tambah aria-label="Tambah {{ $b->nama_sarana }}">+</button>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>

          <div data-panel="sarana" @if ($jenisAwal !== 'sarana') hidden @endif>
            <p class="small muted mt-16">Pilih satu ruang atau tempat dan isi jam pemakaian. Waktu yang sudah dipinjam (pengajuan yang disetujui) tertera pada setiap ruang; memilih waktu itu langsung ditolak.</p>
            @if ($ruang->isEmpty())
              <p class="small muted mt-16">Belum ada sarana yang bisa dipinjam.</p>
            @else
              <div class="katalog mt-16">
                @foreach ($ruang as $r)
                  <label class="kartu-barang kartu-ruang">
                    <input type="radio" name="ruang_id" value="{{ $r->id }}" data-slot="{{ json_encode($jadwalRuang[$r->id] ?? []) }}" @checked((string) old('ruang_id') === (string) $r->id)>
                    <span class="kartu-judul">{{ $r->nama_sarana }}</span>
                    @if ($r->kapasitas)<span class="small muted">Kapasitas {{ $r->kapasitas }} orang</span>@endif
                    @if ($r->spesifikasi)<span class="small muted">{{ $r->spesifikasi }}</span>@endif
                    <span class="jadwal-ruang small" data-jadwal-ruang>
                      @php($slot = $jadwalRuang[$r->id] ?? [])
                      <strong>Waktu tidak tersedia:</strong>
                      <ul data-jadwal-daftar>@forelse ($slot as $j)<li>{{ $j['label'] }}</li>@empty<li class="muted">Belum ada jadwal terpakai.</li>@endforelse</ul>
                    </span>
                  </label>
                @endforeach
              </div>
            @endif
          </div>

          <h2 style="font-size:20px" class="mt-32">Waktu Peminjaman</h2>
          <div class="mt-16">
            <div class="grid-2-sm">
              <div class="field {{ $errors->has('tanggal') ? 'invalid' : '' }}">
                <label for="tanggal">Tanggal Pinjam <span class="req">*</span></label>
                <input id="tanggal" name="tanggal" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('tanggal') }}" required>
                <div class="error-text">{{ $errors->first('tanggal') }}</div>
              </div>
              <div class="field {{ $errors->has('tanggal_kembali') ? 'invalid' : '' }}">
                <label for="tanggal_kembali">Tanggal Pengembalian <span class="req">*</span></label>
                <input id="tanggal_kembali" name="tanggal_kembali" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('tanggal_kembali') }}" required>
                <div class="hint">Lama pinjam maksimal {{ $maksHari['alat'] }} hari untuk barang dan {{ $maksHari['ruang'] }} hari untuk ruang.</div>
                <div class="error-text">{{ $errors->first('tanggal_kembali') }}</div>
              </div>
            </div>
            <div class="error-text" role="alert" data-bentrok hidden></div>
            <div class="grid-2-sm" data-jam @if ($jenisAwal !== 'sarana') hidden @endif>
              <div class="field {{ $errors->has('jam_mulai') ? 'invalid' : '' }}">
                <label for="jam_mulai">Jam Mulai <span class="req">*</span></label>
                <input id="jam_mulai" name="jam_mulai" type="time" value="{{ old('jam_mulai') }}" @required($jenisAwal === 'sarana')>
                <div class="error-text">{{ $errors->first('jam_mulai') }}</div>
              </div>
              <div class="field {{ $errors->has('jam_selesai') ? 'invalid' : '' }}">
                <label for="jam_selesai">Jam Selesai <span class="req">*</span></label>
                <input id="jam_selesai" name="jam_selesai" type="time" value="{{ old('jam_selesai') }}" @required($jenisAwal === 'sarana')>
                <div class="error-text">{{ $errors->first('jam_selesai') }}</div>
              </div>
            </div>
            <div class="field {{ $errors->has('keperluan') ? 'invalid' : '' }}">
              <label for="keperluan">Keperluan <span class="req">*</span></label>
              <textarea id="keperluan" name="keperluan" maxlength="300" placeholder="Jelaskan kegiatan yang akan menggunakan sarana atau barang ini" required data-counter="hitungReservasi">{{ old('keperluan') }}</textarea>
              <div class="spread"><div class="hint">Tercetak di surat peminjaman. Maksimal 300 karakter.</div><div class="hint" id="hitungReservasi">0/300</div></div>
              <div class="error-text">{{ $errors->first('keperluan') }}</div>
            </div>
            <div class="field {{ $errors->has('setuju') ? 'invalid' : '' }}">
              <div class="check">
                <input id="setuju" name="setuju" type="checkbox" value="1" @checked(old('setuju')) required>
                <label for="setuju">Saya memahami pengajuan baru berlaku setelah disetujui admin, dan stok barang yang tampil sudah memperhitungkan pengajuan yang disetujui. Jadwal ruang yang bentrok dengan pengajuan yang disetujui ditolak otomatis.</label>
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
            <button class="btn btn-primary" type="submit" @disabled($barang->isEmpty() && $ruang->isEmpty())>Kirim Pengajuan</button>
            <a class="btn btn-text" href="{{ route('beranda') }}">Batal</a>
          </div>
          <p class="form-note">Setelah dikirim, Anda mendapat kode untuk mengecek status dan surat peminjaman untuk dicetak.</p>
        </form>

        <aside class="stack-24">
          <div class="card">
            <h3>Alur Peminjaman</h3>
            <div class="stepper mt-16">
              <div class="step active"><span class="step-num">1</span><div><strong>Isi form peminjaman</strong><span>Pilih sarana/barang dan tanggal.</span></div></div>
              <div class="step"><span class="step-num">2</span><div><strong>Cetak surat dan minta paraf</strong><span>Surat terisi otomatis dengan kode Anda. Paraf dikonfirmasi pengelola paling lambat H+1 dari tanggal pinjam, jika tidak peminjaman batal otomatis.</span></div></div>
              <div class="step"><span class="step-num">3</span><div><strong>Verifikasi admin</strong><span>Cek status: disetujui atau ditolak.</span></div></div>
            </div>
          </div>
          <div class="card">
            <h3>Jam Layanan</h3>
            <p class="small mt-8">Senin&ndash;Jumat, 08.00&ndash;14.00 WITA</p>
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

    @if (config('smpn5.kalender_reservasi'))
    <section class="section" id="kalender" style="background:var(--surface);border-block:1px solid var(--border)">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Jadwal Terpakai</div>
            <h2 class="mt-8">Kalender Pemakaian Sarana</h2>
            <p class="small muted mt-8">Hanya menampilkan reservasi yang sudah disetujui admin. Periksa kalender ini sebelum mengajukan.</p>
          </div>
        </div>
        @if ($kalender->isEmpty())
          <p class="small muted">Belum ada jadwal pemakaian sarana yang disetujui.</p>
        @else
          <div class="grid grid-2">
            @foreach ($kalender as $r)
              <div class="agenda-item">
                <div class="date-block"><strong>{{ $r->tanggal->format('j') }}</strong><span>{{ $r->tanggal->translatedFormat('M') }}</span></div>
                <div>
                  <h3>{{ $r->namaSarana() }}</h3>
                  <div class="row mt-8"><span class="badge badge-info">Terpakai</span><span class="tiny muted">{{ $r->tanggal->translatedFormat('l') }}, {{ $r->waktu() }}@if ($r->unit) &bull; {{ $r->unit }}@endif</span></div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>
    @endif
  </main>
@endsection
