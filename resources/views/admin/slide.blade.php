@extends('layouts.admin')

@section('title', 'Slide Beranda')
@section('judul', 'Slide Beranda')
@section('subjudul', 'Foto penggeser otomatis di beranda, tepat di atas Berita Terbaru.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="admin-grid">
          <div class="stack-24">
            <form class="card" method="POST" action="{{ route('admin.slide.update') }}" id="formSlide">
              @csrf @method('PUT')
              <div class="spread">
                <div>
                  <h2 style="font-size:20px">Foto di Slide</h2>
                  <p class="small muted">{{ $slide->count() }} dari {{ $maks }} foto. Foto tampil berurutan dari angka urutan terkecil.</p>
                </div>
              </div>

              @if ($errors->has('urutan.*') || $errors->has('keterangan.*'))
                <div class="note-box note-danger" role="alert" style="margin-top:16px">Periksa kembali isian yang bertanda merah.</div>
              @endif

              @forelse ($slide as $s)
                <div class="berkas-saat-ini" style="margin-top:16px;align-items:flex-start">
                  <figure class="slide mini tampil-{{ old('tampilan.'.$s->id, $s->tampilan) }}" style="--foto: url('{{ $s->fotoUrl() }}')" data-pratinjau-slide><img src="{{ $s->fotoUrl() }}" alt="Slide {{ $loop->iteration }}" draggable="false"></figure>
                  <div class="grow" style="min-width:200px;display:grid;gap:10px">
                    <div class="field" style="margin:0">
                      <label for="ket{{ $s->id }}">Keterangan (opsional)</label>
                      <input id="ket{{ $s->id }}" name="keterangan[{{ $s->id }}]" type="text" maxlength="150" value="{{ old('keterangan.'.$s->id, $s->keterangan) }}" placeholder="Tampil di bawah foto">
                    </div>
                    <div class="field" style="margin:0">
                      <label for="tamp{{ $s->id }}">Tampilan foto</label>
                      <select id="tamp{{ $s->id }}" name="tampilan[{{ $s->id }}]" data-tampilan-pilih>
                        @foreach (\App\Models\SlideBeranda::TAMPILAN as $nilai => $label)
                          <option value="{{ $nilai }}" @selected(old('tampilan.'.$s->id, $s->tampilan) === $nilai)>{{ $label }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="row" style="align-items:flex-end;gap:12px">
                      <div class="field" style="margin:0;width:110px">
                        <label for="urut{{ $s->id }}">Urutan</label>
                        <input id="urut{{ $s->id }}" name="urutan[{{ $s->id }}]" type="number" min="1" max="999" value="{{ old('urutan.'.$s->id, $s->urutan) }}" required>
                      </div>
                      <button class="btn btn-text btn-sm danger" type="submit" form="hapus-{{ $s->id }}" onclick="return confirm('Hapus foto ini dari slide?')">Hapus foto</button>
                    </div>
                  </div>
                </div>
              @empty
                <p class="small muted" style="margin-top:16px">Belum ada foto. Slide tidak tampil di beranda sampai ada foto.</p>
              @endforelse

              @if ($slide->isNotEmpty())
                <div class="form-actions melekat">
                  <button class="btn btn-primary" type="submit">Simpan Keterangan &amp; Urutan</button>
                  <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
                </div>
              @endif
            </form>
            @foreach ($slide as $s)
              <form id="hapus-{{ $s->id }}" method="POST" action="{{ route('admin.slide.hapus', $s) }}" hidden>@csrf @method('DELETE')</form>
            @endforeach
          </div>

          <aside class="stack-24">
            <form class="card" method="POST" action="{{ route('admin.slide.store') }}" enctype="multipart/form-data">
              @csrf
              <h3>Tambah Foto</h3>
              @if ($slide->count() >= $maks)
                <p class="small muted mt-8">Slide sudah penuh ({{ $maks }} foto). Hapus sebagian untuk menambah.</p>
              @else
                <div class="field mt-16 {{ $errors->has('foto') || $errors->has('foto.*') ? 'invalid' : '' }}">
                  <label for="foto">Pilih foto (boleh banyak)</label>
                  <input id="foto" name="foto[]" type="file" accept=".jpg,.jpeg,.png" multiple required>
                  <div class="hint">JPG atau PNG, maksimal 5 MB per foto. Foto mendatar (16:9) paling pas. Untuk foto lain, atur &ldquo;Tampilan foto&rdquo; di daftar: <strong>Utuh</strong> menampilkan seluruh foto tanpa dipotong. Sisa tempat: {{ $maks - $slide->count() }}. Unggah 3 sampai 4 foto sekali jalan agar tidak melebihi batas server.</div>
                  <div class="error-text">{{ $errors->first('foto') ?: $errors->first('foto.*') }}</div>
                </div>
                <button class="btn btn-primary" type="submit">Unggah</button>
              @endif
            </form>
            <section class="card">
              <h3>Pratinjau</h3>
              <p class="small muted mt-8">Slide berputar otomatis tiap 5 detik, berhenti saat disentuh atau diarahkan kursor, dan bisa digeser dengan tombol atau usapan jari.</p>
              <a class="btn btn-outline btn-block mt-16" href="{{ route('beranda') }}#slide" target="_blank" rel="noopener">Lihat di Beranda</a>
            </section>
          </aside>
        </div>
@endsection
