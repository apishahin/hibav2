# =============================================================================
#  rollback.ps1 - return to the last good state, in one command.
#
#  Three levels, pick one:
#
#    powershell -ExecutionPolicy Bypass -File rollback.ps1
#        Undo whatever is not committed yet. Keeps every committed patch.
#
#    powershell -ExecutionPolicy Bypass -File rollback.ps1 -LastCommit
#        Throw away the most recent commit too (and its files).
#
#    powershell -ExecutionPolicy Bypass -File rollback.ps1 -Commit e62cead
#        Jump to any specific commit, e.g. one printed by `git log --oneline`.
#
#  Every run first saves what it is about to discard under ..\hiba-backups\,
#  so a rollback is itself reversible. The database is backed up too.
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

param(
    [string]$Commit,
    [switch]$LastCommit,
    [switch]$RestoreDb,      # also restore the matching database backup
    [switch]$Force           # skip the confirmation prompt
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

function Write-Step($Text) { Write-Host ""; Write-Host "==> $Text" -ForegroundColor Cyan }
function Write-Ok($Text)   { Write-Host "    OK  $Text" -ForegroundColor Green }
function Write-Warn2($Text){ Write-Host "    !!  $Text" -ForegroundColor Yellow }
function Write-Bad($Text)  { Write-Host "    XX  $Text" -ForegroundColor Red }

Write-Host ""
Write-Host "======================================" -ForegroundColor Yellow
Write-Host "  Hiba - roll back to a good state   " -ForegroundColor Yellow
Write-Host "======================================" -ForegroundColor Yellow

if (-not (Test-Path ".git")) {
    Write-Bad "No .git here - nothing to roll back with git."
    Write-Host "    For a hand-copied mess, restore the database instead:"
    Write-Host "        powershell -ExecutionPolicy Bypass -File backup-db.ps1 -Restore ..\hiba-backups\<file>.sqlite"
    exit 1
}

$stamp = Get-Date -Format "yyyyMMdd-HHmmss"
$backupDir = "..\hiba-backups"
New-Item -ItemType Directory -Force -Path $backupDir | Out-Null

# --- 0. If a patch attempt left a marker, return to the branch it came from ---
$markerPath = ".last-patch"
if ((Test-Path $markerPath) -and (-not $Commit)) {
    $marker = Get-Content $markerPath
    $baseBranchFromMarker = $marker[0]
    $patchBranchFromMarker = $marker[1]
    if ($baseBranchFromMarker -and $patchBranchFromMarker) {
        Write-Step "An unfinished patch attempt was found"
        Write-Ok "it was started from branch: $baseBranchFromMarker"
        Write-Ok "patch branch: $patchBranchFromMarker"

        $answer = "yes"
        if (-not $Force) {
            $answer = Read-Host "    Abandon it and return to $baseBranchFromMarker? (yes/no)"
        }
        if ($answer -eq "yes") {
            # Throw away EVERYTHING the attempt did, staged or not.
            Invoke-Git @("reset", "--hard") | Out-Null
            Invoke-Git @("clean", "-fd") | Out-Null
            git checkout -q $baseBranchFromMarker
            Invoke-Git @("branch", "-D", $patchBranchFromMarker) | Out-Null
            Remove-Item $markerPath -ErrorAction SilentlyContinue

            Write-Ok "back on $baseBranchFromMarker - the patch attempt was discarded"
            Write-Host ""
            Write-Host "    Rescue copies of anything it produced are in ..\hiba-backups" -ForegroundColor DarkGray
            Write-Host "=== Rolled back ===" -ForegroundColor Green
            exit 0
        }
    }
}

# --- 1. Decide the target ----------------------------------------------------
$currentCommit = (git rev-parse --short HEAD).Trim()
$target = "working tree only (uncommitted changes)"

if ($LastCommit) {
    $target = "HEAD~1 (one commit back)"
} elseif ($Commit) {
    $target = $Commit
}

Write-Step "Plan"
Write-Ok "currently at: $currentCommit"
Write-Host "    will roll back to: $target" -ForegroundColor DarkGray

# --- 2. Preserve what we are about to discard --------------------------------
Write-Step "Saving a rescue copy first"

git diff > "$backupDir\rollback-rescue-$stamp.patch"
Write-Ok "uncommitted changes saved to $backupDir\rollback-rescue-$stamp.patch"

if ($LastCommit -or $Commit) {
    git format-patch -1 HEAD --stdout > "$backupDir\rollback-last-commit-$stamp.patch"
    Write-Ok "last commit saved as a patch you can re-apply later"
}

if (Test-Path "database\database.sqlite") {
    Copy-Item "database\database.sqlite" "$backupDir\database-before-rollback-$stamp.sqlite"
    Write-Ok "database saved to $backupDir\database-before-rollback-$stamp.sqlite"
}

# --- 3. Confirm ---------------------------------------------------------------
if (-not $Force) {
    Write-Host ""
    Write-Host "    This will DISCARD changes. A rescue copy is saved, but confirm:" -ForegroundColor Yellow
    $answer = Read-Host "    Type 'yes' to roll back"
    if ($answer -ne "yes") {
        Write-Bad "Cancelled. Nothing was changed."
        exit 0
    }
}

# --- 4. Do the rollback -------------------------------------------------------
Write-Step "Rolling back"

if ($LastCommit -or $Commit) {
    if ($Commit) {
        git reset --hard $Commit
    } else {
        git reset --hard HEAD~1
    }
    if ($LASTEXITCODE -ne 0) { Write-Bad "git reset failed."; exit 1 }
    Write-Ok "moved to $((git rev-parse --short HEAD).Trim())"
    # Clean up files the reverted commit had added (git reset leaves them).
    git clean -fd
    Write-Ok "untracked files from the reverted commit removed"
} else {
    # --hard (not `checkout --`) so STAGED changes are discarded too; a patch
    # that failed verification is usually staged, and `checkout --` would keep it.
    Invoke-Git @("reset", "--hard") | Out-Null
    Invoke-Git @("clean", "-fd") | Out-Null
    Write-Ok "uncommitted and staged changes discarded"
}

# --- 5. Optional database restore --------------------------------------------
if ($RestoreDb) {
    $candidates = Get-ChildItem $backupDir -Filter "database-before-*.sqlite" |
                  Sort-Object LastWriteTime -Descending
    if ($candidates.Count -gt 0) {
        $newest = $candidates[0].FullName
        Copy-Item $newest "database\database.sqlite" -Force
        Write-Ok "database restored from $(Split-Path $newest -Leaf)"
    } else {
        Write-Warn2 "No database backup found - the current database was kept."
    }
}

# --- 6. Bring the app back to a runnable state -------------------------------
Write-Step "Refreshing the application"

Invoke-Php @("artisan", "optimize:clear") | Out-Null
Write-Ok "caches cleared"

$code = Invoke-Php @("artisan", "migrate", "--force")
if ($code -ne 0) {
    Write-Warn2 "migrations reported a problem - check the output above."
} else {
    Write-Ok "migrations in sync with the restored code"
}

if (Test-Path "package.json") {
    Write-Host "    rebuilding assets ..."
    $code = Invoke-Npm @("run", "build")
    if ($code -ne 0) {
        Write-Warn2 "asset build failed. The PHP side is fine; run 'npm install' then 'npm run build'."
    } else {
        Write-Ok "assets rebuilt"
    }
}

Write-Host ""
Write-Host "=== Rolled back ===" -ForegroundColor Green
Write-Host "Now at: $((git rev-parse --short HEAD).Trim()) - $((git log -1 --pretty=%s).Trim())"
Write-Host ""
Write-Host "Rescue copies are in $backupDir if you need anything back." -ForegroundColor DarkGray
