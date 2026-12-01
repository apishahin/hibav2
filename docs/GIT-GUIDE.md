# নতুন ফিচার নিজের পিসিতে নেওয়ার সম্পূর্ণ গাইড

> **এক লাইনে:** আর জিপ নয়। একবার `git clone` করুন, তারপর প্রতিবার শুধু
> `update.ps1` চালান — শুধু বদলানো ফাইলগুলোই নামবে, ২৭ MB নয়।

---

## ০. কোনটা কখন ব্যবহার করবেন

| পরিস্থিতি | কী চালাবেন |
|---|---|
| নতুন ফিচার আমার পিসিতে আনতে হবে | `powershell -ExecutionPolicy Bypass -File update.ps1` |
| হাতে কিছু ফাইল কপি করেছি (git ছাড়া) | `powershell -ExecutionPolicy Bypass -File refresh.ps1` |
| ডেটাবেজ ভেঙে গেছে / পরিষ্কার শুরু চাই | `powershell -ExecutionPolicy Bypass -File refresh.ps1 -Fresh` |
| ডেটাবেজ ব্যাকআপ | `powershell -ExecutionPolicy Bypass -File backup-db.ps1` |
| ব্যাকআপ ফিরিয়ে আনতে | `... -File backup-db.ps1 -Restore storage\backups\database-....sqlite` |
| নিজের কাজ সেভ করতে | `powershell -ExecutionPolicy Bypass -File commit.ps1 -Message "কী করেছি"` |

> **কেন জিপ বন্ধ করলেন?** এখন পর্যন্ত প্রতিবার পুরো ২৭ MB জিপ তৈরি হচ্ছিল — তাতে ৭৮ MB-এর `vendor/`
> (লাইব্রেরি ফাইল, `composer install` নিজেই বানিয়ে নেয়) আর ৬৩ MB-এর `node_modules/` কমপ্রেস হয়ে ঢুকত।
> ওগুলো কখনোই হাতে লেখা কোড নয়। গিট শুধু **যা বদলেছে তাই** পাঠায় — সাধারণত ২-৩০০ KB।

---

## ১. প্রথমবার: দুই রকম পদ্ধতি

### পদ্ধতি A — গিটহাবে রেখে (সবচেয়ে ভালো, সুপারিশকৃত)

**১.১ গিটহাবে রিপো বানান**

- github.com এ লগইন করুন → উপরে ডানদিকে **+** → **New repository**
- নাম দিন `hiba` (বা যেকোনো নাম) → **Private** বেছে নিন → **Create repository**
- **README/.gitignore/license কিছুই যোগ করবেন না** (ফাঁকা রাখুন, নাহলে push এ ঝামেলা হবে)

**১.২ একবার এই ফোল্ডারটা push করুন**

`F:\xampp\htdocs\hibav2` এ PowerShell খুলে (ফোল্ডারের ভেতরে, যেখানে `.git` আছে):

```powershell
powershell -ExecutionPolicy Bypass -File setup-git-remote.ps1
```

এটি নিজেই রিমোট যোগ করবে, আপনার নাম-ইমেইল সেট করবে, GitHub-এ রিপো ফাঁকা কিনা দেখবে,
সঠিক ব্রাঞ্চ (`main`) পুশ করবে। আপনার রিপো ইতিমধ্যে ফাঁকা, তাই এটাই যথেষ্ট।

> **হাতে করতে চাইলে:**
> ```powershell
> git remote add origin https://github.com/apishahin/hibav2.git
> git push -u origin main
> ```

প্রথমবার GitHub পাসওয়ার্ড চাইবে — পাসওয়ার্ড নয়, **Personal Access Token** লাগবে:
GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic) →
Generate new token → `repo` স্কোপ টিক দিন → টোকেন কপি করে পাসওয়ার্ডের জায়গায় পেস্ট করুন।

**১.৩ এখন থেকে নতুন পিসিতে শুধু clone**

```powershell
cd F:\xampp\htdocs
git clone https://github.com/<আপনার-ইউজারনেম>/hiba.git hiba2
cd hiba2
copy ..\আপনার-পুরোনো-hiba2\.env .
```

তারপর `setup-windows.bat` চালান — এটা `composer install`, `npm install`, key, ডেটাবেজ সব বানাবে।

> `.env` কখনো গিটে যায় না (পাসওয়ার্ড/কী থাকে)। তাই পুরোনো পিসি থেকে একবার কপি করতে হয়।

---

### পদ্ধতি B — শুধু লোকাল (গিটহাব ছাড়া)

**একই পিসিতে কাজ করলে:** কিছুই করতে হবে না — আপনি যেখানে কাজ করছেন সেখানেই সব আছে।

**দুই পিসি / আরেকজনকে দিতে হলে** — লোকাল ফোল্ডারকেই git রিপো হিসেবে ব্যবহার করুন:

**১.১ যেখানে ফিচার বানাচ্ছেন সেখানে রিপো বানান**

```powershell
cd F:\xampp\htdocs\hiba2
git init
git add -A
git commit -m "শুরু"
```

**১.২ এক পিসি থেকে আরেক পিসিতে নেওয়ার ৩ উপায়**

**(ক) ফোল্ডার শেয়ার / পেনড্রাইভ (সবচেয়ে সহজ)**

```powershell
# যে পিসিতে ফিচার আছে, সেখানে:
git bundle create D:\hiba.bundle main

# যে পিসিতে আনবেন:
cd F:\xampp\htdocs\hiba2
git pull D:\hiba.bundle main
```

> **পরীক্ষিত:** প্রথমবার পুরো ইতিহাসের বান্ডল **৭.৯ MB** হয় (এতে ছবি-ফন্টসহ সব প্রথম কমিট আছে)।
> দ্বিতীয়বার থেকে **অন্তর্বর্তী বান্ডল** বানালে তা মাত্র **৬১৬ বাইট** হয় — শুধু নতুন কমিটটা থাকে।
> নিয়ম: **যে কমিট দুপাশে আছে, সেটাকে ভিত্তি (base) বানান:**
>
> ```powershell
> # ১ম পিসিতে শেষ যেটা দুপাশেই আছে সেটার হ্যাশ দেখুন:
> git log --oneline -5
>
> # সেই হ্যাশের পরে যা আছে, শুধু সেগুলোর বান্ডল:
> git bundle create D:\hiba-update.bundle e62cead..main
>
> # অন্য পিসিতে:
> git pull D:\hiba-update.bundle main
> ```

**(খ) লোকাল নেটওয়ার্কে সরাসরি**

```powershell
# যে পিসিতে ফিচার আছে (একই ওয়াইফাইতে):
git daemon --base-path=F:\xampp\htdocs --export-all --reuseaddr --port=9418

# যে পিসিতে আনবেন:
git pull git://192.168.0.10/hiba2 main
```

**(গ) ফ্রি প্রাইভেট রিপো (গিটহাবের বিকল্প)**

- **Codeberg** (codeberg.org) — ফ্রি, বিজ্ঞাপন নেই
- **GitLab** (gitlab.com) — ফ্রি প্রাইভেট রিপো
- পদ্ধতি হুবহু GitHub এর মতোই

> **শুধু ফাইল কপি করে দিতে চাইলে:** `git archive` ব্যবহার করুন — শুধু সোর্স যাবে, `vendor`/`node_modules`/ডেটাবেজ যাবে না:
> ```powershell
> git archive --format=zip --output=D:\hiba-source.zip main
> ```
> এটা হবে **প্রায় ৮ MB** (২৭ MB নয়) — কারণ ফন্ট আর ৭০টি ছবি সোর্সের অংশ, সেগুলো ছাড়া সাইট চলবে না।
> অন্য পিসিতে `composer install` + `npm install` + `refresh.ps1` চালালেই চলবে।

---

## ২. প্রতিদিনের কাজ: নতুন ফিচার নেওয়া

### ২.১ ফিচার যেখানে বানানো হয়েছে (এই পিসি / আমার পিসি)

```powershell
cd F:\xampp\htdocs\hiba2
powershell -ExecutionPolicy Bypass -File commit.ps1 -Message "হ্যান্ডওভার রিমাইন্ডার যোগ করেছি" -Push
```

`-Push` না দিলে শুধু লোকালে সেভ হবে। `-Push` দিলে গিটহাবে চলে যাবে।
স্ক্রিপ্টটা `.env`, ডেটাবেজ বা `vendor/` ভুলে commit হয়ে গেলে সতর্ক করে দেয়।

**আপনি নিজে হাতে করলে একই কাজ:**

```powershell
git add -A
git commit -m "হ্যান্ডওভার রিমাইন্ডার যোগ করেছি"
git push
```

### ২.২ নতুন ফিচার যেখানে আনবেন

```powershell
cd F:\xampp\htdocs\hiba2
powershell -ExecutionPolicy Bypass -File update.ps1
```

স্ক্রিপ্টটা ধাপে ধাপে এগুলো করে:

1. `.git` আছে কিনা দেখে
2. আপনার নিজের অসেভ করা পরিবর্তন থাকলে থেমে জিজ্ঞেস করে
3. `git fetch` + fast-forward merge (শুধু বদলানো ফাইল নামে)
4. `composer.lock` বদলেছে কিনা দেখে — বদলালে `composer install`, নাহলে **স্কিপ** (সময় বাঁচে)
5. `package-lock.json` একই নিয়মে
6. `php artisan migrate` — নতুন টেবিল/কলাম যোগ হয়, **পুরোনো ডেটা মুছবে না**
7. `npm run build` — CSS/JS নতুন করে বানায়
8. `php artisan optimize:clear` — ক্যাশ পরিষ্কার (নতুন ভিউ/রুট ধরা পড়ে)

শেষে "Update complete" দেখাবে, তারপর `START-WINDOWS.bat` আবার চালান।

### ২.৩ ডেটাবেজের কী হয়?

| পরিবর্তনের ধরন | ডেটাবেজের কী হয় |
|---|---|
| নতুন মাইগ্রেশন (নতুন টেবিল/কলাম) | নিজে থেকে যোগ হয়, ডেটা অক্ষত |
| শুধু ভিউ/CSS/JS | কিছুই হয় না |
| seeder বদলানো | **নিজে থেকে হয় না** (আপনার আসল ডেটা মুছে যেত) |
| ডেটা নতুন করে চাই | `refresh.ps1 -Fresh` — আগে ব্যাকআপ নেয় |

> `update.ps1 -Backup` দিলে আপডেটের **আগে** ডেটাবেজ কপি হয়ে `storage\backups\` এ যাবে।

---

## ২.৫ আপনার ওয়ার্কফ্লো: প্যাচ → পরীক্ষা → পুশ (নতুন, সবচেয়ে গুরুত্বপূর্ণ)

আপনি যা চেয়েছেন ঠিক সেটাই: **আগে লোকালে যুক্ত হবে, পরীক্ষা হবে, সফল হলেই গিটে যাবে।**
আর কোনো ধাপে ভুল হলে এক কমান্ডে সর্বশেষ সফল অবস্থায় ফেরা যাবে।

### ধাপ ১ — প্যাচ ফাইল রাখুন

আমি যে `.patch` ফাইল দেব, সেটা ডাউনলোড করে রাখুন (যেমন `C:\Downloads\batch4.patch`)।

### ধাপ ২ — প্রয়োগ করুন

```powershell
cd F:\xampp\htdocs\hibav2
powershell -ExecutionPolicy Bypass -File apply-patch.ps1 -Patch C:\Downloads\batch4.patch
```

স্ক্রিপ্টটি ধাপে ধাপে এগুলো করবে — **আপনাকে কিছু মনে রাখতে হবে না:**

| ধাপ | কী হয় | ব্যর্থ হলে |
|---|---|---|
| ১ | আপনার অসেভ কাজ থাকলে জিজ্ঞেস করে (stash করার সুযোগ দেয়) | কিছুই বদলায় না |
| ২ | `patch/<সময়>` নামে আলাদা ব্রাঞ্চ বানায় | `main` স্পর্শই হয় না |
| ৩ | ডেটাবেজ `..\hiba-backups\` এ ব্যাকআপ করে | — |
| ৪ | প্যাচ লাগায় (`git apply --3way`) | সংঘাত হলে পরিষ্কারভাবে বলে, আধা-লাগা অবস্থায় ফেলে না |
| ৫ | **প্রতিটি বদলানো PHP ফাইলের সিনট্যাক্স যাচাই** | ভুল থাকলে commit হবে না |
| ৬ | দরকারমতো `composer install`, `migrate`, `npm run build` | — |
| ৭ | **পুরো টেস্ট স্যুট চালায়** | ফেল করলে commit **হয় না** |
| ৮ | সব ঠিক থাকলে commit করে | — |
| ৯ | `-Push` দিলে প্যাচ ব্রাঞ্চ রিমোটে যায় | — |

> **কেন ৫ নম্বর ধাপটা দরকার?** পরীক্ষায় ধরা পড়ল: একটা নতুন ফাইলে সিনট্যাক্স এরর ছিল,
> কিন্তু কোনো টেস্ট সেই ফাইল স্পর্শ করেনি — তাই ৫১টি টেস্ট পাস হয়ে গিয়েছিল! এখন আলাদা
> লিন্ট গেট আছে, সেটা এরর ধরে commit আটকে দেয়।

### ধাপ ৩ — সফল হলে পুশ

টেস্ট পাস করলে স্ক্রিপ্ট নিজেই commit করে দেয়। পুশ করতে `-Push` যোগ করুন:

```powershell
powershell -ExecutionPolicy Bypass -File apply-patch.ps1 -Patch C:\Downloads\batch4.patch -Push
```

পুশ হয় **`patch/<সময়>` ব্রাঞ্চে**, `main` এ নয় — ইচ্ছাকৃত। GitHub-এ গিয়ে PR খুলে
পরীক্ষা করে merge করুন। এতে `main` সবসময় কাজ করা অবস্থায় থাকে।

সরাসরি main এ চাইলে (একা কাজ করলে ঠিক আছে):

```powershell
git checkout main
git merge patch/20261201-061217
git push
```

### ধাপ ৪ — কিছু ভুল হলে: এক কমান্ডে ফেরা

```powershell
powershell -ExecutionPolicy Bypass -File rollback.ps1
```

এটি `.last-patch` মার্কার পড়ে বুঝে নেয় কোন ব্রাঞ্চ থেকে প্যাচ শুরু হয়েছিল, তারপর
**staged + unstaged সব মুছে** সেই ব্রাঞ্চে ফিরে যায়, প্যাচ ব্রাঞ্চ মুছে দেয়, ক্যাশ
পরিষ্কার করে, অ্যাসেট আবার বানায় — অর্থাৎ অ্যাপ আবার চালু অবস্থায় ফিরে আসে।

**মুছে ফেলার আগে সব সেভ হয়ে যায়** `..\hiba-backups\` এ:
- `rollback-rescue-<সময়>.patch` — আপনার অসেভ কাজ
- `database-before-rollback-<সময়>.sqlite` — ডেটাবেজ

আরও গভীরে ফেরা:

```powershell
# সর্বশেষ commit বাতিল করে তার আগের অবস্থায়
powershell -File rollback.ps1 -LastCommit

# নির্দিষ্ট কোনো commit এ (git log --oneline থেকে হ্যাশ দেখে)
powershell -File rollback.ps1 -Commit e62cead

# ডেটাবেজও একসাথে ফিরিয়ে আনতে
powershell -File rollback.ps1 -RestoreDb
```

### পুরো সাইকেলটা পরীক্ষা করা হয়েছে

| যা পরীক্ষা করেছি | ফলাফল |
|---|---|
| ভালো প্যাচ | ব্রাঞ্চ → লিন্ট → বিল্ড → commit → push ✅ |
| ভাঙা PHP সিনট্যাক্স | লিন্ট গেট আটকে দিয়েছে, commit হয়নি ✅ |
| টেস্ট ফেল করা প্যাচ | ৫১টির মধ্যে ১টি ফেল → commit হয়নি ✅ |
| rollback | একই commit, ০ dirty ফাইল, ভাঙা ফাইল নেই, অ্যাপ চলে ✅ |
| rollback এর পর আবার ভালো প্যাচ | স্বাভাবিকভাবে কাজ করেছে ✅ |
| `composer` PATH এ নেই | কাজ শুরুর **আগেই** স্পষ্ট বার্তা ✅ |

---

## ৩. হাতে ফাইল কপি করলে (git ছাড়া, লোকাল)

আমি (বা আপনি) কিছু `.php`/`.blade.php` ফাইল সরাসরি বসিয়ে দিলে:

```powershell
powershell -ExecutionPolicy Bypass -File refresh.ps1
```

এটা করবে: `composer install` → `npm install` → `migrate` → `npm run build` → ক্যাশ পরিষ্কার।

শুধু ফ্রন্টএন্ড বদলেছে (CSS/JS), PHP নয়? দ্রুত:

```powershell
npm run build
php artisan view:clear
```

**নতুন ফোল্ডার/ফাইল যুক্ত হলে** কিছু বিশেষ করতে হয় না — Laravel `app/`, `resources/views/`, `routes/` অটো খুঁজে নেয়। শুধু নতুন **ক্লাস** যোগ করলে একবার:

```powershell
composer dump-autoload
```

---

## ৪. গিটের প্রাথমিক কমান্ড (মুখস্থ করার দরকার নেই)

```powershell
git status              # কী কী বদলেছে
git diff                # ঠিক কোন লাইন বদলেছে
git log --oneline       # কমিটের ইতিহাস
git add -A              # সব পরিবর্তন স্টেজ
git commit -m "বার্তা"   # সেভ
git push                # গিটহাবে পাঠাও
git pull                # গিটহাব থেকে আনো
git restore ফাইল.php     # ভুল বদল বাতিল (সেভ হয়নি এমন)
git reset --hard HEAD   # সব অসেভ পরিবর্তন মুছে ফেলো (সাবধান!)
```

**দুই পিসিতে একই ফাইল বদলালে সংঘাত (conflict) হবে।** সমাধান:

```powershell
git pull --rebase
# git দেখাবে কোন ফাইলে সংঘাত: ফাইল খুলুন, <<<<<<< ====== >>>>>>> অংশ ঠিক করুন
git add -A
git rebase --continue
```

---

## ৫. রাখা হয়েছে / বাদ দেওয়া হয়েছে — কেন

`.gitignore` ফাইলে যা আছে, সেগুলো **কখনো** গিটে যায় না:

| বাদ | কেন |
|---|---|
| `vendor/` | ৭৮ MB, `composer install` নিজেই বানায় — `composer.lock` থাকলেই হুবহু একই ভার্সন আসে |
| `node_modules/` | ৬৩ MB, `npm install` বানায় — `package-lock.json` ভার্সন লক করে |
| `public/build/` | `npm run build` বানায় (Vite হ্যাশযুক্ত ফাইলনাম দেয়) |
| `.env` | পাসওয়ার্ড/API কী — কখনো গিটে রাখা যায় না |
| `database/database.sqlite` | ডেমো ডেটা; `migrate --seed` বানায়। আসল সদস্যের ডেটা গিটে যাওয়া বিপজ্জনক |
| `storage/logs/*` | লোগ ফাইল, প্রতিদিন বদলায় |

**ফলে রিপো মাত্র ৯ MB, আর একটা আপডেট সাধারণত ৫০–৩০০ KB।**

`.gitattributes` ফাইলে `START-WINDOWS.bat` কে CRLF বাধ্যতামূলক করা আছে — নাহলে উইন্ডোজে
"সিনট্যাক্স ভুল" এরর দিত। এটা পরীক্ষা করা হয়েছে: clone করার পরও `.bat` ঠিকই CRLF থাকে।

---

## ৬. সমস্যা ও সমাধান

| সমস্যা | কারণ | সমাধান |
|---|---|---|
| `fatal: not a git repository` | ফোল্ডারে `.git` নেই | গাইডের §১ দেখে একবার `git clone` বা `git init` |
| `! [rejected] main -> main (non-fast-forward)` | দুই পিসিতে আলাদা কমিট | `git pull --rebase` |
| `Could not fast-forward` (update.ps1) | আপনার লোকাল কমিট আর রিমোট আলাদা | `git pull --rebase origin main` |
| নতুন পেজ 404 | রুট ক্যাশ | `php artisan route:clear` (update.ps1 নিজেই করে) |
| নতুন ডিজাইন দেখা যাচ্ছে না | ব্রাউজার ক্যাশ | `Ctrl + Shift + R` |
| `php artisan` চালাতে `php` পাওয়া যাচ্ছে না | PATH এ PHP নেই | `F:\xampp\php\php.exe artisan ...` লিখুন |
| `composer` পাওয়া যাচ্ছে না | PATH এ নেই | `F:\xampp\php\php.exe F:\xampp\composer\composer.phar install` |
| PowerShell স্ক্রিপ্ট চলছে না | Execution policy | `powershell -ExecutionPolicy Bypass -File update.ps1` |
| `vendor` মুছে গেছে | ভুল করে git এ ঢুকে গিয়েছিল | `composer install` |
| ডেটাবেজ খালি দেখাচ্ছে | নতুন মেশিনে migrate/seed হয়নি | `refresh.ps1 -Fresh` |

---

## ৭. পোর্টেবল ডেভেলপমেন্ট: ডকার (ঐচ্ছিক)

আপনার XAMPP-ই মূল পথ। তবে যদি কখনো লিনাক্স/CI/সার্ভারে চালাতে হয়:

```powershell
docker compose -f docker/docker-compose.yml up --build
```

`docker/` ফোল্ডারে Dockerfile, compose ফাইল আর entrypoint আছে — বিস্তারিত `docker/README.md` এ।

---

## ৮. সংক্ষেপে এক পাতার চিটশিট

```
প্রথমবার (গিটহাব):     git clone <url> hiba2   →  copy .env  →  setup-windows.bat
প্রথমবার (লোকাল):      git init → git add -A → git commit -m "শুরু"
নতুন ফিচার সেভ:       commit.ps1 -Message "..." -Push
নতুন ফিচার নেওয়া:    update.ps1
হাতে ফাইল বসালে:      refresh.ps1
ডেটাবেজ নতুন করে:     refresh.ps1 -Fresh
ব্যাকআপ:              backup-db.ps1
শুধু সোর্স পাঠাতে:    git archive --format=zip --output=hiba.zip main
পেনড্রাইভে আপডেট:    git bundle create D:\upd.bundle e62cead..main  (≈৬১৬ বাইট)
```

---

## ৯. কোন ফাইলগুলো কোথায় থাকে (এক নজরে)

```
hiba2\
├── app\                    ← PHP লজিক (কন্ট্রোলার, মডেল, মিডলওয়্যার)
│   ├── Http\Controllers\Admin\   ← ব্যাচ ৩-এ যোগ হওয়া ৬টি কন্ট্রোলার
│   ├── Http\Middleware\           ← EnsureUserIsAdmin
│   └── Models\                     ← AbuseReport, AdminSetting (নতুন)
├── database\
│   ├── migrations\         ← নতুন টেবিল (admin_settings, abuse_reports)
│   ├── seeders\            ← ডেমো ডেটা
│   └── database.sqlite     ← আসল ডেটা (গিটে যায় না)
├── docs\GIT-GUIDE.md      ← এই ফাইল
├── docker\                 ← ঐচ্ছিক Docker সেটআপ
├── public\
│   ├── images\  fonts\     ← অরিজিনাল ডিজাইনের ছবি-ফন্ট (গিটে আছে)
│   └── build\             ← npm run build বানায় (গিটে যায় না)
├── resources\
│   ├── views\pages\admin\  ← ব্যাচ ৩-এর ১৪টি পেজ
│   ├── views\layouts\admin.blade.php  ← স্টুয়ার্ড শেল
│   └── js\app.js          ← প্যালেট কনফিগারেটর + PIN pad
├── routes\web.php         ← সব রুট
├── tests\Feature\          ← ৫১টি টেস্ট
├── vendor\                 ← composer install বানায় (গিটে যায় না)
├── node_modules\           ← npm install বানায় (গিটে যায় না)
├── .gitignore              ← কী গিটে যাবে না
├── .gitattributes          ← .bat ফাইল CRLF রাখে
├── update.ps1              ← নতুন আপডেট নেওয়ার স্ক্রিপ্ট
├── refresh.ps1             ← লোকাল রিফ্রেশ
├── commit.ps1              ← সেভ + push
└── backup-db.ps1           ← ডেটাবেজ ব্যাকআপ
```
