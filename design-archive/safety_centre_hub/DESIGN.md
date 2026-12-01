# Civic Safety & Dignity Hub (built, design #47)

**Source screen:** `safety_centre_safety_hiba/code.html` (copy kept here).

**Route:** `GET /safety/centre` → `pages/safety/centre.blade.php` (public)

## Sections
1. Hero: E2E-encrypted / zero-sale privacy pill, the 24/7 monitoring strip
   (২৪/৭ নজরদারি · ৬-ডিজিট কোড প্রোটোকল · ছবি তোলার নিষেধাজ্ঞা).
2. Emergency bar in the design's tertiary red: **১৬২৪৪** toll-free + WhatsApp help + call button.
3. Quick actions: safe-hub finder (opens `/hubs/map`) and the report CTA.
4. Safe-hub directory from `safe_hubs` (CCTV, rain canopy, daylight score chips).
5. Report tracker: the signed-in member's own reports with status + age; guests get
   a sign-in prompt (reporting itself never requires an account).
6. Upcoming handovers with a direct link to each OTP pass.

The existing protocol page `/safety` is untouched and still reachable from the footer.
