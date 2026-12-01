@echo off
REM ============================================================
REM  Hiba - start the site on Windows
REM  Just double-click this file. Nothing to type.
REM ============================================================

setlocal
cd /d "%~dp0"

echo.
echo  Starting Hiba...
echo.

where php >nul 2>nul
if errorlevel 1 (
    echo  ------------------------------------------------------------
    echo   PHP is not installed, or not on PATH.
    echo.
    echo   Easiest fix: install Laravel Herd
    echo       https://herd.laravel.com/windows
    echo   Then close this window and double-click me again.
    echo  ------------------------------------------------------------
    echo.
    pause
    exit /b 1
)

echo  Opening http://127.0.0.1:8000 in your browser...
echo  (keep this window open - closing it stops the site)
echo.

start "" http://127.0.0.1:8000
php artisan serve

echo.
echo  The site has stopped.
pause
