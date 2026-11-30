# Developer report — 3 Days: Arusha, Lake Manyara & Ngorongoro

Date: 30 Nov 2026 · Status: **draft / staging only**. Nothing published, no production writes, no commit, no push.

## 1. Architecture audit — finished

Findings that matter for this package:

- **`tours.accommodation_options` is the correct existing mechanism.** It is a JSON array of tier objects (`id`, `name`, `price`, `hotels.day_0`…`day_3`, `image`, `is_active`, `is_default`). `ChristmasSafariTourSeeder` already seeds five tiers; `public/tours/show.blade.php:690-789` renders the comparison table; `BookingController` validates `?tier=<id>` against trusted DB data and uses that tier's price. No new price table is needed.
- **Use a `Tour`, not a `Safari`.** `Safari` lacks `accommodation_options`, extras tier integration and `tour_translations`.
- **One draft record only.** Local draft id 7, unpublished, slug `3-days-lake-manyara-ngorongoro-safari`. The earlier draft slug was renamed, not duplicated. No existing tour overwritten.
- **Confirmed inclusions are stored** as an array of strings on `tours.inclusions` and in the `sw` translation row. Exclusions are deliberately empty because they are pending. No itinerary is stored.
- **Shared tour page has two hard-coded labels** that conflict with the pending price basis: `show.blade.php:1333` "per person" and `:1338` "Price based on Private Double Room". I suppressed both **for this package only** via an opt-in setting; all other tours keep the original labels.
- **Related tours + quotation CTA** are prepared as a new partial (`public/tours/partials/related-and-quote.blade.php`) using existing routes `/custom-safari`, `/trip-plan` and WhatsApp. The include in `show.blade.php` is guarded by the same opt-in setting, so no other tour changes visually.
- **Translations**: `tour_translations` can store `sw`, but `sw` is not a supported public locale (`config/app.php`, `SetLocale`, `lang/`). Swahili content is stored but cannot appear on the live site without a separate decision.
- **Draft visibility**: unpublished tours are excluded from `/tours`, sitemap, `llms.txt` and `.md` endpoints. Note that `BookingController` uses `withTrashed()` without an `is_published` check, so the draft slug should not be shared publicly.

## 2. Confirmed data applied

- Exact five prices: `$1,185 / $1,283 / $1,370 / $1,603 / $1,925` — unchanged.
- Exact accommodation names in E1–E5, `day_3 = "None"` in every tier.
- Confirmed inclusions: park fees (Lake Manyara and Ngorongoro), vehicle and driver-guide, fuel, meals, drinking water, accommodation per selected option, pick-up/drop-off in Arusha, VAT.
- Neutralised all "per person" wording from public fields because the price basis was marked pending again. Verified: no `per person` and no `PENDING` string in any public field.
- English and Swahili title, short description, full description, inclusions and highlights stored. Owner's admin-only pending sentence excluded from public fields.

## 3. SEO research framework — no new verified data

No paid tool or API credit used. Status unchanged from 29 Nov 2026:

| Source | Status |
|---|---|
| GSC | Verification meta tag present; no API credential or export available → no verified impressions |
| GA4 | ID present; admin dashboard reads local DB only → no verified country/session data |
| Keyword Planner | Sign-in required |
| Google Trends | HTTP 429 |
| Web search API | HTTP 402 |
| Competitor pages | Guessed URLs 404/410 → no verified competitor content |
| Customer enquiries | 0 matches locally for Manyara/Ngorongoro/3 day |

All keywords remain **research candidates**, not validated opportunities. No volume, impression, estimate or Trends figure has been invented.

## 4. English / Kiswahili check

- Structural check passed: Swahili fields exist for title, short description, full description, inclusions; no English fallback inserted; no `[PENDING]` text in public fields.
- **A human Swahili speaker review is still required.** I cannot certify the Swahili wording. This remains a blocker before publication.

## 5. Price-range schema — AUTHORIZED and implemented (opt-in)

Owner authorized review and improvement of the price-range schema. Implemented as an **opt-in `AggregateOffer` for this package only**: `lowPrice=1185`, `highPrice=1925`, `priceCurrency=USD`, `offerCount=5`, `priceValidUntil=2027-12-31`. The visible comparison table and `price_note` show the same range. Other tours keep the original single `Offer`.

Impact in plain terms: this can help Google understand that five genuine prices exist and may make a price range eligible in search results, but it **does not improve rankings by itself** and cannot be guaranteed. Canonical URLs and existing schema nodes are preserved. Automated tests verify both the opted-in and non-opted-in paths.

**Note:** `AggregateOffer` is emitted from the real tier prices in the database. If tiers change, the schema changes with them; no fake discount or artificial range is introduced.

## 6. Tests and issues

- New test `tests/Feature/TourPriceRangeAndArrivalDayTest.php`: **2 passed / 2**, 13 assertions.
- Full suite after this batch: **218 passed / 218**, 1,610 assertions.
- Pint on files I changed: **passed**.
- Full repo Pint: **fails on 10 files I did not touch** (`BrochureLeadController`, `BookingController`, `InquiryController`, `TripPlanController`, `BrochureDeliveryMail`, `BrochureLead`, `BrochureLeadDownload`, migration `2026_11_30_000000_create_brochure_leads_tables.php`, `routes/admin.php`, `BrochureLeadManagementTest`). These come from incoming commit `f9b914f` (brochure lead system). I did not modify them and recommend they be fixed in that workstream.
- Note: commit `f9b914f` appeared in the local branch during this work. It is not mine; my changes remain uncommitted.

## 7. Still blocking publication

**Q1 answered and applied:** 3 days / 2 nights from Arusha; from US$1,185 per adult (E1); no group discounts assumed; confirmed inclusions stored; June–October noted as the general best viewing season.

**Further answers applied:** vehicle details; Arrival Day replaces Day 0 on this package; meal plan; exclusions; rate validity 1 Dec 2026 – 31 Dec 2027; at-a-glance start/end/airport/night facts; price-range schema authorized and implemented.

**Still blocking:** exact itinerary and park sequence; the Arusha National Park conflict (named in the new "Safari Name" but not in confirmed park fees or original package); Night 2 vs E4 hotel area conflict; accommodation name casing; human Swahili approval; images with rights; actual GSC/GA4 access (authorization received, credentials not available here).

## 8. Costs

No paid service, subscription, API credit or purchase made. **No unavoidable cost so far.** Optional future costs requiring approval: paid SEO data tool, human translation review, or a different PDF renderer if DomPDF cannot match the brochure design.

## 9. Git state

Modified: `resources/views/public/tours/show.blade.php` (guarded include + label suppression).
Untracked: `database/seeders/ThreeDayArushaManyaraNgorongoroTourSeeder.php`, `resources/views/public/tours/partials/related-and-quote.blade.php`, `docs/tours/...`.
**No commit, no push, no production write.**
