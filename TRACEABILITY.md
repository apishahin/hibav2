# Hiba · Design → Route traceability

Every screen from the 72-folder design archive, mapped to the page that renders it.
Generated against the live route table, so a route listed here is a route that exists.

Legend: **✅ built** · **↔ merged** (design's own modal/tab state, built inside its parent screen) · **◐ variant** (a second state of a screen already built)

---

## A. Discovery & listing

| Design folder | Route | Status |
|---|---|---|
| `home_public_discovery_hiba` | `GET /` | ✅ Home (`pages/home/index`) |
| `home_discovery_feed_mobile_pwa` | `GET /` | ◐ same Home, mobile shell |
| `dignified_mutual_aid` | `GET /` | ◐ Home hero/protocol copy |
| `listing_detail_request_mobile_pwa` | `GET /listings/{listing}` | ✅ Listing detail + request form |
| `listing_detail_6_digit_handover_hiba` | `GET /listings/{listing}` | ◐ detail page's handover block |
| `search_and_advanced_filter_catalog_hiba` | `GET /catalog` | ✅ Search & Advanced Filter catalog |
| `post_a_free_item_60_second_form_hiba` | `GET /give-an-item` | ✅ 60-second form |
| `post_a_free_item_60_second_form_mobile_pwa` | `GET /give-an-item` | ◐ same form, mobile shell |
| `post_free_item_step_2_confirmation_live_handover_preview` | `POST /give-an-item` | ✅ confirm step + live preview |
| `member_dashboard_generosity_badges_hiba` | `GET /dashboard` | ✅ Member dashboard |
| `member_dashboard_updated_13_gifts_karma_level` | `GET /dashboard` | ◐ 13-gift karma state |
| `member_profile_badges_mobile_pwa` | `GET /profile` | ✅ Profile + badges |
| `member_profile_badges_updated_13_gifts_karma_level` | `GET /profile` | ◐ updated badge state |
| `notifications_alerts_mobile_pwa` | `GET /notifications` | ✅ Alerts |
| `in_app_coordination_chat_hiba` | `GET /messages` | ✅ Conversation list |
| `in_app_coordination_chat_mobile_pwa` | `GET /messages/{conversation}` | ✅ Chat thread |
| `stories_gratitude_wall_hiba` | `GET /stories` | ✅ Gratitude wall |
| `community_campaigns_hiba` | `GET /campaigns` | ✅ Campaign list |
| — | `GET /campaigns/{campaign}` | ✅ Campaign detail |
| `impact_transparency_hiba` | `GET /impact` | ✅ Impact dashboard |
| *(safety copy from the export)* | `GET /safety` | ✅ Safety & protocol |

## B. Handover flow

| Design folder | Route | Status |
|---|---|---|
| `recipient_gift_claim_from_whatsapp_link` | `GET /g/{listing}` · `POST /g/{listing}/claim` | ✅ WhatsApp claim link |
| `recipient_handover_schedule_otp_pass` | `GET /listings/{listing}/schedule` · `POST` | ✅ Schedule + OTP pass |
| `live_coordination_handover_confirmation_hiba` | `GET /handovers/{id}/exchange` · `POST …/exchange` · `POST …/exchange/quick` | ✅ Claim accepted — live chat, slot & OTP pass |
| `mediated_chat_pass_mobile_hiba` | same route, `GET …?tab=pass` | ◐ phone shell: two-view messenger (chat / pass) |
| `schedule_handover_rabindra_sarobar_pavilion` | same | ◐ pavilion preset state |
| `recipient_handover_pin_verification_rabindra_sarobar` | `GET /handovers/{id}/pin` · `POST …/verify` | ✅ 6-digit keypad |
| `6_digit_handover_verification_mobile_pwa` | `GET /handovers/{id}/pin` | ◐ mobile shell |
| `6_digit_handover_verification_pass_rabindra_sarobar` | `GET …/pin` | ◐ pass variant |
| `scan_donor_qr_code_rabindra_sarobar_table_4` | `GET /handovers/{id}/scan` | ✅ Donor QR scanner |
| `handover_journey_map_complete_mutual_aid_flow` | `GET /handovers/{id}/journey` | ✅ Journey map (7 stages) |
| — | `GET /handovers/{id}/protocol` | ✅ Print-first protocol PDF |
| `stage_2_detail_modal_whatsapp_discovery_claim_hiba` | `GET /handovers/{id}/stage/2` | ✅ Stage inspector |
| `stage_3_detail_modal_safe_handover_hub_map_hiba` | `GET /handovers/{id}/stage/3` | ✅ Stage inspector |
| `stage_detail_modal_screen_previews_handover_journey` | `GET /handovers/{id}/stage/6` | ✅ Stage inspector |
| `donor_handover_success_impact_summary` | `GET /handovers/{id}/complete` | ✅ Success + impact |
| `handover_complete_gratitude_wall_note` | `GET /handovers/{id}/complete` | ◐ gratitude note composer |
| `handover_success_gratitude_wall_note_rabindra_sarobar` | `GET /handovers/{id}/complete` | ◐ sarobar variant |
| `mediator_safe_handover_hub_map_dhanmondi` | `GET /hubs/map` | ✅ Safe hub map + filters |

## C. Civic recognition

| Design folder | Route | Status |
|---|---|---|
| `civic_certificate_handover_mediator_card_modal` | `GET /civic-honors` | ✅ Honours + certificate tab |
| `civic_honors_active_mediator_card_modal` | `GET /civic-honors` (card tab) | ↔ same screen, card tab selected |
| `mediator_pass_card_reverse_civic_charter` | `GET /civic-honors/card-reverse` | ✅ Card reverse charter |
| — | `GET /civic-honors/certificate` | ✅ Print-first A4 certificate |
| — | `POST /civic-honors/claim` | ✅ Kit dispatch claim |
| `gold_community_pillar_milestone_civic_recognition` | `GET /civic-honors/milestone` | ✅ Civic ladder |
| *(QR destination of the pass)* | `GET /verify/mediator/{license}` | ✅ Public registry lookup |

## D. Admin (desktop) — *"Community stewards portal"*

| Area | Routes |
|---|---|
| Dashboard, search, analytics, audits | ✔ `/admin`, `/admin/search`, `/admin/analytics`, `/admin/audits` |
| Moderation (listings, abuse, verifications) | ✔ `/admin/listings-queue`, `/admin/abuse-reports`, `/admin/verifications` |
| Content (campaigns, stories wall) | ✔ `/admin/campaigns`, `/admin/stories-wall` |
| Users & roles | ✔ `/admin/users` |
| Integrations (SMS, courier) | ✔ `/admin/sms-gateways`, `/admin/courier-apis` |
| System (branding, languages, settings) | ✔ `/admin/branding-and-appearance`, `/admin/languages`, `/admin/general-settings` |
| `branding_optional_color_palettes_super_admin_1` | ✔ `/admin/branding-and-appearance` preset 1 |
| `branding_optional_color_palettes_super_admin_2` | ✔ same page, preset 2 |
| `steward_dashboard_mobile_steward_portal` | `GET /admin` (below lg) | ✅ steward phone shell: drawer, hub strip, bottom bar, mobile dashboard |

Admin collapses into a drawer below 1024px (your decision); desktop stays as designed.

## E. Second design batch — saved gifts, requests, safety, account, errors

| Design folder | Route | Status |
|---|---|---|
| `saved_gifts_bookmarks_saved_hiba` | `GET /saved` | ✅ Saved gifts (private list, alert switch) |
| `manage_requests_claims_handovers_hiba` | `GET /requests` | ✅ Handover desk (outgoing + incoming claims) |
| `safety_centre_safety_hiba` | `GET /safety/centre` | ✅ Civic Safety & Dignity Hub |
| `member_safety_incident_report_flow_hiba` | `GET/POST /safety/report` · `GET /safety/report/{id}/received` | ✅ Confidential report + receipt |
| `onboarding_dignity_orientation_flow_welcome_hiba` | `GET /welcome?step=1..3` · `POST /welcome/ward` | ✅ Three-step dignity orientation |
| `user_profile_account_settings_responsive_hiba` | `GET/POST /profile/account` · `POST …/password` | ✅ Civic persona & privacy |
| `community_wishlist_requests_hiba` | `GET /community-wishlist` | ✅ Community wishlist |
| `error_404_hiba` | any missing URL | ✅ 404 |
| `error_403_hiba` | any authorization failure | ✅ 403 |
| `error_500_hiba` | exceptions (incl. 419) | ✅ 500 / 419 |
| `forgot_reset_password_request_hiba` | `GET /forgot-password` · `POST /forgot-password/otp` · `…/link` | ✅ Recover account |
| `reset_password_verify_otp_set_password_hiba` | `GET /reset-password/{token}` · `POST /reset-password` | ✅ OTP + new password |
| `edit_manage_gift_listing_listings_id_edit_hiba` | `GET/POST /listings/{id}/edit` · `POST …/toggle` · `…/mark-given` | ✅ Manage & edit a gift |
| `mediator_desk_handover_control_hiba` | `GET /mediator-desk` · `POST /mediator-desk/verify` | ✅ Mediator desk (mediator/admin only) |
| `listing_detail_with_wired_request_modal_report_hiba` | `GET /listings/{id}` | ◐ detail page: request modal now posts, report link wired |
| `post_a_dignified_wish_modal_requests_create_hiba` | `GET /community-wishlist` | ◐ wish composer entry point (CTA + empty state) |
| `wish_post_confirmation_live_tracking_hiba` | `GET /requests` | ◐ confirmation/tracking state of a posted wish |
| `donor_wish_match_notification_acceptance_hiba` | `GET /notifications` | ◐ match alert shown in the member's alerts |
| `live_coordination_chat_handover_schedule_confirmation_hiba` | `GET /handovers/{id}/exchange` | ◐ schedule-confirmation state of the exchange screen |
| `live_coordination_chat_handover_pass_mobile_pwa` | `GET /handovers/{id}/exchange?tab=pass` | ◐ phone pass view |
| `search_advanced_filter_catalog_hiba` | `GET /catalog` | ✅ (replaces the stale `search_and_advanced_filter_catalog_hiba` duplicate) |

## F. Steward phone layouts (admin shell, below lg)

| Design folder | Route | Status |
|---|---|---|
| `steward_dashboard_phone_layout_admin` | `GET /admin` | ✅ phone dashboard |
| `steward_listings_queue_phone_layout_admin_listings_queue` | `GET /admin/listings-queue` | ✅ `partials/listings-mobile.blade.php` — queue cards, status tags, approve/unlist |
| `steward_abuse_reports_resolve_sheet_phone_layout_admin_abuse_reports` | `GET /admin/abuse-reports` | ✅ `partials/abuse-mobile.blade.php` — report cards + resolve bottom sheet |
| `steward_users_roles_with_sheet_phone_layout_admin_users` | `GET /admin/users` | ✅ `partials/users-mobile.blade.php` — member cards + change-role sheet |
| `steward_general_settings_phone_layout_admin_general_settings` | `GET /admin/general-settings` | ✅ `partials/settings-mobile.blade.php` — identity, careline, hub, handover TTL |
| `steward_languages_localization_phone_layout_admin_languages` | `GET /admin/languages` | ✅ `partials/languages-mobile.blade.php` — locale cards + default/secondary |
| `steward_courier_apis_with_rotate_key_sheet_phone_layout_admin_courier_apis` | `GET /admin/courier-apis` | ✅ `partials/courier-mobile.blade.php` — dispatch mode, hub, rotate key |
| `steward_branding_appearance_phone_layout_admin_branding_and_appearance` | `GET /admin/branding-and-appearance` | ✅ `partials/branding-mobile.blade.php` — palette presets + live preview |
| `sms_otp_gateway_settings` (companion to the settings phone set) | `GET /admin/sms-gateways` | ✅ `partials/sms-mobile.blade.php` — gateway, OTP policy, delivery log |

The phone layouts reuse the drawer shell, hub strip and bottom bar delivered with
`steward_dashboard_mobile_steward_portal`, plus the shared 5-pill strip in
`components/admin/settings-tabs.blade.php` (General · Languages · SMS/OTP · Courier APIs ·
Branding). Each page keeps its desktop markup inside `hidden lg:block`, so the pixel-faithful
desktop screens are untouched; both halves read the same controller dataset.

---

## G. Drive `screens_v2` — hybrid decision (2 Dec 2026)

The Drive set is a separate v2 design system (Bangla-first, 54 screens). Decision: adopt its
**behaviour on the admin/steward side only**, rebuilt in our v1 tokens, public + member stay v1.

| # | v2 screen | Our route | Status |
|---|---|---|---|
| 35 | মডারেশন কিউ ও অপব্যবহার রিপোর্ট | `GET /admin/moderation` · `POST /admin/moderation/bulk` | ✅ merged queue, bulk approve/reject (reason mandatory), derived risk column |
| 39 | অডিট লগ ও সিকিউরিটি লেজার | `GET /admin/audits/export` | ◐ CSV export done; hash-chain + filters pending |
| 32 | মেডিয়েটর ডেস্ক | `GET /mediator-desk` · `POST /mediator-desk/cases` · `POST …/cases/{case}` | ✅ today's duty table, case files with mandatory reason, decision + close, area roster, flag member |
| 38 | সদস্য, ভূমিকা ও যাচাইকরণ | `GET /admin/users` · `POST /admin/users/{user}/trust` | ✅ member drawer: masked phone, trust + karma, last session, handover counts, open cases, suspend/reinstate with a written reason (`users.suspended_at` / `suspended_reason`) |
| 34 | প্ল্যাটফর্ম বিশ্লেষণ | `GET /admin/analytics` · `GET /admin/analytics/export` | ✅ 7/30/90 + custom range, daily/weekly buckets, KPI window, category + area within window, honest empty state, CSV export of the same window. Department-level (বিভাগ) split not built — `wards` has division only, no district rows yet |
| 47 | লগইন ও প্রমাণীকরণ সেটিংস | `GET/POST /admin/settings/login` | ✅ OTP length/ttl/resend, admin 2FA switch (locked until a transport exists), session lifetime, idle timeout (default OFF), failed-attempt cap + lockout, password policy (4-char floor) wired into register & profile forms with shared messages, stay-signed-in remembered per member |
| 51 | API অ্যাক্সেস ও টোকেন | `GET/POST /admin/api-access` · `/api/{stats,gifts,hubs,requests}` | ✅ issue (shown once, hash stored), scopes enforced, expiry, revoke with reason, last-used tracking |
| 48 | মেইল ও SMTP | `GET/POST /admin/settings/mail` · `POST …/mail/test` | ✅ provider/host/port/encryption, write-only credential, template switches, real test send (reports the live mailer: `log`) |
| 49 | স্টোরেজ ও মিডিয়া | `GET/POST /admin/settings/storage` · `POST …/storage/sweep` · `POST …/storage/r2-test` | ✅ driver + limits + presets, real disk usage from `storage/app`, orphan list derived from `listings.photo_paths` (absolute URLs understood, dot-files ignored), dry-run sweep (deletion refused), **photo compression with a measured before/after log**, **Cloudflare R2 panel + write→read→delete connection test**, PHP upload limit read from `ini_get()` |
| 50 | সিস্টেম ও রক্ষণাবেক্ষণ | `GET/POST /admin/settings/system` | ✅ runtime facts, queue counts, scheduler honesty, working maintenance mode (503 for visitors, stewards keep access, optional window) |
| 01–31 | public + member v2 screens | ours stay v1 | — by decision |

Cases live in `moderation_cases` (migration `2026_12_02_000001`): reference, type, status,
decision, mandatory reason, notes, handler, closed_at.

## H. Phase 3 — public free wins (2 Dec 2026)

The four phases of §G were about screens that did not exist. This phase was about screens
that existed and **lied** — seeded demo rows rendered as if they were live data, and buttons
that answered with a toast instead of doing anything. Each row below was rebuilt against the
tables that already exist, and each was checked in a browser at 1440 px and 390 px.

| Screen | Was (before this phase) | Is now | Proof |
|---|---|---|---|
| `GET /notifications` | controller passed `$notifications`/`$unread`, the view ignored both and drew **five hardcoded cards** with a fake OTP `742-910` and "3 alerts" | every row is a `hiba_notifications` row (type icon + label, title, body, listing chip, relative time, unread dot); chips and their numbers are counted from the rows; "Clear Unread" and per-row "পড়া হয়েছে" write `is_read`; empty state when the table has none | member sees 5 cards / 4 unread, chips `Handover 2 · Request 1 · Dua 1 · Local need 1`; steward sees the empty state |
| `GET /listings/{listing}` | invented item ("Baby Wooden Crib"), invented donor and neighbour, 4 stock photos, `PIN 742910` printed for **everyone**, invented courier waybill, invented chat thread | title/description/condition/weight/category/area/photos from the row; giver name, `duas_count` and the pending-request count from the DB; hub name, gate, daylight, CCTV, rain canopy from `safe_hubs`; the **real** conversation is shown and its composer POSTs to `messages.store`; the 6-digit code renders **only** for donor and recipient (a steward keeps the process, not the secret), everybody else gets a locked panel; no courier partner is implied (the row says the integration is not built) | recipient sees `7 2 4 9 1 0` and `কোড দিন`; steward `tanvir@hiba.org` gets `visibility_off`, no digits and `POST /handovers/1/verify` → **403**; 0 broken images, 0 dead `href="#"` |
| `GET /handovers/{id}/pin` | "Baby Crib", "Nusrat Jahan", "Tanvir Hasan", hardcoded "18m left" | real item, real donor/recipient/steward, real `scheduled_at`, real hub + micro-spots; the recipient (or steward) types the code on the keypad, the donor sees the digits and **cannot** type them, finished handovers show the receipt link | wrong PIN → `ভুল ৬-সংখ্যার কোড…` banner stays on the page; right PIN → `302` to `/handovers/7/complete`, `handovers.status=verified`, `donor.karma_points +25`, `listings.claim_status=completed` |
| `GET /handovers/{id}/complete` | "Baby Wooden Crib", `PIN 724916`, `+25 Karma`, `14 kg`, "164 duas", a composer that posted nothing | real item, both participants, real PIN + `verified_at`, impact numbers from the row (৳0, item weight, donor karma); the gratitude composer **writes** `gratitude_notes`; the other side's note appears for you; the composer disappears once you have written | note saved (`কৃতজ্ঞতা প্রকাশিত হয়েছে। ধন্যবাদ!`), duplicate refused, donor sees `Rehana Akter আপনার জন্য লিখেছেন (3 seconds ago)` |
| `GET /stories` | eight hardcoded neighbour stories, fake HB numbers, fake dua counts, a filter bar wired to nothing, a "Live Community Warmth" ticker with invented names, a thank-you modal that validated an invented "handover reference" | the wall **is** the `gratitude_notes` table (paginated), headline stats are counts (`notes`, completed handovers, distinct givers), the ticker is the five newest real notes, the leaderboard is `ORDER BY gifts_given_count`, the fake filter bar and fake modal are gone | new note appears on the wall with author + area + `#HB-0007` + item link |
| `GET /admin/branding-and-appearance` | the screen claimed its palettes were "WCAG AA calibrated" with nothing measured | `App\Support\Contrast` computes WCAG 2.1 ratios for the nine pairs that actually appear in the UI and prints each ratio (`5.87:1`, …) plus a pass badge, on desktop **and** in the phone partial; the four presets were nudged until each passes 9/9 | emerald `#B45309` secondary (was `3.19:1`), sunlight primary `#B45309` / secondary `#047857`; live screen shows `8/9 পাস · 1টি ব্যর্থ` for the currently saved tokens (the saved amber secondary `#D97706` on white is the one failure) |
| `GET /hubs/map` | "24/7 Smart Lockers · 750 m · 4 lockers free" and "Mamun Bhai's Cha Stall #12" were hardcoded rows; "View all (n+2)" invented two hubs | only `safe_hubs` rows, honest "no second hub yet" line, the locker/tea filters and the "5 lockers" pin removed, `/safe-hubs` 301s here | **this row was wrong** — see §H.1: the list was cleaned but the map canvas still carried a hardcoded pin, a "Radius 1.5 km" chip and an "Open now" badge |
| `GET /dashboard`, `GET /give-an-item` | header name and donor chip were the seeded "Nusrat Jahan" (audit item **D2**) | signed-in member's name / avatar glyph / trust line | — |
| `resources/views/pages/messages/show-mobile.blade.php` | dead file, referenced by nothing (audit item **D3**) | deleted | `git grep show-mobile` → empty |

Also fixed on the way: `POST /notifications/{n}/read` now accepts `GET` (a notification row is a
link, and a link that answers `405` is a dead end on a phone), the gift page's copy-link button
really copies and confirms, and "Give Another" on the publish modal is a link to the form
instead of a call to a JavaScript function that does not exist.

### H.1 Round 2 — the four things the live site still got wrong (2 Dec 2026)

Everything below was reported from the running site, reproduced here, fixed, and re-checked.
Two of the four were not "design copy" but bugs in what §H claimed to have finished.

| Symptom the user saw | What the code was actually doing | What it does now | Proof |
|---|---|---|---|
| `/admin/branding-and-appearance`: the measured-contrast panel was a narrow strip at the far left | the section borrowed `xl:col-span-12`; that class is not in the compiled Tailwind bundle, so at every width the panel had no column | the section carries `style="grid-column: 1 / -1;"` — no CSS rebuild required, works on the stylesheet already deployed | `getComputedStyle` → `gridColumn: 1 / -1`, panel width 1024 px inside a 1024 px column at 1440 px; phone layout unchanged |
| `/hubs/map` "static" | §H only cleaned the *list*: the canvas above it still drew a hardcoded `Rabindra Sarobar` pin with a fake neighbour count, a hardcoded `Ward 15 Library` and `Cha Stall #12`, a `Radius: 1.5 km (Ward 15)` chip, an `Open now` badge, and `Solar lit` / `Benches` chips for columns that do not exist. The page was also locked to `max-w-[480px]`, so on a 1440 px screen it was a phone column floating on grey | one pin per `safe_hubs` row, positioned from that row's `latitude`/`longitude` (clamped to the canvas); the chip names the ward it filters by instead of inventing a radius; facilities come from `has_cctv`, `has_rain_canopy`, `daylight_score`; the badge says `যাচাইকৃত হাব`; `Directions` opens the row's real coordinates (or says the address is missing); `Schedule` → the hub's gifts; the canvas fills the desktop width; the photo carries `পটভূমি: অলংকরণমূলক ছবি · পিন আসল অবস্থান অনুযায়ী` | 1440 px: card 1264 px wide, 1 pin, `fake: []`; 390 px: 358 px, same strings absent; `/hubs/map` `200` on both widths |
| `/stories` read `6 1 9 ৳0` when only `৳0` was true | the five seeded `gratitude_notes` rows had **no** `handover_id`, so "completed handovers" counted 0 — and a story could not open a receipt | `php artisan hiba:link-demo-handovers` creates the handover each seeded note implies (donor = the note's recipient, gift = one of that donor's listings, `status=verified`, linked both ways) and is idempotent | dry run lists 5 pairs (`Kamrul Islam → Nusrat Jahan · #2 "Grade 9-10 NCTB Textbooks Complete Set"`, …); real run `6 notes / 6 handovers / 9 givers`, second run `Nothing to do` |
| one screen said the steward may read the handover code, while another said only the donor may | `journey` lets only the donor see the digits; `listings/{id}` treated the mediator as a party and printed the digits to them; `POST /handovers/{id}/verify` accepted the mediator's submission | one rule in all three places: donor + recipient read and can close; a steward keeps the status, stage and hub and is told to ask the donor | `member@hiba.org` (recipient) still sees `7 2 4 9 1 0`; `tanvir@hiba.org` (mediator of handover 1) gets `visibility_off` and `403` on the POST, `handovers.status` stays `scheduled` |

### H.2 Round 3 — the gift page after round 2 (2 Dec 2026)

Round 2 shipped a command that closed a gift nobody had received. The user caught it on
`/listings/2`, and the same screen carried a second, older falsehood.

| What the screen said | What was true | What it says now |
|---|---|---|
| `উন্মুক্ত উপহার · Available gift` pill next to `এই উপহারটি এখন অন্য কারও জন্য নির্ধারিত` in the action panel | the row was `claim_status = completed`, closed by round 2's command, **while a scheduled handover was still waiting** — and the panel could not tell "reserved" from "handed over" | `hiba:repair-demo-fixtures` puts any listing with a scheduled handover back to `requested`; the pill now distinguishes `হস্তান্তর নির্ধারিত · আর আবেদন নয়` (Reserved) from `হস্তান্তর সম্পন্ন · আর আবেদন নয়` (Completed) and from an actual pending claim |
| `৬-ডিজিট OTP` chip on a finished gift | there was no live handover, so no code existed | the chip renders only while `$activeHandover` exists |
| action panel with no way forward | it printed one line of text and stopped | "this gift is already handed over — it is not reserved for anyone" plus a link to the other gifts; a *reserved* gift says it is under discussion and offers the same link |
| `Request` button inside listing cards, everywhere | `Request` posted nothing on an unavailable row — the request store would refuse it | cards for a reserved/completed gift link to the gift page and label themselves `Reserved` / `Completed` |
| a `Request` button under a listing that already has a scheduled handover | `$listing->isAvailable()` was checked without checking `$activeHandover`, so `requested` rows still offered it | the button requires `isAvailable() && ! $activeHandover` |

Verified with `member@hiba.org` at 1440 px and 390 px on `/listings/2`, `/listings/1` and
`/stories`: reserved text present only on `/listings/2`, no apply button there, no OTP chip,
PIN `7 2 4 9 1 0` still visible to the recipient, 0 px horizontal overflow, and the 22-view
QA sweep still reports **problems: none**.

Still open (not silently "fixed"): seeded note #3 thanks Tanvir Hasan for a quilt that is
Tanvir's own listing, so the story names one person twice. Choosing the right neighbour for
that story is a content decision, so `hiba:repair-demo-fixtures` only warns about it.

### H.3 Round 4 — the header and footer of every page (3 Dec 2026)

The Stories screenshot that came back clean in the body still carried invented numbers in the
chrome around it:

| Where | Was | Is now |
|---|---|---|
| footer → Active Hubs | five cities with invented totals (`Dhaka · 1,420 Active Gifts`, `Chittagong · 580`, `Sylhet · 310`, `Khulna · 240`, `Rajshahi · 190`) while `safe_hubs` held **one** row, and four of those cities have no hub at all | one line per real hub, counted live (`Rabindra Sarobar Lake Pavilion (রবীন্দ্র সরোবর লেক প্যাভিলিয়ন) · 6 open gifts`), from a view composer in `AppServiceProvider`; an honest line if the table is empty |
| footer | `© 2024` | `© {{ date('Y') }}` |
| `/dashboard` header strip | `Live Civic Pulse: 1,420 Gifts circulating in Dhaka today` | `Live Civic Pulse: 6 gifts waiting for a neighbour in Dhaka now` — `Listing::where('claim_status','available')->count()` |
| `/give-an-item` sidebar | `1,420 Free Gifts Shared` + "248 warm blankets and clothing sets this week" | open gifts / distinct givers / finished handovers, counted in `ListingController::create` |
| `/admin/languages` (phone partial) | `1,420 of 1,420 strings translated`, `1,388 of 1,420 … 98% complete`, with a progress bar — **there is no translation catalogue in this build** (no `lang/` directory) | both rows say what is true: the Bangla and English strings are authored side by side in the Blade files; the invented percentage bar is gone |
| `/stories` story line | `কৃতজ্ঞতা: Rehana Akter → Arif Chowdhury` on the note Arif wrote thanking Rehana — the arrow ran the wrong way and read as if the donor were thanking the neighbour | `Arif Chowdhury → Rehana Akter` (author → person thanked) |

Checks: `/`, `/listings`, `/stories`, `/give-an-item`, `/admin/languages` all `200`; footer
renders one hub with `6 open gifts`; dashboard shows `6 gifts`; 22-view QA sweep → **problems:
none**.

### Still design copy (not touched, listed on purpose)

`GET /handovers/{id}/schedule`, `/scan`, `/exchange`, `/journey`, `/protocol` and the
`honors/*` screens still render the exported mock content. They are next; nothing in the
code claims otherwise, but they are not "done" and this table says so.

---

## Coverage

| | Count |
|---|---|
| Design folders in the archive | **72** |
| — original export | 41 |
| — second export batch (new screens) | 28 |
| — aliases kept for their DESIGN.md / screenshots | 3 |
| Rendered as their own page / route | **50** |
| Second state of an already-built page (◐/↔) | 15 |
| Phone-layout variants of admin screens | **8** (all built) |
| Design-system / exporter artefacts (`dignified_mutual_aid`, `untitled_prototype`) | 2 |
| **Unbuilt** | **0** |

Nothing from the export is left unbuilt. Where a design folder was a modal or a second
tab of an existing screen, it was built *inside* that screen — not duplicated as a new page.

---

## Routes not from the design (plumbing)

`POST /listings/{listing}/request`, `POST /listings/{listing}/thanks`, `POST /notifications/*`,
`POST /messages/{conversation}`, `POST /civic-honors/claim`, `POST /handovers/{id}/stage/{n}/advance`,
`GET /handovers/{id}/protocol`, `POST /logout`, `GET /up`,
`POST /saved/{listing}` · `DELETE /saved/{listing}` · `POST /saved-alerts`,
`POST /requests/{id}/withdraw|approve|decline`, `POST /safety/report`,
`GET /forgot-password` · `POST /forgot-password/otp|link` · `GET|POST /reset-password`,
`POST /listings/{id}/toggle|mark-given`, `POST /mediator-desk/verify` — these carry the
forms behind the screens.

---

## Photo pipeline (screen 49 + upload forms)

| Step | Where | What it actually does |
|---|---|---|
| Validate | `MediaStore::uploadRules()` | `storage.max_upload_mb` and `storage.types` from the storage screen; messages say the limit in MB, not in kilobytes |
| Decode | `ImageCompressor::compress()` | GD → `imagecreatefrom*`; EXIF orientation applied, then all metadata dropped (EXIF can carry GPS) |
| Resize | presets `hero 1600` / `card 1280` / `thumb 400` longest edge | never upscales |
| Encode | WebP when GD has it, else JPEG | the smaller of the two encodes wins; quality starts at the saved preset quality and is only lowered when a dense photo exceeds the byte budget, floor 60% |
| Guard | — | if the result would be bigger than the upload, the original bytes are stored and the log says so |
| Store | `MediaStore::storeListingPhoto()` | disk = `public` locally, `r2` when the driver is R2/S3; local URLs are `/storage/…`, remote ones are absolute |
| Record | `admin_settings.storage.compression_log` | last 20 uploads with real before/after bytes, stored dimensions, disk and time — the panel sums them, it does not estimate |

Measured on the sandbox with a synthetic 9.4 MB 4000×3000 phone photo
(`/tmp/big.jpg`, written by `/tmp/mkbig.php`):

| Upload | card preset result |
|---|---|
| 9.4 MB JPEG | 500 KB WebP 1280×960 — **95% smaller**, served `200 image/webp` from `/storage/listings/2026/12/…webp` |

A dense/noise 2.4 MB image lands at 565 KB (77% smaller) and the same photo passed twice
is never re-compressed into a bigger file. Non-image uploads (PDF) pass through untouched
with an honest note.
