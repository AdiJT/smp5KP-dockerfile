@extends('layouts.publik')

@section('title', 'Pendaftaran Lomba')

@section('demo', '1')

@section('content')
  <main>
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>Layanan</span><span>/</span><span>Pendaftaran Lomba</span></div>
        <h1>Pendaftaran Lomba</h1>
        <p class="lead">Daftarkan diri atau tim Anda, lalu unggah berkas karya. Tidak perlu membuat akun.</p>
      </div>
    </section>

    <section class="section">
      <div class="container split-form">
        <form class="card" id="formLomba" novalidate data-validate data-success="{{ route('pengajuan.sukses') }}" data-jenis="Pendaftaran Lomba" data-kode="LMB-261104-8QK2">
          <h2 style="font-size:20px">Data Peserta</h2>
          <p class="small muted mt-8">Field bertanda <span class="req">*</span> wajib diisi.</p>

          <div class="mt-24">
            <div class="field">
              <label for="lomba">Pilih Lomba <span class="req">*</span></label>
              <select id="lomba" name="lomba" required>
                <option value="">Pilih lomba</option>
                <option>Lomba Cerdas Cermat</option>
                <option>Lomba Poster Digital</option>
                <option>Lomba Puisi</option>
              </select>
              <div class="error-text">Pilih lomba yang ingin diikuti.</div>
            </div>
            <div class="field">
              <label for="nama">Nama Peserta <span class="req">*</span></label>
              <input id="nama" name="nama" type="text" placeholder="Contoh: Maria Goreti" required autocomplete="name">
              <div class="error-text">Nama peserta wajib diisi.</div>
            </div>
            <div class="field">
              <label for="asal">Asal Sekolah <span class="req">*</span></label>
              <input id="asal" name="asal" type="text" placeholder="Contoh: SMP Negeri 5 Kota Kupang" required>
              <div class="error-text">Asal sekolah wajib diisi.</div>
            </div>
            <div class="grid-2-sm">
              <div class="field">
                <label for="nis">NIS <span class="tiny muted">(opsional)</span></label>
                <input id="nis" name="nis" type="text" placeholder="Diisi jika dari SMPN 5">
              </div>
              <div class="field">
                <label for="kelas">Kelas <span class="tiny muted">(opsional)</span></label>
                <input id="kelas" name="kelas" type="text" placeholder="Contoh: IX A">
              </div>
            </div>
            <div class="field">
              <label for="wa">Nomor WhatsApp <span class="req">*</span></label>
              <input id="wa" name="wa" type="tel" inputmode="tel" placeholder="08xx xxxx xxxx" required autocomplete="tel">
              <div class="error-text">Nomor WhatsApp wajib diisi.</div>
            </div>
            <div class="field">
              <label for="email">Email <span class="tiny muted">(opsional)</span></label>
              <input id="email" name="email" type="email" placeholder="nama@sekolah.sch.id" autocomplete="email">
            </div>
            <div class="field">
              <label for="karya">Judul Karya <span class="req">*</span></label>
              <input id="karya" name="karya" type="text" placeholder="Contoh: Literasi di Sekolah Kami" required>
              <div class="error-text">Judul karya wajib diisi.</div>
            </div>
            <div class="field">
              <label for="berkas">Berkas Karya <span class="req">*</span></label>
              <input id="berkas" name="berkas" type="file" accept=".pdf,.jpg,.jpeg,.png" required>
              <div class="hint">PDF, JPG, atau PNG, maksimal 5 MB.</div>
              <div class="error-text">Berkas karya wajib diunggah.</div>
            </div>
            <div class="field">
              <div class="check">
                <input id="setuju" name="setuju" type="checkbox" required>
                <label for="setuju">Saya menyatakan karya ini milik saya dan data yang diisi benar.</label>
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
          <p class="form-note">Setelah dikirim, Anda akan menerima kode untuk mengecek status dan mengunggah ulang berkas bila diminta revisi.</p>
        </form>

        <aside class="stack-24">
          <div class="card">
            <h3>Alur Pendaftaran</h3>
            <div class="stepper mt-16">
              <div class="step active"><span class="step-num">1</span><div><strong>Isi data dan unggah karya</strong><span>PDF, JPG, atau PNG maks. 5 MB.</span></div></div>
              <div class="step"><span class="step-num">2</span><div><strong>Verifikasi panitia</strong><span>Status: Diterima, Revisi, atau Ditolak.</span></div></div>
              <div class="step"><span class="step-num">3</span><div><strong>Cek status</strong><span>Gunakan kode pendaftaran.</span></div></div>
            </div>
          </div>
          <div class="card">
            <h3>Ketentuan</h3>
            <ul class="small muted mt-8" style="padding-left:18px">
              <li>Peserta boleh berasal dari sekolah lain.</li>
              <li>NIS dan kelas hanya wajib untuk siswa SMPN 5.</li>
              <li>Berkas yang tidak sesuai akan diminta revisi.</li>
              <li>Keputusan panitia bersifat final.</li>
            </ul>
          </div>
          <div class="card">
            <h3>Butuh bantuan?</h3>
            <p class="small mt-8">Email Tata Usaha: smpnegeri5kupang.80@gmail.com</p>
            <a class="card-link" href="#" data-soon="WhatsApp Panitia Lomba">Hubungi via WhatsApp</a>
          </div>
        </aside>
      </div>
    </section>
  </main>
@endsection
