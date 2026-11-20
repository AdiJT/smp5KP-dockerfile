@extends('layouts.admin')

@section('title', 'Pengaturan Surat')
@section('judul', 'Pengaturan Surat Peminjaman')
@section('subjudul', 'Surat peminjaman memakai berkas Word template sekolah dan terisi otomatis dari form pemohon.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="stack-24" style="max-width:760px">
          <section class="card">
            <h2 style="font-size:20px">Format Unduhan</h2>
            @if ($mesinPdf)
              <p class="small mt-8"><span class="badge badge-success">PDF aktif</span> Surat diunduh pemohon sebagai <strong>PDF</strong> (dikonversi memakai {{ $mesinPdf }}).</p>
            @else
              <p class="small mt-8"><span class="badge badge-warning">PDF belum tersedia</span> Surat diunduh sebagai berkas <strong>Word (.docx)</strong>. Untuk PDF otomatis, komputer atau server perlu LibreOffice (atau Microsoft Word di Windows). Lihat panduan.</p>
            @endif
          </section>

          <form class="card" method="POST" action="{{ route('admin.pengaturan-surat.update') }}">
            @csrf @method('PUT')
            <h2 style="font-size:20px">Tanda Tangan</h2>
            <div class="field mt-24 {{ $errors->has('nama_kepala_tu') ? 'invalid' : '' }}">
              <label for="nama_kepala_tu">Nama Kepala Tata Usaha</label>
              <input id="nama_kepala_tu" name="nama_kepala_tu" type="text" maxlength="100" value="{{ old('nama_kepala_tu', $namaKtu) }}" placeholder="Kosong = titik-titik, diisi tangan">
              <div class="hint">Tercetak di bawah "Mengetahui, Kepala Tata Usaha".</div>
              <div class="error-text">{{ $errors->first('nama_kepala_tu') }}</div>
            </div>
            <div class="form-actions">
              <button class="btn btn-primary" type="submit">Simpan</button>
              <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
            </div>
          </form>

          <section class="card">
            <h2 style="font-size:20px">Template Surat</h2>
            <p class="small muted mt-8">Template sekarang: <strong>{{ $kustom ? 'berkas pengganti yang Anda unggah' : 'berkas bawaan sekolah (Surat Peminjaman.docx)' }}</strong>.</p>

            <div class="form-actions" style="margin-top:16px">
              <a class="btn btn-outline" href="{{ route('admin.pengaturan-surat.template') }}">Unduh Template untuk Diedit</a>
              @if ($kustom)
                <form method="POST" action="{{ route('admin.pengaturan-surat.reset') }}" onsubmit="return confirm('Kembalikan ke template bawaan sekolah?')" style="display:inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-text danger" type="submit">Kembalikan ke Bawaan</button>
                </form>
              @endif
            </div>

            <form method="POST" action="{{ route('admin.pengaturan-surat.unggah') }}" enctype="multipart/form-data" class="mt-24">
              @csrf
              <div class="field {{ $errors->has('template') ? 'invalid' : '' }}">
                <label for="template">Ganti Template (.docx)</label>
                <input id="template" name="template" type="file" accept=".docx">
                <div class="hint">Maksimal 3 MB. Unduh template di atas, edit di Word (kop, kalimat, tata letak), lalu unggah kembali. <strong>Jangan hapus atau ubah penanda yang diapit dua kurung kurawal</strong>: aplikasi mengganti penanda itu dengan data pemohon.</div>
                <div class="error-text">{{ $errors->first('template') }}</div>
              </div>
              <button class="btn btn-primary" type="submit">Unggah Template</button>
            </form>

            <details class="mt-24">
              <summary class="small" style="cursor:pointer">Daftar penanda yang tersedia</summary>
              <table class="mt-8" style="font-size:13px">
                <tbody>
                  @foreach ($penanda as $token => $arti)
                    <tr><td style="padding:4px 12px 4px 0;white-space:nowrap"><code>{{ $token }}</code></td><td>{{ $arti }}</td></tr>
                  @endforeach
                </tbody>
              </table>
            </details>
          </section>
        </div>
@endsection
