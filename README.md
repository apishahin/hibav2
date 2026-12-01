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
| `member@hiba.org` | `password` | member — the demo's active mediator, holds the passes |
| `steward@hiba.org` | `password` | community steward (admin portal) |
| `nusrat@hiba.org` | `password` | donor — also a Dhanmondi ward mediator |
| `tanvir@hiba.org` | `password` | donor — Mirpur 10 |

Accounts created by `register` are plain members; only `steward@hiba.org` may open
`/admin`, and everyone else gets a 403 there.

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

Every screen in the design export, plus the plumbing behind it.

**Discovery & listing** — public feed with server-side category / area / condition /
handover filters and search, plus a full Search & Advanced Filter catalog at
`/catalog` (ward, hub, distance, condition, availability, mediator and safety
filters, live counts, removable chips, grid/list views), listing detail with the request form, the 60-second
post-a-gift form with live handover preview, stories & gratitude wall, campaigns,
impact transparency ledger, safety page.

**Handover flow** — a forwarded WhatsApp claim link that works without an account
(`/g/{slug}`), schedule + OTP pass, the 6-digit keypad, the donor QR scanner, the
seven-stage journey map with a print-first protocol sheet, three stage-inspector
drawers, the safe-hub map with working filters, and the success screen with the
impact summary and gratitude note.

**Civic recognition** — honours screen with the jute certificate and the mediator
card, the printable A4 certificate, the card's reverse charter, the civic milestone
ladder, and a public mediator registry lookup at `/verify/mediator/{license}` that
exposes no PII.

**Steward portal** — dashboard, search, analytics, audits, listings queue, abuse
reports, verifications, campaigns, stories wall, users & roles, SMS and courier
integrations, branding with colour presets, languages and general settings. Below
1024px the sidebar collapses into a drawer; desktop is unchanged.

`TRACEABILITY.md` maps all 40 design folders to the routes that render them.

**Domain rules worth knowing**

- Only the donor may ever see the 6-digit handover code; every other participant is
  shown masked digits.
- A claimed gift is `scheduled`, never `claimed` — that keeps the steward queue and
  the impact ledger truthful.
- XP, duas and savings on the civic ladder are derived from the member's own rows,
  never from the design's sample figures.
- No screen asks for a phone number; coordination stays inside Hiba.

Run the test suite (needs `vendor/`, i.e. `composer install` first):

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
