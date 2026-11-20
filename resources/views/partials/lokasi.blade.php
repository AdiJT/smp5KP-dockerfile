<div class="lokasi-grid">
  <div class="lokasi-info">
    <h3>{{ $profil->nama_sekolah }}</h3>
    @if (filled($profil->alamat))<p class="mt-8">{{ $profil->alamat }}</p>@endif
    @if (filled($profil->telepon))<p class="small muted mt-8">Telepon: {{ $profil->telepon }}</p>@endif
    @if (filled($profil->email))<p class="small muted mt-8">Email: {{ $profil->email }}</p>@endif
    <div class="hero-actions" style="margin-top:20px">
      <a class="btn btn-primary" href="{{ $profil->urlBukaPeta() }}" target="_blank" rel="noopener">Buka di Google Maps</a>
    </div>
  </div>
  <div class="lokasi-peta">
    <iframe src="{{ $profil->urlPetaEmbed() }}" title="Peta lokasi {{ $profil->nama_sekolah }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
  </div>
</div>
