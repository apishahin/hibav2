# Hiba (হীবা) — Civic Mutual Aid Platform

A production Laravel application built from the supplied HTML/JSX design export.
The UI is the original design, ported mechanically — layout, colours, typography,
spacing, icons and responsive behaviour are unchanged.

---

## Requirements

| Tool | Version | Notes |
|---|---|---|
| PHP | **8.2+** | extensions: `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `curl` |
| Composer | 2.x | https://getcomposer.org/download/ |
| Node.js | 20+ | optional — pre-built assets ship in `public/build` |
| Database | none | SQLite, created for you |

On Windows the simplest route to PHP 8.2+ with every extension enabled is
**Laravel Herd** (https://herd.laravel.com/windows) or `choco install php`.

---

## Windows setup (recommended)

From the project folder, in **PowerShell**:

```powershell
.\setup-windows.ps1
```

If PowerShell refuses to run the script:

```powershell
Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass
.\setup-windows.ps1
```

Or double-click **`setup-windows.bat`**.

The script verifies PHP and its extensions, creates `.env`, generates the app
key, creates and seeds the SQLite database, installs dependencies and builds the
assets. It is safe to re-run; pass `-Fresh` to rebuild the demo data.

Then start the site:

```powershell
php artisan serve
```

---

## macOS / Linux setup

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm install && npm run build     # optional, pre-built assets are included
php artisan serve
```

---

## Sign in

| Account | Password | Role |
|---|---|---|
| `member@hiba.org` | `password` | member — post gifts, send requests, dashboard |
| `steward@hiba.org` | `password` | community steward (admin portal) |

Guests can browse the whole discovery feed, listings, stories, impact ledger
and campaigns. Posting a gift or sending a request requires sign-in.

---

## Troubleshooting (PowerShell / Windows)

**`The token '&&' is not a valid statement separator`**
PowerShell 5.1 does not support `&&`. Either run the commands as separate lines:

```powershell
composer install
npm install
```

or use `;` instead of `&&`. Better: just run `.\setup-windows.ps1`, which does
all of it for you.

**`Could not open input file: artisan`**
You are not in the folder that contains `artisan`. Run `dir` — you should see
`artisan`, `composer.json` and `public`. If they are missing, you are one level
too deep or too shallow. `cd` to the folder shown by the correct `dir`, then
retry. In the screenshot you were at `F:\xampp\htdocs\hiba2` while the project
lives in a subfolder — `cd` into the folder containing `artisan` first.

**`touch : The term 'touch' is not recognized`**
`touch` is a Unix command. In PowerShell use:

```powershell
New-Item -ItemType File -Path database\database.sqlite -Force
```

`setup-windows.ps1` does this automatically. Creating the file by hand with
Explorer or Notepad also works — it just has to exist and be empty.

**`ENOENT ... open 'F:\...\package.json'`**
Same cause as the `artisan` error: `npm` was run outside the project folder.

**`php artisan serve` exits immediately with no output**
Check the PHP error above it. The usual causes are a missing `pdo_sqlite`
extension, or `.env` absent / without an `APP_KEY`. Re-run
`.\setup-windows.ps1`.

---

## What is implemented

- Public discovery feed with category pills, area / condition / handover / sort
  filters and search — all server-side
- Listing detail pages, free-gift posting form, neighbour requests, "Say Thanks"
- Stories & gratitude wall, impact transparency ledger, campaigns, safety page
- Session authentication (login, register, logout) with hashed passwords, CSRF
  and route guards
- Member dashboard
- 6-digit handover PIN verification (`Handover::verifyWithPin()`), which awards
  karma/XP and completes the listing — covered by tests

Run the test suite:

```bash
php artisan test
```

---

## Project layout

```
app/Http/Controllers/    route controllers (public, auth, requests)
app/Models/              Eloquent models incl. handover PIN logic
database/migrations/     schema
database/seeders/        demo dataset (HibaSeeder + data/cards.json)
resources/views/         Blade views; pages/ mirrors the original screens
resources/css/app.css    design tokens (@theme) ported from the export
public/images/           recovered original photography
public/fonts/            self-hosted Inter, Hind Siliguri, Material Symbols
tools/port_views.py      the exporter that turns the design HTML into Blade
```
