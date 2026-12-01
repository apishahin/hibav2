# Saved gifts — private list (built, design #45)

**Source screen:** `saved_gifts_bookmarks_saved_hiba/code.html` (byte-identical copy kept in this folder).

**Route:** `GET /saved` → `pages/saved/index.blade.php` (member only)

## What the screen does
- Banner: three live counters — মোট সংরক্ষিত / এখনও উন্মুক্ত / হস্তান্তর সম্পন্ন —
  computed from the member's own `saved_gifts` rows, plus the WhatsApp & SMS
  alert switch (`POST /saved-alerts`).
- Search by item, area or giver · status select (all / available / pending claim /
  handed over) · sort (recent / nearest safe hub / high urgency).
- Category chips built from the categories the member actually saved (no fake counts).
- Card grid reuses the listing card language: photo, `100% FREE GIFT` pill, live
  status pill, bookmark-remove control, hub line, "আবেদন করুন" CTA (only while the
  gift is still available).

## Data
`saved_gifts(id, user_id, listing_id, alerts_enabled, timestamps)` — new table,
unique (user_id, listing_id). Bookmark/unbookmark is also wired on the listing
detail page (header heart + the CTA panel).

## Design fidelity notes
- Privacy bar, banner, chips, filter row, 4/3 photo cards and the empty state all
  follow the export; nothing invented beyond the bookmark table the screen needs.
- 320 → 1440 verified, 0 px horizontal overflow.
