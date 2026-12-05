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

Compress-Archive -Path "$proyek\storage\app\public\*" -DestinationPath "$Keluaran\3-berkas-publik.zip" -Force
# Berkas privat: surat unggahan, karya lomba, riwayat peminjaman, template surat pengganti.
$privat = Get-ChildItem "$proyek\storage\app\private" -Exclude .gitignore
if ($privat) { Compress-Archive -Path $privat.FullName -DestinationPath "$Keluaran\4-berkas-privat.zip" -Force }

Write-Host "Selesai. Isi paket di $Keluaran :"
Get-ChildItem $Keluaran | Select-Object Name, Length
Write-Host "PERHATIAN: paket ini berisi akun pengelola dan DATA PRIBADI pemohon. Kirim hanya ke dosen secara pribadi, jangan masukkan ke GitHub."
