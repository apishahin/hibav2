# =============================================================================
#  lib/tools.ps1 - shared helpers for the Hiba maintenance scripts.
#
#  Why this exists: on a typical XAMPP install, `php`, `composer` and `npm` are
#  often NOT on the PATH. Calling them blindly produces
#      "The term 'composer' is not recognized..."
#  which looks like a broken project but is only a missing PATH entry.
#
#  These helpers look in the usual places, use whatever they find, and fail with
#  an instruction the user can actually follow.
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

function Find-Php {
    # 1. Already on PATH?
    $onPath = Get-Command php -ErrorAction SilentlyContinue
    if ($onPath -and $onPath.Source -notlike "*.bat") { return $onPath.Source }
    if ($onPath) { return $onPath.Source }

    # 2. Common XAMPP / Laragon / program-files locations.
    $candidates = @(
        "C:\xampp\php\php.exe",
        "D:\xampp\php\php.exe",
        "E:\xampp\php\php.exe",
        "F:\xampp\php\php.exe",
        "G:\xampp\php\php.exe",
        "C:\laragon\bin\php\php.exe",
        "C:\Program Files\PHP\php.exe"
    )
    foreach ($c in $candidates) {
        if (Test-Path $c) { return $c }
    }

    # 3. Newest PHP under C:\laragon\bin\php\*
    $laragon = Get-ChildItem "C:\laragon\bin\php" -Directory -ErrorAction SilentlyContinue |
               Sort-Object Name -Descending
    foreach ($dir in $laragon) {
        $exe = Join-Path $dir.FullName "php.exe"
        if (Test-Path $exe) { return $exe }
    }

    return $null
}

function Find-Composer {
    # 1. A real composer.bat / composer.phar wrapper on PATH.
    $onPath = Get-Command composer -ErrorAction SilentlyContinue
    if ($onPath) { return @{ Kind = "path"; Value = $onPath.Source } }

    # 2. composer.phar next to PHP (very common with XAMPP).
    $php = Find-Php
    if ($php) {
        $pharDir = Split-Path -Parent $php
        foreach ($name in @("composer.phar", "composer.bat")) {
            $p = Join-Path $pharDir $name
            if (Test-Path $p) {
                if ($name -like "*.phar") { return @{ Kind = "phar"; Value = $p } }
                return @{ Kind = "path"; Value = $p }
            }
        }
    }

    # 3. XAMPP ships composer.phar in its own folder on some builds.
    foreach ($c in @("C:\xampp\composer\composer.phar", "F:\xampp\composer\composer.phar")) {
        if (Test-Path $c) { return @{ Kind = "phar"; Value = $c } }
    }

    return $null
}

function Find-Npm {
    $onPath = Get-Command npm -ErrorAction SilentlyContinue
    if ($onPath) { return $onPath.Source }

    foreach ($c in @(
        "C:\Program Files\nodejs\npm.cmd",
        "C:\Program Files (x86)\nodejs\npm.cmd"
    )) {
        if (Test-Path $c) { return $c }
    }

    return $null
}

function Invoke-Php {
    param([string[]]$Arguments)

    $php = Find-Php
    if (-not $php) {
        Write-Host "    XX  PHP not found." -ForegroundColor Red
        Write-Host "        Install XAMPP, or add its php folder to PATH, e.g.:" -ForegroundColor Yellow
        Write-Host "        `$env:Path += `";F:\xampp\php`"" -ForegroundColor Yellow
        throw "PHP not found"
    }

    # Redirect the tool's output to the host so it never pollutes the return
    # value: the callers compare the result against 0, so it must be an int.
    & $php @Arguments | Out-Host
    return [int]$LASTEXITCODE
}

function Invoke-Composer {
    param([string[]]$Arguments)

    $composer = Find-Composer
    if (-not $composer) {
        Write-Host "    XX  Composer not found." -ForegroundColor Red
        Write-Host "        Install it once, then re-run:" -ForegroundColor Yellow
        Write-Host "        https://getcomposer.org/download/  (put composer.phar next to php.exe)" -ForegroundColor Yellow
        throw "Composer not found"
    }

    if ($composer.Kind -eq "phar") {
        $php = Find-Php
        & $php $composer.Value @Arguments | Out-Host
    } else {
        & $composer.Value @Arguments | Out-Host
    }
    return [int]$LASTEXITCODE
}

function Invoke-Npm {
    param([string[]]$Arguments)

    $npm = Find-Npm
    if (-not $npm) {
        Write-Host "    XX  npm not found." -ForegroundColor Red
        Write-Host "        Install Node.js LTS from https://nodejs.org/ then re-run." -ForegroundColor Yellow
        throw "npm not found"
    }

    & $npm @Arguments | Out-Host
    return [int]$LASTEXITCODE
}

function Test-Preflight {
    <#
        Call once at the start of a script. Reports everything that is missing in
        one go, instead of dying halfway through an update.
    #>
    $php = Find-Php
    $composer = Find-Composer
    $npm = Find-Npm
    $missing = @()

    if (-not $php)      { $missing += "PHP" }
    if (-not $composer) { $missing += "Composer" }
    if (-not $npm)      { $missing += "npm (Node.js)" }

    Write-Host ""
    Write-Host "  Tools found:" -ForegroundColor DarkGray
    if ($php)      { Write-Host "    PHP       $php" -ForegroundColor DarkGray }
    if ($composer) {
        if ($composer.Kind -eq "phar") { Write-Host "    Composer  $($composer.Value) (via php)" -ForegroundColor DarkGray }
        else { Write-Host "    Composer  $($composer.Value)" -ForegroundColor DarkGray }
    }
    if ($npm)      { Write-Host "    npm       $npm" -ForegroundColor DarkGray }

    if ($missing.Count -gt 0) {
        Write-Host ""
        Write-Host "  Missing: $($missing -join ', ')" -ForegroundColor Red
        Write-Host "  Fix the PATH or install the missing tool, then run this script again." -ForegroundColor Yellow
        return $false
    }

    return $true
}

# -----------------------------------------------------------------------------
#  Running native tools (git) from PowerShell 5.1
# -----------------------------------------------------------------------------
#  5.1 has a nasty trap: "git fetch origin main 2>$null | Out-Null" does NOT do
#  what it looks like. It builds a string with the literal text "2>$null",
#  appends the command's OUTPUT to it, and passes the whole thing as ARGUMENTS to
#  git -- which fails with
#      NativeCommandError: NotSpecified: (From https://...) RemoteException
#  In PowerShell 7 the same line works, which is why this was not caught earlier.
#
#  These helpers capture output without ever putting a redirect next to a native
#  command, and return the exit code the caller can actually trust.
# -----------------------------------------------------------------------------

function Invoke-Git {
    <#
        .SYNOPSIS
        Run git and return its exit code. Output is written to the host.
        .EXAMPLE
        if ((Invoke-Git @("fetch", "origin", "main")) -ne 0) { ... }
    #>
    param([string[]]$Arguments)

    & git @Arguments | Out-Host
    return [int]$LASTEXITCODE
}

function Get-GitOutput {
    <#
        .SYNOPSIS
        Run git and return its stdout as a string (stderr is discarded safely).
        Use this instead of $(git ... 2>$null).
    #>
    param([string[]]$Arguments)

    $out = & git @Arguments 2>&1 | Where-Object { $_ -isnot [System.Management.Automation.ErrorRecord] }
    return ($out -join "`n")
}
