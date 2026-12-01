#!/usr/bin/env bash
# First-run bootstrap for the Hiba container. Safe to run repeatedly: every step
# checks before it acts, so `docker compose up` after a code change only rebuilds
# what actually needs rebuilding.
set -euo pipefail

cd /app

# 1. Environment -----------------------------------------------------------------
if [ ! -f .env ]; then
    cp .env.example .env
    echo "[hiba] created .env from .env.example"
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
    echo "[hiba] generated APP_KEY"
fi

# 2. Database --------------------------------------------------------------------
# SQLite keeps the demo self-contained; point DB_CONNECTION at mysql/pgsql in .env
# to use a real server instead.
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
    echo "[hiba] created database/database.sqlite"
fi

php artisan migrate --force

# Seed only when the users table is empty, so restarts never wipe real work.
USER_COUNT=$(php -r '
$db = new PDO("sqlite:database/database.sqlite");
echo (int) $db->query("select count(*) from users")->fetchColumn();
')
if [ "$USER_COUNT" -eq 0 ]; then
    php artisan db:seed --force
    echo "[hiba] seeded demo data"
fi

# 3. Front-end assets ------------------------------------------------------------
if [ ! -f public/build/manifest.json ]; then
    npm run build
    echo "[hiba] built front-end assets"
fi

# 4. Serve -----------------------------------------------------------------------
echo "[hiba] http://localhost:8000"
exec php artisan serve --host=0.0.0.0 --port=8000
