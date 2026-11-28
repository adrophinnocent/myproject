# Cloudflare Dashboard Changes (T-28 / T-29)

_Status: **BLOCKED — no Cloudflare API token, `wrangler` or `cloudflared` is available in this environment.
The changes below must be applied in the Cloudflare dashboard by an account administrator.**_

Nothing in the repository can toggle these Cloudflare edge features. The code side is already
clean: the duplicate `<meta http-equiv="Content-Security-Policy">` was removed from
`resources/views/public/layouts/app.blade.php`, and `SecurityHeaders` middleware is the single
source of the CSP header (verified by `AssetAndWidgetRemediationTest::test_csp_is_not_duplicated_as_a_meta_tag`).

## T-28 — Consolidate CSP

1. Log in to Cloudflare → select `twinasafaris.com`.
2. Check **Rules → Transform Rules → HTTP Response Header Modification** for any rule that sets
   `Content-Security-Policy`. If present, note its value and **delete or disable that rule** so
   Laravel's `SecurityHeaders` middleware is the only writer.
3. Check **Workers & Pages → Workers** for a worker that adds a CSP header. Disable the header
   injection if found.
4. Check **Rules → Page Rules** for legacy header rules.
5. **Do not weaken the policy.** Keep exactly the directives already emitted by
   `app/Http/Middleware/SecurityHeaders.php`, including `object-src 'none'`,
   `frame-ancestors 'self'`, `base-uri 'self'` and `upgrade-insecure-requests`.
   If Cloudflare must be the writer instead, copy that exact value into a single transform rule
   and remove the middleware header in a follow-up code change — never run two different policies.
6. Verify: `deploy/verify-cloudflare.ps1 -Domain https://twinasafaris.com` (expect one CSP header
   and no `x-cloak`-related regressions). Two CSP headers are intersected by browsers, so this is
   a hygiene/maintenance fix, not an emergency, but it must not be "fixed" by removing directives.

## T-29 — Email Address Obfuscation

1. Cloudflare → `twinasafaris.com` → **Scrape Shield** → **Email Address Obfuscation: On**.
2. The repository deliberately keeps a plain, visible `mailto:twinasafaris@gmail.com` link in
   `resources/views/public/partials/footer.blade.php` and `Setting::publicEmail()` as the source of
   truth. **Do not hand-write `data-cfemail` attributes** — Cloudflare adds them at the edge and
   double obfuscation breaks the link.
3. Verify after enabling:
   - `view-source:` shows `data-cfemail` instead of the raw address;
   - clicking/hovering the footer address opens the mail client with the correct address;
   - `/contact` form still submits and sends notifications (tested by
     `tests/Feature/ContactEmailTest.php` locally).
4. Trade-off: obfuscation relies on JavaScript. If a large share of visitors has JS disabled,
   leave it Off rather than breaking the address; the plain `mailto:` already works everywhere.

## Evidence that can be collected locally

- `php artisan test --filter=AssetAndWidgetRemediationTest` — one CSP source, no meta tag.
- `php artisan test --filter=ContactEmailTest` — plain `mailto:` and correct address.
- `deploy/verify-cloudflare.ps1` — run against production after the dashboard changes.
