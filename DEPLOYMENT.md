# Twina Safaris — Deployment and Rollback

_Last updated: 28 November 2026 (technical-audit remediation)_

Related documents: `CARD_PAYMENT_EVALUATION.md` (gateway go-live), `CLOUDFLARE_CONFIG.md`
(edge CSP + email obfuscation), `TRANSLATION_ROADMAP.md` (when to add hreflang).

## Preconditions

- PHP 8.3 with `pdo_sqlite` (or the production MySQL driver), `gd`, `dom`, `curl`, `fileinfo`.
- Composer dependencies installed (`composer install --no-dev --optimize-autoloader`).
- Node **24+** locally or in CI. **Do not assume `npm` exists on shared hosting.**
  Build the assets in CI or locally, then upload the *entire* `public/build/` directory.
- `APP_URL` / `CANONICAL_URL` set to `https://twinasafaris.com` in production `.env`.

## Deploy

1. Take a backup (code + database) before changing anything:
   ```bash
   git bundle create ../backup/repo-$(date +%F).bundle --all
   cp database/database.sqlite ../backup/database-$(date +%F).sqlite   # SQLite deployments
   mysqldump ... > ../backup/database-$(date +%F).sql                  # MySQL deployments
   ```
2. Pull the release and install server dependencies:
   ```bash
   git pull origin main
   composer install --no-dev --optimize-autoloader
   ```
3. Build assets **where Node is available** and upload the complete output:
   ```bash
   npm ci --ignore-scripts
   npm run build
   # Upload BOTH public/build/manifest.json and public/build/assets/* (never only one file).
   # Also upload public/icons/*, public/images/og-default.jpg,
   # public/images/banners/hero_fallback.webp and the responsive variants in
   # storage/app/public/{tours,gallery,destinations,blog,sliders} (files ending -480/-960/-1600).
   # If config/filesystems.php points the public disk at an external assets
   # directory (e.g. ../../twina_assets), copy the same variants there too.
   ```
   CI (`.github/workflows/ci.yml`) already builds and uploads `public/build/` as an artifact.
4. Run migrations and the idempotent content seeder:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=GalleryPhotoSeeder --force
   ```
5. Clear caches:
   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
6. Verify:
   ```bash
   curl -sI https://twinasafaris.com/build/manifest.json | head -n 1
   php artisan route:list --path=payments/webhook
   curl -s https://twinasafaris.com/sitemap.xml | head
   ```

## Payment gateway (card payments)

Card checkout is **disabled by default**. Do not enable it until merchant eligibility
and credentials are verified. See `CARD_PAYMENT_EVALUATION.md`.

```dotenv
PAYMENT_CARD_ENABLED=false
PAYMENT_CARD_PROVIDER=flutterwave
FLW_PUBLIC_KEY=
FLW_SECRET_KEY=
FLW_WEBHOOK_SECRET=
```

Enable only after: (1) approved Flutterwave Tanzania merchant account, (2) webhook
secret confirmed, (3) settlement currency/fees agreed, (4) test checkout + webhook
verified end-to-end. Then set `PAYMENT_CARD_ENABLED=true` and `php artisan config:clear`.

## Rollback

1. Re-checkout the previous commit (or restore the bundle):
   ```bash
   git checkout <previous-release-tag>
   ```
2. Restore the backed-up database file / dump.
3. Restore the previous `public/build/` directory *including its manifest*, and the
   previous `public/favicon.ico`, `public/manifest.json` and `public/icons/`.
4. Re-run `php artisan optimize:clear` and confirm the home page and booking flow load.

The migrations added in this release are additive and guarded; if the database cannot
be restored, leaving the new nullable columns (`bookings.pickup_location`,
`gallery_images.alt_text`, `gallery_images.is_published`) in place is safe for the old code.
