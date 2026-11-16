@extends('layouts.publik')

@section('title', 'Pendaftaran Kegiatan Sekolah')

@section('demo', '1')

@section('content')
  <main>
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Layanan</span><span>/</span><span>Pendaftaran Kegiatan</span></div>
        <h1>Pendaftaran Kegiatan Sekolah</h1>
        <p class="lead">Ikuti kegiatan sekolah yang terbuka untuk siswa, orang tua, atau masyarakat. Jadwal pemakaian sarana ada di <a class="card-link" style="display:inline" href="{{ route('reservasi.index') }}#kalender">Kalender Pemakaian Sarana</a>. Kuota dihitung dari peserta yang dikonfirmasi admin.</p>
      </div>
    </section>

    <section class="section">
      <div class="container agenda-layout">
        <div class="card" style="padding:0">
          <div class="panel-head">
            <h2>Kegiatan Mendatang</h2>
            <span class="badge badge-neutral">November&ndash;Desember 2026</span>
          </div>

          <div class="event-card">
            <div class="date-block"><strong>25</strong><span>Nov</span></div>
            <div>
              <h3>Peringatan Hari Guru</h3>
              <div class="meta">Aula Serbaguna &bull; 08.00&ndash;12.00 WITA</div>
              <div class="row mt-8"><span class="badge badge-success">Terbuka</span><span class="tiny muted">Peserta: siswa, orang tua, guru</span></div>
            </div>
            <div class="quota">
              <div class="spread tiny"><span>Kuota</span><strong>28/40</strong></div>
              <div class="progress mt-8"><span style="width:70%"></span></div>
              <button class="btn btn-outline btn-sm btn-block mt-8" type="button" data-daftar="Peringatan Hari Guru">Daftar</button>
            </div>
          </div>

          <div class="event-card">
            <div class="date-block"><strong>15</strong><span>Des</span></div>
            <div>
              <h3>Class Meeting Semester Ganjil</h3>
              <div class="meta">Lapangan sekolah &bull; 07.30&ndash;14.00 WITA</div>
              <div class="row mt-8"><span class="badge badge-success">Terbuka</span><span class="tiny muted">Peserta: siswa SMPN 5</span></div>
            </div>
            <div class="quota">
              <div class="spread tiny"><span>Kuota</span><strong>65/80</strong></div>
              <div class="progress mt-8"><span style="width:81%"></span></div>
              <button class="btn btn-outline btn-sm btn-block mt-8" type="button" data-daftar="Class Meeting Semester Ganjil">Daftar</button>
            </div>
          </div>

          <div class="event-card">
            <div class="date-block"><strong>10</strong><span>Jan</span></div>
            <div>
              <h3>Sosialisasi SPMB 2027/2028</h3>
              <div class="meta">Ruang Multimedia &bull; 09.00&ndash;11.00 WITA</div>
              <div class="row mt-8"><span class="badge badge-danger">Kuota penuh</span><span class="tiny muted">Peserta: orang tua calon siswa</span></div>
            </div>
            <div class="quota">
              <div class="spread tiny"><span>Kuota</span><strong>60/60</strong></div>
              <div class="progress mt-8"><span style="width:100%"></span></div>
              <button class="btn btn-outline btn-sm btn-block mt-8" type="button" disabled>Kuota penuh</button>
            </div>
          </div>
        </div>

        <form class="card" id="formAgenda" novalidate data-validate data-success="{{ route('pengajuan.sukses') }}" data-jenis="Pendaftaran Kegiatan" data-kode="AGT-261104-5WPD">
          <h2 style="font-size:20px">Formulir Pendaftaran</h2>
          <p class="small muted mt-8">Field bertanda <span class="req">*</span> wajib diisi.</p>

          <div class="mt-24">
            <div class="field">
              <label for="kegiatan">Kegiatan <span class="req">*</span></label>
              <select id="kegiatan" name="kegiatan" required>
                <option value="">Pilih kegiatan</option>
                <option>Peringatan Hari Guru</option>
                <option>Class Meeting Semester Ganjil</option>
              </select>
              <div class="error-text">Pilih kegiatan yang ingin diikuti.</div>
            </div>
            <div class="field">
              <label for="nama">Nama Peserta <span class="req">*</span></label>
              <input id="nama" name="nama" type="text" placeholder="Contoh: Maria Goreti" required autocomplete="name">
              <div class="error-text">Nama peserta wajib diisi.</div>
            </div>
            <div class="field">
              <label for="instansi">Instansi / Keterangan</label>
              <input id="instansi" name="instansi" type="text" placeholder="Contoh: Orang tua siswa kelas IX A">
            </div>
            <div class="field">
              <label for="wa">Nomor WhatsApp <span class="req">*</span></label>
              <input id="wa" name="wa" type="tel" inputmode="tel" placeholder="08xx xxxx xxxx" required autocomplete="tel">
              <div class="error-text">Nomor WhatsApp wajib diisi.</div>
            </div>
            <div class="field">
              <div class="check">
                <input id="setuju" name="setuju" type="checkbox" required>
                <label for="setuju">Saya memahami pendaftaran dikonfirmasi admin dan kuota dapat berubah.</label>
              </div>
              <div class="error-text">Centang pernyataan sebelum mengirim.</div>
            </div>
            <div class="field">
              <div class="check">
                <input id="pdp" name="pdp" type="checkbox" required>
                <label for="pdp">Saya setuju data pribadi saya hanya digunakan untuk keperluan layanan ini, sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.</label>
              </div>
              <div class="error-text">Persetujuan data pribadi wajib dicentang.</div>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Kirim Pendaftaran</button>
            <a class="btn btn-text" href="{{ route('beranda') }}">Batal</a>
          </div>
          <p class="form-note">Setelah dikirim, Anda akan menerima kode untuk mengecek status pendaftaran.</p>
        </form>
      </div>
    </section>
  </main>
@endsection
