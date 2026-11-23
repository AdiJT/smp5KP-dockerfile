@extends('layouts.publik')

@section('title', 'Cek Status Pengajuan')
@section('robots', 'noindex, nofollow')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container center">
        <h1>Cek Status Pengajuan</h1>
        <p class="lead" style="margin-left:auto;margin-right:auto">Masukkan kode pengajuan untuk melihat status kunjungan, lomba, reservasi, atau kegiatan Anda.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="card" style="max-width:760px;margin:0 auto">
          <form class="cek-form" method="POST" action="{{ route('cek-status.hasil') }}">
            @csrf
            <div class="search" style="flex:1;max-width:none">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
              <input name="kode" type="text" value="{{ old('kode', $kode) }}" placeholder="Contoh: KJG-8F3K29XQ" maxlength="20" autocomplete="off" aria-label="Kode pengajuan" required>
            </div>
            <button class="btn btn-primary" type="submit">Cek Status</button>
          </form>
          @error('kode')
            <div class="note-box note-danger" role="alert">{{ $message }}</div>
          @else
            <p class="hint mt-8">Kode terdiri dari 3 huruf awalan layanan dan 8 karakter acak. Satu kolom untuk semua layanan.</p>
          @enderror
          @if ($profil->linkWaOperator())
            <div class="note-box note-info mt-16" id="lupa-kode">
              <strong>Lupa kode pengajuan?</strong>
              <p class="small mt-8">Hubungi operator lewat WhatsApp di <a href="{{ $profil->linkWaOperator() }}" target="_blank" rel="noopener"><strong>{{ $profil->wa_operator }}</strong></a>. Sebutkan nama pengaju, layanan, dan nomor HP yang Anda pakai saat mengajukan.</p>
            </div>
          @endif
        </div>

        <div style="max-width:760px;margin:0 auto">
          @if (session('sukses'))
            <div class="note-box note-info" role="status">{{ session('sukses') }}</div>
          @endif
          @if ($kode && ! $pengajuan && ! $errors->has('kode'))
            <div class="card center mt-24" style="padding:40px">
              <h3>Kode tidak ditemukan</h3>
              <p class="small muted mt-8">Periksa kembali kode Anda, termasuk huruf dan tanda hubungnya.</p>
            </div>
          @elseif ($pengajuan)
            <div class="card result-card mt-24">
              <div class="result-head">
                <div><div class="tiny muted">Kode Pengajuan</div><div class="result-code mono">{{ $pengajuan->kode_unik }}</div></div>
                @include('partials.status-badge', ['status' => $pengajuan->status])
              </div>
              <div class="row" style="margin-bottom:16px"><span class="badge badge-neutral">{{ $pengajuan::NAMA_LAYANAN }}</span></div>
              <dl class="detail-grid">
                @foreach ($pengajuan->ringkasan() as $label => $nilai)
                  <div><dt>{{ $label }}</dt><dd>{{ $nilai }}</dd></div>
                @endforeach
                <div><dt>Diajukan</dt><dd>{{ $pengajuan->created_at->translatedFormat('j F Y, H.i') }} WITA</dd></div>
              </dl>
              @if (filled($pengajuan->catatan()))
                <div class="note-box {{ $pengajuan->status === 'ditolak' ? 'note-danger' : 'note-info' }}"><strong>Catatan Admin</strong><p class="mt-8">{{ $pengajuan->catatan() }}</p></div>
              @endif
              @if ($pengajuan instanceof \App\Models\ReservasiSarana)
                <form class="mt-24" method="POST" action="{{ route('reservasi.surat.cek') }}">
                  @csrf
                  <input type="hidden" name="kode" value="{{ $pengajuan->kode_unik }}">
                  <h3>Surat Peminjaman</h3>
                  <div class="field mt-16 {{ $errors->has('hp4') ? 'invalid' : '' }}">
                    <label for="hp4_surat">4 digit terakhir nomor WhatsApp yang didaftarkan <span class="req">*</span></label>
                    <input id="hp4_surat" name="hp4" type="text" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" autocomplete="off" required>
                    <div class="hint">Surat berisi data pribadi, jadi hanya terbuka untuk pendaftar.</div>
                    <div class="error-text">{{ $errors->first('hp4') }}</div>
                  </div>
                  <button class="btn btn-primary" type="submit">Lihat Surat</button>
                </form>
              @endif
              @if (config('smpn5.karya_lomba') && $pengajuan instanceof \App\Models\PendaftaranLomba && $pengajuan->status === 'revisi')
                <form class="mt-24" method="POST" action="{{ route('lomba.revisi') }}" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="kode" value="{{ $pengajuan->kode_unik }}">
                  <h3>Unggah Ulang Berkas</h3>
                  <div class="field mt-16 {{ $errors->has('hp4') ? 'invalid' : '' }}">
                    <label for="hp4">4 digit terakhir nomor WhatsApp yang didaftarkan <span class="req">*</span></label>
                    <input id="hp4" name="hp4" type="text" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" autocomplete="off" required>
                    <div class="hint">Untuk memastikan hanya pendaftar yang dapat mengganti berkas.</div>
                    <div class="error-text">{{ $errors->first('hp4') }}</div>
                  </div>
                  <div class="field {{ $errors->has('berkas') ? 'invalid' : '' }}">
                    <label for="berkas">Berkas perbaikan <span class="req">*</span></label>
                    <input id="berkas" name="berkas" type="file" accept=".pdf,.jpg,.jpeg,.png" required>
                    <div class="hint">PDF, JPG, atau PNG, maksimal 5 MB.</div>
                    <div class="error-text">{{ $errors->first('berkas') }}</div>
                  </div>
                  <button class="btn btn-primary" type="submit">Kirim Perbaikan</button>
                </form>
              @endif
              @if ($pengajuan->pengingat())
                <div class="note-box note-warning">{{ $pengajuan->pengingat() }}</div>
              @endif
              <div class="note-box note-info">Tidak ada notifikasi otomatis. Simpan kode Anda dan cek halaman ini secara berkala.</div>
            </div>
          @endif
        </div>

        <div class="center mt-24">
          <a class="btn btn-text" href="{{ route('kunjungan.create') }}">Ajukan kunjungan lain</a>
          <p class="tiny muted mt-8">Kode tidak ditemukan? Periksa kembali @if ($profil->linkWaOperator()) atau <a href="{{ $profil->linkWaOperator() }}" target="_blank" rel="noopener">hubungi operator lewat WhatsApp</a> @else atau hubungi Tata Usaha @endif .</p>
        </div>
      </div>
    </section>
  </main>
@endsection
