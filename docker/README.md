# Hiba — Docker (optional)

This is **optional**. The XAMPP route (`START-WINDOWS.bat`) is the supported path
for the current delivery. Use Docker if you want a repeatable environment, CI, or
a Linux host.

## Quick start

```bash
docker compose -f docker/docker-compose.yml up --build
```

Then open <http://localhost:8000>. The entrypoint creates the SQLite database,
runs `migrate --force`, seeds the demo data, builds the front-end assets, and
starts `php artisan serve`.

Demo accounts: `member@hiba.org` / `steward@hiba.org`, password `password`.

## What is inside

| File | Purpose |
| --- | --- |
| `docker/Dockerfile` | PHP 8.4 CLI + the extensions Laravel needs (pdo_sqlite, mbstring, gd, zip) + Node 20 for `vite build` |
| `docker/docker-compose.yml` | One service, port 8000, the repo mounted at `/app` |
| `docker/entrypoint.sh` | First-run bootstrap (`.env`, key, DB, migrations, seed, asset build) |

## Notes

- `vendor/` and `node_modules/` stay on the host and are **not** baked into the
  image; the container runs `composer install` and `npm ci` on first boot so the
  versions always match `composer.lock` / `package-lock.json`.
- The SQLite file lives on the host at `database/database.sqlite`, so data
  survives `docker compose down`.
- For production you would swap `artisan serve` for nginx + php-fpm and switch
  `SESSION_DRIVER`/`CACHE_STORE` off `database`. That is intentionally out of
  scope here.
