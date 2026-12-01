# Steward dashboard — phone layout + steward shell

Design #44. The phone version of the steward portal dashboard, plus the drawer and
bottom bar the portal needs below `lg`. Desktop keeps its existing composition.

Source export: `code-4.html` (`screen.png`). The design is Bangla-flavoured ("ঢাকা অঞ্চল",
"মিরপুর বসতি শীতকালীন সহায়তা কর্মসূচি") — the app keeps those as `bilingual-hint` accents,
everything else is English, matching the rest of the build.

## Shell (below 1024px)

| Part | Behaviour |
|---|---|
| Top bar | hamburger, page title (derived per route, e.g. "Steward Dashboard", "Users"), a pulsing **LIVE** chip, "Super Admin Portal" sub-line, search icon → `/admin/search`, avatar with an online dot. |
| Hub strip | `● DHAKA OPERATIONAL HUB` + a ward picker (`Today · All Wards ▾` — opens a real list of wards, updates the label, fires a toast explaining the filter is visual in this build). Sticky under the top bar, carried by **every** steward screen (it lives in the shell, not the page). |
| Drawer | slides in from the left over a blurred scrim: emerald head (mark, "Hiba Portal", "Super Admin", "SUPER ADMIN SESSION", version chip), then the five grouped nav sections with icons and live counters on **Listings Queue** and **Abuse Reports**, plus the "Safe Handover OTP v2 · Active" footer card. Closes on the ×, the scrim, or Escape. |
| Bottom bar | Dashboard · Queue · Safety · Verifications · Settings, active item in emerald bold, amber/terracotta count badges, safe-area padding. |

## Dashboard order (verbatim from the design)

1. **Title** — "Steward dashboard", "Ward & civic mutual aid operations · ঢাকা অঞ্চল".
2. **Moderation banner** — emerald card, "Open moderation queue", pending chip, "N safety alerts require steward action", arrow disc.
3. **System Pulse** — horizontally snapping KPI cards with an online dot per measure: Listings · Community · Handovers · Safety · Kindness · Civic Drive.
4. **Needs attention** — count chip, "View all", rows with tonal icon tiles (coral for abuse, amber for scheduled handovers, emerald for listings), title, type · area · time, chevron.
5. **Campaign momentum** — icon, English title + Bangla sub-line, tonal cover band with the target ward chip, pledges raised / goal, % reached, progress bar, and a "Manage campaign" action.
6. **Recent handovers** — "Safe Hub OTP Protocol", "History" link, and cards with item, donor → recipient, hub + table, relative time and a status pill (`Completed (PIN …)` emerald / `Scheduled 4:00 PM` amber).
7. **Civic Safety Mesh** — tinted footer note with the hub count.
8. Steward bottom bar.

## Data

Everything is live from the existing controller (`$stats`, `$queue`, `$campaigns`,
`$recentHandovers`) plus two local counts; nothing new is stored. The campaign cover uses a
tonal band with the campaign icon rather than a stock photo, so the screen never shows an
image that contradicts its copy.
