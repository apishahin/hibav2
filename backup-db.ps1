# =============================================================================
#  backup-db.ps1 - copy the SQLite database somewhere safe.
#
#      powershell -ExecutionPolicy Bypass -File backup-db.ps1
#      powershell -ExecutionPolicy Bypass -File backup-db.ps1 -Restore ..\hiba-backups\database-20261201-093000.sqlite
#
#  Windows PowerShell 5.1 compatible.
# =============================================================================

param(
    [string]$Restore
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

$db = "database\database.sqlite"
$backupDir = "..\hiba-backups"
New-Item -ItemType Directory -Force -Path $backupDir | Out-Null

if ($Restore) {
    if (-not (Test-Path $Restore)) {
        Write-Host "Backup file not found: $Restore" -ForegroundColor Red
        exit 1
    }
    if (Test-Path $db) {
        $stamp = Get-Date -Format "yyyyMMdd-HHmmss"
        Copy-Item $db "$backupDir\before-restore-$stamp.sqlite"
        Write-Host "Current database saved to $backupDir\before-restore-$stamp.sqlite" -ForegroundColor DarkGray
    }
    Copy-Item $Restore $db
    Write-Host "Restored $Restore" -ForegroundColor Green
    exit 0
}

if (-not (Test-Path $db)) {
    Write-Host "No database found at $db" -ForegroundColor Red
    exit 1
}

$stamp = Get-Date -Format "yyyyMMdd-HHmmss"
$target = "$backupDir\database-$stamp.sqlite"
Copy-Item $db $target

$size = [math]::Round((Get-Item $target).Length / 1KB, 1)
Write-Host ""
Write-Host "Backed up to $target ($size KB)" -ForegroundColor Green
Write-Host ""
Write-Host "Existing backups:"
Get-ChildItem $backupDir -Filter *.sqlite | Sort-Object LastWriteTime -Descending |
    Select-Object -First 10 Name, @{N = "SizeKB"; E = { [math]::Round($_.Length / 1KB, 1) } }, LastWriteTime |
    Format-Table -AutoSize
