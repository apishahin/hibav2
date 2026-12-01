# Dignity orientation / welcome (built, design #49)

**Source screen:** `onboarding_dignity_orientation_flow_welcome_hiba/code.html`.

**Routes:** `GET /welcome?step=1|2|3` → `pages/onboarding/index.blade.php`,
`POST /welcome/ward` → saves the member's ward.

- Step 1 "মর্যাদা ও মূল ভিত্তি": the four non-negotiable differences (no commerce,
  zero paternalism, guarded privacy, safe hub + 6-digit OTP).
- Step 2 "পাড়া ও ওয়ার্ড নির্বাচন": ward cards with their safe-hub counts + the
  pledge checkbox; signed-in members save the ward. Guests see a sign-in rail.
- Step 3 "সংহতি শপথ ও প্রবেশ": the three-line pledge and the entry actions
  (browse gifts / give a gift / community wishlist).
Stepper is query-string state, so every step is linkable and back-button safe.
