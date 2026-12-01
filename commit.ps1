# =============================================================================
#  commit.ps1 — stage everything and commit with a message, in one step.
#
#      powershell -ExecutionPolicy Bypass -File commit.ps1 -Message "Add handover reminders"
#      powershell -ExecutionPolicy Bypass -File commit.ps1 -Message "Add handover reminders" -Push
#
#  Git is the recommended way to move new features from this folder to another
#  machine; see docs/GIT-GUIDE.md.
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

param(
    [Parameter(Mandatory = $true)][string]$Message,
    [switch]$Push,
    [string]$Branch = "main"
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

if (-not (Test-Path ".git")) {
    Write-Host "ERROR: .git not found - run 'git init' first (see docs/GIT-GUIDE.md)." -ForegroundColor Red
    exit 1
}

# --- Show what is about to be committed --------------------------------------
Write-Host ""
Write-Host "Changes to be committed:" -ForegroundColor Cyan
git status --short

$dirty = git status --porcelain
if (-not $dirty) {
    Write-Host ""
    Write-Host "Nothing to commit - the working tree is clean." -ForegroundColor Yellow
    exit 0
}

# --- Safety net: never commit secrets or heavy build output -------------------
$dangerous = @(".env", "database/database.sqlite", "vendor/", "node_modules/", "public/build/")
foreach ($pattern in $dangerous) {
    if (git status --porcelain | Select-String -SimpleMatch $pattern) {
        Write-Host ""
        Write-Host "WARNING: '$pattern' appears in your changes." -ForegroundColor Yellow
        Write-Host "These are covered by .gitignore and should not be committed." -ForegroundColor Yellow
        Write-Host "If you bypassed .gitignore with 'git add -f', undo it with:" -ForegroundColor Yellow
        Write-Host "    git reset HEAD $pattern" -ForegroundColor Yellow
    }
}

git add -A
git commit -m $Message

if ($Push) {
    Write-Host "Pushing to origin/$Branch ..." -ForegroundColor Cyan
    git push origin $Branch
}

Write-Host ""
Write-Host "=== Done ===" -ForegroundColor Green
git log --oneline -3
