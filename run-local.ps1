$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $projectRoot

$portProbe = [System.Net.Sockets.TcpClient]::new()
try {
    $portProbe.Connect('127.0.0.1', 8000)
    throw 'Port 8000 sudah dipakai. Hentikan server lokal yang berjalan sebelum memulai ulang.'
} catch [System.Net.Sockets.SocketException] {
    # Port belum dipakai, lanjutkan.
} finally {
    $portProbe.Dispose()
}

$phpCommand = Get-Command php -ErrorAction Stop
$phpExe = $phpCommand.Source
$phpExt = Join-Path (Split-Path -Parent $phpExe) 'ext'
$sqliteExtensions = @(
    (Join-Path $phpExt 'php_sqlite3.dll'),
    (Join-Path $phpExt 'php_pdo_sqlite.dll')
)
foreach ($extension in $sqliteExtensions) {
    if (-not (Test-Path -LiteralPath $extension)) {
        throw "Ekstensi SQLite PHP tidak ditemukan: $extension"
    }
}

$databasePath = Join-Path $projectRoot 'database\miong-local.sqlite'
if (-not (Test-Path -LiteralPath $databasePath)) {
    New-Item -ItemType File -Path $databasePath | Out-Null
}

# Pakai SQLite khusus untuk proses lokal ini; konfigurasi .env dan MySQL tidak diubah.
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = $databasePath.Replace('\', '/')
$env:DB_URL = ''
$env:SESSION_DRIVER = 'file'
$sqliteArgs = @(
    '-d', "extension_dir=$phpExt",
    '-d', 'extension=php_sqlite3.dll',
    '-d', 'extension=php_pdo_sqlite.dll'
)

& $phpExe @sqliteArgs artisan migrate --seed
if ($LASTEXITCODE -ne 0) {
    throw 'Migrasi database lokal gagal.'
}

Write-Host 'Pet Shop MIONG berjalan di http://127.0.0.1:8000 (tekan Ctrl+C untuk berhenti).'
& $phpExe @sqliteArgs -S 127.0.0.1:8000 -t public public/router.php
exit $LASTEXITCODE
