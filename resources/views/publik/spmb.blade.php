@extends('layouts.publik')

@section('title', $spmb ? 'Informasi SPMB '.$spmb->tahun_ajaran : 'Informasi SPMB')

@section('content')
  <main id="konten">
    <section class="page-head">
      <div class="container">
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><span>SPMB</span></div>
        <h1>SPMB{{ $spmb ? ' '.$spmb->tahun_ajaran : '' }}</h1>
        <p class="lead">Sistem Penerimaan Murid Baru (SPMB, sebelumnya PPDB) {{ $profil->nama_sekolah }}. Pendaftaran dilakukan melalui portal resmi Dinas Pendidikan Kota Kupang; halaman ini merangkum jadwal, jalur, dan persyaratannya.</p>
        @if ($spmb)
          <div class="row mt-24">
            <span class="badge {{ $spmb->status === 'dibuka' ? 'badge-success' : ($spmb->status === 'ditutup' ? 'badge-neutral' : 'badge-warning') }}">{{ $spmb->namaStatus() }}</span>
            @if ($spmb->kuota)<span class="tiny muted">Kuota {{ $spmb->kuota }} murid</span>@endif
            @if ($spmb->link_portal)
              <a class="btn btn-primary btn-sm" href="{{ $spmb->link_portal }}" target="_blank" rel="noopener">Buka Portal SPMB Resmi</a>
            @else
              <span class="tiny muted">Tautan portal resmi belum diumumkan.</span>
            @endif
          </div>
        @endif
      </div>
    </section>

    <section class="section">
      <div class="container split-form">
        <div class="stack-24">
          <div class="note-box note-warning" style="margin-top:0">Website sekolah <strong>tidak menerima pendaftaran SPMB</strong>. Seluruh pendaftaran, seleksi, dan pengumuman hasil mengikuti sistem resmi Dinas Pendidikan Kota Kupang.</div>

          @if (! $spmb)
            <div class="card center" style="padding:40px"><h3>Informasi SPMB belum tersedia</h3><p class="small muted mt-8">Informasi akan diumumkan di sini.</p></div>
          @else
            <section class="card" style="padding:0">
              <div class="panel-head"><h2>Jadwal SPMB</h2><span class="badge badge-neutral">Tahun Ajaran {{ $spmb->tahun_ajaran }}</span></div>
              @if ($spmb->jadwal->isEmpty())
                <p class="small muted" style="padding:16px 20px">Jadwal belum diumumkan.</p>
              @else
                <div class="table-wrap">
                  <table>
                    <thead><tr><th>Tahap</th><th>Tanggal</th><th>Keterangan</th></tr></thead>
                    <tbody>
                      @foreach ($spmb->jadwal as $j)
                        <tr><td data-label="Tahap">{{ $j->tahap }}</td><td data-label="Tanggal">{{ $j->rentang() }}</td><td data-label="Keterangan">{{ $j->keterangan }}</td></tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @endif
            </section>

            @if ($spmb->daftarSyarat())
              <section class="card">
                <h2 style="font-size:20px">Persyaratan Umum</h2>
                <ul class="small muted mt-16" style="padding-left:20px; display:grid; gap:8px">
                  @foreach ($spmb->daftarSyarat() as $syarat)
                    <li>{{ $syarat }}</li>
                  @endforeach
                </ul>
              </section>
            @endif
          @endif

          <section class="card">
            <h2 style="font-size:20px">Jalur Pendaftaran</h2>
            <p class="small muted mt-8">Jalur yang berlaku dan besar kuotanya mengikuti petunjuk teknis Dinas Pendidikan setiap tahun.</p>
            <div class="grid grid-2 mt-24">
              <div><h3>Jalur Domisili</h3><p class="small muted">Untuk calon murid yang berdomisili di wilayah yang ditetapkan Dinas.</p></div>
              <div><h3>Jalur Afirmasi</h3><p class="small muted">Untuk murid dari keluarga tidak mampu dan penyandang disabilitas.</p></div>
              <div><h3>Jalur Prestasi</h3><p class="small muted">Berdasarkan nilai rapor, prestasi akademik, atau non-akademik.</p></div>
              <div><h3>Jalur Mutasi</h3><p class="small muted">Untuk anak dari orang tua/wali yang pindah tugas, serta anak guru.</p></div>
            </div>
          </section>

          <section class="card">
            <h2 style="font-size:20px">Alur Pendaftaran</h2>
            <div class="stack mt-16">
              <div class="agenda-item"><div class="date-block"><strong>1</strong><span>Daftar</span></div><div><h3>Daftar di portal SPMB Dinas</h3><p class="small muted">Isi data diri dan unggah berkas.</p></div></div>
              <div class="agenda-item"><div class="date-block"><strong>2</strong><span>Verifikasi</span></div><div><h3>Datang ke sekolah</h3><p class="small muted">Bawa berkas asli sesuai jadwal jalur.</p></div></div>
              <div class="agenda-item"><div class="date-block"><strong>3</strong><span>Hasil</span></div><div><h3>Cek pengumuman</h3><p class="small muted">Lihat hasil seleksi di portal atau papan sekolah.</p></div></div>
              <div class="agenda-item"><div class="date-block"><strong>4</strong><span>Daftar Ulang</span></div><div><h3>Konfirmasi penerimaan</h3><p class="small muted">Lakukan daftar ulang sebelum batas waktu.</p></div></div>
            </div>
          </section>
        </div>

        <aside class="stack-24">
          <section class="card">
            <h3>Butuh Bantuan?</h3>
            <p class="small muted mt-8">Hubungi sekolah pada hari kerja.</p>
            <dl class="inline mt-16">
              @if ($profil->telepon)<div><dt>Telepon</dt><dd>{{ $profil->telepon }}</dd></div>@endif
              @if ($profil->email)<div><dt>Email</dt><dd>{{ $profil->email }}</dd></div>@endif
            </dl>
            <a class="btn btn-outline btn-block mt-16" href="{{ route('dokumen') }}">Dokumen &amp; Tautan</a>
          </section>
          <section class="card">
            <h3>Informasi Sekolah</h3>
            <dl class="inline mt-16">
              @if ($profil->npsn)<div><dt>NPSN</dt><dd>{{ $profil->npsn }}</dd></div>@endif
              @if ($profil->akreditasi)<div><dt>Akreditasi</dt><dd>{{ $profil->akreditasi }}</dd></div>@endif
              @if ($profil->alamat)<div><dt>Alamat</dt><dd>{{ $profil->alamat }}</dd></div>@endif
            </dl>
          </section>
        </aside>
      </div>
    </section>
  </main>
@endsection
