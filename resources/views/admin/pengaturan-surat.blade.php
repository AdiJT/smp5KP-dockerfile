@extends('layouts.admin')

@section('title', 'Pengaturan Surat')
@section('judul', 'Pengaturan Surat Peminjaman')
@section('subjudul', 'Atur teks surat peminjaman yang dicetak pemohon. Kolom kosong memakai teks bawaan template sekolah.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <form class="card" method="POST" action="{{ route('admin.pengaturan-surat.update') }}" style="max-width:760px">
          @csrf @method('PUT')
          <h2 style="font-size:20px">Teks Surat</h2>
          <p class="small muted mt-8">Data peminjam, daftar barang, kode pengajuan, dan tanggal terisi otomatis dari form pemohon dan tidak diatur di sini.</p>

          @if ($errors->any())
            <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah.</div>
          @endif

          <div class="mt-24">
            @foreach (\App\Support\SuratPeminjaman::LABEL as $kunci => $label)
              <div class="field {{ $errors->has($kunci) ? 'invalid' : '' }}">
                <label for="{{ $kunci }}">{{ $label }}</label>
                @if (in_array($kunci, ['pernyataan', 'penutup', 'kop_alamat'], true))
                  <textarea id="{{ $kunci }}" name="{{ $kunci }}" rows="{{ $kunci === 'penutup' ? 4 : 2 }}" placeholder="{{ \App\Support\SuratPeminjaman::BAWAAN[$kunci] }}">{{ old($kunci, $nilai[$kunci]) }}</textarea>
                @else
                  <input id="{{ $kunci }}" name="{{ $kunci }}" type="text" value="{{ old($kunci, $nilai[$kunci]) }}" placeholder="{{ \App\Support\SuratPeminjaman::BAWAAN[$kunci] ?: 'Kosong = diisi tangan setelah dicetak' }}">
                @endif
                <div class="error-text">{{ $errors->first($kunci) }}</div>
              </div>
            @endforeach
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan Teks Surat</button>
            <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
          </div>
          <p class="hint mt-16">Untuk melihat hasilnya, buka satu pengajuan di menu Reservasi lalu klik "Cetak Surat Peminjaman".</p>
        </form>
@endsection
