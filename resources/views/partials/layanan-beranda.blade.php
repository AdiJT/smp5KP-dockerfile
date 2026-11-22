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
          <span class="ubin-info">Daftarkan siswa untuk lomba yang dibuka sekolah.</span>
          <span class="ubin-aksi">Daftar <span aria-hidden="true">&rarr;</span></span>
        </a>
      </li>
      <li>
        <a class="layanan-ubin ubin-biru" href="{{ route('reservasi.index') }}">
          <span class="ubin-nomor" aria-hidden="true">03</span>
          <span class="ubin-nama">Sarana &amp; Barang</span>
          <span class="ubin-info">Pinjam aula, ruang, atau barang milik sekolah.</span>
          <span class="ubin-aksi">Pinjam <span aria-hidden="true">&rarr;</span></span>
        </a>
      </li>
      <li>
        <a class="layanan-ubin ubin-garis" href="{{ route('kegiatan.index') }}">
          <span class="ubin-nomor" aria-hidden="true">04</span>
          <span class="ubin-nama">Pendaftaran Kegiatan</span>
          <span class="ubin-info">Ikuti kegiatan sekolah, kuota peserta terbatas.</span>
          <span class="ubin-aksi">Daftar <span aria-hidden="true">&rarr;</span></span>
        </a>
      </li>
    </ul>
  </div>
</section>
