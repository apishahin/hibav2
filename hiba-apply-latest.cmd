@echo off
REM =====================================================================
REM  hiba-apply-latest.cmd
REM  Bring F:\xampp\htdocs\hibav2 up to the latest delivered state.
REM  Safe to run twice: the stash/unstash keeps local edits, the pull is
REM  fast-forward only, and nothing is force-pushed.
REM  Double-click it, or run it from a terminal.
REM =====================================================================
setlocal
set PROJECT=F:\xampp\htdocs\hibav2
set REPO=https://github.com/apishahin/hibav2.git

cd /d "%PROJECT%" || (echo Project folder not found: %PROJECT% & pause & exit /b 1)

echo.
echo == 1/6  safety snapshot ==============================================
git tag backup-before-pull-%RANDOM% 2>nul
git stash push -u -m "local edits before pull" 2>nul

echo.
echo == 2/6  attaching the remote (skipped if already set) ================
git remote get-url origin >nul 2>&1 || git remote add origin %REPO%
git remote -v

echo.
echo == 3/6  fetching + fast-forwarding main ==============================
git fetch origin
git checkout main
git pull --ff-only origin main
if errorlevel 1 (echo. & echo XX pull failed - fix the message above, then run: git stash pop & pause & exit /b 1)

echo.
echo == 4/6  restoring your local edits ===================================
git stash pop 2>nul

echo.
echo == 5/6  database + assets ============================================
REM Migrations are idempotent; this runs only what is still pending.
php artisan migrate --force
call npm run build
php artisan view:clear
php artisan config:clear
php artisan route:clear

echo.
echo == 6/6  done =========================================================
echo Open http://localhost/hibav2/public
git log --oneline -5
pause
