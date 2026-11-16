@extends('layouts.publik')

@section('title', 'Cek Status Pengajuan')

@section('demo', '1')

@section('content')
  <main>
    <section class="page-head">
      <div class="container center">
        <h1>Cek Status Pengajuan</h1>
        <p class="lead" style="margin-left:auto;margin-right:auto">Masukkan kode pengajuan untuk melihat status kunjungan, lomba, reservasi, atau agenda Anda.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="card" style="max-width:760px;margin:0 auto">
          <form id="formCek" class="cek-form">
            <div class="search" style="flex:1;max-width:none">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
              <input id="kodeStatus" type="text" placeholder="Contoh: KJG-261103-7KQ2" autocomplete="off" aria-label="Kode pengajuan">
            </div>
            <button class="btn btn-primary" type="submit">Cek Status</button>
          </form>
          <p class="hint mt-8">Kode terdiri dari 3 huruf, tanggal, dan 4 karakter acak. Satu kolom untuk semua layanan.</p>
          <div class="row tiny muted mt-8">
            <span>Coba contoh:</span>
            <button class="btn btn-text tiny" type="button" data-kode-demo="KJG-261103-7KQ2">Kunjungan</button>>
            <button class="btn btn-text tiny" type="button" data-kode-demo="LMB-261103-M4XA">Lomba (revisi)</button>
            <button class="btn btn-text tiny" type="button" data-kode-demo="RSV-261102-9BHT">Reservasi</button>
            <button class="btn btn-text tiny" type="button" data-kode-demo="AGT-261101-P6WD">Kegiatan</button>
          </div>
        </div>

        <div id="hasilStatus" style="max-width:760px;margin:0 auto"></div>

        <div class="center mt-24">
          <a class="btn btn-text" href="{{ route('kunjungan.create') }}">Ajukan kunjungan lain</a>
          <p class="tiny muted mt-8">Kode tidak ditemukan? Periksa kembali atau hubungi Tata Usaha.</p>
        </div>
      </div>
    </section>
  </main>
@endsection
