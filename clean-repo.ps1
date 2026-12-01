# =============================================================================
#  clean-repo.ps1 - remove a file that should never have been committed, from
#                   the entire git history, and republish.
#
#  WHY: Hiba-Git-Ready.zip (25.7 MB) ended up inside the repository. Deleting it
#  with `git rm` is not enough - it stays in the history, so every clone still
#  downloads it forever. It has to be rewritten out.
#
#      powershell -ExecutionPolicy Bypass -File clean-repo.ps1
#      powershell -ExecutionPolicy Bypass -File clean-repo.ps1 -WhatIf
#
#  The script backs up the repository (a full bundle) before touching anything,
#  so this is reversible.
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

param(
    [string]$Remove = "Hiba-Git-Ready.zip",
    [string]$Branch = "main",
    [string]$Remote = "https://github.com/apishahin/hibav2.git",
    [switch]$WhatIf
)

$ErrorActionPreference = "Stop"

$Root = (Get-Location).Path
if (-not (Test-Path (Join-Path $Root "artisan"))) {
    $Root = Split-Path -Parent $MyInvocation.MyCommand.Definition
}
Set-Location $Root

. (Join-Path $Root "lib/tools.ps1")

function Write-Step($Text) { Write-Host ""; Write-Host "==> $Text" -ForegroundColor Cyan }
function Write-Ok($Text)   { Write-Host "    OK  $Text" -ForegroundColor Green }
function Write-Warn2($Text){ Write-Host "    !!  $Text" -ForegroundColor Yellow }
function Write-Bad($Text)  { Write-Host "    XX  $Text" -ForegroundColor Red }

Write-Host ""
Write-Host "==============================================" -ForegroundColor Cyan
Write-Host "  Hiba - remove a file from the whole history " -ForegroundColor Cyan
Write-Host "==============================================" -ForegroundColor Cyan

if (-not (Test-Path ".git")) {
    Write-Bad "No .git folder here. Run this from the project root."
    exit 1
}

# --- 1. Is the file actually in the history? ---------------------------------
Write-Step "Looking for $Remove in the history"

$inHistory = git log --all --oneline -- $Remove
if (-not $inHistory) {
    Write-Ok "not present in any commit - nothing to clean"
    exit 0
}

$commitsTouched = ($inHistory | Measure-Object).Count
Write-Warn2 "found in $commitsTouched commit(s)"

$presentOnDisk = Test-Path $Remove
if ($presentOnDisk) {
    Write-Warn2 "also sitting in the working folder"
}

# --- 2. Show what will happen ------------------------------------------------
Write-Step "Plan"

$size = 0
if ($presentOnDisk) { $size = [math]::Round((Get-Item $Remove).Length / 1MB, 1) }

Write-Host "    1. Back up the repository to ..\hiba-backups\repo-before-clean-<time>.bundle" -ForegroundColor DarkGray
Write-Host "    2. Move $Remove out of the project folder (kept, not deleted)" -ForegroundColor DarkGray
Write-Host "    3. Rewrite history so the file is gone from every commit" -ForegroundColor DarkGray
Write-Host "    4. Force-push $Branch (this rewrites the public history)" -ForegroundColor DarkGray
if ($size -gt 0) {
    Write-Host ""
    Write-Host "    Effect: clones shrink by about $size MB" -ForegroundColor Yellow
}

if ($WhatIf) {
    Write-Host ""
    Write-Ok "-WhatIf given - stopping here without changing anything"
    exit 0
}

Write-Host ""
$answer = Read-Host "    Proceed? Type 'yes'"
if ($answer -ne "yes") {
    Write-Bad "Cancelled. Nothing was changed."
    exit 0
}

# --- 3. Back up --------------------------------------------------------------
Write-Step "Backing up"

$backupDir = "..\hiba-backups"
New-Item -ItemType Directory -Force -Path $backupDir | Out-Null
$stamp = Get-Date -Format "yyyyMMdd-HHmmss"
$bundle = "$backupDir\repo-before-clean-$stamp.bundle"

$bundleCode = Invoke-Git @("bundle", "create", $bundle, "--all")
if ($bundleCode -ne 0) {
    Write-Bad "could not create the backup bundle - stopping so nothing is lost"
    exit 1
}
Write-Ok "backup: $bundle"
Write-Host "    restore later with:  git fetch `"$bundle`" '*:refs/restore/*'" -ForegroundColor DarkGray

# --- 4. Move the file out of the folder --------------------------------------
if ($presentOnDisk) {
    $aside = "$backupDir\$Remove"
    Move-Item $Remove $aside -Force
    Write-Ok "moved $Remove to $aside (still on your disk, just not in the project)"
}

# --- 5. Make sure it can never be re-added -----------------------------------
Write-Step "Adding it to .gitignore"

$ignoreLines = @("*.zip", "*.tar", "*.tar.gz", "*.7z", "*.rar")
$current = @()
if (Test-Path ".gitignore") { $current = Get-Content ".gitignore" }

$added = @()
foreach ($line in $ignoreLines) {
    if ($current -notcontains $line) {
        Add-Content ".gitignore" $line
        $added += $line
    }
}
if ($added.Count -gt 0) {
    Write-Ok "added to .gitignore: $($added -join ', ')"
} else {
    Write-Ok "already ignored"
}

# --- 6. Commit the .gitignore change FIRST -----------------------------------
# git filter-branch refuses to run with unstaged changes, and the .gitignore edit
# above creates exactly that. Commit it before touching history.
Write-Step "Committing the .gitignore change"

if (git status --porcelain) {
    git add -A
    git commit -q -m "Stop tracking release archives; they belong outside the repository"
    if ($LASTEXITCODE -ne 0) { Write-Bad "commit failed."; exit 1 }
    Write-Ok "committed (needed before the history rewrite)"
} else {
    Write-Ok "nothing to commit"
}

$stillDirty = git status --porcelain
if ($stillDirty) {
    Write-Bad "the working tree is still not clean - history rewrite would fail:"
    $stillDirty | ForEach-Object { Write-Host "        $_" -ForegroundColor Red }
    exit 1
}

# --- 7. Rewrite history ------------------------------------------------------
Write-Step "Rewriting history"

Write-Host "    this can take a minute ..." -ForegroundColor DarkGray

# Prefer git-filter-repo; it is far faster and safer than filter-branch.
$hasFilterRepo = $false
$fr = Get-Command git-filter-repo -ErrorAction SilentlyContinue
if ($fr) { $hasFilterRepo = $true }

if ($hasFilterRepo) {
    Write-Ok "using git-filter-repo"
    git filter-repo --force --invert-paths --path $Remove
    if ($LASTEXITCODE -ne 0) { Write-Bad "git filter-repo failed."; exit 1 }
} else {
    Write-Ok "using git filter-branch (built in)"
    $env:FILTER_BRANCH_SQUELCH_WARNING = "1"
    git filter-branch --force --index-filter "git rm --cached --ignore-unmatch '$Remove'" --prune-empty -- --all
    if ($LASTEXITCODE -ne 0) { Write-Bad "history rewrite failed."; exit 1 }

    Write-Host "    cleaning up the temporary refs filter-branch left behind ..." -ForegroundColor DarkGray
    git for-each-ref --format="%(refname)" refs/original/ | ForEach-Object {
        git update-ref -d $_
    } | Out-Null
}

# Drop the objects that are now unreachable, otherwise the zip stays in .git
Write-Host "    reclaiming space ..." -ForegroundColor DarkGray
Invoke-Git @("reflog", "expire", "--expire=now", "--all") | Out-Null
Invoke-Git @("gc", "--prune=now", "--aggressive") | Out-Null
Write-Ok "history rewritten and space reclaimed"

# filter-branch can leave the index slightly out of step; put it back.
Invoke-Git @("reset", "--hard", $Branch) | Out-Null

# --- 8. Force push -----------------------------------------------------------
Write-Step "Republishing"

Write-Warn2 "a force-push replaces the history on GitHub. That is the point here,"
Write-Warn2 "but anyone else who cloned the repository must re-clone."

# filter-branch also rewrote refs/remotes/origin/*, so --force-with-lease would
# compare against the rewritten ref and wrongly report "stale info". Refresh the
# remote-tracking ref from the real remote first, then force with lease against
# that known-good value.
Invoke-Git @("fetch", "origin", $Branch) | Out-Null
$expected = (Get-GitOutput @("rev-parse", "refs/remotes/origin/$Branch")).Trim()
if ($expected) {
    $pushCode = Invoke-Git @("push", "--force-with-lease=refs/heads/${Branch}:$expected", "origin", $Branch)
} else {
    $pushCode = Invoke-Git @("push", "--force", "origin", $Branch)
}
if ($pushCode -ne 0) {
    Write-Bad "force-push failed."
    Write-Host "    If it says 'stale info', someone pushed since you cloned. Run:" -ForegroundColor Yellow
    Write-Host "        git fetch origin ; powershell -File clean-repo.ps1" -ForegroundColor Yellow
    exit 1
}
Write-Ok "pushed"

# --- 9. Verify ---------------------------------------------------------------
Write-Step "Verifying on GitHub"

$check = git ls-remote --heads origin $Branch
$local = (git rev-parse $Branch).Trim()
if ($check -and ($check -match [regex]::Escape($local))) {
    Write-Ok "GitHub $Branch now at $($local.Substring(0,7))"
} else {
    Write-Warn2 "could not confirm - check the repository in a browser"
}

$remaining = git log --all --oneline -- $Remove
if ($remaining) {
    Write-Warn2 "the file still appears in $((($remaining | Measure-Object).Count)) commit(s)."
    Write-Host "    Make sure every local branch was rewritten, then retry." -ForegroundColor Yellow
} else {
    Write-Ok "the file is gone from the entire history"
}

Write-Host ""
Write-Host "=== Done ===" -ForegroundColor Green
Write-Host "Backup bundle: $bundle" -ForegroundColor DarkGray
Write-Host "Then tell me to start the next batch." -ForegroundColor Yellow
