@extends('layouts.admin')

@section('title', 'Verifikasi Reservasi')
@section('judul', 'Verifikasi Peminjaman')
@section('subjudul', 'Sistem menolak persetujuan bila stok barang sudah terpakai pengajuan lain yang disetujui. Bentrok jadwal ruang Anda periksa sendiri sebelum menyetujui.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif
        <a class="btn btn-text" href="{{ route('admin.reservasi.index') }}">&larr; Kembali ke daftar</a>
        <a class="btn btn-outline" href="{{ route('admin.reservasi.surat', $reservasi) }}">Lihat Surat Peminjaman</a>

        <div class="admin-grid mt-16">
          <div class="stack-24">
            <section class="card">
              <div class="row"><span class="mono small">{{ $reservasi->kode_unik }}</span>@include('partials.status-badge', ['status' => $reservasi->status])</div>
              <dl class="inline mt-16">
                <div><dt>Sarana / Barang</dt><dd>
                  @foreach ($reservasi->item as $i)
                    <span style="display:block;margin-bottom:6px">{{ $i->sarana->nama_sarana }}@if ($i->sarana->kode_barang) <span class="tiny muted">({{ $i->sarana->kode_barang }})</span>@endif &times; {{ $i->jumlah }}
                      @if ($i->sarana->kategori === 'alat')<span class="tiny muted" style="display:block">Stok {{ $i->sarana->jumlah }}; sedang dipinjam pengajuan lain yang disetujui (hari terpadat): {{ $stok[$i->sarana_id]['terpakai'] }}; tersisa {{ $stok[$i->sarana_id]['tersisa'] }}</span>@endif
                    </span>
                  @endforeach
                </dd></div>
                <div><dt>Tanggal pinjam</dt><dd>{{ $reservasi->tanggal->translatedFormat('l, j F Y') }}</dd></div>
                <div><dt>Tanggal kembali</dt><dd>{{ $reservasi->tanggal_kembali?->translatedFormat('l, j F Y') ?? '-' }}</dd></div>
                @if ($reservasi->waktu())<div><dt>Waktu</dt><dd>{{ $reservasi->waktu() }}</dd></div>@endif
                <div><dt>Peminjam</dt><dd>{{ $reservasi->nama }}</dd></div>
                <div><dt>Jabatan</dt><dd>{{ $reservasi->jabatan ?: '-' }}</dd></div>
                <div><dt>Instansi / Unit</dt><dd>{{ $reservasi->unit ?: '-' }}</dd></div>
                <div><dt>No. WhatsApp</dt><dd>{{ $reservasi->no_hp }}</dd></div>
                <div><dt>Email</dt><dd>{{ $reservasi->email ?? '-' }}</dd></div>
                @if ($reservasi->diingatkan_pada)<div><dt>Pengingat email</dt><dd>Terkirim {{ $reservasi->diingatkan_pada->translatedFormat('j F Y, H.i') }}</dd></div>@endif
                <div><dt>Keperluan</dt><dd>{{ $reservasi->keperluan }}</dd></div>
                <div><dt>Dikirim</dt><dd>{{ $reservasi->created_at->translatedFormat('j F Y, H.i') }} WITA</dd></div>
                @if ($reservasi->verifikator)
                  <div><dt>Diverifikasi oleh</dt><dd>{{ $reservasi->verifikator->name }}</dd></div>
                @endif
              </dl>
            </section>

            <section class="card">
              <h3 style="font-size:16px">Peminjaman lain yang sudah disetujui (sarana/barang yang sama, rentang {{ $reservasi->rentang() }})</h3>
              @forelse ($jadwalLain as $j)
                <div class="spread mt-16 small"><span>{{ $j->rentang() }}@if ($j->waktu()), {{ $j->waktu() }}@endif <span class="muted">({{ $j->namaSarana() }})</span></span><span class="muted">{{ $j->unit ?: $j->nama }} &bull; {{ $j->kode_unik }}</span></div>
              @empty
                <p class="small muted mt-8">Belum ada peminjaman lain yang disetujui pada rentang itu.</p>
              @endforelse
              <p class="small muted mt-16">Daftar ini hanya bantuan. Untuk ruang, bandingkan tanggal dan jam sendiri sebelum menyetujui.</p>
            </section>
          </div>

          <div class="stack-24">
          <form class="card" method="POST" action="{{ route('admin.reservasi.update', $reservasi) }}">
            @csrf @method('PUT')
            <h3>Keputusan</h3>
            @error('stok')
              <div class="note-box note-danger" role="alert">{{ $message }}</div>
            @elseif ($errors->any())
              <div class="note-box note-danger" role="alert">Periksa kembali isian yang bertanda merah.</div>
            @enderror
            <div class="field mt-16 {{ $errors->has('sudah_cek') ? 'invalid' : '' }}">
              <div class="check">
                <input id="sudah_cek" name="sudah_cek" type="checkbox" value="1">
                <label for="sudah_cek">Saya sudah memeriksa ketersediaan sarana pada jadwal tersebut.</label>
              </div>
              <div class="error-text">{{ $errors->first('sudah_cek') }}</div>
            </div>
            <div class="field {{ $errors->has('catatan_admin') ? 'invalid' : '' }}">
              <label for="catatan_admin">Catatan untuk Pemohon</label>
              <textarea id="catatan_admin" name="catatan_admin" maxlength="500" placeholder="Wajib diisi jika menolak, mis. jadwal bentrok.">{{ old('catatan_admin', $reservasi->catatan_admin) }}</textarea>
              <div class="error-text">{{ $errors->first('catatan_admin') }}</div>
            </div>
            <div class="row">
              <button class="btn btn-danger" type="submit" name="aksi" value="tolak">Tolak</button>
              <button class="btn btn-primary" type="submit" name="aksi" value="setujui">Setujui</button>
              <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
            </div>
          </form>
          @if ($reservasi->status === 'disetujui')
            <form class="card" method="POST" action="{{ route('admin.reservasi.kembali', $reservasi) }}">
              @csrf @method('PUT')
              <h3>Pengembalian</h3>
              @if ($reservasi->dikembalikan_pada)
                <p class="small mt-8">Sudah dikembalikan pada {{ $reservasi->dikembalikan_pada->translatedFormat('j F Y, H.i') }}.</p>
                <button class="btn btn-outline mt-16" type="submit">Batalkan Tanda Dikembalikan</button>
              @else
                <p class="small muted mt-8">Tandai bila sarana/barang sudah dikembalikan. Pengingat jatuh tempo berhenti dan stok kembali tersedia.</p>
                <button class="btn btn-primary mt-16" type="submit">Sudah Dikembalikan</button>
              @endif
            </form>
          @endif
          @if ($reservasi->bisaDihapusOleh(auth()->user()))
            <form class="card" method="POST" action="{{ route('admin.reservasi.destroy', $reservasi) }}" onsubmit="return confirm('Hapus pengajuan {{ $reservasi->kode_unik }} secara permanen?')">
              @csrf @method('DELETE')
              <p class="small muted">Hanya pengajuan yang ditolak atau sudah dikembalikan yang bisa dihapus. Data hilang permanen dan stok tidak berubah (stok sudah kembali saat ditolak atau dikembalikan).</p>
              <button class="btn btn-danger" type="submit">Hapus Pengajuan</button>
            </form>
          @endif
          </div>
        </div>
@endsection
