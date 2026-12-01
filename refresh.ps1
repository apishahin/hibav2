# =============================================================================
#  refresh.ps1 — apply code changes you already have on disk.
#
#  Use this when files were copied in by hand (no git). It re-runs everything a
#  code change usually needs: dependencies (only if lock files moved), migrations,
#  asset build, and a full cache clear.
#
#      powershell -ExecutionPolicy Bypass -File refresh.ps1
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

param(
    [switch]$Fresh,      # wipe the database and re-seed the demo data
    [switch]$SkipNpm
)

$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $MyInvocation.MyCommand.Definition
Set-Location $Root

Write-Host ""
Write-Host "=== Hiba refresh ===" -ForegroundColor Cyan

# --- 1. Dependencies ---------------------------------------------------------
if (Test-Path "composer.lock") {
    Write-Host "Installing PHP packages ..." -ForegroundColor Cyan
    composer install --no-interaction --prefer-dist
}

if (-not $SkipNpm) {
    Write-Host "Installing JS packages ..." -ForegroundColor Cyan
    npm install
}

# --- 2. Database -------------------------------------------------------------
if ($Fresh) {
    Write-Host "Rebuilding the demo database ..." -ForegroundColor Yellow
    if (Test-Path "database\database.sqlite") {
        $stamp = Get-Date -Format "yyyyMMdd-HHmmss"
        New-Item -ItemType Directory -Force -Path "storage\backups" | Out-Null
        Copy-Item "database\database.sqlite" "storage\backups\database-$stamp.sqlite"
        Write-Host "Old database saved to storage\backups\database-$stamp.sqlite"
        Remove-Item "database\database.sqlite"
    }
    New-Item -ItemType File -Path "database\database.sqlite" -Force | Out-Null
    php artisan migrate --force
    php artisan db:seed --force
} else {
    Write-Host "Applying migrations ..." -ForegroundColor Cyan
    php artisan migrate --force
}

# --- 3. Assets ---------------------------------------------------------------
if (-not $SkipNpm) {
    Write-Host "Building assets ..." -ForegroundColor Cyan
    npm run build
}

# --- 4. Caches ---------------------------------------------------------------
Write-Host "Clearing caches ..." -ForegroundColor Cyan
php artisan optimize:clear
php artisan view:clear

Write-Host ""
Write-Host "=== Refresh complete ===" -ForegroundColor Green
