document.addEventListener('DOMContentLoaded', function () {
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
  document.addEventListener('click', function (e) {
    dropdowns.forEach(function (d) { if (!d.contains(e.target)) d.open = false; });
  });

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
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeDrawers();
  });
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
});

// Tombol Putar/Jeda Mars sekolah di beranda.
(function () {
  var tombol = document.getElementById('marsTombol'), audio = document.getElementById('marsAudio');
  if (!tombol || !audio) return;
  function atur(main) { tombol.innerHTML = main ? tombol.dataset.jeda : tombol.dataset.putar; tombol.setAttribute('aria-pressed', main ? 'true' : 'false'); }
  tombol.addEventListener('click', function () { if (audio.paused) { audio.play().catch(function () { atur(false); }); } else { audio.pause(); } });
  audio.addEventListener('play', function () { atur(true); });
  audio.addEventListener('pause', function () { atur(false); });
  audio.addEventListener('ended', function () { atur(false); });
})();

// Tombol buka/sembunyikan teks lengkap sambutan kepala sekolah.
(function () {
  var tombol = document.getElementById('sambutanTombol'), teks = document.getElementById('sambutanTeks');
  if (!tombol || !teks) return;
  tombol.addEventListener('click', function () {
    var buka = teks.classList.toggle('sambutan-ringkas') === false;
    tombol.textContent = buka ? tombol.dataset.tutup : tombol.dataset.buka;
    tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
  });
})();

// Menu samping halaman profil: penanda aktif pindah saat tautan diklik dan saat halaman digulir.
(function () {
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
  window.addEventListener('scroll', function () {
    if (terkunci) { clearTimeout(timer); timer = setTimeout(lepas, 200); return; }
    ikuti();
  }, { passive: true });
  ikuti();
})();
