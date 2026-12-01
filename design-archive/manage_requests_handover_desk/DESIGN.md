# Handover desk — requests & claims (built, design #46)

**Source screen:** `manage_requests_claims_handovers_hiba/code.html` (copy kept here).

**Route:** `GET /requests` → `pages/requests/index.blade.php` (member only)

## What the screen does
- Hero counters: সক্রিয় আবেদন / উপহারের হ্যান্ডওভার / আসন্ন সেফ হাব স্লট / সম্পন্ন
  বিনিময় — all counted from the `requests` table.
- Outgoing requests: status pill (pending / scheduled / completed / declined /
  withdrawn), request id `#HB-0000`, donor + hub + applied time, the member's own
  message, chat link, OTP pass link (when a handover exists), withdraw action.
- Incoming requests ("আমার উপহারের উপর প্রতিবেশীদের আবেদন"): dignity score,
  previous gifts/claims, the neighbour's note, **অনুমোদন ও শিডিউল** and
  **বিনম্র ক্ষমা** actions; requester identity stays masked in the copy.
- Safe-handover pass block: prints the real OTP/Coupon handover link when one
  exists, otherwise the "no active pass" state.

## Data / routes
`requests.status` now covers `pending · approved · declined · withdrawn · completed`
(legacy `accepted` normalised to `approved` by migration
`2026_12_01_000002_extend_request_statuses`).
`POST /requests/{id}/withdraw`, `POST /requests/{id}/approve`,
`POST /requests/{id}/decline` — each guarded so only the requester may withdraw and
only the giver may approve/decline (403 otherwise, through the design's own 403 page).

## Note
The design's sample cards (wheelchair, nebuliser) are illustrative; the page prints
real requests only, and shows a dignified empty state when there are none.
