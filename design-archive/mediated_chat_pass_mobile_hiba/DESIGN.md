# Mediated Chat & Pass — the phone shell of the claim-accepted exchange

Design #43. The mobile counterpart of design #42: once a gift is accepted the two
sides coordinate in a **mediated** thread and carry a **handover pass** on their
phone. One screen, two views behind a segmented tab.

Source export: `code-3.html` (Bangla copy). The app renders every string in
English, as it does on the desktop screen.

## Shell

| Part | Behaviour |
|---|---|
| App bar | back arrow, `Mediated Chat & Pass` + a **Mediated** badge, sub-line "Active Volunteer Mediation · OTP Encrypted", the member's avatar. Pinned. |
| Context card | item photo with the wish number, item title, donor tier chip, hub + table. Pinned. `Pass code` button jumps to the pass view. |
| Segmented tabs | **Live chat** / **Handover pass** (with a pulsing dot while the slot is live). |
| Composer dock | one row of quick-reply chips (On my way · Reached Table #4 · 5 minutes late · Mediator help) above the message bar: voice button, respectful-message field with a photo button, round send button. Pinned above the safe area. |
| Only the active view scrolls | `top-20` → bottom of the viewport, so the dock and the context card never move. |

Because the composer owns the bottom of the screen, this route opts out of the
site footer and the standard mobile bottom bar (`@section('app-shell')`), exactly
like an immersive messenger. Desktop (#42) is untouched: below `lg` the messenger
replaces it, from `lg` up the two-column screen renders as before.

## Tab 1 — Live chat

1. **Countdown banner** — slot `12:36 PM — 1:06 PM`, "Countdown: 1 hr 15 min to go", and the pass id (`842-916`, masked `•••-•••` for the recipient) with an arrow into the pass view. The whole banner is a link to the pass.
2. **Conduct pill** — "Dignity first: phone numbers and cash talk are forbidden."
3. **System pill** — `Match complete & wish accepted · 12:36 PM`.
4. **Donor bubble** (left, volunteer-activism avatar) — name, `Donor` chip, time, `surface-container-lowest` bubble; can carry an "extra gift" strip.
5. **Mediator notice** — full-width tinted card: shield avatar, name + "On-duty civic mediator", time, body, then a footer row `CCTV surveillance area • <hub>`.
6. **Your bubble** (right, `primary`) — time, "You", bubble, `done_all` + "Delivered & read".
7. Quick chips **fill the composer** instead of posting blind (the design's `insertQuickReply`), then Send posts for real and stays on the tab you were on.

## Tab 2 — Handover pass

1. **OTP card** — "Handover verification code" pill, the explanation line, six `primary` monospace tiles split `•••–•••`, the window + live countdown, and a `Show the digital QR code` button that opens the QR sheet.
2. **Hub card** — hub name, address + table, distance pill, map photo with a CCTV/coverage strip, the non-monetary pledge, and the two actions: **Reschedule** and **Mediator desk** (primary).
3. The QR sheet is the design's modal (dialog): QR glyph, `Hiba` mark, the code, "One-Time Token".

## Data

Everything comes from the same handover as #42 — parties, slot, table, PIN,
hub amenities, thread — so the two screens can never disagree. The PIN digits
render only for the donor (or after verification).

Verified at 320 / 360 / 390 / 768 / 1024 / 1440: no horizontal overflow, dock
pinned to the viewport bottom, tab switch, quick reply, send, QR sheet and the
donor's unmasked pass all working.
