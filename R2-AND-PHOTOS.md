# Photo compression + Cloudflare R2 — applying this drop

Two things ship together here, because they solve the same problem from both ends:
the compressor makes every upload smaller **before** it is stored, and R2 stores what
is left without egress fees.

Everything below is real and measured in the sandbox. Nothing is "planned".

---

## 1. Files in this drop

| File | Why |
|---|---|
| `app/Support/ImageCompressor.php` | new — decode → orient → resize → encode (WebP/JPEG, whichever is smaller) → byte budget |
| `app/Support/MediaStore.php` | new — picks the disk, stores the photo, writes the measured log, upload rules + messages |
| `app/Support/R2Config.php` | new — R2 credentials in `admin_settings`, applied at request time, write→read→delete test |
| `config/filesystems.php` | added the `r2` disk (s3 driver, region `auto`) |
| `app/Http/Controllers/ListingController.php` | `store()`/`update()` validate `photos[]` and store them compressed |
| `app/Http/Controllers/Admin/SystemSettingsController.php` | compression totals + effective PHP upload limit + safer orphan detection |
| `resources/views/pages/listings/edit.blade.php` | multipart form, existing thumbnails, working file input |
| `resources/views/pages/admin/settings-storage.blade.php` | Compression panel, R2 panel, honest PHP-limit note |
| `routes/web.php` | one new route: `POST /admin/settings/storage/r2-test` |
| `TRACEABILITY.md` | pipeline table + measured numbers |

---

## 2. Local (XAMPP) — make the compressor work

```powershell
# 1. GD with WebP support (this is what enables compression)
notepad C:\xampp\php\php.ini
```

Uncomment/add these lines (no leading `;`):

```ini
extension=gd
upload_max_filesize = 25M
post_max_size = 30M
memory_limit = 256M
```

```powershell
# 2. restart Apache from the XAMPP control panel, then verify from F:\xampp\htdocs\hibav2
php -r "echo extension_loaded('gd') ? 'gd ok' : 'gd MISSING';"
php -r "echo function_exists('imagewebp') ? 'webp ok' : 'webp MISSING';"
php -r "echo ini_get('upload_max_filesize'), ' / ', ini_get('post_max_size'), PHP_EOL;"

# 3. the public disk symlink (serves /storage/... URLs)
php artisan storage:link

# 4. clear caches and open the screen
php artisan optimize:clear
php artisan serve
```

Open `/admin/settings/storage` — the **Photo compression** panel must show the green
`GD + WebP ready` badge. If it shows the red `GD missing` badge, step 1 did not take:
the badge reads `extension_loaded('gd')` at request time, so it cannot lie.

Then open any listing you own (`/listings/{id}/edit`), pick a big photo, save, and
check the flash message — it reports what was actually measured, e.g.
`1 photo — 9.4 MB → 500 KB (95% smaller).`

The `storage/app/public/listings/YYYY/MM/*.webp` file is what landed on disk, and the
panel's **Last uploads** list shows the same numbers read back from
`admin_settings.storage.compression_log`.

> The panel's **PHP allows at most N MB** note is computed from `upload_max_filesize`,
> `post_max_size` and `memory_limit` on every render. If you set `Max upload (MB)` above
> it, the field turns red — that is the exact reason a large upload would 413 before
> Laravel ever sees it.

---

## 3. Cloudflare R2 — from the dashboard to the screen

### 3.1 Create the bucket

1. Cloudflare dashboard → **R2** → **Create bucket**, name e.g. `hiba-media`.
2. **Settings → Public access**: either enable the `r2.dev` URL (testing only) or
   connect a custom domain such as `media.hiba.org` (production — Cloudflare caches it
   at the edge, and there is no egress charge either way).
3. **Manage R2 API Tokens → Create API token**, permission **Object Read & Write**,
   scoped to that one bucket. Copy the **Access Key ID** and **Secret Access Key**
   (the secret is shown once).
4. The endpoint is `https://<ACCOUNT_ID>.r2.cloudflarestorage.com`.

### 3.2 Install the S3 adapter (required — R2 is S3-compatible)

```powershell
cd F:\xampp\htdocs\hibav2
composer require league/flysystem-aws-s3-v3 "^3.0"
```

Until this is installed, the storage screen says so in plain words and the
**Test R2 connection** button returns
`The S3 adapter is not installed. Run: composer require league/flysystem-aws-s3-v3 "^3.0"`.
That message is not a bug — it is the build refusing to pretend.

### 3.3 Fill the panel

On `/admin/settings/storage`:

| Field | Value |
|---|---|
| Driver | **Cloudflare R2** |
| Max upload (MB) | keep at or below the PHP limit shown under the field |
| Bucket name | `hiba-media` |
| Region | `auto` (R2 has no regions) |
| Endpoint | `https://<ACCOUNT_ID>.r2.cloudflarestorage.com` |
| Access key ID | from step 3.1 |
| Secret access key | from step 3.1 (write-only: leaving it blank later keeps the stored one) |
| Public bucket URL | `https://media.hiba.org` or the `r2.dev` URL |
| Path-style endpoint | ticked (R2 needs it) |

Press **Save storage & R2 settings**, then **Test R2 connection**. The test writes a
tiny object under `health/`, reads it back, compares it, and deletes it — so a green
result means bucket + endpoint + key + secret all agree. It reports the round-trip
latency in ms.

### 3.4 Nothing in the UI to remember

`MediaStore::disk()` reads `storage.driver`, so once the driver is R2 **every new
listing photo goes to the bucket**, compressed first. Local URLs stay `/storage/…`;
remote ones become `https://media.hiba.org/listings/2026/12/<uuid>.webp`.

### 3.5 Optional `.env` shortcut

The panel stores everything in the database, but the same values can live in `.env`
(the screen falls back to them when a field has never been saved):

```env
R2_ACCESS_KEY_ID=xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
R2_SECRET_ACCESS_KEY=xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
R2_BUCKET=hiba-media
R2_ENDPOINT=https://<ACCOUNT_ID>.r2.cloudflarestorage.com
R2_PUBLIC_URL=https://media.hiba.org
R2_REGION=auto
R2_PATH_STYLE=true
```

After editing `.env`, run `php artisan config:clear` (never `config:cache` on XAMPP —
a cached config would freeze the credentials).

### 3.6 Bucket CORS (only if you serve photos to a canvas or a mobile app)

```json
[
  {
    "AllowedOrigins": ["https://hiba.org", "https://www.hiba.org"],
    "AllowedMethods": ["GET", "HEAD"],
    "AllowedHeaders": ["*"],
    "MaxAgeSeconds": 86400
  }
]
```

Plain `<img src>` tags need no CORS at all.

---

## 4. Verify it yourself — the six checks

| # | Command / action | Expected |
|---|---|---|
| 1 | `php -r "echo function_exists('imagewebp')?'webp ok':'MISSING';"` | `webp ok` |
| 2 | `/admin/settings/storage` | green `GD + WebP ready` badge, `PHP allows at most N MB` under Max upload |
| 3 | Upload a 5–10 MB photo on a listing's edit page | flash `1 photo — 9.4 MB → 500 KB (95% smaller).` |
| 4 | `dir storage\app\public\listings\2026\12` | a `.webp`, a few hundred KB, not MB |
| 5 | `php artisan tinker` → `DB::table('listings')->where('id',N)->value('photo_paths');` | ends with `/storage/listings/…webp` (local) or the `media.hiba.org` URL (R2) |
| 6 | **Test R2 connection** with the panel filled in | `Bucket “hiba-media” accepted a write, read and delete.` + latency |

Negative checks that must also hold (they are what makes the numbers trustworthy):

- Pick a photo bigger than the PHP limit → the error names the MB limit and the
  `php.ini` keys, not "must not be greater than 25600 kilobytes".
- Upload a PDF or SVG → stored unchanged, log row says `Stored as uploaded — nothing to
  compress`.
- Press **Run sweep** with dry-run ticked → `Dry run complete — nothing was deleted.`,
  and the freshly uploaded WebP is **not** in the orphan list.

---

## 5. What this build deliberately does not do

- **No automatic re-compression of photos already on disk.** The measured log starts
  with the first upload after this drop. A bulk re-encode of `public/images/*` would
  touch the pixel-faithful v1 artwork, so it stays a manual, opt-in job.
- **No HEIC/HEIF decoding.** iPhones that upload `.heic` are rejected by the allowed
  types (`storage.types`) rather than silently stored at 4 MB.
- **No AVIF output.** The sandbox PHP also has AVIF, but Safari < 16 cannot read it, so
  WebP stays the safe choice for a Bangladesh-wide audience on mixed devices.
- **Deletion of orphans is refused on purpose** on this screen — the sweep only counts.
```