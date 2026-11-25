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
        <form class="card" method="POST" action="{{ route('reservasi.store') }}" data-ketersediaan-url="{{ route('reservasi.ketersediaan') }}">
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
            <div class="field {{ $errors->has('email') ? 'invalid' : '' }}">
              <label for="email">Email <span class="req">*</span></label>
              <input id="email" name="email" type="email" inputmode="email" maxlength="150" value="{{ old('email') }}" placeholder="nama@contoh.com" required autocomplete="email">
              <div class="hint">Pengingat pengembalian dikirim ke email ini 3 hari sebelum jatuh tempo. Hanya dilihat admin.</div>
              <div class="error-text">{{ $errors->first('email') }}</div>
            </div>
          </div>

          <h2 style="font-size:20px" class="mt-32">Yang Dipinjam</h2>
          <p class="small muted mt-8">Pilih sampai {{ $maksItem }} sarana atau barang. Kosongkan baris yang tidak dipakai.</p>
          @if ($errors->has('item') || $errors->has('item.*'))
            <div class="note-box note-danger" role="alert">{{ $errors->first('item') ?: collect($errors->get('item.*'))->flatten()->first() }}</div>
          @endif
          <div class="mt-16">
            @for ($i = 0; $i < $maksItem; $i++)
              <div class="grid-2-sm" style="grid-template-columns:minmax(0,1fr) 110px;align-items:end">
                <div class="field {{ $errors->has("item.$i.sarana_id") ? 'invalid' : '' }}">
                  <label for="item_{{ $i }}">{{ $i === 0 ? 'Sarana / Barang 1 *' : 'Sarana / Barang '.($i + 1) }}</label>
                  <select id="item_{{ $i }}" name="item[{{ $i }}][sarana_id]" @required($i === 0) @disabled($sarana->isEmpty())>
                    <option value="">{{ $sarana->isEmpty() ? 'Belum ada sarana atau barang yang bisa dipinjam' : ($i === 0 ? 'Pilih sarana / barang' : '(kosong)') }}</option>
                    @foreach ($sarana as $kat => $daftar)
                      <optgroup label="{{ $kat === 'ruang' ? 'Ruang / Tempat' : 'Barang' }}">
                        @foreach ($daftar as $s)
                          @php($dasar = $s->nama_sarana.($s->kategori === 'ruang' && $s->kapasitas ? ' (kapasitas '.$s->kapasitas.' orang)' : ''))
                          <option value="{{ $s->id }}" data-dasar="{{ $dasar }}" data-kat="{{ $s->kategori }}" data-stok="{{ $s->jumlah }}" data-butuh-jam="{{ $s->wajib_jam ? 1 : 0 }}" @selected((string) old("item.$i.sarana_id") === (string) $s->id)>{{ $dasar }}{{ $s->kategori === 'ruang' ? '' : ' (stok '.$s->jumlah.')' }}</option>
                        @endforeach
                      </optgroup>
                    @endforeach
                  </select>
                  <div class="hint" data-sisa-info aria-live="polite"></div>
                  <div class="error-text">{{ $errors->first("item.$i.sarana_id") }}</div>
                </div>
                <div class="field {{ $errors->has("item.$i.jumlah") ? 'invalid' : '' }}">
                  <label for="jumlah_{{ $i }}">Jumlah</label>
                  <input id="jumlah_{{ $i }}" name="item[{{ $i }}][jumlah]" type="number" min="1" value="{{ old("item.$i.jumlah", 1) }}" data-jumlah>
                  <div class="error-text">{{ $errors->first("item.$i.jumlah") }}</div>
                </div>
              </div>
            @endfor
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
            <div class="grid-2-sm">
              <div class="field {{ $errors->has('jam_mulai') ? 'invalid' : '' }}">
                <label for="jam_mulai">Jam Mulai <span class="req" data-wajib-jam hidden>*</span></label>
                <input id="jam_mulai" name="jam_mulai" type="time" value="{{ old('jam_mulai') }}">
                <div class="error-text">{{ $errors->first('jam_mulai') }}</div>
              </div>
              <div class="field {{ $errors->has('jam_selesai') ? 'invalid' : '' }}">
                <label for="jam_selesai">Jam Selesai <span class="req" data-wajib-jam hidden>*</span></label>
                <input id="jam_selesai" name="jam_selesai" type="time" value="{{ old('jam_selesai') }}">
                <div class="error-text">{{ $errors->first('jam_selesai') }}</div>
              </div>
            </div>
            <p class="hint" data-hint-jam>Jam boleh dikosongkan. Wajib diisi bila Anda memilih ruang yang mengharuskan jam pemakaian.</p>
            <div class="field {{ $errors->has('keperluan') ? 'invalid' : '' }}">
              <label for="keperluan">Keperluan <span class="req">*</span></label>
              <textarea id="keperluan" name="keperluan" maxlength="300" placeholder="Jelaskan kegiatan yang akan menggunakan sarana atau barang ini" required data-counter="hitungReservasi">{{ old('keperluan') }}</textarea>
              <div class="spread"><div class="hint">Tercetak di surat peminjaman. Maksimal 300 karakter.</div><div class="hint" id="hitungReservasi">0/300</div></div>
              <div class="error-text">{{ $errors->first('keperluan') }}</div>
            </div>
            <div class="field {{ $errors->has('setuju') ? 'invalid' : '' }}">
              <div class="check">
                <input id="setuju" name="setuju" type="checkbox" value="1" @checked(old('setuju')) required>
                <label for="setuju">Saya memahami pengajuan baru berlaku setelah disetujui admin, dan stok barang yang tampil sudah memperhitungkan pengajuan yang disetujui. Jadwal ruang dicek oleh operator.</label>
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
            <button class="btn btn-primary" type="submit" @disabled($sarana->isEmpty())>Kirim Pengajuan</button>
            <a class="btn btn-text" href="{{ route('beranda') }}">Batal</a>
          </div>
          <p class="form-note">Setelah dikirim, Anda mendapat kode untuk mengecek status dan surat peminjaman untuk dicetak.</p>
        </form>

        <aside class="stack-24">
          <div class="card">
            <h3>Alur Peminjaman</h3>
            <div class="stepper mt-16">
              <div class="step active"><span class="step-num">1</span><div><strong>Isi form peminjaman</strong><span>Pilih sarana/barang dan tanggal.</span></div></div>
              <div class="step"><span class="step-num">2</span><div><strong>Cetak surat dan minta paraf</strong><span>Surat terisi otomatis dengan kode Anda.</span></div></div>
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
