@extends('layouts.admin')

@section('title', 'Pengaturan Surat')
@section('judul', 'Pengaturan Surat Peminjaman')
@section('subjudul', 'Surat peminjaman memakai berkas Word template sekolah dan terisi otomatis dari form pemohon.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="stack-24" style="max-width:760px">

          <form class="card" method="POST" action="{{ route('admin.pengaturan-surat.update') }}">
            @csrf @method('PUT')
            <h2 style="font-size:20px">Pejabat pada Surat</h2>
            <p class="small muted mt-8">Isi agar nama tercetak otomatis di setiap surat. Dikosongkan = titik-titik, ditulis tangan. Tanda tangan tetap dibubuhkan langsung pada kertas.</p>
            <div class="field mt-24 {{ $errors->has('nama_pemberi') ? 'invalid' : '' }}">
              <label for="nama_pemberi">Nama Pemberi Pinjaman (penanggung jawab sarana)</label>
              <input id="nama_pemberi" name="nama_pemberi" type="text" maxlength="100" value="{{ old('nama_pemberi', $namaPemberi) }}" placeholder="Kosong = titik-titik, diisi tangan">
              <div class="hint">Tercetak pada kalimat "Yang bertanda tangan di bawah ini" dan di bawah kolom tanda tangan "Pemberi Pinjaman".</div>
              <div class="error-text">{{ $errors->first('nama_pemberi') }}</div>
            </div>
            <div class="field {{ $errors->has('jabatan_pemberi') ? 'invalid' : '' }}">
              <label for="jabatan_pemberi">Jabatan Pemberi Pinjaman</label>
              <input id="jabatan_pemberi" name="jabatan_pemberi" type="text" maxlength="100" value="{{ old('jabatan_pemberi', $jabatanPemberi) }}" placeholder="Contoh: Pengelola Sarana dan Prasarana">
              <div class="error-text">{{ $errors->first('jabatan_pemberi') }}</div>
            </div>
            <div class="field {{ $errors->has('nama_kepala_tu') ? 'invalid' : '' }}">
              <label for="nama_kepala_tu">Nama Kepala Tata Usaha</label>
              <input id="nama_kepala_tu" name="nama_kepala_tu" type="text" maxlength="100" value="{{ old('nama_kepala_tu', $namaKtu) }}" placeholder="Kosong = titik-titik, diisi tangan">
              <div class="hint">Tercetak di bawah "Mengetahui, Kepala Tata Usaha". Kolom tanda tangan peminjam memakai nama peminjam dari form.</div>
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
