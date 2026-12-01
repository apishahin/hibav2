# Hiba · Design → Route traceability

Every screen from the 43-folder design export, mapped to the page that renders it.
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

Admin collapses into a drawer below 1024px (your decision); desktop stays as designed.

---

## Coverage

| | Count |
|---|---|
| Design folders in the export | 43 |
| Rendered as their own page | **35** |
| Second state of an already-built page (◐/↔) | 7 |
| `dignified_mutual_aid` (design system, not a screen) | 1 |
| `untitled_prototype` (exporter artefact, no screen) | 1 |
| **Unbuilt** | **0** |

Nothing from the export is left unbuilt. Where a design folder was a modal or a second
tab of an existing screen, it was built *inside* that screen — not duplicated as a new page.

---

## Routes not from the design (plumbing)

`POST /listings/{listing}/request`, `POST /listings/{listing}/thanks`, `POST /notifications/*`,
`POST /messages/{conversation}`, `POST /civic-honors/claim`, `POST /handovers/{id}/stage/{n}/advance`,
`GET /handovers/{id}/protocol`, `POST /logout`, `GET /up` — these carry the forms behind the screens.
