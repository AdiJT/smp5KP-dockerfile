@php
  $layanan = \App\Support\GrafikLayanan::LAYANAN;
  $namaStatus = \App\Support\GrafikLayanan::STATUS;
  $g = $grafik;
  $dua = $g['bulan'] === 12;
@endphp
<section class="grafik" id="grafik-layanan" aria-labelledby="judul-grafik">
  <div class="grafik-kepala">
    <div>
      <h2 id="judul-grafik">Grafik Layanan</h2>
      <p class="small muted">Pengajuan yang masuk dari empat layanan. Hanya terlihat oleh operator.</p>
    </div>
    <nav class="chips" aria-label="Periode grafik">
      <a class="chip {{ $g['bulan'] === 6 ? 'active' : '' }}" href="{{ route('dashboard', ['periode' => 6]) }}#grafik-layanan" @if ($g['bulan'] === 6) aria-current="true" @endif>6 bulan</a>
      <a class="chip {{ $g['bulan'] === 12 ? 'active' : '' }}" href="{{ route('dashboard', ['periode' => 12]) }}#grafik-layanan" @if ($g['bulan'] === 12) aria-current="true" @endif>12 bulan</a>
    </nav>
  </div>

  @if ($g['jumlah'] === 0)
    <div class="note-box note-info">Belum ada pengajuan pada {{ $g['bulan'] }} bulan terakhir. Grafik muncul setelah ada pengajuan masuk.</div>
  @else
    <div class="grafik-grid">
      <figure class="grafik-kartu">
        <figcaption>
          <h3>Pengajuan per bulan</h3>
          <p class="small muted">{{ $g['jumlah'] }} pengajuan dalam {{ $g['bulan'] }} bulan terakhir, dibagi per layanan.</p>
        </figcaption>

        <ul class="grafik-legenda" aria-label="Keterangan warna">
          @foreach ($layanan as $kunci => [$nama])
            <li><span class="kunci s-{{ $kunci }}" aria-hidden="true"></span>{{ $nama }} <strong>{{ $g['totalLayanan'][$kunci] }}</strong></li>
          @endforeach
        </ul>

        <div class="kolom-grafik {{ $dua ? 'dua-belas' : '' }}">
          <div class="sumbu-y" aria-hidden="true">
            @foreach ($g['tanda'] as $t)
              <span style="bottom: {{ $t / $g['puncak'] * 100 }}%">{{ $t }}</span>
            @endforeach
          </div>
          <div class="kolom-area" style="--n: {{ count($g['daftarBulan']) }}">
            @foreach ($g['tanda'] as $t)
              <i class="garis" style="bottom: {{ $t / $g['puncak'] * 100 }}%" aria-hidden="true"></i>
            @endforeach
            <div class="kolom-baris">
              @foreach ($g['daftarBulan'] as $kunciBulan => $b)
                @php
                  $baris = [];
                  foreach ($layanan as $kunci => [$nama]) {
                      $baris[] = ['nama' => $nama, 'nilai' => $g['perBulan'][$kunciBulan][$kunci], 'kelas' => 's-'.$kunci];
                  }
                  $total = $g['totalBulan'][$kunciBulan];
                  $paling = $total > 0 && $total === max($g['totalBulan']);
                @endphp
                <div class="kolom" tabindex="0" data-grafik="{{ json_encode(['judul' => $b['penuh'], 'baris' => $baris, 'total' => $total]) }}" aria-label="{{ $b['penuh'] }}: {{ $total }} pengajuan">
                  @if ($paling)<span class="kolom-nilai">{{ $total }}</span>@endif
                  <div class="tumpukan" style="height: {{ $total / $g['puncak'] * 100 }}%">
                    @foreach ($layanan as $kunci => [$nama])
                      @if ($g['perBulan'][$kunciBulan][$kunci] > 0)
                        <span class="seg s-{{ $kunci }}" style="flex: {{ $g['perBulan'][$kunciBulan][$kunci] }} 1 0"></span>
                      @endif
                    @endforeach
                  </div>
                </div>
              @endforeach
            </div>
          </div>
          <div class="sumbu-x" style="--n: {{ count($g['daftarBulan']) }}" aria-hidden="true">
            @foreach ($g['daftarBulan'] as $b)
              <span>{{ $b['singkat'] }}@if ($b['singkat'] === 'Jan')<small>{{ $b['tahun'] }}</small>@endif</span>
            @endforeach
          </div>
        </div>

        <details class="grafik-tabel">
          <summary>Lihat sebagai tabel</summary>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Bulan</th>@foreach ($layanan as [$nama])<th>{{ $nama }}</th>@endforeach<th>Total</th></tr></thead>
              <tbody>
                @foreach ($g['daftarBulan'] as $kunciBulan => $b)
                  <tr><td data-label="Bulan">{{ $b['penuh'] }}</td>@foreach ($layanan as $kunci => $x)<td data-label="{{ $x[0] }}">{{ $g['perBulan'][$kunciBulan][$kunci] }}</td>@endforeach<td data-label="Total"><strong>{{ $g['totalBulan'][$kunciBulan] }}</strong></td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </details>
      </figure>

      <figure class="grafik-kartu">
        <figcaption>
          <h3>Status pengajuan per layanan</h3>
          <p class="small muted">Dalam {{ $g['bulan'] }} bulan terakhir. Revisi lomba dihitung menunggu.</p>
        </figcaption>

        <ul class="grafik-legenda" aria-label="Keterangan status">
          <li><svg class="ikon" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="6.5" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5V8l2.5 1.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><span class="kunci st-menunggu" aria-hidden="true"></span>Menunggu</li>
          <li><svg class="ikon" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8.5l3.2 3L13 4.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="kunci st-disetujui" aria-hidden="true"></span>Disetujui</li>
          <li><svg class="ikon" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 4l8 8M12 4l-8 8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><span class="kunci st-ditolak" aria-hidden="true"></span>Ditolak</li>
        </ul>

        <div class="batang-grafik">
          @foreach ($layanan as $kunci => [$nama])
            @php
              $baris = [];
              foreach ($namaStatus as $ks => $ns) {
                  $baris[] = ['nama' => $ns, 'nilai' => $g['status'][$kunci][$ks], 'kelas' => 'st-'.$ks];
              }
              $total = $g['totalStatus'][$kunci];
            @endphp
            <div class="batang-baris">
              <div class="batang-nama">{{ $nama }}</div>
              <div class="batang-lintasan" tabindex="0" data-grafik="{{ json_encode(['judul' => $nama, 'baris' => $baris, 'total' => $total]) }}" aria-label="{{ $nama }}: {{ $g['status'][$kunci]['menunggu'] }} menunggu, {{ $g['status'][$kunci]['disetujui'] }} disetujui, {{ $g['status'][$kunci]['ditolak'] }} ditolak">
                <div class="batang-isi" style="width: {{ $total / $g['maksStatus'] * 100 }}%">
                  @foreach ($namaStatus as $ks => $ns)
                    @if ($g['status'][$kunci][$ks] > 0)
                      <span class="seg st-{{ $ks }}" style="flex: {{ $g['status'][$kunci][$ks] }} 1 0"><span class="st-angka">{{ $g['status'][$kunci][$ks] }}</span></span>
                    @endif
                  @endforeach
                </div>
              </div>
              <div class="batang-total">{{ $total }}</div>
            </div>
          @endforeach
        </div>

        <details class="grafik-tabel">
          <summary>Lihat sebagai tabel</summary>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Layanan</th>@foreach ($namaStatus as $ns)<th>{{ $ns }}</th>@endforeach<th>Total</th></tr></thead>
              <tbody>
                @foreach ($layanan as $kunci => [$nama])
                  <tr><td data-label="Layanan">{{ $nama }}</td>@foreach ($namaStatus as $ks => $ns)<td data-label="{{ $ns }}">{{ $g['status'][$kunci][$ks] }}</td>@endforeach<td data-label="Total"><strong>{{ $g['totalStatus'][$kunci] }}</strong></td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </details>
      </figure>
    </div>
  @endif
</section>
