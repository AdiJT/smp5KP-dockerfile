# Membuat paket berisi hal yang TIDAK ikut GitHub tetapi dibutuhkan agar web di hosting sama seperti di laptop:
# seluruh isi database (termasuk pengajuan dan log) serta semua berkas unggahan publik dan privat.
# Pakai: powershell -ExecutionPolicy Bypass -File tools\paket-hosting.ps1
param(
    [string]$Keluaran = "D:\paket-hosting-smpn5",
    [string]$MysqlDump = "D:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe",
    [string]$Database = "smpn5_db"
)
$ErrorActionPreference = 'Stop'
$proyek = Split-Path -Parent $PSScriptRoot
if (-not (Test-Path $MysqlDump)) { throw "mysqldump tidak ditemukan: $MysqlDump" }
New-Item -ItemType Directory -Force $Keluaran | Out-Null

# Tabel sementara (sesi login, cache, antrean): hanya strukturnya yang dibawa. Semua data lain ikut.
$sementara = 'sessions', 'password_reset_tokens', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'

$umum = '-u', 'root', '--single-transaction', '--no-tablespaces', '--default-character-set=utf8mb4'
$abaikan = $sementara | ForEach-Object { "--ignore-table=$Database.$_" }
& $MysqlDump @umum @abaikan "--result-file=$Keluaran\1-database.sql" $Database
if ($LASTEXITCODE -ne 0) { throw 'Ekspor database gagal. Pastikan MySQL Laragon menyala.' }
& $MysqlDump @umum --no-data "--result-file=$Keluaran\2-tabel-sementara.sql" $Database @sementara
if ($LASTEXITCODE -ne 0) { throw 'Ekspor struktur tabel gagal.' }

# Pakai tar bawaan Windows (bukan Compress-Archive) supaya pemisah folder di zip "/" dan terbaca di server Linux.
function New-Zip($folder, $hasil) {
    if (Test-Path $hasil) { Remove-Item $hasil }
    $isi = @(Get-ChildItem $folder -Exclude .gitignore | ForEach-Object Name)
    if (-not $isi) { return }
    & "$env:SystemRoot\System32\tar.exe" -a -c -f $hasil -C $folder @isi
    if ($LASTEXITCODE -ne 0) { throw "Gagal membuat $hasil" }
}
New-Zip "$proyek\storage\app\public" "$Keluaran\3-berkas-publik.zip"
# Berkas privat: surat unggahan, karya lomba, riwayat peminjaman, template surat pengganti.
New-Zip "$proyek\storage\app\private" "$Keluaran\4-berkas-privat.zip"

Write-Host "Selesai. Isi paket di $Keluaran :"
Get-ChildItem $Keluaran | Select-Object Name, Length
Write-Host "PERHATIAN: paket ini berisi akun pengelola dan DATA PRIBADI pemohon. Kirim hanya ke dosen secara pribadi, jangan masukkan ke GitHub."
