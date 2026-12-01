# =============================================================================
#  refresh.ps1 - apply code changes you already have on disk.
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
# Work on the folder the user is standing in, not on wherever the script file
# happens to live. Falls back to the script's own folder when run from elsewhere.
$Root = (Get-Location).Path
if (-not (Test-Path (Join-Path $Root "artisan"))) {
    $Root = Split-Path -Parent $MyInvocation.MyCommand.Definition
}
Set-Location $Root

. (Join-Path $Root "lib/tools.ps1")

Write-Host ""
Write-Host "=== Hiba refresh ===" -ForegroundColor Cyan

# --- 1. Dependencies ---------------------------------------------------------
if (Test-Path "composer.lock") {
    Write-Host "Installing PHP packages ..." -ForegroundColor Cyan
    $code = Invoke-Composer @("install", "--no-interaction", "--prefer-dist")
if ($code -ne 0) { Write-Host "composer install failed" -ForegroundColor Red; exit 1 }
}

if (-not $SkipNpm) {
    Write-Host "Installing JS packages ..." -ForegroundColor Cyan
    $code = Invoke-Npm @("install")
if ($code -ne 0) { Write-Host "npm install failed" -ForegroundColor Red; exit 1 }
}

# --- 2. Database -------------------------------------------------------------
if ($Fresh) {
    Write-Host "Rebuilding the demo database ..." -ForegroundColor Yellow
    if (Test-Path "database\database.sqlite") {
        $stamp = Get-Date -Format "yyyyMMdd-HHmmss"
        New-Item -ItemType Directory -Force -Path "..\hiba-backups" | Out-Null
        Copy-Item "database\database.sqlite" "..\hiba-backups\database-$stamp.sqlite"
        Write-Host "Old database saved to ..\hiba-backups\database-$stamp.sqlite"
        Remove-Item "database\database.sqlite"
    }
    New-Item -ItemType File -Path "database\database.sqlite" -Force | Out-Null
    $code = Invoke-Php @("artisan", "migrate", "--force")
if ($code -ne 0) { Write-Host "migrate failed" -ForegroundColor Red; exit 1 }
    Invoke-Php @("artisan", "db:seed", "--force")
} else {
    Write-Host "Applying migrations ..." -ForegroundColor Cyan
    $code = Invoke-Php @("artisan", "migrate", "--force")
if ($code -ne 0) { Write-Host "migrate failed" -ForegroundColor Red; exit 1 }
}

# --- 3. Assets ---------------------------------------------------------------
if (-not $SkipNpm) {
    Write-Host "Building assets ..." -ForegroundColor Cyan
    $code = Invoke-Npm @("run", "build")
if ($code -ne 0) { Write-Host "asset build failed" -ForegroundColor Red; exit 1 }
}

# --- 4. Caches ---------------------------------------------------------------
Write-Host "Clearing caches ..." -ForegroundColor Cyan
Invoke-Php @("artisan", "optimize:clear") | Out-Null
Invoke-Php @("artisan", "view:clear") | Out-Null

Write-Host ""
Write-Host "=== Refresh complete ===" -ForegroundColor Green
