# Live coordination & handover confirmation — claim accepted

Design #42. The screen both sides land on the moment a wish is accepted: the
exchange summary, the P2P thread with the on-duty mediator inside it, the agreed
slot counting down, the hub's safety amenities, and the two-sided OTP pass.

Source export: `code.html` (the design is Bangla-copy; the app renders every
string in English, with the design's Bangla retained only as the small bilingual
hint where the original shows one).

## Layout

| Breakpoint | Structure |
|---|---|
| ≥1024px | 12-col grid: chat `lg:col-span-7` (left), sticky schedule + OTP pass `lg:col-span-5` (right). Summary band above spans 5 / 4 / 3 cols. |
| <1024px | **No mobile file in the export** — derived, chat-first: summary band → conversation (incl. mediator strip, code of conduct, thread, quick replies, composer) → schedule & venue → OTP pass. Verified 320 / 360 / 390 / 768 with zero horizontal overflow. |

## Blocks, top to bottom

1. **Live coordination band** — pulse dot, `Wish ID: #WSH-0002`, "Both names & numbers guarded" pill; item thumbnail + category chip + "Claim accepted" + title + one-line description; donor ⇄ recipient pair with avatars and civic tier; "Safe meet-up: Table #4" + hub name and ward.
2. **Mutual coordination & live chat** — header with "End-to-end" lock pill.
   - Mediator strip: avatar, name, "On-duty civic mediator", "on duty" dot.
   - Code of conduct card (secondary-fixed tint): phone numbers, bKash/Nagad and money talk forbidden; handover completes at the public safe hub with OTP only.
   - Thread, 560px max scroll: timestamps, "Recipient/Donor" role chip, "Sent ✓✓" on own messages, mediator messages highlighted with a "Civic verifier" chip.
   - Quick replies: On my way · Reached Table #4 · 5 minutes late · Need the mediator (horizontal scroll on phones).
   - Composer: mic affordance + input + Send.
3. **Handover slot & venue** (sticky on desktop) — "Both agreed" pill, scheduled slot `12:31 PM — 1:01 PM` + date, green countdown badge (`1 hr 32 min`), 2.8 km distance badge over the hub photo, "Open map", amenity grid (daylight check %, CCTV, rain canopy, drinking water).
4. **Two-sided handover pass (OTP)** — QR shortcut, `YOUR SECURE MATCHING PIN` in six monospace digit tiles split `•••–•••`, the "only the donor's pass prints the digits" note, the non-monetary pledge strip, Reschedule / Mediator desk actions, urgent-cancellation rules + civic charter links.

## Data used by the app

- Parties, slot, spot and PIN come from the `handovers` row; the thread from `conversations` (`listing_id` + `giver_id` + `recipient_id`, mediator in `mediator_id`) and `messages`; hub amenities from `safe_hubs`.
- PIN digits render **only** for the donor (or once verified); the recipient sees the masked tiles.
- Countdown is computed server-side and keeps ticking in the browser from `scheduled_at`.
