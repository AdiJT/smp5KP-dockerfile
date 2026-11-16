@extends('layouts.admin')

@section('title', 'Kegiatan')
@section('judul', 'Kegiatan Sekolah')
@section('subjudul', 'Pantau kuota dan konfirmasi peserta kegiatan.')

@section('demo', '1')

@section('content')
        <section class="card" style="padding:0">
          <div class="panel-head">
            <h2>Daftar Kegiatan</h2>
            <button class="btn btn-primary" type="button" data-drawer="drawerBuatAgenda">+ Buat Kegiatan</button>
          </div>
          <div class="table-wrap">
            <table id="tabelAgenda">
              <thead>
                <tr><th>Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Kuota</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                <tr id="arow1" data-terisi="28" data-kuota="40">
                  <td data-label="Kegiatan">Peringatan Hari Guru</td>
                  <td data-label="Tanggal">25 Nov 2026</td>
                  <td data-label="Lokasi">Aula Serbaguna</td>
                  <td data-label="Kuota">
                    <div class="spread tiny"><span class="quota-text">28/40</span><span>70%</span></div>
                    <div class="progress mt-8" style="min-width:120px"><span style="width:70%"></span></div>
                  </td>
                  <td data-label="Status"><span class="badge badge-success">Terbuka</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-agenda data-row="arow1" data-kegiatan="Peringatan Hari Guru">Kelola Peserta</button></div></td>
                </tr>
                <tr id="arow2" data-terisi="65" data-kuota="80">
                  <td data-label="Kegiatan">Class Meeting Semester Ganjil</td>
                  <td data-label="Tanggal">15 Des 2026</td>
                  <td data-label="Lokasi">Lapangan sekolah</td>
                  <td data-label="Kuota">
                    <div class="spread tiny"><span class="quota-text">65/80</span><span>81%</span></div>
                    <div class="progress mt-8" style="min-width:120px"><span style="width:81%"></span></div>
                  </td>
                  <td data-label="Status"><span class="badge badge-success">Terbuka</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-agenda data-row="arow2" data-kegiatan="Class Meeting Semester Ganjil">Kelola Peserta</button></div></td>
                </tr>
                <tr id="arow3" data-terisi="60" data-kuota="60">
                  <td data-label="Kegiatan">Sosialisasi SPMB 2027/2028</td>
                  <td data-label="Tanggal">10 Jan 2027</td>
                  <td data-label="Lokasi">Ruang Multimedia</td>
                  <td data-label="Kuota">
                    <div class="spread tiny"><span class="quota-text">60/60</span><span>100%</span></div>
                    <div class="progress mt-8" style="min-width:120px"><span style="width:100%"></span></div>
                  </td>
                  <td data-label="Status"><span class="badge badge-danger">Penuh</span></td>
                  <td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button" data-agenda data-row="arow3" data-kegiatan="Sosialisasi SPMB 2027/2028">Lihat Peserta</button></div></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
@endsection

@section('luar')
<aside class="drawer wide" id="drawerAgenda" aria-label="Peserta kegiatan" aria-hidden="true">
    <div class="drawer-head">
      <div>
        <h3 id="aKegiatan">Peringatan Hari Guru</h3>
        <p class="tiny muted mt-8">Konfirmasi peserta menambah hitungan kuota. Tolak peserta terkonfirmasi menguranginya.</p>
      </div>
      <button class="close-btn" type="button" data-close aria-label="Tutup">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
    <div class="drawer-body">
      <div data-peserta-panel="arow1" hidden>
        <div class="participant" data-peserta data-event="arow1" data-state="menunggu">
          <div><strong>Maria Goreti</strong><div class="tiny muted">0812 3456 7890</div></div>
          <span class="badge badge-warning">Menunggu</span>
          <div class="row"><button class="btn btn-text btn-sm" type="button" data-peserta-aksi="konfirmasi">Konfirmasi</button><button class="btn btn-text btn-sm danger" type="button" data-peserta-aksi="tolak">Tolak</button></div>
        </div>
        <div class="participant" data-peserta data-event="arow1" data-state="dikonfirmasi">
          <div><strong>Yohanes Tefa</strong><div class="tiny muted">0813 2233 4455</div></div>
          <span class="badge badge-success">Dikonfirmasi</span>
          <div class="row"><button class="btn btn-text btn-sm" type="button" data-peserta-aksi="konfirmasi">Konfirmasi</button><button class="btn btn-text btn-sm danger" type="button" data-peserta-aksi="tolak">Tolak</button></div>
        </div>
        <div class="participant" data-peserta data-event="arow1" data-state="menunggu">
          <div><strong>Fransiska Lobo</strong><div class="tiny muted">0852 1122 3344</div></div>
          <span class="badge badge-warning">Menunggu</span>
          <div class="row"><button class="btn btn-text btn-sm" type="button" data-peserta-aksi="konfirmasi">Konfirmasi</button><button class="btn btn-text btn-sm danger" type="button" data-peserta-aksi="tolak">Tolak</button></div>
        </div>
      </div>

      <div data-peserta-panel="arow2" hidden>
        <div class="participant" data-peserta data-event="arow2" data-state="dikonfirmasi">
          <div><strong>Kelas IX A</strong><div class="tiny muted">Wali kelas: Yuliana Lada</div></div>
          <span class="badge badge-success">Dikonfirmasi</span>
          <div class="row"><button class="btn btn-text btn-sm" type="button" data-peserta-aksi="konfirmasi">Konfirmasi</button><button class="btn btn-text btn-sm danger" type="button" data-peserta-aksi="tolak">Tolak</button></div>
        </div>
        <div class="participant" data-peserta data-event="arow2" data-state="menunggu">
          <div><strong>Kelas IX B</strong><div class="tiny muted">Wali kelas: Andreas Bau</div></div>
          <span class="badge badge-warning">Menunggu</span>
          <div class="row"><button class="btn btn-text btn-sm" type="button" data-peserta-aksi="konfirmasi">Konfirmasi</button><button class="btn btn-text btn-sm danger" type="button" data-peserta-aksi="tolak">Tolak</button></div>
        </div>
      </div>

      <div data-peserta-panel="arow3" hidden>
        <div class="participant" data-peserta data-event="arow3" data-state="dikonfirmasi">
          <div><strong>Orang tua calon siswa</strong><div class="tiny muted">60 peserta terkonfirmasi</div></div>
          <span class="badge badge-success">Dikonfirmasi</span>
        </div>
        <div class="note-box note-info mt-16">Kuota penuh. Pendaftaran baru tidak dapat dikonfirmasi sampai ada peserta yang ditolak.</div>
      </div>
    </div>
    <div class="drawer-foot">
      <span class="hint">Perubahan hanya berlaku di prototipe.</span>
      <button class="btn btn-outline" type="button" data-close>Tutup</button>
    </div>
  </aside>

  <aside class="drawer" id="drawerBuatAgenda" aria-label="Buat kegiatan" aria-hidden="true">
    <div class="drawer-head">
      <div><h3>Buat Kegiatan</h3><p class="tiny muted mt-8">Kegiatan baru langsung tampil di halaman publik.</p></div>
      <button class="close-btn" type="button" data-close aria-label="Tutup">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
    <div class="drawer-body">
      <div class="field">
        <label for="agNama">Nama Kegiatan <span class="req">*</span></label>
        <input id="agNama" type="text" placeholder="Contoh: Peringatan Hari Guru">
        <div class="error-text">Nama kegiatan wajib diisi.</div>
      </div>
      <div class="field">
        <label for="agTanggal">Tanggal <span class="req">*</span></label>
        <input id="agTanggal" type="date" value="2026-11-25">
        <div class="error-text">Tanggal wajib diisi.</div>
      </div>
      <div class="field">
        <label for="agLokasi">Lokasi <span class="req">*</span></label>
        <input id="agLokasi" type="text" placeholder="Contoh: Aula Serbaguna">
        <div class="error-text">Lokasi wajib diisi.</div>
      </div>
      <div class="field">
        <label for="agKuota">Kuota Peserta <span class="req">*</span></label>
        <input id="agKuota" type="number" min="1" placeholder="Contoh: 40">
        <div class="hint">Kuota dihitung dari peserta berstatus dikonfirmasi.</div>
        <div class="error-text">Kuota wajib diisi dengan angka lebih dari 0.</div>
      </div>
    </div>
    <div class="drawer-foot">
      <span class="hint">Peserta ditambahkan lewat halaman publik.</span>
      <button class="btn btn-primary" id="btnSimpanAgenda" type="button">Simpan</button>
    </div>
  </aside>
@endsection
