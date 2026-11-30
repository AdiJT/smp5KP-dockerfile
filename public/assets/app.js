function inisialisasi() {
  var toastEl;
  function toast(message) {
    if (!toastEl) {
      toastEl = document.createElement('div');
      toastEl.className = 'toast';
      document.body.appendChild(toastEl);
    }
    toastEl.textContent = message;
    toastEl.classList.add('show');
    clearTimeout(toastEl._timer);
    toastEl._timer = setTimeout(function () { toastEl.classList.remove('show'); }, 2400);
  }

  // Placeholder links for modules that are not part of iteration 1.
  document.querySelectorAll('[data-soon]').forEach(function (el) {
    el.addEventListener('click', function (event) {
      event.preventDefault();
      toast(el.dataset.soon + ' belum tersedia di prototipe ini.');
    });
  });
  // Demo-only actions on static admin pages: show a confirmation toast.
  document.querySelectorAll('[data-toast]').forEach(function (el) {
    el.addEventListener('click', function (event) {
      event.preventDefault();
      toast(el.dataset.toast);
    });
  });

  var overlay = document.getElementById('overlay');
  var sidebar = document.getElementById('sidebar');
  var menuToggle = document.getElementById('menuToggle');
  var mobileNav = document.getElementById('mobileNav');
  var sideToggle = document.getElementById('sideToggle');

  if (menuToggle && mobileNav) {
    menuToggle.addEventListener('click', function () {
      var open = mobileNav.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    // Tautan #layanan di beranda tidak memuat ulang halaman, jadi menu ditutup manual.
    mobileNav.addEventListener('click', function (e) {
      if (e.target.closest('a[href*="#"]')) { mobileNav.classList.remove('open'); menuToggle.setAttribute('aria-expanded', 'false'); }
    });
  }
  // Dropdown menu utama: buka satu, tutup yang lain; klik di luar menu menutup semuanya.
  var dropdowns = document.querySelectorAll('.nav-drop');
  dropdowns.forEach(function (d) {
    d.addEventListener('toggle', function () {
      if (d.open) dropdowns.forEach(function (o) { if (o !== d) o.open = false; });
    });
  });
  // Pendengar tingkat dokumen dipasang ulang (bukan ditumpuk) tiap halaman dimuat ulang tanpa refresh penuh.
  if (window.__klikDok) document.removeEventListener('click', window.__klikDok);
  window.__klikDok = function (e) {
    dropdowns.forEach(function (d) { if (!d.contains(e.target)) d.open = false; });
  };
  document.addEventListener('click', window.__klikDok);

  if (sideToggle && sidebar && overlay) {
    sideToggle.addEventListener('click', function () {
      sidebar.classList.add('open');
      overlay.classList.add('open');
    });
  }

  function openDrawer(id) {
    var drawer = document.getElementById(id);
    if (!drawer) return;
    drawer.classList.add('open');
    drawer.setAttribute('aria-hidden', 'false');
    if (overlay) overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeDrawers() {
    document.querySelectorAll('.drawer.open').forEach(function (d) {
      d.classList.remove('open');
      d.setAttribute('aria-hidden', 'true');
    });
    if (overlay) overlay.classList.remove('open');
    if (sidebar) sidebar.classList.remove('open');
    document.body.style.overflow = '';
  }
  if (overlay) overlay.addEventListener('click', closeDrawers);
  document.querySelectorAll('[data-close]').forEach(function (el) {
    el.addEventListener('click', closeDrawers);
  });
  if (window.__tombolDok) document.removeEventListener('keydown', window.__tombolDok);
  window.__tombolDok = function (event) {
    if (event.key === 'Escape') closeDrawers();
  };
  document.addEventListener('keydown', window.__tombolDok);
  document.querySelectorAll('[data-drawer]').forEach(function (el) {
    el.addEventListener('click', function (event) {
      event.preventDefault();
      openDrawer(el.dataset.drawer);
    });
  });

  // Tabs: Berita / Prestasi.
  var tabButtons = document.querySelectorAll('[data-tab-target]');
  tabButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      tabButtons.forEach(function (b) { b.classList.toggle('active', b === btn); });
      document.querySelectorAll('[data-panel]').forEach(function (panel) {
        panel.hidden = panel.id !== btn.dataset.tabTarget;
      });
    });
  });
  if (location.hash === '#prestasi') {
    var prestasiTab = document.querySelector('[data-tab-target="panel-prestasi"]');
    if (prestasiTab) prestasiTab.click();
  }

  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var source = document.getElementById(btn.dataset.copy);
      if (!source) return;
      var text = source.textContent.trim();
      var area = document.createElement('textarea');
      area.value = text;
      document.body.appendChild(area);
      area.select();
      try {
        document.execCommand('copy');
        toast('Kode disalin.');
      } catch (err) {
        toast('Salin manual: ' + text);
      }
      area.remove();
    });
  });

  document.querySelectorAll('[data-counter]').forEach(function (input) {
    var output = document.getElementById(input.dataset.counter);
    var max = input.maxLength > 0 ? input.maxLength : 300;
    var update = function () { if (output) output.textContent = input.value.length + '/' + max; };
    input.addEventListener('input', update);
    update();
  });

  // Directory filter.
  var daftarGuru = document.getElementById('daftarGuru');
  if (daftarGuru) {
    var cariGuru = document.getElementById('cariGuru');
    var kategori = 'semua';
    var applyGuru = function () {
      var q = (cariGuru.value || '').toLowerCase();
      daftarGuru.querySelectorAll('[data-kategori]').forEach(function (card) {
        var matchText = card.textContent.toLowerCase().indexOf(q) !== -1;
        var matchKategori = kategori === 'semua' || card.dataset.kategori === kategori;
        card.style.display = matchText && matchKategori ? '' : 'none';
      });
    };
    document.querySelectorAll('#filterGuru [data-kategori]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('#filterGuru [data-kategori]').forEach(function (b) { b.classList.toggle('active', b === btn); });
        kategori = btn.dataset.kategori;
        applyGuru();
      });
    });
    cariGuru.addEventListener('input', applyGuru);
  }

  // Public prestasi filter (year + level).
  var prYear = 'semua';
  var prLevel = 'semua';
  function applyPrestasiFilter() {
    document.querySelectorAll('[data-pr]').forEach(function (item) {
      var okYear = prYear === 'semua' || item.dataset.year === prYear;
      var okLevel = prLevel === 'semua' || item.dataset.level === prLevel;
      item.style.display = okYear && okLevel ? '' : 'none';
    });
  }
  document.querySelectorAll('[data-pr-year]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('[data-pr-year]').forEach(function (b) { b.classList.toggle('active', b === btn); });
      prYear = btn.dataset.prYear;
      applyPrestasiFilter();
    });
  });
  document.querySelectorAll('[data-pr-level]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('[data-pr-level]').forEach(function (b) { b.classList.toggle('active', b === btn); });
      prLevel = btn.dataset.prLevel;
      applyPrestasiFilter();
    });
  });
}

// Tombol Putar/Jeda Mars. Elemen audio ada di layout (permanen), jadi tetap berbunyi saat pindah halaman.
function aturMars() {
  var audio = document.getElementById('marsAudio');
  if (!audio) return;
  var main = !audio.paused;
  document.querySelectorAll('[data-mars-tombol]').forEach(function (b) {
    b.innerHTML = main ? b.dataset.jeda : b.dataset.putar;
    b.setAttribute('aria-pressed', main ? 'true' : 'false');
  });
  var mengambang = document.getElementById('marsMengambang');
  if (mengambang && (main || audio.currentTime > 0)) mengambang.hidden = false;
}
function pasangMars() {
  var audio = document.getElementById('marsAudio');
  if (!audio) return;
  if (!audio.dataset.terpasang) {
    audio.dataset.terpasang = '1';
    ['play', 'pause', 'ended'].forEach(function (ev) { audio.addEventListener(ev, aturMars); });
  }
  document.querySelectorAll('[data-mars-tombol]').forEach(function (b) {
    if (b.dataset.terpasang) return;
    b.dataset.terpasang = '1';
    b.addEventListener('click', function () { if (audio.paused) { audio.play().catch(aturMars); } else { audio.pause(); } });
  });
  aturMars();
}


// Tombol buka/sembunyikan teks lengkap sambutan kepala sekolah.
function pasangSambutan() {
  var tombol = document.getElementById('sambutanTombol'), teks = document.getElementById('sambutanTeks');
  if (!tombol || !teks) return;
  tombol.addEventListener('click', function () {
    var buka = teks.classList.toggle('sambutan-ringkas') === false;
    tombol.textContent = buka ? tombol.dataset.tutup : tombol.dataset.buka;
    tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
  });
}

// Menu samping halaman profil: penanda aktif pindah saat tautan diklik dan saat halaman digulir.
function pasangMenuProfil() {
  var nav = document.querySelector('.side-nav');
  if (!nav) return;
  var items = [].slice.call(nav.querySelectorAll('a[href^="#"]')).map(function (a) {
    return { a: a, s: document.querySelector(a.getAttribute('href')) };
  }).filter(function (x) { return x.s; });
  if (!items.length) return;
  var terkunci = false, timer = null;

  function tandai(a) {
    items.forEach(function (x) {
      x.a.classList.toggle('active', x.a === a);
      if (x.a === a) x.a.setAttribute('aria-current', 'true'); else x.a.removeAttribute('aria-current');
    });
    // Di HP menu berderet menyamping: bawa tombol aktif ke area terlihat tanpa menggeser halaman.
    if (nav.scrollWidth > nav.clientWidth) nav.scrollTo({ left: a.offsetLeft - 12, behavior: 'smooth' });
  }
  function ikuti() {
    var aktif = items[0];
    items.forEach(function (x) { if (x.s.getBoundingClientRect().top <= 140) aktif = x; });
    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) aktif = items[items.length - 1];
    tandai(aktif.a);
  }
  // Selama gulir akibat klik berlangsung, penanda tetap di tombol yang diklik (bagian terakhir halaman
  // pendek tidak bisa mencapai puncak layar, jadi pilihan pengguna tidak boleh ditimpa setelahnya).
  function lepas() { terkunci = false; }
  items.forEach(function (x) {
    x.a.addEventListener('click', function () { terkunci = true; tandai(x.a); clearTimeout(timer); timer = setTimeout(lepas, 1500); });
  });
  if (window.__gulirProfil) window.removeEventListener('scroll', window.__gulirProfil);
  window.__gulirProfil = function () {
    if (terkunci) { clearTimeout(timer); timer = setTimeout(lepas, 200); return; }
    ikuti();
  };
  window.addEventListener('scroll', window.__gulirProfil, { passive: true });
  ikuti();
}

// Slide foto beranda: berputar tanpa ujung. Salinan foto terakhir ditaruh di kiri dan salinan foto pertama di kanan;
// begitu gulir berhenti di salinan, posisi dipindah diam-diam ke foto aslinya, jadi selalu lanjut ke arah yang sama.
function pasangSlide() {
  if (window.__slideTimer) { clearInterval(window.__slideTimer); window.__slideTimer = null; }
  if (window.__ukuranSlide) { window.removeEventListener('resize', window.__ukuranSlide); window.__ukuranSlide = null; }
  var slider = document.querySelector('[data-slider]');
  if (!slider) return;
  var trek = slider.querySelector('.slider-track'), asli = [].slice.call(trek.children), n = asli.length;
  if (n < 2 || trek.dataset.berulang) return;
  trek.dataset.berulang = '1';
  function salin(el) { var k = el.cloneNode(true); k.setAttribute('aria-hidden', 'true'); k.removeAttribute('role'); k.querySelectorAll('img').forEach(function (g) { g.loading = 'eager'; }); return k; }
  trek.insertBefore(salin(asli[n - 1]), asli[0]);
  trek.appendChild(salin(asli[0]));
  // Posisi 0 = salinan terakhir, 1..n = foto asli, n+1 = salinan pertama.
  function indeks() { return Math.round(trek.scrollLeft / trek.clientWidth); }
  function lompat(i) { // pindah seketika (tanpa animasi dan tanpa menahan di titik snap)
    trek.style.scrollSnapType = 'none';
    trek.scrollLeft = i * trek.clientWidth;
    requestAnimationFrame(function () { trek.style.scrollSnapType = ''; });
  }
  function ke(i) { trek.scrollTo({ left: i * trek.clientWidth, behavior: 'smooth' }); }
  lompat(1);
  var diam;
  trek.addEventListener('scroll', function () {
    clearTimeout(diam);
    diam = setTimeout(function () {
      var i = indeks();
      if (i === 0) lompat(n); else if (i === n + 1) lompat(1);
    }, 120);
  }, { passive: true });
  window.__ukuranSlide = function () { lompat(Math.min(Math.max(indeks(), 1), n)); };
  window.addEventListener('resize', window.__ukuranSlide);
  slider.querySelector('.prev').addEventListener('click', function () { ke(indeks() - 1); });
  slider.querySelector('.next').addEventListener('click', function () { ke(indeks() + 1); });

  // Putar otomatis berhenti hanya saat kursor di atas slide, disentuh, atau difokus lewat keyboard.
  // Fokus akibat klik tombol maju/mundur TIDAK menghentikannya (fokus mouse bukan :focus-visible).
  var jeda = false;
  slider.addEventListener('mouseenter', function () { jeda = true; });
  slider.addEventListener('mouseleave', function () { jeda = false; });
  slider.addEventListener('touchstart', function () { jeda = true; }, { passive: true });
  slider.addEventListener('touchend', function () { setTimeout(function () { jeda = false; }, 4000); }, { passive: true });
  slider.addEventListener('focusin', function (e) { if (e.target.matches(':focus-visible')) jeda = true; });
  slider.addEventListener('focusout', function () { jeda = false; });
  // Pengguna yang meminta gerak dikurangi tidak diputar otomatis (tombol dan usapan tetap bisa).
  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    window.__slideTimer = setInterval(function () { if (!jeda && !document.hidden) ke(indeks() + 1); }, 5000);
  }
}

// Form peminjaman: tab Barang/Sarana, katalog barang (jumlah per kartu), dan stok yang mengikuti tanggal pilihan
// (memperhitungkan pengajuan yang sudah disetujui).
function pasangKetersediaan() {
  var form = document.querySelector('[data-ketersediaan-url]');
  if (!form) return;
  var url = form.dataset.ketersediaanUrl, timer = null, MAKS = 5;
  var tgl = form.querySelector('#tanggal'), kmb = form.querySelector('#tanggal_kembali');
  var jam = form.querySelector('[data-jam]'), jm = form.querySelector('#jam_mulai'), js = form.querySelector('#jam_selesai');
  var radioJenis = [].slice.call(form.querySelectorAll('input[name="jenis"]'));
  var panel = { barang: form.querySelector('[data-panel="barang"]'), sarana: form.querySelector('[data-panel="sarana"]') };
  var kartu = [].slice.call(form.querySelectorAll('[data-kartu]'));

  function jenisAktif() { var r = radioJenis.filter(function (x) { return x.checked; })[0]; return r ? r.value : 'barang'; }

  // Hanya panel yang aktif yang dikirim; jam hanya muncul (dan wajib) pada sarana.
  function aturJenis() {
    var j = jenisAktif();
    Object.keys(panel).forEach(function (k) {
      if (!panel[k]) return;
      panel[k].hidden = k !== j;
      [].slice.call(panel[k].querySelectorAll('input')).forEach(function (el) { el.disabled = k !== j; });
    });
    if (jam) jam.hidden = j !== 'sarana';
    [jm, js].forEach(function (el) { if (el) { el.required = j === 'sarana'; el.disabled = j !== 'sarana'; } });
    radioJenis.forEach(function (r) { r.closest('.tab-jenis-opsi').classList.toggle('aktif', r.checked); });
  }

  function jumlahDipilih() { return kartu.filter(function (k) { return +k.querySelector('[data-jml]').value > 0; }).length; }

  function segarkanKartu() {
    var penuh = jumlahDipilih() >= MAKS;
    kartu.forEach(function (k) {
      var inp = k.querySelector('[data-jml]'), v = +inp.value || 0, habis = k.dataset.habis === '1';
      k.classList.toggle('dipilih', v > 0);
      k.classList.toggle('habis', habis);
      k.querySelector('[data-tambah]').disabled = habis || v >= +inp.max || (penuh && v === 0);
      k.querySelector('[data-kurang]').disabled = v <= 0;
      inp.disabled = habis && v === 0 || panel.barang.hidden;
    });
  }

  function terapkan(data) {
    kartu.forEach(function (k) {
      var inp = k.querySelector('[data-jml]'), id = inp.name.match(/\[(\d+)\]/)[1], d = data[id], info = k.querySelector('[data-info]');
      var stok = +k.dataset.stok, sisa = d ? d.tersisa : stok;
      k.dataset.habis = d && sisa <= 0 ? '1' : '0';
      inp.max = Math.max(sisa, 0);
      if (+inp.value > sisa) inp.value = Math.max(sisa, 0);
      info.textContent = !d ? 'Stok ' + stok : (sisa <= 0 ? 'Habis pada tanggal itu' : 'Tersisa ' + sisa + ' dari ' + d.stok);
    });
    segarkanKartu();
  }

  function muat() {
    if (!tgl || !tgl.value) { terapkan({}); return Promise.resolve(); }
    var q = new URLSearchParams({ tanggal: tgl.value, tanggal_kembali: (kmb && kmb.value) || tgl.value });
    return fetch(url + '?' + q.toString(), { headers: { 'Accept': 'application/json' }, cache: 'no-store' })
      .then(function (r) { return r.ok ? r.json() : {}; }).then(terapkan).catch(function () {});
  }

  // Stok bisa berubah (admin baru menyetujui pengajuan lain) setelah halaman terbuka. Sebelum dikirim, stok diambil ulang;
  // bila ada jumlah yang kini melebihi sisa, jumlah disesuaikan dan pemohon diberi tahu, bukan langsung ditolak server.
  function pesanStok(teks) {
    var kotak = form.querySelector('[data-stok-berubah]');
    if (!kotak) {
      kotak = document.createElement('div');
      kotak.className = 'note-box note-warning';
      kotak.setAttribute('role', 'alert');
      kotak.setAttribute('data-stok-berubah', '');
      kotak.style.margin = '0 0 16px';
      var kirim = form.querySelector('button[type="submit"]');
      kirim.parentNode.insertBefore(kotak, kirim);
    }
    kotak.textContent = teks;
    kotak.scrollIntoView({ block: 'center' });
  }

  // ----- Jadwal ruang: waktu yang sudah dipinjam (pengajuan disetujui) tampil di tiap ruang; memilih waktu yang bentrok langsung ditolak.
  var jadwalUrl = form.dataset.jadwalUrl, radioRuang = [].slice.call(form.querySelectorAll('input[name="ruang_id"]')), kotakBentrok = form.querySelector('[data-bentrok]');
  function slotRuang(r) { try { return JSON.parse(r.dataset.slot || '[]'); } catch (x) { return []; } }
  function menit(t, b) { return t ? (+t.slice(0, 2)) * 60 + (+t.slice(3, 5)) : b; }
  function cariBentrok() {
    var r = radioRuang.filter(function (x) { return x.checked; })[0];
    if (jenisAktif() !== 'sarana' || !r || !tgl || !tgl.value || !jm || !js || !jm.value || !js.value) return [];
    var mulai = tgl.value, akhir = (kmb && kmb.value) || mulai;
    return slotRuang(r).filter(function (sl) {
      return sl.mulai <= akhir && sl.akhir >= mulai && menit(jm.value, 0) < menit(sl.jam_selesai, 1440) && menit(sl.jam_mulai, 0) < menit(js.value, 1440);
    });
  }
  function periksaRuang() {
    if (!jm || !kotakBentrok) return;
    var b = cariBentrok();
    if (b.length) {
      var teks = 'Ruang tidak tersedia pada waktu itu (sudah dipinjam: ' + b.map(function (x) { return x.label; }).join('; ') + '). Pilih tanggal atau jam lain.';
      kotakBentrok.textContent = teks; kotakBentrok.hidden = false; jm.setCustomValidity(teks);
    } else { kotakBentrok.hidden = true; kotakBentrok.textContent = ''; jm.setCustomValidity(''); }
  }
  function muatJadwal() {
    if (!jadwalUrl || !radioRuang.length) return Promise.resolve();
    return fetch(jadwalUrl, { headers: { 'Accept': 'application/json' }, cache: 'no-store' }).then(function (r) { return r.ok ? r.json() : null; }).then(function (data) {
      if (!data) return;
      radioRuang.forEach(function (r) {
        var daftar = data[r.value] || [], ul = r.closest('label').querySelector('[data-jadwal-daftar]');
        r.dataset.slot = JSON.stringify(daftar);
        if (ul) {
          ul.textContent = '';
          (daftar.length ? daftar : [{ label: 'Belum ada jadwal terpakai.', kosong: 1 }]).forEach(function (sl) {
            var li = document.createElement('li'); li.textContent = sl.label; if (sl.kosong) li.className = 'muted'; ul.appendChild(li);
          });
        }
      });
      periksaRuang();
    }).catch(function () {});
  }
  radioRuang.forEach(function (r) { r.addEventListener('change', periksaRuang); });
  [tgl, kmb, jm, js].forEach(function (el) { if (el) { el.addEventListener('change', periksaRuang); el.addEventListener('input', periksaRuang); } });
  radioJenis.forEach(function (r) { r.addEventListener('change', periksaRuang); });
  periksaRuang();

  form.addEventListener('submit', function (e) {
    if (form.__lolos) { form.__lolos = false; return; }
    if (jenisAktif() === 'sarana') {
      e.preventDefault();
      muatJadwal().then(function () {
        periksaRuang();
        if (cariBentrok().length) { kotakBentrok.scrollIntoView({ block: 'center' }); return; }
        form.__lolos = true; if (form.requestSubmit) form.requestSubmit(); else form.submit();
      });
      return;
    }
    if (jenisAktif() !== 'barang' || !tgl || !tgl.value) return;
    e.preventDefault();
    var dipilih = kartu.map(function (k) { return { k: k, v: +k.querySelector('[data-jml]').value || 0 }; }).filter(function (x) { return x.v > 0; });
    muat().then(function () {
      var turun = dipilih.filter(function (x) { return (+x.k.querySelector('[data-jml]').value || 0) < x.v; });
      if (!turun.length) { form.__lolos = true; if (form.requestSubmit) form.requestSubmit(); else form.submit(); return; }
      pesanStok('Stok baru saja berubah karena ada pengajuan lain yang disetujui: ' + turun.map(function (x) {
        var n = x.k.querySelector('.kartu-judul').textContent.trim(), v = +x.k.querySelector('[data-jml]').value || 0;
        return n + ' kini tersisa ' + v;
      }).join('; ') + '. Jumlah sudah disesuaikan. Periksa kembali lalu kirim lagi.');
    });
  });
  function tunda() { clearTimeout(timer); timer = setTimeout(muat, 250); }

  kartu.forEach(function (k) {
    var inp = k.querySelector('[data-jml]');
    k.querySelector('[data-tambah]').addEventListener('click', function () { if (+inp.value < +inp.max) inp.value = (+inp.value || 0) + 1; segarkanKartu(); });
    k.querySelector('[data-kurang]').addEventListener('click', function () { if (+inp.value > 0) inp.value = +inp.value - 1; segarkanKartu(); });
    inp.addEventListener('input', function () {
      var v = Math.floor(+inp.value || 0); inp.value = Math.min(Math.max(v, 0), +inp.max); segarkanKartu();
    });
  });
  radioJenis.forEach(function (r) { r.addEventListener('change', function () { aturJenis(); segarkanKartu(); }); });
  [tgl, kmb].forEach(function (el) { if (el) { el.addEventListener('change', tunda); el.addEventListener('input', tunda); } });
  aturJenis();
  muat();
  // Stok ikut diperbarui otomatis bila admin menyetujui, membatalkan, atau menandai dikembalikan saat form ini terbuka.
  clearInterval(window.__ketTimer);
  window.__ketTimer = setInterval(function () { if (!document.hidden && document.body.contains(form)) { muat(); muatJadwal(); } }, 30000);
  if (window.__ketFokus) document.removeEventListener('visibilitychange', window.__ketFokus);
  window.__ketFokus = function () { if (!document.hidden && document.body.contains(form)) { muat(); muatJadwal(); } };
  document.addEventListener('visibilitychange', window.__ketFokus);
}

// Pendaftaran lomba: pilihan peserta tunggal atau tim; anggota tim ditambah satu per satu (nama dan kelas masing-masing).
function pasangTimLomba() {
  var grup = document.querySelector('[data-jenis-peserta]');
  if (!grup) return;
  var form = grup.closest('form'), radios = [].slice.call(grup.querySelectorAll('input[name="jenis_peserta"]'));
  var panel = form.querySelector('[data-tim]'), daftar = form.querySelector('[data-anggota-daftar]'), templat = form.querySelector('[data-anggota-templat]');
  var tambah = form.querySelector('[data-anggota-tambah]'), maks = +tambah.dataset.maks, namaTim = form.querySelector('#nama_tim');
  var lNama = form.querySelector('[data-label-nama]'), lKelas = form.querySelector('[data-label-kelas]');
  var nomor = daftar.children.length + 100;

  function tim() { return radios.filter(function (r) { return r.checked; })[0].value === 'tim'; }
  function baris() { return [].slice.call(daftar.querySelectorAll('[data-anggota-baris]')); }
  function segarkan() {
    var t = tim();
    panel.hidden = !t;
    radios.forEach(function (r) { r.closest('.tab-jenis-opsi').classList.toggle('aktif', r.checked); });
    namaTim.disabled = !t; namaTim.required = t;
    baris().forEach(function (b) { [].slice.call(b.querySelectorAll('input')).forEach(function (i) { i.disabled = !t; }); });
    lNama.textContent = t ? 'Nama Ketua / Perwakilan Tim' : 'Nama Peserta';
    lKelas.textContent = t ? 'Kelas Ketua' : 'Kelas';
    tambah.disabled = baris().length >= maks;
    if (t && !baris().length) tambahBaris();
  }
  function tambahBaris() {
    if (baris().length >= maks) return;
    var kosong = document.createElement('div');
    kosong.innerHTML = templat.innerHTML.replace(/__i__/g, nomor++);
    var el = kosong.firstElementChild; daftar.appendChild(el);
    var f = el.querySelector('input'); if (f && tim()) f.focus();
    tambah.disabled = baris().length >= maks;
  }
  radios.forEach(function (r) { r.addEventListener('change', segarkan); });
  tambah.addEventListener('click', tambahBaris);
  daftar.addEventListener('click', function (e) {
    var h = e.target.closest('[data-anggota-hapus]'); if (!h) return;
    h.closest('[data-anggota-baris]').remove(); tambah.disabled = baris().length >= maks;
  });
  segarkan();
}

// Grafik layanan (dashboard operator): tooltip di atas tiap kolom/batang (juga saat difokus keyboard), dan angka di dalam
// segmen hanya ditampilkan bila muat (tidak pernah terpotong).
function pasangGrafik() {
  var grafik = document.querySelector('.grafik');
  if (!grafik) return;
  grafik.querySelectorAll('.st-angka').forEach(function (a) {
    a.classList.toggle('tampil', a.parentElement.clientWidth >= a.offsetWidth + 12);
  });
  var tip = grafik.querySelector('.grafik-tip');
  if (!tip) { tip = document.createElement('div'); tip.className = 'grafik-tip'; tip.hidden = true; tip.setAttribute('role', 'tooltip'); grafik.appendChild(tip); }

  function isi(data) { // semua teks lewat textContent (nama dan angka dianggap data tak tepercaya)
    tip.textContent = '';
    var judul = document.createElement('div'); judul.className = 'tip-judul'; judul.textContent = data.judul; tip.appendChild(judul);
    data.baris.forEach(function (b) {
      var r = document.createElement('div'); r.className = 'tip-baris';
      var k = document.createElement('span'); k.className = 'kunci ' + b.kelas; r.appendChild(k);
      var n = document.createElement('span'); n.className = 'tip-nilai'; n.textContent = b.nilai; r.appendChild(n);
      var m = document.createElement('span'); m.className = 'tip-nama'; m.textContent = b.nama; r.appendChild(m);
      tip.appendChild(r);
    });
    var t = document.createElement('div'); t.className = 'tip-total';
    var t1 = document.createElement('span'); t1.textContent = 'Total'; var t2 = document.createElement('span'); t2.textContent = data.total;
    t.appendChild(t1); t.appendChild(t2); tip.appendChild(t);
  }
  function letak(x, y) {
    tip.hidden = false;
    var w = tip.offsetWidth, h = tip.offsetHeight;
    tip.style.left = Math.max(8, Math.min(x + 14, window.innerWidth - w - 8)) + 'px';
    tip.style.top = Math.max(8, Math.min(y - h - 10, window.innerHeight - h - 8)) + 'px';
  }
  grafik.querySelectorAll('[data-grafik]').forEach(function (el) {
    var data = JSON.parse(el.dataset.grafik);
    el.addEventListener('pointerenter', function (e) { isi(data); letak(e.clientX, e.clientY); });
    el.addEventListener('pointermove', function (e) { letak(e.clientX, e.clientY); });
    el.addEventListener('pointerleave', function () { tip.hidden = true; });
    el.addEventListener('focus', function () { isi(data); var r = el.getBoundingClientRect(); letak(r.left + r.width / 2, r.top); });
    el.addEventListener('blur', function () { tip.hidden = true; });
  });
}

function mulai() {
  inisialisasi();
  pasangMars();
  pasangSambutan();
  pasangMenuProfil();
  pasangSlide();
  pasangKetersediaan();
  pasangTimLomba();
  pasangGrafik();
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai); else mulai();

// Pindah halaman publik tanpa memuat ulang seluruh halaman, supaya Mars (elemen audio permanen) tetap berbunyi.
// Admin, login, unduhan, dan formulir tetap memakai pemuatan biasa. Gagal apa pun = pemuatan biasa.
(function () {
  if (!document.body.hasAttribute('data-pjax') || !window.fetch || !window.DOMParser) return;
  var KECUALI = /^\/(admin|login|logout|storage|sitemap\.xml|robots\.txt)(\/|$)|\.(pdf|docx?|xlsx?|zip|png|jpe?g|gif|mp3|xml|txt)$/i;
  var permintaan = 0, terakhir = location.pathname + location.search;

  function tetap(n) { return n.hasAttribute('data-permanen') || n.tagName === 'SCRIPT'; }

  function tukar(doc) {
    document.title = doc.title;
    ['meta[name="description"]', 'meta[name="robots"]', 'link[rel="canonical"]', 'meta[property^="og:"]'].forEach(function (sel) {
      document.head.querySelectorAll(sel).forEach(function (n) { n.remove(); });
      doc.head.querySelectorAll(sel).forEach(function (n) { document.head.appendChild(document.importNode(n, true)); });
    });
    [].slice.call(document.body.children).forEach(function (n) { if (!tetap(n)) n.remove(); });
    var jangkar = [].slice.call(document.body.children).filter(tetap)[0] || null;
    [].slice.call(doc.body.children).forEach(function (n) {
      if (!tetap(n)) document.body.insertBefore(document.importNode(n, true), jangkar);
    });
    document.body.className = doc.body.className;
  }

  function muat(url, dorong) {
    var token = ++permintaan, tujuan = new URL(url, location.href);
    fetch(tujuan.href, { headers: { 'X-Requested-With': 'pjax', 'Accept': 'text/html' }, credentials: 'same-origin' }).then(function (res) {
      if (!res.ok || (res.headers.get('content-type') || '').indexOf('text/html') < 0) throw new Error('bukan halaman biasa');
      return res.text().then(function (teks) { return { teks: teks, url: res.url }; });
    }).then(function (h) {
      if (token !== permintaan) return;
      var doc = new DOMParser().parseFromString(h.teks, 'text/html');
      if (!doc.body.hasAttribute('data-pjax')) throw new Error('bukan tata letak publik');
      var akhir = new URL(h.url, location.href);
      if (dorong) history.pushState({ pjax: 1 }, '', akhir.pathname + akhir.search + tujuan.hash);
      terakhir = location.pathname + location.search;
      tukar(doc);
      mulai();
      var sasaran = tujuan.hash && document.getElementById(decodeURIComponent(tujuan.hash.slice(1)));
      if (sasaran) sasaran.scrollIntoView(); else window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
      var konten = document.getElementById('konten');
      if (konten) { konten.setAttribute('tabindex', '-1'); konten.focus({ preventScroll: true }); }
    }).catch(function () {
      if (token === permintaan) location.href = tujuan.href;
    });
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a');
    if (!a || !a.href || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    if (a.target || a.hasAttribute('download') || a.origin !== location.origin || KECUALI.test(a.pathname)) return;
    if (a.pathname === location.pathname && a.search === location.search && a.hash) return; // anchor di halaman yang sama: biar browser
    e.preventDefault();
    muat(a.href, true);
  });
  window.addEventListener('popstate', function () {
    if (location.pathname + location.search === terakhir) return; // hanya ganti anchor
    muat(location.href, false);
  });
})();

// Admin Slide Beranda: geser foto di bingkai berukuran sama dengan slide di beranda (mouse, jari, atau tombol panah) untuk memilih bagian yang tampil.
// Disimpan sebagai persen (0-100) di dua input tersembunyi; foto yang sudah pas di satu sumbu tidak bergeser di sumbu itu.
(function () {
  var seret = null;
  function sisa(b, img) { // kelebihan ukuran foto (setelah memenuhi bingkai) dalam piksel
    var w = b.clientWidth, h = b.clientHeight, iw = img.naturalWidth || w, ih = img.naturalHeight || h, k = Math.max(w / iw, h / ih);
    return { x: Math.max(0, iw * k - w), y: Math.max(0, ih * k - h) };
  }
  function nilai(b) { return { x: +b.querySelector('[data-fokus-x]').value, y: +b.querySelector('[data-fokus-y]').value }; }
  function terapkan(b, x, y) {
    x = Math.min(100, Math.max(0, Math.round(x)));
    y = Math.min(100, Math.max(0, Math.round(y)));
    b.style.setProperty('--fx', x + '%');
    b.style.setProperty('--fy', y + '%');
    b.querySelector('[data-fokus-x]').value = x;
    b.querySelector('[data-fokus-y]').value = y;
  }
  document.addEventListener('pointerdown', function (e) {
    var b = e.target.closest && e.target.closest('[data-atur-fokus]');
    if (!b) return;
    var n = nilai(b);
    seret = { b: b, x0: e.clientX, y0: e.clientY, fx: n.x, fy: n.y, s: sisa(b, b.querySelector('img')) };
    if (b.setPointerCapture) b.setPointerCapture(e.pointerId);
    e.preventDefault();
    b.focus();
  });
  document.addEventListener('pointermove', function (e) {
    if (!seret) return;
    // foto digeser ke kanan = bagian kiri foto tampil = persen turun
    terapkan(seret.b,
      seret.s.x ? seret.fx - (e.clientX - seret.x0) / seret.s.x * 100 : seret.fx,
      seret.s.y ? seret.fy - (e.clientY - seret.y0) / seret.s.y * 100 : seret.fy);
  });
  function selesai() { seret = null; }
  document.addEventListener('pointerup', selesai);
  document.addEventListener('pointercancel', selesai);
  document.addEventListener('keydown', function (e) {
    var b = e.target.matches && e.target.matches('[data-atur-fokus]') ? e.target : null;
    var langkah = { ArrowLeft: [-5, 0], ArrowRight: [5, 0], ArrowUp: [0, -5], ArrowDown: [0, 5] }[e.key];
    if (!b || !langkah) return;
    e.preventDefault();
    var n = nilai(b);
    terapkan(b, n.x + langkah[0], n.y + langkah[1]);
  });
  document.addEventListener('click', function (e) {
    var t = e.target.closest && e.target.closest('[data-fokus-tengah]');
    if (t) terapkan(t.closest('.atur-foto').querySelector('[data-atur-fokus]'), 50, 50);
  });
})();
