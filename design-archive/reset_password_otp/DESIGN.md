# OTP + new password — step 2 (built, design #56)

**Source screen:** `reset_password_verify_otp_set_password_hiba/code.html`.

`GET /reset-password/{token}` → `pages/auth/reset-password.blade.php`.
Step rail (step 1 done), masked phone, 6 OTP cells (DESIGN.md spec: 48×56,
rounded-lg, 2px border, emerald focus glow) with paste/arrow/backspace handling,
the countdown (`0:42`-style, driven by the real 15-minute TTL), resend + WhatsApp
hint, and the new-password block with the live "উভয় পাসওয়ার্ড মিলে গেছে" check.

No SMS gateway is wired into this build, so the generated code is surfaced in a
clearly labelled demo box on step 2 only (`dispatchOtp()` in
`Auth\PasswordResetController` is the single place to swap in a gateway).
Verified end-to-end: unknown phone → error, known phone → OTP → reset → sign in
with the new password.
