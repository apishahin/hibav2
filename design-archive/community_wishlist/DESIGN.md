# Community wishlist (built, design #51)

**Source screen:** `community_wishlist_requests_hiba/code.html`.

**Route:** `GET /community-wishlist` → `pages/wishlist/index.blade.php` (public).

- Hero: the "no shame in need" statement, post-a-wish CTA, and a live tracker whose
  figures come from open requests, completed requests and available listings.
- Filters: free-text search, ward select, urgent-only toggle, and the three quick
  chips (urgent / all / available gifts).
- Wish cards: urgency pill, `#WSH-0000` reference, the need, area + safe hub,
  "আমি দিতে চাই" / "উপহার দিন" CTA and a privacy chip.
- Right rail: how gifting works (three steps) and the identity-protection promise.

The platform stores a wish as a request row (`requests`), so no second wish model
was invented; wishes matched to a real gift show that gift's title and link.
