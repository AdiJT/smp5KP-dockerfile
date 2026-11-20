@extends('layouts.publik')

@section('title', 'Pengajuan Berhasil')
@section('robots', 'noindex, nofollow')

@section('content')
  <main id="konten">
    <section class="section">
      <div class="container">
        @if (! $pengajuan)
          {{-- Kode hanya dikirim sekali; setelah halaman dimuat ulang, kode tidak ditampilkan lagi. --}}
          <div class="card center" style="max-width:640px;margin:0 auto;padding:40px">
            <h1 style="font-size:26px">Tidak ada pengajuan baru</h1>
            <p class="muted mt-8">Jika Anda sudah mengirim pengajuan, gunakan kode yang Anda simpan untuk mengecek statusnya.</p>
            <div class="form-actions" style="justify-content:center">
              <a class="btn btn-primary" href="{{ route('cek-status') }}">Cek Status Pengajuan</a>
              <a class="btn btn-text" href="{{ route('beranda') }}">Kembali ke Beranda</a>
            </div>
          </div>
        @else
          <div class="card success-card">
            <div class="success-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
            </div>
            <h1 style="font-size:32px">Pengajuan berhasil dikirim</h1>
            <p class="muted mt-8">Terima kasih, <strong>{{ $pengajuan->nama }}</strong>. {{ $pengajuan::NAMA_LAYANAN }} Anda sudah kami terima dan akan diverifikasi dalam 1&times;24 jam kerja.</p>

            <div class="code-box mt-24">
              <div>
                <div class="tiny muted">Kode Pengajuan</div>
                <div class="code mono" id="kodeSukses">{{ $pengajuan->kode_unik }}</div>
              </div>
              <button class="btn btn-outline" type="button" data-copy="kodeSukses">Salin kode</button>
            </div>
            @if ($pengajuan->pengingat())
              <div class="note-box note-warning">{{ $pengajuan->pengingat() }}</div>
            @endif
            <div class="warning-strip">Simpan kode ini sekarang. Kode diperlukan untuk mengecek status dan tidak ditampilkan lagi setelah halaman ditutup. Tidak ada notifikasi email atau WhatsApp.</div>

            <dl class="summary mt-24">
              <div><dt>Jenis layanan</dt><dd>{{ $pengajuan::NAMA_LAYANAN }}</dd></div>
              @foreach ($pengajuan->ringkasan() as $label => $nilai)
                <div><dt>{{ $label }}</dt><dd>{{ $nilai }}</dd></div>
              @endforeach
              <div><dt>Status</dt><dd>@include('partials.status-badge', ['status' => $pengajuan->status])</dd></div>
            </dl>

            <div class="h-steps mt-32">
              <div class="h-step done"><span class="dot"></span>Pengajuan diterima</div>
              <span class="h-sep"></span>
              <div class="h-step active"><span class="dot"></span>Verifikasi admin</div>
              <span class="h-sep"></span>
              <div class="h-step"><span class="dot"></span>Status final</div>
            </div>

            @if ($pengajuan instanceof \App\Models\ReservasiSarana)
              <div class="note-box note-info mt-24">
                <strong>Surat peminjaman sudah siap.</strong> Lihat pratinjaunya, unduh (berkas Word), cetak, minta paraf resmi, lalu bawa saat mengambil barang.
                <div class="mt-16"><a class="btn btn-accent" href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('reservasi.surat.pratinjau', now()->addHours(2), ['kode' => $pengajuan->kode_unik]) }}">Lihat dan Unduh Surat Peminjaman</a></div>
                <p class="tiny muted mt-8">Tautan ini berlaku 2 jam. Setelah itu buka lewat Cek Status dengan kode dan 4 digit terakhir nomor WhatsApp.</p>
              </div>
            @endif

            <div class="form-actions" style="justify-content:center">
              <a class="btn btn-primary" href="{{ route('cek-status') }}">Cek Status Pengajuan</a>
              <a class="btn btn-text" href="{{ route('beranda') }}">Kembali ke Beranda</a>
            </div>
          </div>
        @endif
      </div>
    </section>
  </main>
@endsection
