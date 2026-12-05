# Membuat paket berisi hal yang TIDAK ikut GitHub tetapi dibutuhkan agar web di hosting sama seperti di laptop:
# isi database (tanpa data pemohon) dan foto/berkas yang diunggah lewat panel admin.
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

# Tabel berisi data pemohon, log, dan data sementara: hanya strukturnya yang dibawa.
$kosong = 'kunjungan', 'pendaftaran_lomba', 'anggota_lomba', 'pendaftaran_kegiatan', 'reservasi_sarana', 'reservasi_item',
    'riwayat_peminjaman', 'log_aktivitas', 'sessions', 'password_reset_tokens', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'

$umum = '-u', 'root', '--single-transaction', '--no-tablespaces', '--default-character-set=utf8mb4'
$abaikan = $kosong | ForEach-Object { "--ignore-table=$Database.$_" }
& $MysqlDump @umum @abaikan "--result-file=$Keluaran\1-isi-konten.sql" $Database
if ($LASTEXITCODE -ne 0) { throw 'Ekspor isi konten gagal. Pastikan MySQL Laragon menyala.' }
& $MysqlDump @umum --no-data "--result-file=$Keluaran\2-tabel-kosong.sql" $Database @kosong
if ($LASTEXITCODE -ne 0) { throw 'Ekspor struktur tabel gagal.' }

Compress-Archive -Path "$proyek\storage\app\public\*" -DestinationPath "$Keluaran\3-foto-dan-dokumen.zip" -Force

$template = "$proyek\storage\app\private\surat\template-peminjaman.docx"
if (Test-Path $template) { Copy-Item $template "$Keluaran\4-template-surat-pengganti.docx" -Force }

Write-Host "Selesai. Isi paket di $Keluaran :"
Get-ChildItem $Keluaran | Select-Object Name, Length
Write-Host "PERHATIAN: berkas SQL berisi akun pengelola. Kirim hanya ke dosen secara pribadi, jangan masukkan ke GitHub."
