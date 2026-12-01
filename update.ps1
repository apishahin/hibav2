# =============================================================================
#  update.ps1 — pull new work from git and apply it to your local XAMPP copy.
#
#  Run this INSTEAD of re-downloading a zip every time.
#
#      powershell -ExecutionPolicy Bypass -File update.ps1
#
#  Written for Windows PowerShell 5.1 (the version that ships with Windows).
#  =============================================================================

param(
    [string]$Branch = "main",
    [switch]$Backup,
    [switch]$SkipNpm
)

$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $MyInvocation.MyCommand.Definition
Set-Location $Root

Write-Host ""
Write-Host "=== Hiba update ===" -ForegroundColor Cyan
Write-Host "Folder: $Root"
Write-Host ""

# --- 0. Is this actually a git working copy? ---------------------------------
if (-not (Test-Path ".git")) {
    Write-Host "ERROR: .git not found." -ForegroundColor Red
    Write-Host ""
    Write-Host "This folder was installed from a zip. To switch to git updates once:"
    Write-Host ""
    Write-Host "    git clone <repository-url> hiba2-new" -ForegroundColor Yellow
    Write-Host "    copy .env  hiba2-new\" -ForegroundColor Yellow
    Write-Host "    copy database\database.sqlite  hiba2-new\database\" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Then run update.ps1 from the new folder from now on."
    exit 1
}

# --- 1. Refuse to run on top of uncommitted work ------------------------------
$dirty = git status --porcelain
if ($dirty) {
    Write-Host "You have local changes that are not committed:" -ForegroundColor Yellow
    git status --short
    Write-Host ""
    $answer = Read-Host "Continue anyway? Local edits may conflict (y/N)"
    if ($answer -ne "y") {
        Write-Host "Stopped. Commit or discard your changes first:"
        Write-Host "    git add -A ; git commit -m \"my work\"" -ForegroundColor Yellow
        exit 0
    }
}

# --- 2. Optional database backup ---------------------------------------------
if ($Backup) {
    $stamp = Get-Date -Format "yyyyMMdd-HHmmss"
    $backupDir = Join-Path $Root "storage\backups"
    New-Item -ItemType Directory -Force -Path $backupDir | Out-Null
    if (Test-Path "database\database.sqlite") {
        Copy-Item "database\database.sqlite" "$backupDir\database-$stamp.sqlite"
        Write-Host "Database backed up to storage\backups\database-$stamp.sqlite" -ForegroundColor Green
    }
}

# --- 3. Fetch and fast-forward ------------------------------------------------
Write-Host "Fetching $Branch ..." -ForegroundColor Cyan
git fetch origin $Branch
git merge --ff-only "origin/$Branch"
if ($LASTEXITCODE -ne 0) {
    Write-Host "Could not fast-forward. Your branch and origin/$Branch have diverged." -ForegroundColor Red
    Write-Host "Run 'git pull --rebase origin $Branch' and resolve conflicts manually."
    exit 1
}

# --- 4. PHP dependencies: only when the lock file changed ---------------------
# Reinstalling vendor/ on every update wastes several minutes; compare the hash.
$lockHashFile = ".composer-lock-hash"
$currentHash = (Get-FileHash "composer.lock" -Algorithm SHA256).Hash
$previousHash = if (Test-Path $lockHashFile) { Get-Content $lockHashFile } else { "" }

if ($currentHash -ne $previousHash) {
    Write-Host "composer.lock changed - installing PHP packages ..." -ForegroundColor Cyan
    composer install --no-interaction --prefer-dist
    $currentHash | Set-Content $lockHashFile
} else {
    Write-Host "PHP packages already up to date." -ForegroundColor DarkGray
}

# --- 5. JS dependencies: same idea -------------------------------------------
if (-not $SkipNpm) {
    $npmHashFile = ".npm-lock-hash"
    $currentNpm = (Get-FileHash "package-lock.json" -Algorithm SHA256).Hash
    $previousNpm = if (Test-Path $npmHashFile) { Get-Content $npmHashFile } else { "" }

    if ($currentNpm -ne $previousNpm) {
        Write-Host "package-lock.json changed - installing JS packages ..." -ForegroundColor Cyan
        npm install
        $currentNpm | Set-Content $npmHashFile
    } else {
        Write-Host "JS packages already up to date." -ForegroundColor DarkGray
    }
}

# --- 6. Database migrations ---------------------------------------------------
Write-Host "Running migrations ..." -ForegroundColor Cyan
php artisan migrate --force

# --- 7. Rebuild the front-end ------------------------------------------------
if (-not $SkipNpm) {
    Write-Host "Building assets ..." -ForegroundColor Cyan
    npm run build
}

# --- 8. Clear every cache so new views/routes are picked up -------------------
Write-Host "Clearing caches ..." -ForegroundColor Cyan
php artisan optimize:clear

# --- 9. Prove it works -------------------------------------------------------
Write-Host ""
Write-Host "=== Update complete ===" -ForegroundColor Green
php artisan --version
Write-Host ""
Write-Host "Restart START-WINDOWS.bat if it was already running." -ForegroundColor Yellow
Write-Host "Admin portal: http://127.0.0.1:8000/admin  (steward@hiba.org / password)"
