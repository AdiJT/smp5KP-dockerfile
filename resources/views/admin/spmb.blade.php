@extends('layouts.admin')

@section('title', 'Pengumuman & SPMB')
@section('judul', 'Pengumuman & SPMB')
@section('subjudul', 'Kelola banner pengumuman dan informasi penerimaan murid baru.')

@section('content')
        @if (session('sukses'))
          <div class="note-box note-info" role="status" style="margin:0 0 20px">{{ session('sukses') }}</div>
        @endif

        <div class="admin-grid">
          <div class="stack-24">
            <form class="card" method="POST" action="{{ route('admin.spmb.teks') }}">
              @csrf @method('PUT')
              <h2 style="font-size:20px">Teks Berjalan Beranda</h2>
              <p class="small muted mt-8">Tampil sebagai tulisan bergerak tepat di bawah foto latar beranda.</p>
              <div class="field mt-24 {{ $errors->has('teks_berjalan') ? 'invalid' : '' }}">
                <label for="teks_berjalan">Isi teks berjalan</label>
                <textarea id="teks_berjalan" name="teks_berjalan" rows="3" maxlength="500" placeholder="Contoh: Penerimaan murid baru dibuka 1 Juni  |  Libur semester mulai 20 Desember">{{ old('teks_berjalan', $teksBerjalan) }}</textarea>
                <div class="hint">Satu baris = satu pesan; beberapa pesan dipisah tanda titik di tampilan. Maksimal 500 karakter. Kosongkan lalu simpan untuk menyembunyikan.</div>
                <div class="error-text">{{ $errors->first('teks_berjalan') }}</div>
              </div>
              <div class="form-actions">
                <button class="btn btn-primary" type="submit">Simpan Teks Berjalan</button>
                <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
              </div>
            </form>

            <form class="card" method="POST" action="{{ route('admin.spmb.banner') }}">
              @csrf @method('PUT')
              <h2 style="font-size:20px">Banner Pengumuman</h2>
              <p class="small muted mt-8">Tampil di bagian paling atas semua halaman publik.</p>

              <div class="field mt-24 {{ $errors->has('teks') ? 'invalid' : '' }}">
                <label for="teks">Teks pengumuman <span class="req">*</span></label>
                <input id="teks" name="teks" type="text" maxlength="120" value="{{ old('teks', $banner->teks) }}" required>
                <div class="hint">Maksimal 120 karakter.</div>
                <div class="error-text">{{ $errors->first('teks') }}</div>
              </div>
              <div class="grid grid-2">
                <div class="field {{ $errors->has('tautan') ? 'invalid' : '' }}">
                  <label for="tautan">Tautan &ldquo;Selengkapnya&rdquo;</label>
                  <input id="tautan" name="tautan" type="text" maxlength="255" value="{{ old('tautan', $banner->tautan) }}" placeholder="/spmb atau https://...">
                  <div class="hint">Kosongkan jika tidak ada. Alamat di situs ini diawali /, mis. /spmb atau /berita.</div>
                  <div class="error-text">{{ $errors->first('tautan') }}</div>
                </div>
                <div class="field {{ $errors->has('tampil_sampai') ? 'invalid' : '' }}">
                  <label for="tampil_sampai">Tampil sampai</label>
                  <input id="tampil_sampai" name="tampil_sampai" type="date" value="{{ old('tampil_sampai', $banner->tampil_sampai?->format('Y-m-d')) }}">
                  <div class="hint">Kosongkan jika tanpa batas waktu.</div>
                  <div class="error-text">{{ $errors->first('tampil_sampai') }}</div>
                </div>
              </div>
              <label class="check" style="margin-bottom:20px">
                <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $banner->aktif))> Tampilkan banner di situs
              </label>
              <div class="form-actions">
                <button class="btn btn-primary" type="submit">Simpan Banner</button>
                <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
              </div>
            </form>

            <form class="card" method="POST" action="{{ route('admin.spmb.info') }}">
              @csrf @method('PUT')
              <h2 style="font-size:20px">Informasi SPMB</h2>
              <p class="small muted mt-8">Website hanya menyajikan informasi. Pendaftaran tetap melalui portal resmi Dinas Pendidikan Kota Kupang.</p>
              <div class="grid grid-2 mt-24">
                <div class="field {{ $errors->has('tahun_ajaran') ? 'invalid' : '' }}">
                  <label for="tahun_ajaran">Tahun ajaran <span class="req">*</span></label>
                  <input id="tahun_ajaran" name="tahun_ajaran" type="text" maxlength="9" value="{{ old('tahun_ajaran', $spmb->tahun_ajaran) }}" placeholder="2027/2028" required>
                  <div class="error-text">{{ $errors->first('tahun_ajaran') }}</div>
                </div>
                <div class="field {{ $errors->has('status') ? 'invalid' : '' }}">
                  <label for="status">Status di halaman publik</label>
                  <select id="status" name="status">
                    @foreach (\App\Models\Spmb::STATUS as $nilai => $label)
                      <option value="{{ $nilai }}" @selected(old('status', $spmb->status) === $nilai)>{{ $label }}</option>
                    @endforeach
                  </select>
                  <div class="error-text">{{ $errors->first('status') }}</div>
                </div>
                <div class="field {{ $errors->has('kuota') ? 'invalid' : '' }}">
                  <label for="kuota">Kuota murid baru</label>
                  <input id="kuota" name="kuota" type="number" min="0" value="{{ old('kuota', $spmb->kuota) }}">
                  <div class="error-text">{{ $errors->first('kuota') }}</div>
                </div>
                <div class="field {{ $errors->has('link_portal') ? 'invalid' : '' }}">
                  <label for="link_portal">Tautan portal SPMB Dinas</label>
                  <input id="link_portal" name="link_portal" type="url" maxlength="255" value="{{ old('link_portal', $spmb->link_portal) }}" placeholder="https://...">
                  <div class="hint">Diisi saat Dinas mengumumkan alamat portal.</div>
                  <div class="error-text">{{ $errors->first('link_portal') }}</div>
                </div>
              </div>
              <div class="field {{ $errors->has('persyaratan') ? 'invalid' : '' }}">
                <label for="persyaratan">Persyaratan umum (satu baris satu syarat)</label>
                <textarea id="persyaratan" name="persyaratan" rows="5">{{ old('persyaratan', $spmb->persyaratan) }}</textarea>
                <div class="error-text">{{ $errors->first('persyaratan') }}</div>
              </div>
              <div class="form-actions">
                <button class="btn btn-primary" type="submit">Simpan Informasi</button>
                <button class="btn btn-outline" type="reset">Batalkan Perubahan</button>
                <a class="btn btn-text" href="{{ route('spmb') }}" target="_blank" rel="noopener">Lihat halaman SPMB</a>
              </div>
            </form>
          </div>

          <aside class="stack-24">
            <section class="card" style="padding:0">
              <div class="panel-head"><h3>Jadwal SPMB</h3></div>
              <div class="table-wrap">
                <table>
                  <thead><tr><th>Tahap</th><th>Tanggal</th><th></th></tr></thead>
                  <tbody>
                    @forelse ($spmb->jadwal as $j)
                      <tr>
                        <td data-label="Tahap">{{ $j->tahap }}@if ($j->keterangan)<div class="tiny muted">{{ $j->keterangan }}</div>@endif</td>
                        <td data-label="Tanggal">{{ $j->rentang() }}</td>
                        <td data-label="Aksi">
                          <form method="POST" action="{{ route('admin.spmb.jadwal.hapus', $j) }}" onsubmit="return confirm('Hapus tahap ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-text btn-sm danger" type="submit">Hapus</button>
                          </form>
                        </td>
                      </tr>
                    @empty
                      <tr><td colspan="3" class="muted">Belum ada jadwal.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </section>

            <form class="card" method="POST" action="{{ route('admin.spmb.jadwal.tambah') }}">
              @csrf
              <h3>Tambah Tahap</h3>
              @if ($errors->has('jadwal'))
                <div class="note-box note-danger" role="alert">{{ $errors->first('jadwal') }}</div>
              @endif
              <div class="field mt-16 {{ $errors->has('tahap') ? 'invalid' : '' }}">
                <label for="tahap">Tahap <span class="req">*</span></label>
                <input id="tahap" name="tahap" type="text" maxlength="150" value="{{ old('tahap') }}" required>
                <div class="error-text">{{ $errors->first('tahap') }}</div>
              </div>
              <div class="grid-2-sm">
                <div class="field {{ $errors->has('tanggal_mulai') ? 'invalid' : '' }}">
                  <label for="tanggal_mulai">Mulai <span class="req">*</span></label>
                  <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai') }}" required>
                  <div class="error-text">{{ $errors->first('tanggal_mulai') }}</div>
                </div>
                <div class="field {{ $errors->has('tanggal_selesai') ? 'invalid' : '' }}">
                  <label for="tanggal_selesai">Selesai</label>
                  <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai') }}">
                  <div class="error-text">{{ $errors->first('tanggal_selesai') }}</div>
                </div>
              </div>
              <div class="field">
                <label for="keterangan">Keterangan</label>
                <input id="keterangan" name="keterangan" type="text" maxlength="255" value="{{ old('keterangan') }}">
              </div>
              <button class="btn btn-outline btn-block" type="submit">+ Tambah Tahap</button>
              <div class="hint mt-8">Untuk mengubah tahap, hapus lalu tambah ulang.</div>
            </form>
          </aside>
        </div>
@endsection
