# 500 / 419 — সাময়িক বিভ্রান্তি (built, design #54)

**Source screen:** `error_500_hiba/code.html`.

`resources/views/errors/500.blade.php`. Incident reference, the data-safety
guarantee (saved gifts, wishlist and 6-digit PIN untouched), reload action, the
offline safe-hub directory link and the live diagnostics panel. A 419 session
expiry renders the same page with the design's "নিরাপত্তা সেশন শেষ হয়েছে" copy.

Verified by forcing a real exception with `APP_DEBUG=false`.
