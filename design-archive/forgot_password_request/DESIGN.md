# Recover account — request (built, design #55)

**Source screen:** `forgot_reset_password_request_hiba/code.html`.

`GET /forgot-password` → `pages/auth/forgot-password.blade.php` (guest only).
Mobile-OTP / email switch, the +৮৮০ prefixed phone field with the "OTP only, never
public" note, and the email link form. An unknown number or email returns a plain
"not registered" error rather than a silent success, so nobody waits for a code
that will never arrive — and no membership information is leaked beyond that.
