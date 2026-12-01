# Mediator desk — handover control (built, design #58)

**Source screen:** `mediator_desk_handover_control_hiba/code.html`.

`GET /mediator-desk` → `pages/mediator/desk.blade.php` — open to active mediators
(`is_active_mediator`) and admins only; everyone else gets the 403 screen, which is
exactly the first reason listed on that design.

Desk header (hub, shift, license, end shift), four counters (OTP waiting / active
disputes / reciprocity score / completed), the quick OTP override
(`POST /mediator-desk/verify` looks a handover up by 6-digit PIN or id), filters
(all tables / urgent medical / disputes) and the live queue table with participants,
table decal, status and the OTP + chat actions.
