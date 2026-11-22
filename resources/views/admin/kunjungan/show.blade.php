@extends('layouts.admin')

@section('title', 'Detail Kunjungan')
@section('judul', 'Detail Kunjungan')
@section('subjudul', 'Cek jadwal secara manual sebelum menyetujui.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        <a class="btn btn-text" href="{{ route('admin.kunjungan.index') }}">&larr; Kembali ke daftar</a>

        <div class="admin-grid mt-16">
          <section class="card">
            <div class="row"><span class="mono small">{{ $kunjungan->kode_unik }}</span>@include('partials.status-badge', ['status' => $kunjungan->status])</div>
            <dl class="inline mt-16">
              <div><dt>Nama</dt><dd>{{ $kunjungan->nama }}</dd></div>
              <div><dt>Instansi</dt><dd>{{ $kunjungan->instansi }}</dd></div>
              <div><dt>No. WhatsApp</dt><dd>{{ $kunjungan->no_hp }}</dd></div>
              <div><dt>Jenis kunjungan</dt><dd>{{ $kunjungan->namaJenis() }}</dd></div>
              <div><dt>Tanggal diajukan</dt><dd>{{ $kunjungan->tanggal->translatedFormat('j F Y') }}</dd></div>
              <div><dt>Keperluan</dt><dd>{{ $kunjungan->keperluan }}</dd></div>
              <div><dt>Dikirim</dt><dd>{{ $kunjungan->created_at->translatedFormat('j F Y, H.i') }} WITA</dd></div>
              <div><dt>Surat resmi</dt><dd>
                @if ($kunjungan->file_surat)
                  <a href="{{ route('admin.kunjungan.surat', $kunjungan) }}">Unduh ({{ $kunjungan->nama_file_surat }})</a>
                @else
                  <span class="muted">Tidak diunggah. Minta surat asli saat pengunjung datang.</span>
                @endif
              </dd></div>
              @if ($kunjungan->verifikator)
                <div><dt>Diverifikasi oleh</dt><dd>{{ $kunjungan->verifikator->name }}, {{ $kunjungan->updated_at->translatedFormat('j F Y, H.i') }}</dd></div>
              @endif
            </dl>
          </section>

          <div class="stack-24">
          <form class="card" method="POST" action="{{ route('admin.kunjungan.update', $kunjungan) }}">
            @csrf @method('PUT')
            <h3>Verifikasi</h3>
            @if ($errors->any())
              <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah.</div>
            @endif
            <div class="field mt-16 {{ $errors->has('jadwal_konfirmasi') ? 'invalid' : '' }}">
              <label for="jadwal_konfirmasi">Jadwal Konfirmasi</label>
              <input id="jadwal_konfirmasi" name="jadwal_konfirmasi" type="datetime-local" value="{{ old('jadwal_konfirmasi', $kunjungan->jadwal_konfirmasi?->format('Y-m-d\TH:i')) }}">
              <div class="hint">Wajib diisi untuk menyetujui. Tampil ke pengunjung di Cek Status.</div>
              <div class="error-text">{{ $errors->first('jadwal_konfirmasi') }}</div>
            </div>
            <div class="field {{ $errors->has('catatan_admin') ? 'invalid' : '' }}">
              <label for="catatan_admin">Catatan untuk Pengunjung</label>
              <textarea id="catatan_admin" name="catatan_admin" maxlength="500" placeholder="Wajib diisi jika menolak.">{{ old('catatan_admin', $kunjungan->catatan_admin) }}</textarea>
              <div class="error-text">{{ $errors->first('catatan_admin') }}</div>
            </div>
            <div class="row">
              <button class="btn btn-danger" type="submit" name="aksi" value="tolak">Tolak</button>
              <button class="btn btn-primary" type="submit" name="aksi" value="setujui">Setujui</button>
              <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
            </div>
          </form>
          @if ($kunjungan->status === 'ditolak')
            <form class="card" method="POST" action="{{ route('admin.kunjungan.destroy', $kunjungan) }}" onsubmit="return confirm('Hapus pengajuan {{ $kunjungan->kode_unik }} secara permanen?')">
              @csrf @method('DELETE')
              <p class="small muted">Pengajuan ini sudah ditolak. Hapus bila tidak diperlukan lagi (data dan berkasnya hilang permanen).</p>
              <button class="btn btn-danger" type="submit">Hapus Pengajuan</button>
            </form>
          @endif
          </div>
        </div>
@endsection
