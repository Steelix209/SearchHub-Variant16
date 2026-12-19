$ErrorActionPreference = 'Stop'
Set-Location -LiteralPath $PSScriptRoot

function Invoke-Checked {
    param([string]$Program, [string[]]$Arguments)
    & $Program @Arguments
    if ($LASTEXITCODE -ne 0) { throw "$Program failed (exit code $LASTEXITCODE)." }
}

$php = Get-Command php.exe -ErrorAction SilentlyContinue
if ($php) { $phpPath = $php.Source }
elseif (Test-Path 'C:\xampp\php\php.exe') { $phpPath = 'C:\xampp\php\php.exe' }
else { throw 'Install PHP 8.2+ or XAMPP, then run START.cmd again.' }

if (-not (Test-Path 'vendor\autoload.php')) {
    $composer = Get-Command composer.bat -ErrorAction SilentlyContinue
    if (-not $composer) { throw 'Install Composer, then run START.cmd again.' }
    Invoke-Checked $composer.Source @('install','--prefer-dist','--no-interaction')
}
if (-not (Test-Path 'public\build\manifest.json')) {
    $npm = Get-Command npm.cmd -ErrorAction SilentlyContinue
    if (-not $npm) { throw 'Install Node.js, then run START.cmd again.' }
    Invoke-Checked $npm.Source @('ci')
    Invoke-Checked $npm.Source @('run','build')
}

if (-not (Test-Path '.env')) {
    $mysql = Get-Command mysql.exe -ErrorAction SilentlyContinue
    if ($mysql) { $mysqlPath = $mysql.Source }
    elseif (Test-Path 'C:\xampp\mysql\bin\mysql.exe') { $mysqlPath = 'C:\xampp\mysql\bin\mysql.exe' }
    else { throw 'Start a local MariaDB/MySQL server and create searchhub_desktop, then configure .env from .env.example.' }
    Write-Host 'Preparing the separate searchhub_desktop database (XAMPP MySQL must be running).'
    Invoke-Checked $mysqlPath @('-u','root','-e','CREATE DATABASE IF NOT EXISTS searchhub_desktop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci')
    Copy-Item -LiteralPath '.env.example' -Destination '.env'
    Invoke-Checked $phpPath @('artisan','key:generate','--force')
}

Invoke-Checked $phpPath @('artisan','migrate','--force')
# Only seed the designated, empty demo database. Preserve other configured databases.
$databaseLine = Get-Content .env | Where-Object { $_ -match '^DB_DATABASE=searchhub_desktop\s*$' }
if ($databaseLine) {
    $count = (& $phpPath artisan tinker --execute='echo App\Models\Item::count();' | Out-String).Trim()
    if ($LASTEXITCODE -ne 0) { throw 'Could not check demo records.' }
    if ($count -eq '0') { Invoke-Checked $phpPath @('artisan','db:seed','--force') }
}
if (-not (Test-Path 'public\storage')) {
    $target = Join-Path $PSScriptRoot 'storage\app\public'
    New-Item -ItemType Junction -Path (Join-Path $PSScriptRoot 'public\storage') -Target $target | Out-Null
}
Write-Host 'SearchHub: http://127.0.0.1:8001/SearchHub-Horizon.html'
Write-Host 'Keep this window open while browsing. Press Ctrl+C to stop.'
Invoke-Checked $phpPath @('artisan','serve','--host=127.0.0.1','--port=8001')
