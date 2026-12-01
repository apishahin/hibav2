# =============================================================================
#  apply-patch.ps1 — apply a patch, verify it, and only then let you push.
#
#  THE WORKFLOW THIS ENFORCES
#    1. You are on a clean, backed-up state (auto snapshot / branch).
#    2. The patch is applied with `git apply --3way` so conflicts are reported,
#       never silently half-applied.
#    3. Dependencies, migrations and assets are refreshed.
#    4. The test suite runs. If it fails you stay put and can roll back with one
#       command.
#    5. Only when tests pass does this script offer to commit + push.
#
#      powershell -ExecutionPolicy Bypass -File apply-patch.ps1 -Patch C:\Downloads\batch4.patch
#      powershell -ExecutionPolicy Bypass -File apply-patch.ps1 -Patch x.patch -SkipTests
#      powershell -ExecutionPolicy Bypass -File apply-patch.ps1 -Patch x.patch -Push
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

param(
    [Parameter(Mandatory = $true)][string]$Patch,
    [switch]$Push,          # commit and push automatically once tests pass
    [switch]$SkipTests,     # only when you know the patch cannot affect PHP
    [switch]$KeepBranch     # stay on the patch branch instead of returning to main
)

$ErrorActionPreference = "Stop"
# Work on the folder the user is standing in, not on wherever the script file
# happens to live. Falls back to the script's own folder when run from elsewhere.
$Root = (Get-Location).Path
if (-not (Test-Path (Join-Path $Root "artisan"))) {
    $Root = Split-Path -Parent $MyInvocation.MyCommand.Definition
}
Set-Location $Root

# Shared tool lookup (php / composer / npm are often not on PATH with XAMPP).
. (Join-Path $Root "lib/tools.ps1")

function Write-Step($Text)  { Write-Host ""; Write-Host "==> $Text" -ForegroundColor Cyan }
function Write-Ok($Text)    { Write-Host "    OK  $Text" -ForegroundColor Green }
function Write-Warn2($Text) { Write-Host "    !!  $Text" -ForegroundColor Yellow }
function Write-Bad($Text)   { Write-Host "    XX  $Text" -ForegroundColor Red }

Write-Host ""
Write-Host "======================================" -ForegroundColor Cyan
Write-Host "  Hiba — apply and verify a patch    " -ForegroundColor Cyan
Write-Host "======================================" -ForegroundColor Cyan

# --- 1. Preconditions --------------------------------------------------------
Write-Step "Checking the repository"

if (-not (Test-Path ".git")) {
    Write-Bad "No .git here. This folder is not a git repository."
    Write-Host "    Run the one-time setup first (see docs/GIT-GUIDE.md section 1)."
    exit 1
}

if (-not (Test-Path $Patch)) {
    Write-Bad "Patch file not found: $Patch"
    exit 1
}

if (-not (Test-Preflight)) {
    Write-Bad "Required tools are missing — see the list above."
    exit 1
}

$PatchPath = (Resolve-Path $Patch).Path
$PatchSize = [math]::Round((Get-Item $PatchPath).Length / 1KB, 1)
Write-Ok "patch file: $PatchPath ($PatchSize KB)"

$dirty = git status --porcelain
if ($dirty) {
    Write-Warn2 "You have uncommitted changes:"
    git status --short
    Write-Host ""
    $answer = Read-Host "    Commit or stash them first? Type 's' to stash and continue (anything else aborts)"
    if ($answer -eq "s") {
        git stash push -m "before-patch-$(Get-Date -Format 'yyyyMMdd-HHmmss')"
        Write-Ok "changes stashed — recover later with: git stash pop"
    } else {
        Write-Bad "Aborted. Nothing was changed."
        exit 1
    }
}

# --- 2. Safety net: branch + database backup ---------------------------------
$stamp = Get-Date -Format "yyyyMMdd-HHmmss"
$baseBranch = (git rev-parse --abbrev-ref HEAD).Trim()
$patchBranch = "patch/$stamp"

Write-Step "Creating a safety point"
Write-Ok "current branch: $baseBranch"
Write-Ok "current commit: $((git rev-parse --short HEAD).Trim())"

git checkout -q -b $patchBranch
Write-Ok "switched to $patchBranch (main stays untouched)"

# Remember where we came from so rollback.ps1 knows where to go back to.
"$baseBranch`n$patchBranch`n$stamp" | Set-Content -Path ".last-patch" -Encoding ASCII

$backupDir = "..\hiba-backups"
New-Item -ItemType Directory -Force -Path $backupDir | Out-Null
if (Test-Path "database\database.sqlite") {
    Copy-Item "database\database.sqlite" "$backupDir\database-before-$stamp.sqlite"
    Write-Ok "database backed up to $backupDir\database-before-$stamp.sqlite"
}

# --- 3. Apply -----------------------------------------------------------------
Write-Step "Applying the patch"
git apply --3way --whitespace=nowarn $PatchPath
if ($LASTEXITCODE -ne 0) {
    Write-Bad "The patch did not apply cleanly."
    Write-Host ""
    Write-Host "    Most common cause: this patch was built against a different version" -ForegroundColor Yellow
    Write-Host "    of the file than the one you have." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "    To undo completely:" -ForegroundColor Yellow
    Write-Host "        powershell -ExecutionPolicy Bypass -File rollback.ps1" -ForegroundColor Yellow
    exit 1
}
Write-Ok "patch applied"

$changed = git status --porcelain
if (-not $changed) {
    Write-Warn2 "The patch applied but changed nothing. Ignoring."
    exit 0
}
Write-Host ""
Write-Host "    Files touched:" -ForegroundColor DarkGray
git status --short | ForEach-Object { Write-Host "      $_" -ForegroundColor DarkGray }

# --- 4. Static checks ---------------------------------------------------------
# Tests only catch code they actually exercise, so a syntax error in a new file
# can sail straight through the suite. Lint every changed PHP file first.
Write-Step "Checking PHP syntax of changed files"

$phpFiles = @()
$changedLines = git status --porcelain
foreach ($line in $changedLines) {
    if ($line.Length -lt 4) { continue }
    $path = $line.Substring(3).Trim().Trim('"')
    if ($path -like "*.php" -and (Test-Path $path)) { $phpFiles += $path }
}

if ($phpFiles.Count -eq 0) {
    Write-Ok "no PHP files changed"
} else {
    $lintFailed = @()
    $phpExe = Find-Php
    foreach ($file in $phpFiles) {
        $result = & $phpExe -l $file 2>&1
        if ($LASTEXITCODE -ne 0) {
            $lintFailed += $file
            Write-Host "    XX  $file" -ForegroundColor Red
            $result | ForEach-Object { Write-Host "        $_" -ForegroundColor Red }
        }
    }
    if ($lintFailed.Count -gt 0) {
        Write-Bad "$($lintFailed.Count) file(s) have PHP syntax errors — patch NOT committed."
        Write-Host ""
        Write-Host "    Undo with: powershell -ExecutionPolicy Bypass -File rollback.ps1" -ForegroundColor Yellow
        exit 1
    }
    Write-Ok "$($phpFiles.Count) PHP file(s) lint clean"
}

# --- 5. Refresh dependencies / database / assets ------------------------------
Write-Step "Refreshing the application"

$lockHashFile = ".composer-lock-hash"
$currentHash = (Get-FileHash "composer.lock" -Algorithm SHA256).Hash
$previousHash = ""
if (Test-Path $lockHashFile) { $previousHash = (Get-Content $lockHashFile -Raw).Trim() }

if ($currentHash -ne $previousHash) {
    Write-Host "    composer.lock changed — installing PHP packages ..."
    $code = Invoke-Composer @("install", "--no-interaction", "--prefer-dist")
    if ($code -ne 0) { Write-Bad "composer install failed."; exit 1 }
    $currentHash | Set-Content $lockHashFile
    Write-Ok "PHP packages installed"
} else {
    Write-Ok "PHP packages unchanged — skipped"
}

$code = Invoke-Php @("artisan", "migrate", "--force")
if ($code -ne 0) { Write-Bad "migrations failed."; exit 1 }
Write-Ok "migrations applied"

Write-Host "    building assets ..."
$code = Invoke-Npm @("run", "build")
if ($code -ne 0) { Write-Bad "asset build failed — roll back with rollback.ps1"; exit 1 }
Write-Ok "assets built"

Invoke-Php @("artisan", "optimize:clear") | Out-Null
Write-Ok "caches cleared"

# --- 6. Verify ----------------------------------------------------------------
if ($SkipTests) {
    Write-Warn2 "Tests skipped on request (-SkipTests)."
    $testsPassed = $true
} else {
    Write-Step "Running the test suite"
    $code = Invoke-Php @("artisan", "test")
    $testsPassed = ($code -eq 0)

    if (-not $testsPassed) {
        Write-Bad "TESTS FAILED — the patch was NOT committed."
        Write-Host ""
        Write-Host "    Your $baseBranch branch is untouched. To return:" -ForegroundColor Yellow
        Write-Host "        powershell -ExecutionPolicy Bypass -File rollback.ps1" -ForegroundColor Yellow
        Write-Host "    To inspect what went wrong first:" -ForegroundColor Yellow
        Write-Host "        git diff" -ForegroundColor Yellow
        exit 1
    }
    Write-Ok "all tests passed"
}

# --- 7. Commit ----------------------------------------------------------------
Write-Step "Committing"
$msg = "Apply patch $stamp"
git add -A
git commit -q -m $msg
if ($LASTEXITCODE -ne 0) { Write-Bad "commit failed."; exit 1 }
Write-Ok "committed as $((git rev-parse --short HEAD).Trim())"

# --- 8. Push (only if asked) --------------------------------------------------
if ($Push) {
    Write-Step "Pushing"
    git push -u origin $patchBranch
    if ($LASTEXITCODE -ne 0) {
        Write-Bad "push failed. The commit is safe locally; retry with: git push -u origin $patchBranch"
        exit 1
    }
    Write-Ok "pushed branch $patchBranch"
    Write-Host ""
    Write-Host "    Open the pull request, merge it, then on every machine:" -ForegroundColor Yellow
    Write-Host "        git checkout main ; git pull ; powershell -File update.ps1" -ForegroundColor Yellow
} else {
    Write-Host ""
    Write-Host "    Not pushed. When you are satisfied:" -ForegroundColor Yellow
    Write-Host "        git checkout $baseBranch" -ForegroundColor Yellow
    Write-Host "        git merge $patchBranch" -ForegroundColor Yellow
    Write-Host "        git push" -ForegroundColor Yellow
}

# --- 9. Return to the base branch --------------------------------------------
if (-not $KeepBranch) {
    git checkout -q $baseBranch
    Write-Host ""
    Write-Host "    Back on $baseBranch (the patch lives on $patchBranch)." -ForegroundColor DarkGray
}

Remove-Item ".last-patch" -ErrorAction SilentlyContinue

Write-Host ""
Write-Host "=== Patch applied and verified ===" -ForegroundColor Green
Write-Host "Branch: $patchBranch"
