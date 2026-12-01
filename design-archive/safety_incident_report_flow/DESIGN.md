# Confidential incident report flow (built, design #48)

**Source screens:** `member_safety_incident_report_flow_hiba/code.html` (this copy)
and the receipt state.

**Routes**
- `GET /safety/report` → `pages/safety/report.blade.php`
- `POST /safety/report` → stores an `abuse_reports` row, redirects to the receipt
- `GET /safety/report/{report}/received` → `pages/safety/report-received.blade.php`

## Flow
Protocol strip (Protocol 104-Dignity + live queue) → Step 01 target (listing vs
chat/behaviour, with an optional listing picker) → Step 02 reason, severity,
free-text detail, evidence note, optional contact consent → Step 03 privacy
assurance + submit. Receipt prints the generated reference (`REP-XXXXXX`), what was
filed, the three-step review timeline and the current queue depth.

Guests may file a report; `reporter_id` is nullable and no identity is ever shown
back on the receipt. A signed-in reporter can re-open only their own receipt.
