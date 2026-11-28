# Multilingual Content Roadmap (T-14)

_Status: **BLOCKED on translated content** — UI strings only are translated today._

## Current, verified state

- `config/app.php` advertises 7 interface locales: `en, de, fr, es, it, zh, nl`.
- `lang/{locale}.json` provide **UI strings only**. `tour_translations` and `translations` tables are empty, so every tour, itinerary, FAQ and meta tag is still English on every locale.
- `SeoHelper::alternateUrls()` intentionally returns `[]`; no `hreflang` tags and no locale-prefixed indexable URLs are emitted. **Do not add them yet** — they would advertise non-existent translations.
- The language switcher now carries an honest note: "Interface language - tour content in English".

## Rule for go-live

A language may be advertised as "complete" only when **all** of the following are true for that locale:

1. Every published tour's `title`, `short_description`, `description`, `itinerary`, `highlights`, `inclusions`, `exclusions`, `faqs` exists in `tour_translations`.
2. Every published blog post's `title`, `excerpt`, `body` exists in `translations` (polymorphic rows, `field` = column name).
3. Every destination's `name`, `description`, facts and FAQ content exist in `translations`.
4. `meta_title`, `meta_description` and `meta_keywords` are translated per page (not padded English text).
5. Native-speaker review passed, and a stable locale URL returns HTTP 200 with translated content.

Until then: keep the UI-only label, no hreflang, no locale URLs in `sitemap.xml`.

## Implementation plan

### Phase 1 — Content model & admin authoring
- Add a locale tab to Admin → Tours/Destinations/Blog using the existing `TourTranslation` hasMany relation and the `Translation` morph relation.
- Add a "completion %" column per locale, computed from the fields listed in the rule above. Only locales at 100% are eligible for release.
- Never machine-translate itinerary or safety-related text without human review.

### Phase 2 — Translate content (per locale, one locale at a time)
Priority order by likely demand: `de`, `fr`, `es`, `it`, `zh`, `nl`.
- Native-speaker translator produces the fields above.
- Import via an idempotent seeder keyed by `(tour_id, locale)` / `(translatable_type, translatable_id, locale, field)`.
- QA: compare rendered pages at `?lang=<locale>` against the English source for missing/fallback strings.

### Phase 3 — Indexable locale URLs (only after Phase 2)
- Introduce locale-prefixed routes (e.g. `/de/tours/...`) with self-referencing canonicals.
- Emit reciprocal `hreflang` + `x-default` **only** for locales that pass the rule; never for partial ones.
- Add those URLs to `SitemapController` with correct `lastmod`.
- Update `SeoHelper::alternateUrls()` and add tests that every advertised alternate returns 200 and translated `<html lang>`.

## Acceptance tests to add before launch

- For each advertised locale: no English fallback on title, description, itinerary, FAQ and meta tags.
- Every `hreflang` URL returns 200; no `hreflang` points at a `?lang=` or `/lang/` session URL.
- Sitemap contains only canonical locale URLs that return 200.
- Locale with <100% completion is absent from hreflang and sitemap.

## Current status

| Item | Status |
|---|---|
| UI string catalogues (7) | Completed |
| Honest "interface language" label | Completed |
| No fake hreflang | Completed (verified by `SeoUrlTest`) |
| Translated tours/itineraries/FAQs/SEO | **Blocked** — requires native-speaker content |
| Locale URLs + reciprocal hreflang | **Blocked** — depends on the above |
