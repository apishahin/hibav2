# =============================================================================
#  push-now.ps1 - publish this folder to GitHub, safely, in one step.
#
#      powershell -ExecutionPolicy Bypass -File push-now.ps1
#
#  What it does, in order:
#    1. VERIFIES you have the correct project (not an old copy mixed in).
#    2. Checks the build before it leaves your machine.
#    3. Commits anything uncommitted with a clear message.
#    4. Adds origin if missing, and confirms which repo it is.
#    5. Turns on the Windows credential manager ONCE, so the password prompt is
#       a one-time thing and no token is ever written into this folder.
#    6. Pushes and confirms the branch really landed on GitHub.
#
#  Your GitHub token is never stored in the project and never printed.
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

param(
    [string]$Remote = "https://github.com/apishahin/hibav2.git",
    [string]$Branch = "main",
    [string]$Message = "Batch 1-3: public site, member flow, steward portal, git tooling",
    [switch]$Force            # push even if verification checks warn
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
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  Hiba - verify, then publish to GitHub     " -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan

# -----------------------------------------------------------------------------
# 1. Verify this is the right, current copy of the project
# -----------------------------------------------------------------------------
Write-Step "Verifying the project"

if (-not (Test-Path ".git")) {
    Write-Bad "No .git folder. This copy came from an older zip."
    Write-Host ""
    Write-Host "    Extract Hiba-Git-Ready.zip into an EMPTY folder, then run this" -ForegroundColor Yellow
    Write-Host "    script from there. Mixing the new files into an old copy leaves" -ForegroundColor Yellow
    Write-Host "    no history to push and a broken mix of files." -ForegroundColor Yellow
    exit 1
}

# The delivered history has these commits. If they are missing, this is an
# older extraction and pushing it would publish the wrong thing.
# Force a predictable git locale, otherwise messages can come back in a
# different encoding on a Bangla Windows install and matching silently fails.
$env:LC_ALL = "C"
$expected = @("Batch 3: steward portal", "Add git-based update tooling", "Batch 1-2")
$log = (git log --oneline -100) -join "`n"
if (-not $log) { $log = "" }

$missing = @()
foreach ($marker in $expected) {
    if ($log.IndexOf($marker, [System.StringComparison]::OrdinalIgnoreCase) -lt 0) {
        $missing += $marker
    }
}

if ($missing.Count -gt 0) {
    Write-Bad "This folder does not contain the expected history."
    $missing | ForEach-Object { Write-Host "    missing: $_" -ForegroundColor Yellow }
    Write-Host ""
    Write-Host "    This usually means the new files were extracted INTO an old copy." -ForegroundColor Yellow
    Write-Host "    Extract Hiba-Git-Ready.zip into an EMPTY folder and retry." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "    If you are certain this history is correct, run with -Force." -ForegroundColor DarkGray
    if (-not $Force) { exit 1 }
    Write-Warn2 "continuing because -Force was given"
}
Write-Ok "history looks correct"

$head = (git rev-parse --short HEAD).Trim()
$commits = (git rev-list --count HEAD).Trim()
Write-Ok "$commits commit(s), HEAD = $head"

# Newest source file vs newest commit: catches "I extracted into the old folder".
$newestFile = Get-ChildItem -Recurse -File -Include *.php,*.ps1,*.md -ErrorAction SilentlyContinue |
    Where-Object { $_.FullName -notmatch "\\vendor\\|\\node_modules\\" } |
    Sort-Object LastWriteTime -Descending | Select-Object -First 1
if ($newestFile) {
    Write-Ok "newest source file: $($newestFile.Name)"
}

# -----------------------------------------------------------------------------
# 2. Check the build before it leaves the machine
# -----------------------------------------------------------------------------
Write-Step "Checking the application"

$code = Invoke-Php @("artisan", "--version")
if ($code -ne 0) {
    Write-Bad "PHP cannot start the application. Fix that first - do not publish broken code."
    exit 1
}

if (Test-Path "public/build/manifest.json") {
    Write-Ok "front-end assets are built"
} else {
    Write-Warn2 "public/build/manifest.json is missing - the site will look unstyled."
    Write-Host "    Fix with:  npm install ; npm run build" -ForegroundColor Yellow
}

# A downloaded archive sitting in the project folder would be committed and then
# live in the repository forever. Block that here.
$strayArchives = Get-ChildItem -File -Include *.zip,*.tar,*.tar.gz,*.7z,*.rar -ErrorAction SilentlyContinue |
    Where-Object { $_.FullName -notmatch "\\vendor\\|\\node_modules\\" }
if ($strayArchives) {
    Write-Bad "Archive files found inside the project folder:"
    $strayArchives | ForEach-Object { Write-Host "        $($_.Name)  ($([math]::Round($_.Length/1MB,1)) MB)" -ForegroundColor Red }
    Write-Host ""
    Write-Host "    These are release files, not source. Committing one puts it in the" -ForegroundColor Yellow
    Write-Host "    repository forever and every future clone has to download it." -ForegroundColor Yellow
    Write-Host "    Move them somewhere else, then run this script again." -ForegroundColor Yellow
    exit 1
}

$dirty = git status --porcelain
if ($dirty) {
    Write-Warn2 "uncommitted changes will be included:"
    git status --short | Select-Object -First 12 | ForEach-Object { Write-Host "        $_" -ForegroundColor DarkGray }
} else {
    Write-Ok "nothing uncommitted"
}

# -----------------------------------------------------------------------------
# 3. Commit
# -----------------------------------------------------------------------------
Write-Step "Committing"

if ($dirty) {
    git add -A
    git commit -q -m $Message
    if ($LASTEXITCODE -ne 0) { Write-Bad "commit failed."; exit 1 }
    Write-Ok "committed: $Message"
} else {
    Write-Ok "already committed - nothing to do"
}

# -----------------------------------------------------------------------------
# 4. Remote
# -----------------------------------------------------------------------------
Write-Step "Checking the remote"

$remotes = git remote
if ($remotes -contains "origin") {
    $current = (git remote get-url origin).Trim()
    if ($current -ne $Remote) {
        Write-Warn2 "origin points at $current"
        $answer = Read-Host "    Change it to $Remote ? (y/N)"
        if ($answer -eq "y") { git remote set-url origin $Remote; Write-Ok "origin updated" }
    } else {
        Write-Ok "origin -> $Remote"
    }
} else {
    git remote add origin $Remote
    Write-Ok "origin added -> $Remote"
}

# Make sure we publish the branch we actually mean to.
$currentBranch = (git rev-parse --abbrev-ref HEAD).Trim()
if ($currentBranch -ne $Branch) {
    Write-Warn2 "you are on '$currentBranch' - switching to '$Branch'"
    git checkout -q $Branch
    if ($LASTEXITCODE -ne 0) {
        Write-Bad "branch '$Branch' does not exist."
        exit 1
    }
}

# -----------------------------------------------------------------------------
# 5. Credentials - one-time, stored by Windows, never by this folder
# -----------------------------------------------------------------------------
Write-Step "Preparing credentials"

$helper = git config --global --get credential.helper
if (-not $helper) {
    git config --global credential.helper manager
    Write-Ok "enabled the Windows credential manager (one-time setup)"
    Write-Host "    Your token will be stored by Windows, never inside this project." -ForegroundColor DarkGray
} else {
    Write-Ok "credential helper already configured: $helper"
}

# -----------------------------------------------------------------------------
# 6. Push
# -----------------------------------------------------------------------------
Write-Step "Pushing to GitHub"

Write-Host "    If a window asks for credentials:" -ForegroundColor DarkGray
Write-Host "      username = apishahin" -ForegroundColor DarkGray
Write-Host "      password = your Personal Access Token (NOT your GitHub password)" -ForegroundColor DarkGray
Write-Host "      create one at: github.com/settings/tokens  (tick 'repo')" -ForegroundColor DarkGray
Write-Host ""

git push -u origin $Branch
$pushCode = $LASTEXITCODE

if ($pushCode -ne 0) {
    Write-Bad "Push failed."
    Write-Host ""
    Write-Host "  Most common causes, in order:" -ForegroundColor Yellow
    Write-Host "   1. Password used instead of a token." -ForegroundColor Yellow
    Write-Host "      GitHub -> Settings -> Developer settings -> Personal access tokens" -ForegroundColor Yellow
    Write-Host "      -> Tokens (classic) -> Generate new token -> tick 'repo'" -ForegroundColor Yellow
    Write-Host "      Use the token as the password." -ForegroundColor Yellow
    Write-Host "   2. The repository is not empty and histories differ." -ForegroundColor Yellow
    Write-Host "      Run: git pull --rebase origin $Branch   then retry." -ForegroundColor Yellow
    Write-Host "   3. Wrong account / no permission to that repository." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "  Nothing was lost - your commits are safe locally." -ForegroundColor Green
    exit 1
}

# -----------------------------------------------------------------------------
# 7. Confirm it really landed
# -----------------------------------------------------------------------------
Write-Step "Confirming on GitHub"

$remoteHead = (git ls-remote --heads origin $Branch 2>$null | Select-Object -First 1)
$localHead = (git rev-parse $Branch).Trim()

if ($remoteHead -and ($remoteHead -match [regex]::Escape($localHead))) {
    Write-Ok "GitHub now has $Branch at $($localHead.Substring(0,7)) - matches your local copy"
} else {
    Write-Warn2 "Could not confirm the remote branch. Check github.com/apishahin/hibav2 in a browser."
}

Write-Host ""
Write-Host "=== Published ===" -ForegroundColor Green
Write-Host "  repository : $Remote" -ForegroundColor DarkGray
Write-Host "  branch     : $Branch"
$finalHead = (git rev-parse --short HEAD).Trim()
$finalCount = (git rev-list --count HEAD).Trim()
Write-Host "  pushed commit : $finalHead ($finalCount commits)" -ForegroundColor DarkGray
Write-Host ""
Write-Host "Check it in a browser, then tell me to start the next batch." -ForegroundColor Yellow
