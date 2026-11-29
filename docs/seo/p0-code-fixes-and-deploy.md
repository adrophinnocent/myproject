# P0 SEO / AI code fixes — deploy notes (29 Nov 2026)

## What changed in code

| Area | Change |
|---|---|
| `app/Http/Controllers/Public/LlmsController.php` | Fixed the 13 malformed tour Markdown links (`twinasafaris.comhttps://...`). `llms.txt` now advertises accurate `.md` links and no longer claims that *any* public page supports `.md`. |
| `app/Support/SeoHelper.php` | Added `cleanSocialUrl()` (strips `utm_*`, `igsh`, `fbclid`, `gclid`) and word-boundary title truncation so titles no longer end in `Private Wi`. |
| `resources/skills/.../SKILL.md` | Moved out of `public/` into `resources/skills/` and served by a Laravel route. This makes the Agent Skill survive deployments that do not expose static `.md` files. |
| `routes/web.php` | Added `/skills/twinasafaris-safari-planning/SKILL.md` (200, `text/markdown`) and `/about.md`, `/contact.md`, `/faqs.md`, `/gallery.md`. |
| `app/Http/Controllers/Public/MarkdownController.php` | New `page()` action renders those four trust pages into Markdown using the normal HTML views/controllers, so the `llms.txt` claim is now true. |
| `app/Http/Controllers/Public/SitemapController.php` | Removed `/trip-plan` from the sitemap (it is `noindex`). |
| `resources/views/public/layouts/app.blade.php` | Organization schema enriched: square 512×512 logo, `priceRange`, `currenciesAccepted`, `paymentAccepted`, `foundingDate`, `areaServed`, English-only `availableLanguage`, cleaned `sameAs`. AI widget is labelled **Twina Safari Concierge** when no OpenAI key is configured, instead of falsely claiming to be an AI assistant. |
| `app/Http/Controllers/Public/AiChatController.php` / `AIGenerator.php` | Fallback now returns a useful WhatsApp/email hand-off instead of a bare canned greeting; no `500` for a graceful hand-off. |
| `database/migrations/*2026_11_29*` | Three **conditional, non-destructive** data migrations: unique meta title for the 6-day family tour; clean Instagram URL and remove the two known-dead social profiles; unpublish the seeded demo testimonials. No rows are deleted and no table is dropped. |
| `database/seeders/TestimonialSeeder.php` | Demo testimonials are now seeded as unpublished and use `updateOrCreate` to avoid duplicates. |

## Required user actions (Admin / dashboards)

1. **Testimonials — important correction:** the homepage queries `Testimonial::published()`, which reads `is_published`, **not** `is_featured`. In Admin you must **Unpublish** the demo rows (Sarah Mitchell, Marco & Julia, Kim & Family). Setting only `is_featured = false` would not remove them. The migration above does this automatically on deploy, but verify after deployment that the homepage no longer shows “5.0 from 3 guest reviews”.
2. **OpenAI:** confirm `OPENAI_API_KEY` is present and billing is active, then clear config cache. If it is not configured, the widget intentionally says “Safari Concierge” and hands off to WhatsApp. Verify by asking two different questions — answers must differ.
3. **Cloudflare:** verify verified search/AI crawlers are not blocked. The spoofed UA test showed `GPTBot` 429 and `Googlebot`/`Bingbot` 403 from one test IP; that is not conclusive, but check WAF/rate-limit rules and allow verified bots. Purge cache after deploy.
4. **Search Console / Bing:** submit `sitemap.xml`; confirm the GSC verification meta tag is still valid; add Bing verification (`BingSiteAuth.xml`) and an IndexNow key.
5. **Social profiles:** the migration clears the dead YouTube and X links. Create real profiles first if you want them in `sameAs`, then re-add the clean URLs in Admin → Settings.

## Verification performed

- `php artisan test`: **209 passed / 209**, 1,568 assertions.
- `vendor/bin/pint --test`: passed.
- Migration smoke test on a copy of the DB: 3 new migrations ran `DONE`; duplicate title became `6-Day Tanzania Family Safari | Twina Safaris`; Instagram URL cleaned; YouTube/X cleared; all six seeded demo testimonials set to `published=0, featured=0`.

## Not yet done (P1/P2 — needs approval/content)

- Indexable category landing pages (8 briefs in `docs/seo/category-page-briefs.md`).
- 90-day content plan (`docs/seo/90-day-content-calendar.md`).
- Google Business Profile, TripAdvisor/SafariBookings/TourRadar/GetYourGuide/Viator listings, real review collection.
- Author/team credentials page, real localized URLs + hreflang, link building, AI prompt monitoring.

**Do not deploy without explicit permission. Do not push commits without explicit permission.**
