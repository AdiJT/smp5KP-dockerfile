<section class="section" id="layanan">
  <div class="container layanan-grid">
    <div class="layanan-kiri">
      <div class="eyebrow">Layanan Digital</div>
      <h2 class="mt-8">Ajukan layanan tanpa datang ke sekolah</h2>
      <ol class="langkah">
        <li><strong>Isi formulir</strong><span>Pilih layanan, isi data seperlunya.</span></li>
        <li><strong>Dapat kode unik</strong><span>Simpan kode di halaman konfirmasi.</span></li>
        <li><strong>Pantau di Cek Status</strong><span>Masukkan kode dan 4 digit akhir nomor HP.</span></li>
      </ol>
      <a class="card-link" href="{{ route('cek-status') }}">Sudah punya kode? Cek status &rarr;</a>
    </div>

    <ul class="daftar-layanan">
      <li>
        <a class="layanan-ubin ubin-navy" href="{{ route('kunjungan.create') }}">
          <span class="ubin-nomor" aria-hidden="true">01</span>
          <span class="ubin-nama">Kunjungan Tamu</span>
          <span class="ubin-info">Pilih tanggal dan tujuan kunjungan ke sekolah.</span>
          <span class="ubin-aksi">Ajukan <span aria-hidden="true">&rarr;</span></span>
        </a>
      </li>
      <li>
        <a class="layanan-ubin ubin-kuning" href="{{ route('lomba.index') }}">
          <span class="ubin-nomor" aria-hidden="true">02</span>
          <span class="ubin-nama">Pendaftaran Lomba</span>
          <span class="ubin-info">
            @if ($lombaBuka->isNotEmpty())
              {{ $lombaBuka->count() }} lomba sedang dibuka, terdekat tutup {{ $lombaBuka->first()->deadline->translatedFormat('j M') }}
            @else
              Belum ada lomba yang dibuka.
            @endif
          </span>
          <span class="ubin-aksi">Daftar <span aria-hidden="true">&rarr;</span></span>
        </a>
      </li>
      <li>
        <a class="layanan-ubin ubin-biru" href="{{ route('reservasi.index') }}">
          <span class="ubin-nomor" aria-hidden="true">03</span>
          <span class="ubin-nama">Sarana &amp; Barang</span>
          <span class="ubin-info">
            @if ($saranaContoh->isNotEmpty())
              @php
                $nama = $saranaContoh->take(3)->values();
                $kalimat = $saranaContoh->count() > 3
                    ? $nama->implode(', ').', dan lainnya'
                    : ($nama->count() === 1 ? $nama[0] : $nama->slice(0, -1)->implode(', ').($nama->count() > 2 ? ',' : '').' dan '.$nama->last());
              @endphp
              Pinjam {{ $kalimat }}.
            @else
              Pinjam ruang atau barang milik sekolah.
            @endif
          </span>
          <span class="ubin-aksi">Pinjam <span aria-hidden="true">&rarr;</span></span>
        </a>
      </li>
      <li>
        <a class="layanan-ubin ubin-garis" href="{{ route('kegiatan.index') }}">
          <span class="ubin-nomor" aria-hidden="true">04</span>
          <span class="ubin-nama">Pendaftaran Kegiatan</span>
          <span class="ubin-info">
            @if ($kegiatanBerikut)
              {{ $kegiatanBerikut->nama_kegiatan }}, {{ $kegiatanBerikut->tanggal->translatedFormat('j M') }}
              &middot; {{ $kegiatanBerikut->penuh() ? 'kuota penuh' : 'sisa '.($kegiatanBerikut->kuota - $kegiatanBerikut->jumlahTerisi()).' kuota' }}
            @else
              Belum ada kegiatan terjadwal.
            @endif
          </span>
          <span class="ubin-aksi">Daftar <span aria-hidden="true">&rarr;</span></span>
        </a>
      </li>
    </ul>
  </div>
</section>
