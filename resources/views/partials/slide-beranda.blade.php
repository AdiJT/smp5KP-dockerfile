@if ($slide->isNotEmpty())
<section class="section-tight" id="slide" aria-roledescription="carousel" aria-label="Foto kegiatan sekolah">
  <div class="container">
    <div class="slider" data-slider>
      <div class="slider-track" tabindex="0" aria-live="off">
        @foreach ($slide as $s)
          <figure class="slide tampil-{{ $s->tampilan }}" style="--foto: url('{{ $s->fotoUrl() }}')" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $loop->count }}">
            <img src="{{ $s->fotoUrl() }}" alt="{{ $s->keterangan ?: 'Foto kegiatan SMPN 5 Kupang' }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}" draggable="false">
            @if (filled($s->keterangan))<figcaption>{{ $s->keterangan }}</figcaption>@endif
          </figure>
        @endforeach
      </div>
      @if ($slide->count() > 1)
        <button class="slider-btn prev" type="button" aria-label="Foto sebelumnya">&#8249;</button>
        <button class="slider-btn next" type="button" aria-label="Foto berikutnya">&#8250;</button>
        <div class="slider-info" aria-hidden="true">1 / {{ $slide->count() }}</div>
      @endif
    </div>
  </div>
</section>
@endif
