<?php

/**
 * Ekspor aplikasi Laravel menjadi prototipe HTML statis (untuk Netlify / dibuka langsung di browser).
 *
 * Pakai:  php tools/ekspor-prototipe.php "D:\Claude\smp5 clonning\prototype\html"
 *
 * Aplikasi dijalankan dengan database SQLite sementara di memori berisi DATA CONTOH,
 * jadi database asli (smpn5_db) tidak disentuh. Semua halaman publik dan admin diambil,
 * link diubah menjadi relatif, dan form dimatikan lewat assets/static-mode.js.
 */

use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Galeri;
use App\Models\GuruStaf;
use App\Models\Pengumuman;
use App\Models\Prestasi;
use App\Models\ProfilSekolah;
use App\Models\Spmb;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;

$tujuan = rtrim(str_replace('\\', '/', $argv[1] ?? ''), '/');
if ($tujuan === '' || ! is_dir($tujuan) || ! is_file("$tujuan/netlify.toml")) {
    fwrite(STDERR, "Folder tujuan tidak valid (harus folder prototipe yang berisi netlify.toml).\n");
    exit(1);
}

const HOST = 'http://prototipe.test';

// Lingkungan sementara: harus diatur SEBELUM aplikasi dimuat agar menimpa isi .env.
foreach (['DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:', 'DB_URL' => '', 'SESSION_DRIVER' => 'array',
    'CACHE_STORE' => 'array', 'QUEUE_CONNECTION' => 'sync', 'APP_URL' => HOST, 'APP_ENV' => 'local', 'APP_DEBUG' => 'false'] as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $_SERVER[$k] = $v;
}

$dasar = dirname(__DIR__);
require $dasar.'/vendor/autoload.php';
$app = require $dasar.'/bootstrap/app.php';
$app->make(ConsoleKernel::class)->call('migrate', ['--force' => true]);
$kernel = $app->make(HttpKernel::class);

// ---------------------------------------------------------------- data contoh
function svg(string $label, string $warna = '#E3F2EE'): string
{
    $label = htmlspecialchars($label, ENT_XML1);

    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480"><rect width="640" height="480" fill="'.$warna.'"/>'
        .'<text x="320" y="240" text-anchor="middle" font-family="Arial" font-size="26" fill="#47766c">Foto contoh</text>'
        .'<text x="320" y="280" text-anchor="middle" font-family="Arial" font-size="20" fill="#47766c">'.$label.'</text></svg>';
}

$berkasContoh = []; // path relatif di assets/contoh => isi
$foto = function (string $nama, string $label, string $warna = '#E3F2EE') use (&$berkasContoh) {
    $berkasContoh["$nama.svg"] = svg($label, $warna);

    return "contoh/$nama.svg";
};

$admin = User::create(['name' => 'Operator Sekolah', 'email' => 'operator@sekolah.test', 'password' => 'prototipe']);

ProfilSekolah::create([
    'nama_sekolah' => 'SMP Negeri 5 Kota Kupang', 'npsn' => '5030xxxx', 'akreditasi' => 'A',
    'nama_kepala_sekolah' => 'Nama Kepala Sekolah, M.Pd.',
    'sambutan' => 'Kami membuka pintu bagi setiap siswa, orang tua, dan mitra untuk tumbuh bersama SMPN 5 Kupang.',
    'sejarah' => "SMP Negeri 5 Kota Kupang berdiri pada tahun 1985 dan terus berkembang menjadi salah satu sekolah menengah pertama negeri di Kota Kupang. Sejak awal, sekolah ini berkomitmen memberikan pendidikan yang merata bagi anak-anak di lingkungan sekitar.\n\nSeiring waktu, jumlah peserta didik, tenaga pendidik, dan sarana pembelajaran terus bertambah. Kini sekolah membuka diri sebagai pusat kegiatan akademik maupun non-akademik bagi masyarakat.",
    'visi' => 'Menghasilkan tamatan yang beriman dan bertakwa, berprestasi, terampil, dan berdaya saing tinggi serta berbudi pekerti yang luhur.',
    'misi' => "Unggul dalam disiplin.\nUnggul dalam perolehan nilai asesmen.\nUnggul dalam perolehan nilai ulangan.\nUnggul dalam lomba kesenian dan olahraga prestasi.\nUnggul dalam kegiatan keagamaan dan sosial kemasyarakatan.\nUnggul dalam Lomba Cerdas Cermat / LAMOJARI.\nUnggul dalam LPIR/PIR.\nUnggul dalam 7K.",
    'alamat' => 'Jl. Frans Seda, Kel. Kelapa Lima, Kec. Kelapa Lima, Kota Kupang, NTT 85228',
    'email' => 'smpnegeri5kupang.80@gmail.com',
    'struktur_organisasi' => $foto('struktur', 'Bagan struktur organisasi'),
]);

Pengumuman::create(['teks' => 'Sumatif Akhir Semester (SAS) Ganjil dimulai 1 Desember 2026.', 'tautan' => '/berita', 'aktif' => true]);

$isi = "Kegiatan ini diikuti oleh guru dan siswa dari berbagai kelas dan berlangsung dengan lancar.\n\nPihak sekolah menyampaikan apresiasi kepada seluruh pihak yang terlibat dan berharap kegiatan serupa dapat terus dilaksanakan.";
foreach ([
    ['SMPN 5 Kupang Raih Juara 1 Lomba Cerdas Cermat Tingkat Kota', 'Prestasi', 'Tim LCC sekolah berhasil menyisihkan perwakilan dari 18 SMP di Kota Kupang setelah melalui tiga babak.', '2026-10-12', true],
    ['Informasi SPMB 2027/2028: Jadwal, Jalur, dan Persyaratan', 'Pengumuman', 'Pendaftaran melalui portal resmi Dinas Pendidikan Kota Kupang dengan empat jalur.', '2026-10-08', true],
    ['Workshop Literasi Digital untuk Guru dan Siswa', 'Kegiatan', 'Pelatihan dua hari membahas perpustakaan digital dan keamanan daring.', '2026-10-02', true],
    ['Peringatan Bulan Bahasa dan Seni 2026', 'Kegiatan', 'Lomba puisi, pidato, dan pameran karya siswa memeriahkan bulan bahasa.', '2026-09-28', false],
    ['Siswa SMPN 5 Kupang Lolos Olimpiade Sains Tingkat Provinsi', 'Prestasi', 'Dua siswa melaju ke tingkat provinsi pada bidang matematika dan IPA.', '2026-09-20', false],
    ['Gerakan Sekolah Bersih: Aksi Jumat Pagi', 'Mading Siswa', 'Seluruh kelas bergotong royong membersihkan ruang belajar dan halaman.', '2026-09-12', false],
    ['Kunjungan Studi Tiru dari SMP Negeri 2 Ende', 'Kegiatan', 'Diskusi praktik baik pengelolaan perpustakaan dan layanan administrasi.', '2026-09-05', false],
    ['Pelatihan Pramuka Penggalang Tingkat Gugus', 'Kegiatan', 'Anggota Pramuka berlatih keterampilan tali, kompas, dan pertolongan pertama.', '2026-08-29', false],
    ['English Day: Speech Contest Hari Sumpah Pemuda di Sekolah', 'English Day', 'Upacara dan pentas seni budaya mengangkat tema persatuan generasi muda.', '2026-08-28', false],
    ['Kunjungan Dinas Pendidikan Kota Kupang', 'Pengumuman', 'Monitoring sarana belajar dan layanan administrasi sekolah berjalan lancar.', '2026-08-21', false],
] as $i => [$judul, $kategori, $ringkas, $tgl, $pakaiFoto]) {
    Berita::create([
        'user_id' => $admin->id, 'judul' => $judul, 'slug' => \Illuminate\Support\Str::slug($judul), 'kategori' => $kategori,
        'ringkasan' => $ringkas, 'isi' => $ringkas."\n\n".$isi, 'tanggal' => $tgl, 'status' => 'terbit',
        'gambar' => $pakaiFoto ? $foto('berita-'.($i + 1), $kategori) : null,
    ]);
}
Berita::create(['user_id' => $admin->id, 'judul' => 'Rencana Class Meeting Semester Ganjil', 'slug' => 'rencana-class-meeting', 'kategori' => 'Kegiatan',
    'ringkasan' => 'Draf, belum tampil di situs.', 'isi' => 'Draf berita.', 'tanggal' => '2026-11-10', 'status' => 'draf']);

foreach ([
    ['Nama Kepala Sekolah, M.Pd.', '19680512 199003 2 001', 'pimpinan', 'Kepala Sekolah', null],
    ['Paulus A. Neno, S.Pd.', '19720318 199803 1 004', 'pimpinan', 'Wakil Kepala Kurikulum', 'Matematika'],
    ['Yuliana B. Lada, S.Pd.', '19801125 200604 2 002', 'guru', 'Guru Bahasa Indonesia', 'Bahasa Indonesia'],
    ['Andreas K. Bau, S.Pd.', '19770909 200312 1 003', 'guru', 'Guru Matematika', 'Matematika'],
    ['Theresia M. Laka, S.Pd.', '19830407 200902 2 005', 'guru', 'Guru IPA', 'IPA'],
    ['Yohanes D. Tefa, S.Pd.', '19751230 200801 1 006', 'guru', 'Guru IPS', 'IPS'],
    ['Elisabeth R. Peni, S.Pd.', '19860714 201001 2 007', 'guru', 'Guru Bahasa Inggris', 'Bahasa Inggris'],
    ['Mateus B. Ate, S.Kom.', '19900122 201503 1 008', 'staf', 'Staf Tata Usaha', null],
] as $i => [$nama, $nip, $kat, $jab, $mapel]) {
    GuruStaf::create(['nama_guru' => $nama, 'nip' => $nip, 'kategori' => $kat, 'jabatan' => $jab, 'mapel' => $mapel, 'aktif' => true, 'urutan' => $i]);
}

foreach ([
    ['Juara 1 Lomba Cerdas Cermat Tingkat Kota', 'Tim LCC', 'kota', 2026],
    ['Finalis Olimpiade Sains Tingkat Provinsi', 'Matematika & IPA', 'provinsi', 2026],
    ['Juara 2 Lomba Puisi Bulan Bahasa', 'Elisabeth R. Peni', 'kota', 2026],
    ['Juara 3 Turnamen Bola Voli Pelajar', 'Tim Putra', 'kecamatan', 2026],
    ['Juara 2 Olimpiade Matematika Provinsi', 'Yosef A. Manu', 'provinsi', 2025],
    ['Finalis Festival Robotik Pelajar Nasional', 'Tim Robotik', 'nasional', 2024],
] as $i => [$nama, $peraih, $tingkat, $tahun]) {
    Prestasi::create(['nama_prestasi' => $nama, 'peraih' => $peraih, 'tingkat' => $tingkat, 'tahun' => $tahun,
        'deskripsi' => "Prestasi ini diraih melalui latihan rutin dan bimbingan guru pembina.\n\nSekolah menyampaikan apresiasi kepada seluruh pihak yang terlibat.",
        'foto' => $i === 0 ? $foto('prestasi-1', 'Tim LCC') : null]);
}

foreach ([
    ['Upacara Bendera', 'Kegiatan'], ['Ruang Perpustakaan', 'Fasilitas'], ['Laboratorium IPA', 'Fasilitas'],
    ['Juara 1 Lomba Cerdas Cermat', 'Prestasi'], ['Aula Serbaguna', 'Fasilitas'], ['Peringatan Bulan Bahasa', 'Kegiatan'],
    ['Lapangan Olahraga', 'Fasilitas'], ['Class Meeting', 'Kegiatan'], ['Workshop Guru', 'Kegiatan'],
] as $i => [$judul, $kat]) {
    Galeri::create(['judul' => $judul, 'kategori' => $kat, 'foto' => $foto('galeri-'.($i + 1), $judul, ['Kegiatan' => '#E3F2FD', 'Fasilitas' => '#E3F2EE', 'Prestasi' => '#FFF4E0'][$kat])]);
}

$pdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 300 100]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF";
foreach ([['Kurikulum Operasional Satuan Pendidikan (KOSP)', 'Kurikulum', 'kosp'], ['Kalender Pendidikan 2026/2027', 'Kalender', 'kalender'],
    ['Jadwal Sumatif Akhir Semester (SAS) Ganjil', 'Jadwal', 'jadwal-sas']] as [$judul, $kat, $nama]) {
    $berkasContoh["$nama.pdf"] = $pdf;
    Dokumen::create(['tipe' => 'file', 'judul' => $judul, 'kategori' => $kat, 'file_url' => "contoh/$nama.pdf"]);
}
foreach ([['Learning Room Guru', 'Learning Room', 'https://teacher.learningroom.id/'], ['Learning Room Siswa', 'Learning Room', 'https://student.learningroom.id/'],
    ['English Day', 'Program sekolah', 'https://docs.google.com/presentation/'], ['Cetak Kwitansi', 'Tata Usaha', 'https://docs.google.com/forms/']] as [$judul, $kat, $url]) {
    Dokumen::create(['tipe' => 'tautan', 'judul' => $judul, 'kategori' => $kat, 'file_url' => $url]);
}

$spmb = Spmb::create(['tahun_ajaran' => '2027/2028', 'status' => 'segera', 'kuota' => 256, 'link_portal' => null,
    'persyaratan' => "Fotokopi akta kelahiran dan Kartu Keluarga.\nFotokopi rapor kelas IV–VI atau ijazah SD.\nSurat keterangan lulus dari SD/MI.\nPas foto berwarna ukuran 3×4 sebanyak dua lembar.\nBerkas pendukung sesuai jalur."]);
foreach ([['Pengumuman dan sosialisasi', '2027-05-20', '2027-05-31', 'Informasi jalur dan kuota'], ['Pendaftaran daring', '2027-06-01', '2027-06-12', 'Melalui portal SPMB Dinas Pendidikan Kota Kupang'],
    ['Verifikasi berkas', '2027-06-13', '2027-06-20', 'Di sekolah, sesuai jadwal per jalur'], ['Pengumuman hasil', '2027-06-25', null, 'Diumumkan di portal dan papan sekolah'],
    ['Daftar ulang', '2027-06-26', '2027-06-30', 'Membawa berkas asli']] as [$tahap, $a, $b, $ket]) {
    $spmb->jadwal()->create(['tahap' => $tahap, 'tanggal_mulai' => $a, 'tanggal_selesai' => $b, 'keterangan' => $ket]);
}

// ---------------------------------------------------------------- ambil semua halaman
$peringatan = [];
$ambil = function (string $uri) use ($kernel, &$peringatan): ?string {
    $req = Request::create(HOST.$uri, 'GET');
    $res = $kernel->handle($req);
    $html = ($res->getStatusCode() === 200 && str_contains((string) $res->headers->get('Content-Type'), 'text/html')) ? $res->getContent() : null;
    if ($html === null) {
        $peringatan[] = "$uri => status ".$res->getStatusCode();
    }
    $kernel->terminate($req, $res);

    return $html;
};

$tautanInternal = function (string $html): array {
    preg_match_all('/<a\b[^>]*\shref="([^"]+)"/i', $html, $m);
    $hasil = [];
    foreach ($m[1] as $href) {
        $href = html_entity_decode($href);
        $href = str_starts_with($href, HOST) ? substr($href, strlen(HOST)) : $href;
        $href = explode('#', $href)[0];
        if ($href === '' || $href[0] !== '/' || str_starts_with($href, '//')) {
            continue;
        }
        if (preg_match('#^/(assets|storage)/#', $href) || in_array($href, ['/logout'], true)) {
            continue;
        }
        $hasil[] = $href === '' ? '/' : $href;
    }

    return array_unique($hasil);
};

$halaman = []; // uri => html
$jelajah = function (array $antrean) use (&$halaman, $ambil, $tautanInternal): void {
    while ($antrean) {
        $uri = array_shift($antrean);
        if (isset($halaman[$uri])) {
            continue;
        }
        $html = $ambil($uri);
        if ($html === null) {
            $halaman[$uri] = false;
            continue;
        }
        $halaman[$uri] = $html;
        foreach ($tautanInternal($html) as $t) {
            $antrean[] = $t;
        }
    }
};

$jelajah(['/', '/login', '/cek-status', '/kunjungan/sukses', '/pengajuan/sukses']); // dua terakhir dibuka lewat JavaScript, bukan link                    // sebagai pengunjung
$app['auth']->guard('web')->setUser($admin);                  // lalu sebagai admin
$jelajah(['/admin']);
$halaman = array_filter($halaman);

// ---------------------------------------------------------------- nama berkas & penulisan ulang link
$namaBerkas = function (string $uri): string {
    $p = parse_url($uri);
    $path = trim($p['path'] ?? '/', '/');
    $path = $path === '' ? 'index' : (str_starts_with($path.'/', 'admin/') && $path === 'admin' ? 'admin/index' : $path);
    if (! empty($p['query'])) {
        $path .= '__'.trim(preg_replace('/[^A-Za-z0-9]+/', '-', $p['query']), '-');
    }

    return $path.'.html';
};
$peta = [];
foreach (array_keys($halaman) as $uri) {
    $peta[$uri] = $namaBerkas($uri);
}

$relatif = fn (string $dari, string $ke): string => str_repeat('../', substr_count($dari, '/')).$ke;

$tulis = function (string $berkas, string $isi) use ($tujuan): void {
    $path = "$tujuan/$berkas";
    @mkdir(dirname($path), 0777, true);
    file_put_contents($path, $isi);
};

$ditulis = [];
foreach ($halaman as $uri => $html) {
    $file = $peta[$uri];

    $ubahUrl = function (string $nilai) use ($peta, $relatif, $file, &$peringatan): string {
        $nilai = html_entity_decode($nilai);
        $nilai = str_starts_with($nilai, HOST) ? substr($nilai, strlen(HOST)) : $nilai;
        if ($nilai === '' || $nilai[0] !== '/' || str_starts_with($nilai, '//')) {
            return htmlspecialchars($nilai, ENT_QUOTES); // tautan luar / hash / mailto: biarkan
        }
        [$tanpaHash, $hash] = array_pad(explode('#', $nilai, 2), 2, null);
        $hash = $hash !== null ? '#'.$hash : '';
        if (preg_match('#^/assets/(.+)$#', $tanpaHash, $m)) {
            return $relatif($file, 'assets/'.$m[1]).$hash;
        }
        if (preg_match('#^/storage/(.+)$#', $tanpaHash, $m)) {
            return $relatif($file, 'assets/'.$m[1]).$hash;
        }
        $kunci = $tanpaHash === '' ? '/' : $tanpaHash;
        if (isset($peta[$kunci])) {
            return $relatif($file, $peta[$kunci]).$hash;
        }

        return '#'; // rute yang tidak diekspor (mis. aksi POST)
    };

    // 1. form: matikan action, simpan tujuan aslinya di data-aksi
    $html = preg_replace_callback('/<form\b([^>]*)>/i', function ($m) {
        $atribut = $m[1];
        $aksi = '';
        if (preg_match('/\saction="([^"]*)"/i', $atribut, $a)) {
            $aksi = parse_url(html_entity_decode($a[1]), PHP_URL_PATH) ?: '';
            $atribut = preg_replace('/\saction="[^"]*"/i', '', $atribut);
        }

        return '<form'.$atribut.' action="#" data-aksi="'.htmlspecialchars($aksi, ENT_QUOTES).'">';
    }, $html);

    // 2. buang token CSRF (tidak berlaku di situs statis)
    $html = preg_replace('/<input type="hidden" name="_token"[^>]*>\s*/i', '', $html);

    // 3. link dan aset menjadi relatif
    $html = preg_replace_callback('/\b(href|src|data-success)="([^"]*)"/i', fn ($m) => $m[1].'="'.$ubahUrl($m[2]).'"', $html);

    // 4. skrip mode statis
    $html = str_replace('</body>', '  <script src="'.$relatif($file, 'assets/static-mode.js').'"></script>'."\n</body>", $html);

    $tulis($file, $html);
    $ditulis[$file] = true;
}

// ---------------------------------------------------------------- aset
foreach (['style.css', 'img/logo.png'] as $aset) {
    @mkdir(dirname("$tujuan/assets/$aset"), 0777, true);
    copy("$dasar/public/assets/$aset", "$tujuan/assets/$aset");
}
// app.js memakai alamat absolut (/kunjungan/...) yang tidak jalan di folder statis: jadikan relatif ke halaman .html.
$js = file_get_contents("$dasar/public/assets/app.js");
$js = str_replace(["'/kunjungan/sukses?nama='", 'href="/kunjungan"'], ["'kunjungan/sukses.html?nama='", 'href="kunjungan.html"'], $js, $jumlahGanti);
if ($jumlahGanti < 2) {
    $peringatan[] = 'app.js berubah: penggantian alamat absolut tidak lengkap, periksa tools/ekspor-prototipe.php';
}
$tulis('assets/app.js', $js);
foreach ($berkasContoh as $nama => $isiBerkas) {
    $tulis("assets/contoh/$nama", $isiBerkas);
}
$tulis('assets/static-mode.js', <<<'JS'
// Mode prototipe statis: tidak ada server, jadi form tidak menyimpan apa pun.
(function () {
  var root = new URL('..', document.currentScript.src).href;
  var toastEl;
  function toast(pesan) {
    if (!toastEl) {
      toastEl = document.createElement('div');
      toastEl.className = 'toast';
      document.body.appendChild(toastEl);
    }
    toastEl.textContent = pesan;
    toastEl.classList.add('show');
    clearTimeout(toastEl._t);
    toastEl._t = setTimeout(function () { toastEl.classList.remove('show'); }, 2600);
  }
  document.addEventListener('submit', function (e) {
    e.preventDefault();
    e.stopImmediatePropagation(); // lewati konfirmasi hapus bawaan
    var aksi = e.target.getAttribute('data-aksi') || '';
    if (aksi === '/login') { location.href = root + 'admin/index.html'; return; }
    if (aksi === '/logout') { location.href = root + 'login.html'; return; }
    toast('Prototipe: data tidak disimpan.');
  }, true);
  document.addEventListener('DOMContentLoaded', function () {
    var login = document.querySelector('form[data-aksi="/login"]');
    if (login) {
      login.querySelector('[name=email]').value = 'operator@sekolah.test';
      login.querySelector('[name=password]').value = 'prototipe';
    }
    var lencana = document.createElement('div');
    lencana.textContent = 'Prototipe — data contoh';
    lencana.style.cssText = 'position:fixed;left:12px;bottom:12px;z-index:9999;background:#1d2b3a;color:#fff;font:600 12px Arial;padding:6px 10px;border-radius:999px;opacity:.85;pointer-events:none';
    document.body.appendChild(lencana);
  });
})();
JS);

// ---------------------------------------------------------------- bersihkan halaman lama yang tidak dibuat ulang
$hapus = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($tujuan, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    $rel = ltrim(str_replace($tujuan, '', str_replace('\\', '/', $f->getPathname())), '/');
    if (str_starts_with($rel, '.git/') || $rel === 'README.md') {
        continue;
    }
    if ((str_ends_with($rel, '.html') && ! isset($ditulis[$rel])) || $rel === 'assets/layout.js') {
        unlink($f->getPathname());
        $hapus[] = $rel;
    }
}

echo count($ditulis)." halaman ditulis, ".count($hapus)." berkas lama dihapus.\n";
foreach ($peringatan as $w) {
    echo "PERINGATAN: $w\n";
}
