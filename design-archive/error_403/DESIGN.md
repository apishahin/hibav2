# 403 — সুরক্ষিত নাগরিক অঞ্চল (built, design #53)

**Source screen:** `error_403_hiba/code.html`.

`resources/views/errors/403.blade.php`. Gate explanation, the two legitimate ways
through (sign in / request mediator approval), session reference
(`#HB-SEC-403-{member}`), the three reassurance chips and the reason diagnostics
list. The framework's own message is appended only when it exists, and the support
desk footer links to the safety centre.

This page is now the real landing for every authorization failure in the product —
e.g. a member opening another member's request or listing editor.
