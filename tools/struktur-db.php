<?php
/**
 * Cetak (JSON) struktur tabel dari SEMUA migrasi: kolom, apakah boleh kosong, dan kunci asing.
 * Dijalankan di database SQLITE SEMENTARA di memori, jadi tidak perlu MySQL menyala dan tidak menyentuh data sekolah.
 *
 * Pakai:  php tools/struktur-db.php > struktur.json     (dipakai tools/buat-class-diagram.py)
 */
foreach (['DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:'] as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $v;
    $_SERVER[$k] = $v;
}
chdir(dirname(__DIR__));
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);

use Illuminate\Support\Facades\Schema;

$hasil = ['kolom' => [], 'boleh_kosong' => [], 'fk' => []];
foreach (Schema::getTables() as $t) {
    $n = $t['name'];
    if (str_starts_with($n, 'sqlite_') || $n === 'migrations') {
        continue;
    }
    foreach (Schema::getColumns($n) as $c) {
        $hasil['kolom'][$n][] = $c['name'];
        $hasil['boleh_kosong'][$n][$c['name']] = (bool) $c['nullable'];
    }
    foreach (Schema::getForeignKeys($n) as $f) {
        $hasil['fk'][] = [$n, $f['columns'][0], $f['foreign_table']];
    }
}
echo json_encode($hasil, JSON_UNESCAPED_UNICODE), "\n";
