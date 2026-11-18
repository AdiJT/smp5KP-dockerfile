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

  // Admin: shared status helper.
  function statusBadge(status) {
    if (status === 'Diterima' || status === 'Disetujui' || status === 'Dikonfirmasi' || status === 'Aktif') return 'badge-success';
    if (status === 'Ditolak' || status === 'Nonaktif') return 'badge-danger';
    if (status === 'Revisi') return 'badge-info';
    if (status === 'Menunggu') return 'badge-warning';
    return 'badge-neutral';
  }
  function setStatusBadge(row, status) {
    if (!row) return;
    var badge = row.querySelector('.badge');
    if (badge) {
      badge.className = 'badge ' + statusBadge(status);
      badge.textContent = status;
    }
    row.dataset.status = status.toLowerCase();
  }

  function applyAdminFilter(tableId, searchId, selectId, tabSelector, tabDataKey) {
    var table = document.getElementById(tableId);
    if (!table) return;
    var q = (document.getElementById(searchId).value || '').toLowerCase();
    var status = document.getElementById(selectId).value;
    if (!status) {
      var active = document.querySelector(tabSelector + '.active');
      status = active ? active.dataset[tabDataKey] : 'semua';
    }
    table.querySelectorAll('tbody tr').forEach(function (tr) {
      var matchText = tr.textContent.toLowerCase().indexOf(q) !== -1;
      var matchStatus = !status || status === 'semua' || tr.dataset.status === status;
      tr.style.display = matchText && matchStatus ? '' : 'none';
    });
  }

  if (document.getElementById('tabelLomba')) {
    var applyLomba = function () {
      applyAdminFilter('tabelLomba', 'cariLomba', 'statusLomba', '[data-lomba-filter]', 'lombaFilter');
    };
    document.querySelectorAll('[data-lomba-filter]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        document.querySelectorAll('[data-lomba-filter]').forEach(function (t) { t.classList.toggle('active', t === tab); });
        applyLomba();
      });
    });
    document.getElementById('cariLomba').addEventListener('input', applyLomba);
    document.getElementById('statusLomba').addEventListener('change', applyLomba);
    document.getElementById('btnTerapkanLomba').addEventListener('click', applyLomba);
  }

  if (document.getElementById('tabelReservasi')) {
    var applyReservasi = function () {
      applyAdminFilter('tabelReservasi', 'cariReservasi', 'statusReservasi', '[data-res-filter]', 'resFilter');
    };
    document.querySelectorAll('[data-res-filter]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        document.querySelectorAll('[data-res-filter]').forEach(function (t) { t.classList.toggle('active', t === tab); });
        applyReservasi();
      });
    });
    document.getElementById('cariReservasi').addEventListener('input', applyReservasi);
    document.getElementById('statusReservasi').addEventListener('change', applyReservasi);
    document.getElementById('btnTerapkanReservasi').addEventListener('click', applyReservasi);
  }

  // Admin: Akun.
  var akunRow = null;
  function bindAkunEdit(btn) {
    btn.addEventListener('click', function () {
      akunRow = document.getElementById(btn.dataset.row);
      document.getElementById('akunTitle').textContent = 'Edit Akun';
      document.getElementById('aNama').value = btn.dataset.nama;
      document.getElementById('aUsername').value = btn.dataset.username;
      document.getElementById('aRole').value = btn.dataset.role;
      document.getElementById('aStatus').value = btn.dataset.status;
      document.getElementById('resetInfo').hidden = true;
      document.getElementById('btnResetPassword').hidden = false;
      openDrawer('drawerAkun');
    });
  }
  document.querySelectorAll('[data-akun]').forEach(bindAkunEdit);
  var btnAkunBaru = document.querySelector('[data-akun-baru]');
  if (btnAkunBaru) {
    btnAkunBaru.addEventListener('click', function () {
      akunRow = null;
      document.getElementById('akunTitle').textContent = 'Tambah Akun';
      document.getElementById('aNama').value = '';
      document.getElementById('aUsername').value = '';
      document.getElementById('aRole').value = 'operator';
      document.getElementById('aStatus').value = 'aktif';
      document.getElementById('resetInfo').hidden = true;
      document.getElementById('btnResetPassword').hidden = true;
      document.querySelectorAll('#drawerAkun .field').forEach(function (f) { f.classList.remove('invalid'); });
    });
  }
  var btnResetPassword = document.getElementById('btnResetPassword');
  if (btnResetPassword) {
    btnResetPassword.addEventListener('click', function () {
      if (!akunRow) return;
      var temp = 'Smpn5-' + Math.random().toString(36).slice(2, 6).toUpperCase();
      var info = document.getElementById('resetInfo');
      info.hidden = false;
      info.innerHTML = '<strong>Password sementara</strong><p class="mt-8 mono">' + temp + '</p><p class="tiny mt-8">Sampaikan ke pengguna; wajib diganti saat login pertama.</p>';
    });
  }
  var btnSimpanAkun = document.getElementById('btnSimpanAkun');
  if (btnSimpanAkun) {
    btnSimpanAkun.addEventListener('click', function () {
      var nama = document.getElementById('aNama').value.trim();
      var username = document.getElementById('aUsername').value.trim();
      var role = document.getElementById('aRole').value;
      var status = document.getElementById('aStatus').value;
      var valid = true;
      [['aNama', nama], ['aUsername', username]].forEach(function (pair) {
        var field = document.getElementById(pair[0]).closest('.field');
        var ok = pair[1] !== '';
        field.classList.toggle('invalid', !ok);
        if (!ok) valid = false;
      });
      if (!valid) return;
      var roleLabel = role === 'operator' ? 'Operator' : 'Panitia Lomba';
      var statusLabel = status === 'aktif' ? 'Aktif' : 'Nonaktif';
      var row = akunRow;
      if (!row) {
        row = document.createElement('tr');
        row.id = 'urow' + (document.querySelectorAll('#tabelAkun tbody tr').length + 1);
        row.innerHTML = '<td data-label="Nama"></td><td data-label="Username"></td><td data-label="Peran"></td><td data-label="Status"></td><td data-label="Aksi"><div class="table-actions"><button class="btn btn-text btn-sm" type="button">Edit</button></div></td>';
        document.querySelector('#tabelAkun tbody').appendChild(row);
        bindAkunEdit(row.querySelector('[data-akun], button'));
      }
      row.cells[0].textContent = nama;
      row.cells[1].innerHTML = '<span class="table-code">' + username + '</span>';
      row.cells[2].textContent = roleLabel;
      row.cells[3].innerHTML = '<span class="badge ' + statusBadge(statusLabel) + '">' + statusLabel + '</span>';
      var editBtn = row.querySelector('button');
      editBtn.dataset.akun = '';
      editBtn.dataset.row = row.id;
      editBtn.dataset.nama = nama;
      editBtn.dataset.username = username;
      editBtn.dataset.role = role;
      editBtn.dataset.status = status;
      closeDrawers();
      toast('Akun disimpan (demo).');
    });
  }

  // Login.
  var formLogin = document.getElementById('formLogin');
  if (formLogin) {
    var loginError = document.getElementById('loginError');
    formLogin.querySelectorAll('input').forEach(function (input) {
      input.addEventListener('input', function () { if (loginError) loginError.hidden = true; });
    });
    formLogin.addEventListener('submit', function (event) {
      event.preventDefault();
      var username = document.getElementById('username').value.trim();
      var password = document.getElementById('password').value;
      if (username === 'operator' && password === 'admin123') {
        location.href = 'index.html';
      } else {
        loginError.hidden = false;
      }
    });
    var togglePass = document.getElementById('togglePass');
    if (togglePass) {
      togglePass.addEventListener('click', function () {
        var pass = document.getElementById('password');
        var show = pass.type === 'password';
        pass.type = show ? 'text' : 'password';
        togglePass.textContent = show ? 'Sembunyikan' : 'Lihat';
      });
    }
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

  // Admin editor toolbar. shortcut: execCommand deprecated; replace with a real editor in Construction.
  document.querySelectorAll('[data-fmt]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var editor = btn.closest('.field').querySelector('.editor');
      if (!editor) return;
      editor.focus();
      if (btn.dataset.fmt === 'link') {
        var url = prompt('Alamat tautan:', 'https://');
        if (url) document.execCommand('createLink', false, url);
      } else {
        document.execCommand(btn.dataset.fmt, false, null);
      }
    });
  });

  // Admin: delete account (in-memory).
  document.querySelectorAll('[data-hapus-akun]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!confirm('Hapus akun ini?')) return;
      var row = document.getElementById(btn.dataset.hapusAkun);
      if (row) row.remove();
      toast('Akun dihapus (demo).');
    });
  });
});
