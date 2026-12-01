# =============================================================================
#  setup-git-remote.ps1 - connect this folder to GitHub once.
#
#  Run it one time. After that, use apply-patch.ps1 / commit.ps1 / update.ps1.
#
#      powershell -ExecutionPolicy Bypass -File setup-git-remote.ps1
#      powershell -ExecutionPolicy Bypass -File setup-git-remote.ps1 -Remote https://github.com/apishahin/hibav2.git
#
#  It is safe to re-run: it checks the current state before changing anything.
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

param(
    [string]$Remote = "https://github.com/apishahin/hibav2.git",
    [string]$Branch = "main",
    [string]$UserName,
    [string]$UserEmail
)

$ErrorActionPreference = "Stop"

# Work on the folder the user is standing in, falling back to the script folder.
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
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  Hiba - connect this folder to GitHub    " -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan

# --- 1. Sanity ---------------------------------------------------------------
Write-Step "Checking the folder"

if (-not (Test-Path "artisan")) {
    Write-Bad "This does not look like the Hiba project (no artisan file)."
    Write-Host "    Run this script from inside F:\xampp\htdocs\hibav2" -ForegroundColor Yellow
    exit 1
}
Write-Ok "project folder: $Root"

if (-not (Test-Path ".git")) {
    Write-Bad "No .git folder here."
    Write-Host ""
    Write-Host "    This copy came from a zip, so it has no history yet." -ForegroundColor Yellow
    Write-Host "    Use the archive that includes .git (Hiba-Git-Ready.zip), or start fresh:" -ForegroundColor Yellow
    Write-Host "        git init" -ForegroundColor Yellow
    Write-Host "        git add -A" -ForegroundColor Yellow
    Write-Host "        git commit -m `"Initial import`"" -ForegroundColor Yellow
    exit 1
}
Write-Ok "git repository found"

# --- 2. Identity -------------------------------------------------------------
Write-Step "Checking your git identity"

$name = git config user.name
$email = git config user.email

if (-not $name)   { if ($UserName)  { git config user.name $UserName;   $name = $UserName } }
if (-not $email)  { if ($UserEmail) { git config user.email $UserEmail;  $email = $UserEmail } }

if (-not $name -or -not $email) {
    Write-Warn2 "git does not know who you are yet."
    if (-not $name)  { $name = Read-Host "    Your name (e.g. Api Shahin)" }
    if (-not $email) { $email = Read-Host "    Your email (GitHub email)" }
    git config user.name $name
    git config user.email $email
}
Write-Ok "author: $((git config user.name).Trim()) <$((git config user.email).Trim())>"

# --- 3. Remote ---------------------------------------------------------------
Write-Step "Checking the remote"

$existing = git remote
if ($existing -contains "origin") {
    $current = (git remote get-url origin).Trim()
    if ($current -eq $Remote) {
        Write-Ok "origin already points at $Remote"
    } else {
        Write-Warn2 "origin currently points at: $current"
        $answer = Read-Host "    Replace it with $Remote ? (y/N)"
        if ($answer -eq "y") {
            git remote set-url origin $Remote
            Write-Ok "origin updated"
        } else {
            Write-Ok "kept the existing remote"
        }
    }
} else {
    git remote add origin $Remote
    Write-Ok "origin -> $Remote"
}

# --- 4. Is the remote empty? -------------------------------------------------
Write-Step "Checking what is already on GitHub"

$remoteHeads = Get-GitOutput @("ls-remote", "--heads", "origin")
if ($LASTEXITCODE -ne 0) {
    Write-Bad "Could not reach the remote."
    Write-Host "    Check the URL and your internet connection. If the repository is" -ForegroundColor Yellow
    Write-Host "    private, sign in first:  git config --global credential.helper manager" -ForegroundColor Yellow
    exit 1
}

$isEmpty = ($remoteHeads | Measure-Object).Count -eq 0

# --- 5. Push -----------------------------------------------------------------
Write-Step "Publishing"

$currentBranch = (git rev-parse --abbrev-ref HEAD).Trim()
if ($currentBranch -ne $Branch) {
    # Never publish an in-progress patch branch as main: switch to the real one.
    Write-Warn2 "you are on '$currentBranch' - switching to '$Branch' before publishing"
    git checkout -q $Branch
    if ($LASTEXITCODE -ne 0) {
        Write-Bad "Branch '$Branch' does not exist."
        Write-Host "    Create it first:  git checkout -b $Branch" -ForegroundColor Yellow
        exit 1
    }
    $currentBranch = $Branch
}

$commitCount = (git rev-list --count HEAD).Trim()
Write-Ok "$commitCount commit(s) ready to publish"

if ($isEmpty) {
    Write-Ok "the GitHub repository is empty - this will be the first push"
    git push -u origin "${currentBranch}:${Branch}"
} else {
    Write-Warn2 "the GitHub repository already has commits."
    Write-Host "    Pulling first so nothing is overwritten ..." -ForegroundColor DarkGray
    git fetch origin $Branch
    git merge --allow-unrelated-histories --no-edit "origin/$Branch"
    if ($LASTEXITCODE -ne 0) {
        Write-Bad "The histories could not be merged automatically."
        Write-Host "    Resolve the conflicts, then:" -ForegroundColor Yellow
        Write-Host "        git add -A ; git commit ; git push -u origin $Branch" -ForegroundColor Yellow
        exit 1
    }
    git push -u origin "${currentBranch}:${Branch}"
}

if ($LASTEXITCODE -ne 0) {
    Write-Bad "Push failed."
    Write-Host ""
    Write-Host "    If it asked for a password: GitHub needs a Personal Access Token," -ForegroundColor Yellow
    Write-Host "    not your account password." -ForegroundColor Yellow
    Write-Host "    GitHub -> Settings -> Developer settings -> Personal access tokens" -ForegroundColor Yellow
    Write-Host "    -> Tokens (classic) -> Generate new token -> tick 'repo'" -ForegroundColor Yellow
    Write-Host "    Use that token as the password." -ForegroundColor Yellow
    exit 1
}

Write-Host ""
Write-Host "=== Connected ===" -ForegroundColor Green
Write-Host ""
Write-Host "From now on:"
Write-Host "  new patch   : powershell -File apply-patch.ps1 -Patch x.patch" -ForegroundColor DarkGray
Write-Host "  pull updates: powershell -File update.ps1" -ForegroundColor DarkGray
Write-Host "  undo        : powershell -File rollback.ps1" -ForegroundColor DarkGray
