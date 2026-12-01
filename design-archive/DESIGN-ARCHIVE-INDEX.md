# Hiba design archive

The full design export this app is built from, **43 screens**, one folder each.
Every folder holds the original `code.html` (and `screen.png` where the export
provided one). `DESIGN.md` in the root is the shared design system.

The app's `TRACEABILITY.md` maps each folder to the route that renders it.

| # | Folder | Screen | Route |
|---|---|---|---|
| 1 | `dignified_mutual_aid` | Design system only (tokens, type, elevation) | — |
| 2 | `home_public_discovery_hiba` | Public discovery home (desktop) | `/` |
| 3 | `home_discovery_feed_mobile_pwa` | Discovery feed (mobile shell) | `/` |
| 4 | `listing_detail_request_mobile_pwa` | Listing detail + request form | `/listings/{id}` |
| 5 | `listing_detail_6_digit_handover_hiba` | Listing detail — handover block | `/listings/{id}` |
| 6 | `post_a_free_item_60_second_form_hiba` | Post a free gift, 60-second form | `/give-an-item` |
| 7 | `post_a_free_item_60_second_form_mobile_pwa` | Same form, mobile shell | `/give-an-item` |
| 8 | `post_free_item_step_2_confirmation_live_handover_preview` | Step 2 confirmation + live handover preview | `POST /give-an-item` |
| 9 | **`search_and_advanced_filter_catalog_hiba`** | **Search & Advanced Filter catalog** | **`/catalog`** |
| 10 | `member_dashboard_generosity_badges_hiba` | Member dashboard | `/dashboard` |
| 11 | `member_dashboard_updated_13_gifts_karma_level` | Dashboard, 13-gift karma state | `/dashboard` |
| 12 | `member_profile_badges_mobile_pwa` | Profile + badges | `/profile` |
| 13 | `member_profile_badges_updated_13_gifts_karma_level` | Profile, updated badges | `/profile` |
| 14 | `notifications_alerts_mobile_pwa` | Notifications | `/notifications` |
| 15 | `in_app_coordination_chat_hiba` | Coordination chat | `/messages` |
| 16 | `in_app_coordination_chat_mobile_pwa` | Chat thread (mobile) | `/messages/{id}` |
| 17 | `stories_gratitude_wall_hiba` | Stories & gratitude wall | `/stories` |
| 18 | `community_campaigns_hiba` | Campaigns | `/campaigns` |
| 19 | `impact_transparency_hiba` | Impact transparency ledger | `/impact` |
| 20 | `recipient_gift_claim_from_whatsapp_link` | WhatsApp claim link | `/g/{slug}` |
| 21 | `recipient_handover_schedule_otp_pass` | Schedule + OTP pass | `/listings/{id}/schedule` |
| 22 | `schedule_handover_rabindra_sarobar_pavilion` | Schedule — pavilion preset | `/listings/{id}/schedule` |
| 23 | `recipient_handover_pin_verification_rabindra_sarobar` | 6-digit keypad | `/handovers/{id}/pin` |
| 24 | `6_digit_handover_verification_mobile_pwa` | Keypad, mobile shell | `/handovers/{id}/pin` |
| 25 | `6_digit_handover_verification_pass_rabindra_sarobar` | Keypad — pass variant | `/handovers/{id}/pin` |
| 26 | `scan_donor_qr_code_rabindra_sarobar_table_4` | Donor QR scanner | `/handovers/{id}/scan` |
| 27 | `handover_journey_map_complete_mutual_aid_flow` | Seven-stage journey map | `/handovers/{id}/journey` |
| 28 | `stage_2_detail_modal_whatsapp_discovery_claim_hiba` | Stage 2 inspector | `/handovers/{id}/stage/2` |
| 29 | `stage_3_detail_modal_safe_handover_hub_map_hiba` | Stage 3 inspector | `/handovers/{id}/stage/3` |
| 30 | `stage_detail_modal_screen_previews_handover_journey` | Stage 6 inspector | `/handovers/{id}/stage/6` |
| 31 | `mediator_safe_handover_hub_map_dhanmondi` | Safe hub map | `/hubs/map` |
| 32 | `donor_handover_success_impact_summary` | Success + impact summary | `/handovers/{id}/complete` |
| 33 | `handover_complete_gratitude_wall_note` | Gratitude note composer | `/handovers/{id}/complete` |
| 34 | `handover_success_gratitude_wall_note_rabindra_sarobar` | Success — sarobar variant | `/handovers/{id}/complete` |
| 35 | `civic_certificate_handover_mediator_card_modal` | Civic honours + certificate | `/civic-honors` |
| 36 | `civic_honors_active_mediator_card_modal` | Honours — mediator card tab | `/civic-honors` |
| 37 | `mediator_pass_card_reverse_civic_charter` | Card reverse charter | `/civic-honors/card-reverse` |
| 38 | `gold_community_pillar_milestone_civic_recognition` | Civic milestone ladder | `/civic-honors/milestone` |
| 39 | `branding_optional_color_palettes_super_admin_1` | Branding — palette preset 1 | `/admin/branding-and-appearance` |
| 40 | `branding_optional_color_palettes_super_admin_2` | Branding — palette preset 2 | `/admin/branding-and-appearance` |
| 41 | `untitled_prototype` | Exporter artefact — no screen | — |
| 42 | **`live_coordination_handover_confirmation_hiba`** | **Claim accepted — live chat & handover confirmation** | **`/handovers/{id}/exchange`** |
| 43 | **`mediated_chat_pass_mobile_hiba`** | **Mediated chat & pass — phone shell (tabs)** | **`/handovers/{id}/exchange` (mobile)** |

## Adding a new design

1. Drop the export folder in here, keeping the exporter's folder name.
2. Port it into `hiba/resources/views/` (see `tools/port_views.py`).
3. Add the row to this table **and** to `hiba/TRACEABILITY.md`.
