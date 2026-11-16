@extends('layouts.publik')

@section('title', 'Pengajuan Berhasil')

@section('demo', '1')

@section('content')
  <main>
    <section class="section">
      <div class="container">
        <div class="card success-card">
          <div class="success-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
          </div>
          <h1 style="font-size:32px">Pengajuan berhasil dikirim</h1>
          <p class="muted mt-8">Terima kasih, <strong id="successName">Yohanes Tefa</strong>. Pengajuan kunjungan Anda sudah kami terima dan akan diverifikasi dalam 1&times;24 jam kerja.</p>

          <div class="code-box mt-24">
            <div>
              <div class="tiny muted">Kode Pengajuan</div>
              <div class="code mono" id="kodeSukses">KJG-261103-7KQ2</div>
            </div>
            <button class="btn btn-outline" type="button" data-copy="kodeSukses">Salin kode</button>
          </div>
          <div class="warning-strip">Simpan kode ini. Kode diperlukan untuk mengecek status pengajuan.</div>

          <dl class="summary mt-24">
            <div><dt>Nama</dt><dd id="successName2">Yohanes Tefa</dd></div>
            <div><dt>Instansi</dt><dd id="successInstansi">Dinas Pendidikan Kota Kupang</dd></div>
            <div><dt>Tanggal kunjungan</dt><dd>5 November 2026</dd></div>
            <div><dt>Status</dt><dd><span class="badge badge-warning">Menunggu</span></dd></div>
          </dl>

          <div class="h-steps mt-32">
            <div class="h-step done"><span class="dot"></span>Pengajuan diterima</div>
            <span class="h-sep"></span>
            <div class="h-step active"><span class="dot"></span>Verifikasi admin</div>
            <span class="h-sep"></span>
            <div class="h-step"><span class="dot"></span>Jadwal dikonfirmasi</div>
          </div>

          <div class="form-actions" style="justify-content:center">
            <a class="btn btn-primary" href="{{ route('cek-status') }}">Cek Status Pengajuan</a>
            <a class="btn btn-text" href="{{ route('beranda') }}">Kembali ke Beranda</a>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
