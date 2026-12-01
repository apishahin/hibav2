@echo off
REM Hiba - Windows setup (double-click this file, or run it from cmd.exe)
REM This is a thin wrapper so users who are not in PowerShell can still set up.

setlocal
cd /d "%~dp0"

where powershell >nul 2>nul
if errorlevel 1 (
    echo ERROR: Windows PowerShell was not found. Run setup-windows.ps1 manually.
    pause
    exit /b 1
)

powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0setup-windows.ps1" %*
set RESULT=%ERRORLEVEL%

echo.
if %RESULT% neq 0 (
    echo Setup did not finish. Scroll up for the error message.
) else (
    echo Setup finished. Run:  php artisan serve
)
pause
exit /b %RESULT%
