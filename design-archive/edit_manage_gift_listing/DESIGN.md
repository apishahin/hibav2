# Manage & edit a gift listing (built, design #57)

**Source screen:** `edit_manage_gift_listing_listings_id_edit_hiba/code.html`.

`GET /listings/{listing}/edit` → `pages/listings/edit.blade.php` (giver only, 403
otherwise). Header with the listing id, live pending-claim count and the
Pause / Mark-given actions; Section 01 (title, category, condition, description);
Section 02 (safe hub, area, handover mode); then the neighbour-claims panel that
reuses the handover desk's approve / decline endpoints.

`paused` is a new `claim_status` value: a paused gift drops out of discovery because
`isAvailable()` only accepts `available`.
