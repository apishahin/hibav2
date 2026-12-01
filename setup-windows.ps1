<#
    Hiba - one-shot Windows setup.

    Usage (from the folder that contains this file):

        .\setup-windows.ps1

    If PowerShell blocks the script, run this once in the same window:

        Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass

    What it does:
      1. verifies PHP is installed and has the required extensions
      2. creates .env and generates APP_KEY
      3. creates the SQLite database, migrates and seeds the demo data
      4. installs PHP + front-end dependencies and builds the assets
      5. prints the command to start the server

    It is safe to re-run. It refuses to overwrite an existing database unless
    you pass -Fresh.
#>

[CmdletBinding()]
param(
    [switch]$Fresh
)

$ErrorActionPreference = 'Stop'
$projectRoot = $PSScriptRoot
Set-Location $projectRoot

function Write-Step($message) {
    Write-Host ""
    Write-Host "==> $message" -ForegroundColor Cyan
}

function Fail($message) {
    Write-Host ""
    Write-Host "ERROR: $message" -ForegroundColor Red
    exit 1
}

# ---------------------------------------------------------------- prerequisites
Write-Step "Checking PHP"

if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Fail @"
PHP was not found on PATH.

Install one of these, then close and reopen this window:
  * Chocolatey:  choco install php
  * Or download Laravel Herd (easiest on Windows): https://herd.laravel.com/windows
  * Or XAMPP and add its php folder to PATH

Required: PHP 8.2 or newer with the pdo_sqlite, mbstring, openssl, fileinfo,
tokenizer, xml, ctype and json extensions (all enabled by default in Herd/XAMPP).
"@
}

$phpVersion = (php -r 'echo PHP_VERSION;')
Write-Host "    PHP $phpVersion"

$required = @('pdo_sqlite', 'mbstring', 'openssl', 'fileinfo', 'tokenizer', 'xml', 'ctype', 'json', 'curl')
$loaded = php -m
$missing = @()
foreach ($ext in $required) {
    if (-not ($loaded | Where-Object { $_ -match "^$ext$" })) { $missing += $ext }
}
if ($missing.Count -gt 0) {
    Fail @"
PHP is missing required extension(s): $($missing -join ', ')

Open php.ini and uncomment (remove the leading ';') the matching
extension=pdo_sqlite / extension=mbstring / ... lines, then re-run this script.
On Herd/XAMPP these are enabled by default.
"@
}

if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    Fail @"
Composer was not found on PATH.

Install it from https://getcomposer.org/download/ then reopen this window.
(Herd users: composer is already on PATH.)
"@
}

# ---------------------------------------------------------------- dependencies
Write-Step "Installing PHP dependencies (composer install)"
# Runs before any artisan command: artisan needs vendor/autoload.php to exist.
composer install --no-interaction
if ($LASTEXITCODE -ne 0) { Fail "composer install failed - see the output above." }

if (-not (Test-Path 'vendor/autoload.php')) {
    Fail "vendor/autoload.php is still missing after composer install."
}

# ------------------------------------------------------------------- env file
Write-Step "Preparing .env"

if (-not (Test-Path '.env')) {
    if (-not (Test-Path '.env.example')) {
        Fail ".env.example is missing - is this the project root?"
    }
    Copy-Item '.env.example' '.env'
    Write-Host "    created .env from .env.example"
} else {
    Write-Host "    .env already exists, leaving it alone"
}

# Use a fresh key only when the file has no key yet.
$envContents = Get-Content '.env' -Raw
if ($envContents -notmatch '(?m)^APP_KEY=base64:') {
    php artisan key:generate --force
    Write-Host "    generated APP_KEY"
}

# The Windows-specific trap: an absolute, Linux-style DB_DATABASE path. Laravel
# resolves a bare sqlite connection relative to the project, so make sure no
# stale absolute path is left behind.
$staleLine = (Get-Content '.env') | Where-Object { $_ -match '^DB_DATABASE=(.+)$' }
if ($staleLine) {
    $dbPath = ($staleLine -replace '^DB_DATABASE=', '').Trim()
    $looksUnix = $dbPath.StartsWith('/') -and -not (Test-Path $dbPath)
    if ($looksUnix) {
        Write-Host "    DB_DATABASE pointed at '$dbPath' - removing (SQLite is resolved relative to the project)"
        $envText = (Get-Content '.env') | Where-Object { $_ -notmatch '^DB_DATABASE=' }
        Set-Content -Path '.env' -Value $envText
    }
}

# ------------------------------------------------------------------- database
Write-Step "Preparing the SQLite database"

$dbFile = Join-Path $projectRoot 'database\database.sqlite'

if ((Test-Path $dbFile) -and $Fresh) {
    Remove-Item $dbFile -Force
    Write-Host "    -Fresh given, existing database removed"
}

if (-not (Test-Path $dbFile)) {
    # New-Item/Out-File both create the file, which is all artisan needs.
    New-Item -ItemType File -Path $dbFile -Force | Out-Null
    Write-Host "    created database\database.sqlite"
}

php artisan migrate:fresh --seed --force
if ($LASTEXITCODE -ne 0) { Fail "Migration/seed failed - see the output above." }

# ---------------------------------------------------------------- front-end
Write-Step "Installing and building front-end assets"

if (Get-Command npm -ErrorAction SilentlyContinue) {
    npm install
    if ($LASTEXITCODE -ne 0) { Fail "npm install failed - is Node.js 20+ installed?" }

    npm run build
    if ($LASTEXITCODE -ne 0) { Fail "npm run build failed - see the output above." }
} else {
    # The compiled assets ship inside public/build, so the site still runs.
    Write-Host "    npm not found - skipping. The pre-built assets in public\build are used instead."
    Write-Host "    Install Node.js 20+ from https://nodejs.org if you want to edit styles." -ForegroundColor Yellow
}

# --------------------------------------------------------------------- done
Write-Step "Ready"
Write-Host ""
Write-Host "  Start the site with:" -ForegroundColor Green
Write-Host "      php artisan serve" -ForegroundColor White
Write-Host ""
Write-Host "  Then open  http://127.0.0.1:8000" -ForegroundColor Green
Write-Host ""
Write-Host "  Demo sign-in (for the post/request/dashboard flows):"
Write-Host "      member@hiba.org   / password"
Write-Host "      steward@hiba.org  / password   (community steward portal)"
Write-Host ""
