@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul', 'Dashboard')
@section('subjudul', 'Ringkasan isi website, '.now()->translatedFormat('j F Y').'.')

@section('content')
        <div class="grid grid-4">
          <article class="card stat-card">
            <div class="stat-num">{{ $terbit }}</div>
            <div class="stat-label">Berita Terbit</div>
            <a class="stat-link" href="{{ route('admin.berita.index', ['status' => 'terbit']) }}">Lihat &rarr;</a>
          </article>
          <article class="card stat-card">
            <div class="stat-num">{{ $draf }}</div>
            <div class="stat-label">Berita Draf</div>
            <a class="stat-link" href="{{ route('admin.berita.index', ['status' => 'draf']) }}">Lihat &rarr;</a>
          </article>
          <article class="card stat-card">
            <div class="stat-num">{{ $guru }}</div>
            <div class="stat-label">Guru &amp; Staf Aktif</div>
            <a class="stat-link" href="{{ route('admin.guru.index') }}">Lihat &rarr;</a>
          </article>
          <article class="card stat-card">
            <div class="stat-num">{{ $prestasi }}</div>
            <div class="stat-label">Prestasi</div>
            <a class="stat-link" href="{{ route('admin.prestasi.index') }}">Lihat &rarr;</a>
          </article>
        </div>

        <div class="admin-grid mt-24">
          <section class="card" style="padding:0">
            <div class="panel-head"><h2>Berita Terbaru</h2><a class="btn btn-text btn-sm" href="{{ route('admin.berita.index') }}">Semua berita</a></div>
            <div class="table-wrap">
              <table>
                <thead><tr><th>Judul</th><th>Status</th><th>Tanggal</th></tr></thead>
                <tbody>
                  @forelse ($beritaTerbaru as $b)
                    <tr>
                      <td data-label="Judul"><a href="{{ route('admin.berita.edit', $b) }}">{{ $b->judul }}</a></td>
                      <td data-label="Status"><span class="badge {{ $b->status === 'terbit' ? 'badge-success' : 'badge-neutral' }}">{{ ucfirst($b->status) }}</span></td>
                      <td data-label="Tanggal">{{ $b->tanggal->translatedFormat('j M Y') }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="3" class="muted">Belum ada berita.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </section>

          <aside class="stack-24">
            <section class="card">
              <h3>Akses Cepat</h3>
              <div class="quick-grid mt-16">
                <a class="btn btn-outline btn-block" href="{{ route('admin.berita.create') }}">Tulis Berita</a>
                <a class="btn btn-outline btn-block" href="{{ route('admin.guru.create') }}">Tambah Guru/Staf</a>
                <a class="btn btn-outline btn-block" href="{{ route('admin.prestasi.create') }}">Tambah Prestasi</a>
                <a class="btn btn-outline btn-block" href="{{ route('admin.galeri.create') }}">Unggah Foto</a>
                <a class="btn btn-outline btn-block" href="{{ route('admin.spmb') }}">Pengumuman &amp; SPMB</a>
              </div>
            </section>
            <section class="card">
              <h3>Layanan</h3>
              <p class="small muted mt-8">Kunjungan, Lomba, Reservasi Sarana, dan Kegiatan masih berupa prototipe tampilan dan belum menyimpan data. Antrean pengajuan akan muncul di sini setelah fitur tersebut dibangun.</p>
            </section>
          </aside>
        </div>
@endsection
