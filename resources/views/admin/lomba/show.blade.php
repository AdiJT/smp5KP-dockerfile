@extends('layouts.admin')

@section('title', 'Verifikasi Pendaftaran Lomba')
@section('judul', 'Verifikasi Pendaftaran')
@section('subjudul', $pendaftaran->lomba->nama_lomba)

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        <a class="btn btn-text" href="{{ route('admin.lomba.pendaftar', $pendaftaran->lomba) }}">&larr; Kembali ke daftar pendaftar</a>

        <div class="admin-grid mt-16">
          <section class="card">
            <div class="row"><span class="mono small">{{ $pendaftaran->kode_unik }}</span>@include('partials.status-badge', ['status' => $pendaftaran->status])</div>
            <dl class="inline mt-16">
              <div><dt>Jenis</dt><dd>{{ $pendaftaran->adalahTim() ? 'Tim' : 'Peserta tunggal' }}</dd></div>
              @if ($pendaftaran->adalahTim())<div><dt>Nama tim</dt><dd>{{ $pendaftaran->nama_tim }}</dd></div>@endif
              <div><dt>{{ $pendaftaran->adalahTim() ? 'Ketua / perwakilan' : 'Peserta' }}</dt><dd>{{ $pendaftaran->nama }}</dd></div>
              <div><dt>Asal sekolah</dt><dd>{{ $pendaftaran->asal_instansi }}</dd></div>
              <div><dt>No. WhatsApp</dt><dd>{{ $pendaftaran->no_hp }}</dd></div>
              <div><dt>{{ $pendaftaran->adalahTim() ? 'Kelas ketua' : 'Kelas' }}</dt><dd>{{ $pendaftaran->kelas ?: '-' }}</dd></div>
              @if ($pendaftaran->judul_karya)<div><dt>Judul karya</dt><dd>{{ $pendaftaran->judul_karya }}</dd></div>@endif
              <div><dt>Dikirim</dt><dd>{{ $pendaftaran->created_at->translatedFormat('j F Y, H.i') }} WITA</dd></div>
              @if ($pendaftaran->verifikator)
                <div><dt>Diverifikasi oleh</dt><dd>{{ $pendaftaran->verifikator->name }}</dd></div>
              @endif
            </dl>
            @if ($pendaftaran->adalahTim())
              <h4 class="mt-24" style="font-size:15px">Anggota Tim ({{ $pendaftaran->anggota->count() }})</h4>
              <div class="table-wrap mt-8">
                <table>
                  <thead><tr><th>No</th><th>Nama</th><th>Kelas</th></tr></thead>
                  <tbody>@foreach ($pendaftaran->anggota as $a)<tr><td data-label="No">{{ $loop->iteration }}</td><td data-label="Nama">{{ $a->nama }}</td><td data-label="Kelas">{{ $a->kelas }}</td></tr>@endforeach</tbody>
                </table>
              </div>
            @endif
            @if ($pendaftaran->file_karya)
            <a class="btn btn-outline mt-16" href="{{ route('admin.pendaftaran-lomba.unduh', $pendaftaran) }}">Unduh karya ({{ $pendaftaran->nama_file_asli }})</a>
            @endif
          </section>

          <div class="stack-24">
          <form class="card" method="POST" action="{{ route('admin.pendaftaran-lomba.verifikasi', $pendaftaran) }}">
            @csrf @method('PUT')
            <h3>Penilaian Panitia</h3>
            @if ($errors->any())
              <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah.</div>
            @endif
            <div class="field mt-16 {{ $errors->has('status') ? 'invalid' : '' }}">
              <label for="status">Status <span class="req">*</span></label>
              <select id="status" name="status" required>
                @foreach (array_filter(['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'revisi' => 'Revisi (peserta unggah ulang)', 'ditolak' => 'Ditolak'], fn ($k) => $k !== 'revisi' || config('smpn5.karya_lomba') || $pendaftaran->status === 'revisi', ARRAY_FILTER_USE_KEY) as $nilai => $label)
                  <option value="{{ $nilai }}" @selected(old('status', $pendaftaran->status) === $nilai)>{{ $label }}</option>
                @endforeach
              </select>
              <div class="error-text">{{ $errors->first('status') }}</div>
            </div>
            <div class="field {{ $errors->has('catatan_panitia') ? 'invalid' : '' }}">
              <label for="catatan_panitia">Catatan Panitia</label>
              <textarea id="catatan_panitia" name="catatan_panitia" maxlength="500" placeholder="Wajib untuk Revisi dan Ditolak. Tampil ke peserta di Cek Status.">{{ old('catatan_panitia', $pendaftaran->catatan_panitia) }}</textarea>
              <div class="error-text">{{ $errors->first('catatan_panitia') }}</div>
            </div>
            <div class="field {{ $errors->has('juara') ? 'invalid' : '' }}">
              <label for="juara">Juara</label>
              <input id="juara" name="juara" type="text" maxlength="100" value="{{ old('juara', $pendaftaran->juara) }}" placeholder="Contoh: Juara 1">
              <div class="hint">Isi manual setelah penilaian. Tampil ke peserta di Cek Status.</div>
              <div class="error-text">{{ $errors->first('juara') }}</div>
            </div>
            <button class="btn btn-primary" type="submit">Simpan</button>
            <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
          </form>
          @if ($pendaftaran->bisaDihapusOleh(auth()->user()))
            <form class="card" method="POST" action="{{ route('admin.pendaftaran-lomba.hapus', $pendaftaran) }}" onsubmit="return confirm('Hapus pengajuan {{ $pendaftaran->kode_unik }} secara permanen?')">
              @csrf @method('DELETE')
              <p class="small muted">Hapus bila tidak diperlukan lagi. Data dan berkasnya hilang permanen.</p>
              <button class="btn btn-danger" type="submit">Hapus Pengajuan</button>
            </form>
          @endif
          </div>
        </div>
@endsection
