<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Pratinjau Surat Peminjaman {{ $kode }}</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; background: #d9dde4; font-family: Arial, sans-serif; color: #1C2B33; }
    .bar { position: sticky; top: 0; z-index: 10; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; padding: 10px 16px; background: #1B3A7A; color: #fff; font-size: 14px; }
    .bar .info { flex: 1; min-width: 180px; opacity: .92; }
    .bar a, .bar button { border: 0; border-radius: 8px; padding: 10px 18px; font: 700 14px Arial, sans-serif; text-decoration: none; cursor: pointer; background: #FFC928; color: #1C2B33; }
    .bar a.sekunder { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.6); font-weight: 400; }
    .bar form { margin: 0; }
    #kertas { padding: 16px 8px 40px; overflow-x: auto; }
    #kertas .docx-wrapper { background: transparent !important; padding: 0 !important; align-items: center; }
    #kertas .docx-wrapper > section.docx { box-shadow: 0 2px 14px rgba(0,0,0,.25); margin-bottom: 16px !important; }
    #status { text-align: center; padding: 40px 16px; font-size: 15px; }
    #status.galat { color: #8a1c1c; }
  </style>
</head>
<body>
  <div class="bar">
    <span class="info">Pratinjau surat <strong>{{ $kode }}</strong>. Periksa isinya, lalu unduh untuk dicetak dan dimintakan paraf.</span>
    @if ($unduh['metode'] === 'post')
      <form method="POST" action="{{ $unduh['url'] }}">
        @csrf
        @foreach ($unduh['data'] as $nama => $nilai)<input type="hidden" name="{{ $nama }}" value="{{ $nilai }}">@endforeach
        <input type="hidden" name="unduh" value="1">
        <button type="submit">Unduh Surat (Word)</button>
      </form>
    @else
      <a href="{{ $unduh['url'] }}">Unduh Surat (Word)</a>
    @endif
    <a class="sekunder" href="{{ $kembali['url'] }}">{{ $kembali['label'] }}</a>
  </div>

  <div id="status">Memuat pratinjau&hellip;</div>
  <noscript><p style="text-align:center;padding:24px">Pratinjau memerlukan JavaScript. Anda tetap bisa mengunduh suratnya dengan tombol di atas.</p></noscript>
  <div id="kertas"></div>
  <script id="isi-docx" type="text/plain">{{ $docxBase64 }}</script>

  <script src="{{ asset('assets/vendor/jszip.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/docx-preview.min.js') }}"></script>
  <script>
    (function () {
      var status = document.getElementById('status');
      function galat() {
        status.className = 'galat';
        status.textContent = 'Pratinjau tidak dapat ditampilkan. Surat tetap bisa diunduh dengan tombol di atas.';
      }
      try {
        var b64 = document.getElementById('isi-docx').textContent.trim();
        var biner = atob(b64), bytes = new Uint8Array(biner.length);
        for (var i = 0; i < biner.length; i++) bytes[i] = biner.charCodeAt(i);
        var wadah = document.getElementById('kertas');
        docx.renderAsync(bytes.buffer, wadah, null, { className: 'docx', inWrapper: true, ignoreWidth: false, ignoreHeight: false, breakPages: true, renderHeaders: true, renderFooters: true })
          .then(function () {
            status.style.display = 'none';
            // docx-preview mengabaikan transparansi watermark dari Word (20%): gambar besar dibuat pudar agar teks tetap terbaca.
            wadah.querySelectorAll('img').forEach(function (g) {
              if (parseFloat(g.style.width) > 150) { g.style.opacity = '0.2'; g.style.pointerEvents = 'none'; }
            });
            // Layar sempit: kecilkan halaman agar muat tanpa geser samping.
            var halaman = wadah.querySelector('section.docx');
            if (halaman) {
              var skala = Math.min(1, (window.innerWidth - 16) / halaman.offsetWidth);
              if (skala < 1) { wadah.style.zoom = skala; }
            }
          })
          .catch(galat);
      } catch (e) { galat(); }
    })();
  </script>
</body>
</html>
