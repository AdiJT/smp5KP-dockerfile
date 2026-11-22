{{-- Kolom unggah gambar di form admin: pratinjau gambar sekarang + centang hapus. Parameter: $model, $kolom, $label, $hint, $lebar (opsional). --}}
<div class="field {{ $errors->has($kolom) ? 'invalid' : '' }}">
  <label for="{{ $kolom }}">{{ $label }}</label>
  @if ($model->{$kolom})
    <div class="berkas-saat-ini">
      <img src="{{ $model->urlFoto($kolom) }}" alt="{{ $label }} saat ini" style="max-width:{{ $lebar ?? 240 }}px">
      <label class="check"><input type="checkbox" name="hapus[]" value="{{ $kolom }}"> Hapus gambar ini <span class="muted">(berlaku setelah Simpan Perubahan)</span></label>
    </div>
  @endif
  <input id="{{ $kolom }}" name="{{ $kolom }}" type="file" accept=".jpg,.jpeg,.png">
  <div class="hint">{!! $hint !!}{{ $model->{$kolom} ? ' Pilih file baru hanya jika ingin mengganti.' : '' }}</div>
  <div class="error-text">{{ $errors->first($kolom) }}</div>
</div>
