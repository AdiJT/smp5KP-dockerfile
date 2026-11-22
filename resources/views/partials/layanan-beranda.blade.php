<section class="section" id="layanan">
  <div class="container layanan-grid">
    <div class="layanan-kiri">
      <div class="eyebrow">Layanan Online</div>
      <h2 class="mt-8">Urus keperluan sekolah dari HP, tanpa antre.</h2>
      <ol class="langkah">
        <li><strong>Isi formulir</strong><span>Pilih layanan, isi data seperlunya.</span></li>
        <li><strong>Dapat kode unik</strong><span>Simpan kode di halaman konfirmasi.</span></li>
        <li><strong>Pantau di Cek Status</strong><span>Masukkan kode dan 4 digit akhir nomor HP.</span></li>
      </ol>
      <a class="card-link" href="{{ route('cek-status') }}">Sudah punya kode? Cek status &rarr;</a>
    </div>

    <ul class="daftar-layanan">
      <li>
        <a class="layanan-baris" href="{{ route('kunjungan.create') }}">
          <span class="layanan-nama">Kunjungan Tamu</span>
          <span class="layanan-info">Pilih tanggal dan tujuan kunjungan ke sekolah.</span>
          <span class="layanan-panah" aria-hidden="true">&rarr;</span>
        </a>
      </li>
      <li>
        <a class="layanan-baris" href="{{ route('lomba.index') }}">
          <span class="layanan-nama">Pendaftaran Lomba</span>
          <span class="layanan-info">
            @if ($lombaBuka->isNotEmpty())
              {{ $lombaBuka->count() }} lomba sedang dibuka, terdekat tutup {{ $lombaBuka->first()->deadline->translatedFormat('j M') }}
            @else
              Belum ada lomba yang dibuka.
            @endif
          </span>
          <span class="layanan-panah" aria-hidden="true">&rarr;</span>
        </a>
      </li>
      <li>
        <a class="layanan-baris" href="{{ route('reservasi.index') }}">
          <span class="layanan-nama">Sarana &amp; Barang</span>
          <span class="layanan-info">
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
          <span class="layanan-panah" aria-hidden="true">&rarr;</span>
        </a>
      </li>
      <li>
        <a class="layanan-baris" href="{{ route('kegiatan.index') }}">
          <span class="layanan-nama">Pendaftaran Kegiatan</span>
          <span class="layanan-info">
            @if ($kegiatanBerikut)
              {{ $kegiatanBerikut->nama_kegiatan }}, {{ $kegiatanBerikut->tanggal->translatedFormat('j M') }}
              &middot; {{ $kegiatanBerikut->penuh() ? 'kuota penuh' : 'sisa '.($kegiatanBerikut->kuota - $kegiatanBerikut->jumlahTerisi()).' kuota' }}
            @else
              Belum ada kegiatan terjadwal.
            @endif
          </span>
          <span class="layanan-panah" aria-hidden="true">&rarr;</span>
        </a>
      </li>
    </ul>
  </div>
</section>
