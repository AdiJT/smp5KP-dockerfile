@php($jatuhTempo = \App\Models\ReservasiSarana::with('item.sarana')->jatuhTempo()->get())
@if ($jatuhTempo->isNotEmpty())
  <section class="note-box note-warning" role="status" style="margin:0 0 20px">
    <strong>{{ $jatuhTempo->count() }} peminjaman hampir/sudah jatuh tempo</strong>
    <p class="small mt-8">Ingatkan peminjam lewat WhatsApp. Tombol membuka WhatsApp berisi pesan siap kirim; Anda yang menekan kirim.</p>
    <div class="stack-24 mt-16" style="gap:12px">
      @foreach ($jatuhTempo as $r)
        @php($selisih = today()->diffInDays($r->tanggalJatuhTempo(), false))
        <div class="row" style="justify-content:space-between;flex-wrap:wrap;gap:8px">
          <div>
            <a href="{{ route('admin.reservasi.show', $r) }}"><span class="table-code">{{ $r->kode_unik }}</span></a>
            {{ $r->nama }} &middot; {{ $r->namaSarana() }}
            <div class="tiny muted">Kembali {{ $r->tanggalJatuhTempo()->translatedFormat('j F Y') }} &middot;
              {{ $selisih < 0 ? 'terlambat '.abs($selisih).' hari' : ($selisih == 0 ? 'hari ini' : $selisih.' hari lagi') }}</div>
          </div>
          <div class="row" style="gap:8px">
            <a class="btn btn-outline btn-sm" href="{{ $r->linkIngatkanWa() }}" target="_blank" rel="noopener">Ingatkan via WhatsApp</a>
            <form method="POST" action="{{ route('admin.reservasi.kembali', $r) }}" onsubmit="return confirm('Tandai {{ $r->kode_unik }} sudah dikembalikan?')">
              @csrf @method('PUT')
              <button class="btn btn-primary btn-sm" type="submit">Sudah Dikembalikan</button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  </section>
@endif
