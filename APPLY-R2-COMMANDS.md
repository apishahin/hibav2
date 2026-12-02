# R2 + photo compression — apply commands (PowerShell, XAMPP)

Repo: `F:\xampp\htdocs\hibav2` · Patch: `%USERPROFILE%\Downloads\hiba-r2-photos.patch`
Verified: the patch applies cleanly on top of `origin/main` (11 files, all `php -l` clean).

---

## ধাপ ০ — কোথায় আছি দেখে নাও

```powershell
cd F:\xampp\htdocs\hibav2
git status
git log --oneline -3
```

`git status`-এ আগের অসম্পূর্ণ কাজ থাকলে সেটা রেখেই কাজ চলবে — প্যাচ শুধু এই drop-এর
১১টা ফাইল ছোঁবে, বাকিগুলো অপরিবর্তিত থাকবে।

---

## ধাপ ১ — প্যাচ বসাও

```powershell
$patch = "$env:USERPROFILE\Downloads\hiba-r2-photos.patch"
Test-Path $patch                  # True আসতে হবে
git apply --check $patch          # কোনো লাইন প্রিন্ট না হলে = কোনো conflict নেই
git apply $patch
git status --short
```

`git status --short`-এ এরকম দেখাবে:

```
 M app/Http/Controllers/Admin/SystemSettingsController.php
 M app/Http/Controllers/ListingController.php
 M config/filesystems.php
 M resources/views/pages/admin/settings-storage.blade.php
 M resources/views/pages/listings/edit.blade.php
 M routes/web.php
 M TRACEABILITY.md
?? R2-AND-PHOTOS.md
?? app/Support/ImageCompressor.php
?? app/Support/MediaStore.php
?? app/Support/R2Config.php
```

> `git apply --check` যদি error দেয়, কিছুই বসাবেন না — ওই error টা আমাকে পাঠান,
> আমি প্যাচটা আপনার HEAD-এর সাথে মিলিয়ে আবার বানিয়ে দেব।

---

## ধাপ ২ — S3 adapter (R2-এর জন্য বাধ্যতামূলক)

```powershell
composer require league/flysystem-aws-s3-v3 "^3.0"
```

`composer` না পেলে:

```powershell
C:\xampp\php\php.exe C:\xampp\composer\composer.phar require league/flysystem-aws-s3-v3 "^3.0"
```

না করলে স্টোরেজ স্ক্রিনে হলুদ নোটই থাকবে আর **Test R2 connection** বলবে
`The S3 adapter is not installed…` — ভুয়া "সফল" দেখাবে না।

---

## ধাপ ৩ — php.ini (কম্প্রেশন + বড় আপলোড)

```powershell
notepad C:\xampp\php\php.ini
```

এই লাইনগুলো খুঁজে `;` তুলে দিন / যোগ করুন:

```ini
extension=gd
upload_max_filesize = 25M
post_max_size = 30M
memory_limit = 256M
```

তারপর **XAMPP Control Panel → Apache → Stop → Start** (Restart নয়, পুরো stop/start)।

যাচাই:

```powershell
php -r "echo extension_loaded('gd') ? 'gd ok' : 'gd MISSING';"
php -r "echo function_exists('imagewebp') ? 'webp ok' : 'webp MISSING';"
php -r "echo ini_get('upload_max_filesize'), ' / ', ini_get('post_max_size');"
```

তিনটাই ঠিক থাকলে স্ক্রিনে সবুজ **`GD + WebP ready`** ব্যাজ দেখবেন।

---

## ধাপ ৪ — Laravel সেটআপ

```powershell
php artisan storage:link          # /storage/... URL সার্ভ করার symlink
php artisan optimize:clear        # পুরনো ক্যাশ/ভিউ মুছে ফেলো
npm run build                     # নতুন blade ক্লাসগুলোর CSS
php artisan route:list | Select-String "r2-test"
```

শেষ কমান্ডে এই লাইনটা আসবে:

```
POST  admin/settings/storage/r2-test  admin.storage.r2-test
```

---

## ধাপ ৫ — চোখে দেখে যাচাই

1. `http://localhost/hibav2/public/admin/settings/storage` (বা যেভাবে সার্ভ করেন) খুলুন।
   - **Photo compression** প্যানেলে সবুজ `GD + WebP ready`
   - **Max upload (MB)**-এর নিচে `PHP allows at most 25 MB (upload max filesize = 25M)`
   - **Image presets**: `thumb (400 px) · card (1280 px) · hero (1600 px)`
2. নিজের একটা listing-এর edit পেজে (`/listings/{id}/edit`) ৫–১০ MB ছবি দিন → Save।
   - ফ্ল্যাশ: `1 photo — 9.4 MB → 500 KB (95% smaller).`
3. ডিস্কে ফাইল:

```powershell
dir storage\app\public\listings
```

ভেতরে `2026\12\<uuid>.webp` — কয়েকশো KB, MB নয়।

৪. স্টোরেজ স্ক্রিনে **Last uploads**-এ ওই একই আগে/পরে সাইজ, `1280×960 px`, আর `−95%`।

---

## ধাপ ৬ — কমিট ও পুশ

```powershell
git add app/Support/ImageCompressor.php app/Support/MediaStore.php app/Support/R2Config.php `
        config/filesystems.php app/Http/Controllers/ListingController.php `
        app/Http/Controllers/Admin/SystemSettingsController.php `
        resources/views/pages/listings/edit.blade.php `
        resources/views/pages/admin/settings-storage.blade.php routes/web.php `
        TRACEABILITY.md R2-AND-PHOTOS.md
git commit -m "v2 storage: Cloudflare R2 disk + photo compression on every upload"
git push origin main
```

`composer.lock` / `composer.json`-ও বদলেছে (ধাপ ২), তাই ওগুলোও যোগ করুন:

```powershell
git add composer.json composer.lock
git commit -m "chore: add league/flysystem-aws-s3-v3 for Cloudflare R2"
git push origin main
```

---

## কিছু ভুল হলে (rollback)

```powershell
# কমিট করার আগে — সব revert
git apply -R "$env:USERPROFILE\Downloads\hiba-r2-photos.patch"
git checkout -- .

# কমিট করার পরে
git revert HEAD
```

কমিটের আগে সবকিছু `git status`-এ থাকে, তাই কিছুই স্থায়ীভাবে হারাবে না।
