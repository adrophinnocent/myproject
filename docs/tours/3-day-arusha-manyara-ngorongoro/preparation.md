# 3 Days – Arusha, Lake Manyara & Ngorongoro — preparation dossier

**Status: DRAFT / NOT PUBLISHED.** No tour record, migration, page or price has been written to the production system. Nothing here is approved for customer view.

## 0. Source of truth and evidence limits

- The package data below comes from the **text supplied in the brief**. The referenced spreadsheet screenshot is not available as a file in this environment; if it exists, attach it so the day-column mapping can be re-checked cell by cell.
- No search-volume, Search Console impression, GA4, Keyword Planner or Trends figure in this document is verified. See Section 3 for source status.
- All keyword phrases below are **research candidates (unverified)**, not proven demand. Translations are linguistic candidates only; a translated phrase is not evidence of search demand.

## 1. Confirmed package information (from the supplied data)

Tour: **3 Days – Arusha, Lake Manyara & Ngorongoro**

Five accommodation and price options. Prices are reproduced **exactly** as supplied:

| Option | Displayed price | Day 0 | Day 1 | Day 2 | Day 3 |
|---|---|---|---|---|---|
| E1 | USD 1,185 | Charity Hotel | Charity Hotel, Arusha | Omega View Lodge | None |
| E2 | USD 1,283 | Summit Lodge | Summit Lodge | Olea Farm Lodge | None |
| E3 | USD 1,370 | Kibo Palace Hotel | Kibo Palace Hotel | Heart and Soul Lodge | None |
| E4 | USD 1,603 | Arusha Serena | Arusha Serena | Manyara Serena Safari Lodge | None |
| E5 | USD 1,925 | Gran Meliá Arusha | Gran Meliá Arusha | Manyara Best View Hotel | None |

Required interpretation rules:
- **Day 3 is `None` in all five options.** Do not add a night.
- The first two columns appear identical in several options, but **do not assume Day 0 and Day 1 are the same overnight arrangement** until the itinerary is confirmed. They may be two separate labels for one stay, or two different properties with similar names.
- Do not rename “Charity Hotel, Arusha” to “Charity Hotel” or shorten “Gran Meliá Arusha”. Preserve exact displayed names.
- Do not change prices, round them, add taxes, or display a “from” price that hides any of the five options.

## 2. Architecture audit — existing website systems

### 2.1 Tour model and the five-tier system already exist

- `tours.accommodation_options` is a real JSON column (`2026_11_21_000000_add_accommodation_options_to_tours_table.php:11-21`), cast to `array` on `Tour` (`app/Models/Tour.php:42,54`) and on `Booking` (`app/Models/Booking.php:61,84`).
- The exact JSON shape is an array of tier objects:
  `{"id":"acc_...","name":"...","price":1185,"hotels":{"day_0":"...","day_1":"...","day_2":"...","day_3":"None"},"image":"...","is_active":true,"is_default":true}`
- `database/seeders/ChristmasSafariTourSeeder.php:351-380` already seeds **five tiers** in this format, and the public page already renders a working tier selector (`resources/views/public/tours/show.blade.php:443-502,690-789`). `BookingController` validates the selected tier ID against trusted DB data and overrides the price (`app/Http/Controllers/Public/BookingController.php:188-192,209,293-314,595-612`).
- **Therefore no new price architecture is needed.** Create one `Tour` record and put the five exact options in `accommodation_options`. Use a `Tour`, not a `Safari`: the `Safari` model lacks `accommodation_options`, extras tier integration and `tour_translations`.

### 2.2 Public tour page

`app/Http\Controllers/Public/TourController.php:154-222` supplies `$tour`, `$relatedTours`, `$publishedFaqs`. `show.blade.php` renders: SEO/schema `:1-147`, breadcrumb/H1 `:187-259`, photo collage `:261-439`, Alpine tier state `:443-502`, quick specs `:503-631`, `tour_packages` cards `:633-689`, accommodation/pricing table `:690-789`, overview `:791-794`, highlights `:796-810`, itinerary `:830-1055`, inclusions/exclusions `:1057-1121`, what-to-bring/good-to-know `:1123-1175`, reviews `:1177-1298`, FAQs `:1300-1323`, booking card `:1326-1418`, brochure modal `:1455-1574`, mobile bar `:1576-1589`.
- The tier selector already updates all displayed prices and rewrites the booking URL with `?tier=<id>`.
- **Gaps:** `$relatedTours` is computed but never rendered; there is no public quote/proposal CTA; `short_description` is only used in meta/schema, not visibly.

### 2.3 Admin

- `routes/admin.php:195-214` resource `admin.tours.*`; `create.blade.php` has no accommodation tier UI; `edit.blade.php:408-503` has the tier repeater and `:1234-1246` a “Load 5-Tier Sample” helper. Translation tab `edit.blade.php:841-866` supports only `de,fr,es,it,zh,nl`, 3 fields, no Swahili.
- No duplicate-tour feature for `Tour` (only `TourPackage`/proposals). Create via admin + edit tiers, or via a one-off seeder/Tinker command.
- Tier identity must be stable (`acc_3day_1` … `acc_3day_5`), exactly one `is_default=true`, and all tiers must use the same `hotels` key set (`day_0` … `day_3`).

### 2.4 Booking and quotation

- Routes: `booking.create` `/tours/{slug}/book`, `booking.store`, `booking.confirmation/{token}`, `tours.inquiry` (POST, unused by UI), `custom-safari.create/store`, `trip-plan.index/store`, `proposal.show/pdf`, `tours.download-pdf`, `tours.brochure-lead`.
- Enquiry/brochure lead and WhatsApp already exist on the tour page; the brochure modal captures `language: en|sw`. Admin proposal creation accepts `?tour_id=<id>` but prefills the **single** `$tour->price`, not tiers.
- Draft visibility caveat: public show/sitemap/llms/.md exclude unpublished tours, but `BookingController` uses `withTrashed()` without `is_published`, so a known slug could still reach booking. Do not share the draft slug publicly.

### 2.5 SEO

- Canonical URL is derived automatically: `https://twinasafaris.com/tours/tour/<slug>.html`. `SeoHelper::canonicalUrl()` drops `?lang=`, `alternateUrls()` returns `[]` (no hreflang by design).
- Tour schema already emits Product + Offer (single price), TouristTrip, BreadcrumbList and conditional FAQPage (`show.blade.php:45-146`). `Offer` uses `$tour->price`, so the page can only show one “from” price unless we add `AggregateOffer`/multiple offers (new code, needs approval).
- Unpublished tour is excluded from `SitemapController`, `LlmsController` and Markdown endpoints; they will include it automatically on publish.

### 2.6 Translations

- `tour_translations` table has `tour_id`, `locale`, `title`, `short_description`, `description`, `itinerary`, `highlights`, `inclusions`, `exclusions`, `faqs` (`2026_06_08_213811_create_tour_translations_table.php:14-29`). Write API: `$tour->translations()->updateOrCreate(['locale'=>'sw'], [...])`.
- `supported_locales` is `en,de,fr,es,it,zh,nl` — **no `sw`**; `SetLocale` rejects `?lang=sw`; `lang/` has no `sw.json`. Swahili brochure language is supported only in the lead form and an email subject.
- A `sw` translation row can be **stored** but cannot surface publicly without a deliberate locale/URL/hreflang decision. Store it now as approved content; do not claim a live Swahili page until that is implemented.

### 2.7 Related content available for linking

- Destinations: `lake-manyara-national-park` (active, not featured), `ngorongoro` (active, featured), plus `serengeti`, `kilimanjaro`, `zanzibar`, `tarangire`.
- Published tours available for related links: `machame-route-kilimanjaro-trek`, `serengeto-wildlife-safari-experience`, `climb-africas-highest-peak`, `stone-town-cultural-tour`, `christmas-new-year-tanzania-safari-2026-2027`.
- Existing category slugs: `safari-tours`, `kilimanjaro-trekking`, `zanzibar-holidays`, `luxury-safaris`, `family-safaris`, `honeymoon-safaris`, `day-trips`, `group-tours`.

### 2.8 Implementation approach (no duplicate architecture)

1. Create **one unpublished `Tour`** with explicit slug `3-days-arusha-lake-manyara-ngorongoro`; set `price = 1185` (lowest tier, matching existing convention), `duration_days = 3`, leave `duration_nights` unset until the Day 0/Day 1 question is answered.
2. Store the five exact options in `accommodation_options` with stable IDs and `day_0`…`day_3` keys; `day_3 = "None"` everywhere.
3. Store EN + SW title/short description/description in `tour_translations` (`locale='sw'` for Swahili); itinerary, inclusions/exclusions and FAQs only after confirmation.
4. Use the existing admin edit tabs to complete content; do not add a new tour type, table or controller.
5. Optional shared-view work (needs separate approval): render `$relatedTours`, add a public quote CTA, show an `AggregateOffer` price range, and add a real Swahili public locale.
6. Publish only after all blocker answers are received; then sitemap/llms/.md/schema update automatically.

## 3. Keyword and search-opportunity research framework

### 3.1 Source status (checked 29 Nov 2026)

| Source | Status | Result |
|---|---|---|
| Google Search Console | **Meta verification tag exists** in `resources/views/public/layouts/app.blade.php`; no API credential, service account, exported report or locally stored impression data found. Admin “Google Search Console” setting is a meta-tag field only. | **No verified impressions available.** Request GSC read access or a 16-month Performance export. |
| Google Analytics 4 | GA4 ID `G-GEY4FQ1KJ2` present in admin settings/layout. `Admin\AnalyticsController` reads **local DB only** (bookings, leads, campaigns). No GA4 Data API credential or stored GA4 report found. | **No verified GA4 sessions/country data available.** Request GA4 read access or export. |
| Google Keyword Planner | `https://ads.google.com/aw/keywordplanner/home` → sign-in required. | No volume data. No purchase made. |
| Google Trends | `trends.google.com/trends/explore` → HTTP 429. | No relative-interest data. |
| Web search API | HTTP 402 on all queries. | No SERP data. |
| Bing web result | Returned irrelevant generic “3” results; quotes/operators ignored. | Discarded as irrelevant. |
| Competitor pages | Guessed URLs on SafariBookings / Expert Africa / TourRadar returned 404 / 404 / 410. | **No verified competitor content retrieved.** Need either accessible URLs or a permitted crawl. |
| Actual customer enquiries | Local DB `contacts`, `leads`, `custom_safari_inquiries` have **0** matches for Manyara, Ngorongoro or “3 day”. Production data not accessible from this environment. | No real query data available locally. |

**Conclusion:** there is currently **zero verified search volume, zero Search Console impressions, zero Trends interest and zero third-party estimate** to report. The framework below is a list of candidates to validate once access is granted. It must not be presented as market demand.

### 3.2 Export format to use when data arrives

For every keyword record, store these columns separately and never merge them:

`keyword | country | language | verified_volume_source+date | gsc_impressions+date | third_party_estimate_source+date | trends_relative_interest+date | unverified_candidate | intent_hypothesis | query_theme`

### 3.3 Preliminary keyword candidates — UNVERIFIED

All phrases in this section are **candidate keywords requiring validation**, not evidence of demand.

| Market | Language | Candidate phrases (unverified) | Intent hypothesis (unverified) |
|---|---|---|---|
| United States | English | `3 day Tanzania safari`; `3 days safari Arusha Lake Manyara Ngorongoro`; `short Tanzania safari`; `Lake Manyara Ngorongoro safari 3 days` | Commercial / itinerary research |
| United Kingdom | English | `3 day safari Tanzania`; `short safari Tanzania`; `Ngorongoro and Lake Manyara safari` | Commercial / comparison |
| Canada | English | `3 day Tanzania safari from Arusha`; `short safari Tanzania Canada travellers` | Commercial |
| Australia | English | `3 day Tanzania safari`; `Tanzania short safari Lake Manyara Ngorongoro` | Commercial |
| Germany | German | `3-Tage-Safari Tansania`; `Safari Lake Manyara Ngorongoro 3 Tage`; `Kurzsafari Tansania Arusha` *(translation candidates only — demand unverified)* | Commercial |
| France | French | `safari de 3 jours Tanzanie`; `safari Manyara Ngorongoro 3 jours`; `court safari Tanzanie Arusha` *(translation candidates only)* | Commercial |
| Italy | Italian | `safari di 3 giorni Tanzania`; `safari Manyara Ngorongoro 3 giorni` *(translation candidates only)* | Commercial |
| Spain | Spanish | `safari de 3 días Tanzania`; `safari Manyara Ngorongoro 3 días` *(translation candidates only)* | Commercial |
| Netherlands | Dutch | `3-daagse safari Tanzania`; `safari Lake Manyara Ngorongoro 3 dagen` *(translation candidates only)* | Commercial |
| Norway | Norwegian | `3-dagers safari Tanzania`; `kort safari Tanzania Arusha` *(translation candidates only)* | Commercial |
| Sweden | Swedish | `3-dagars safari Tanzania`; `kort safari Tanzania Arusha` *(translation candidates only)* | Commercial |
| Denmark | Danish | `3-dages safari Tanzania`; `kort safari Tanzania Arusha` *(translation candidates only)* | Commercial |
| Tanzania / East Africa | English + Kiswahili | `3 day safari Arusha`; `safari ya siku tatu Arusha`; `Manyara Ngorongoro safari` *(translation candidates only)* | Local/regional commercial |

### 3.4 Candidate question themes (unverified)

These are questions to validate in GSC/GA4/site search, **not** observed queries:

- Is three days enough for Lake Manyara and Ngorongoro?
- What is the route/order of parks over the three days?
- Are park fees included in the price?
- Which vehicle is used and is it private?
- What are the accommodation differences between the five options?
- Are prices per person, per couple or per group?
- Where does the safari start and end?
- What meals are included?
- Can we extend the trip to Serengeti or Zanzibar?

### 3.5 SEO assets — owner-supplied draft (keywords still unvalidated)

Applied to the local draft verbatim:

- **Title tag:** `3 Days Tanzania Safari: Lake Manyara & Ngorongoro Crater | From $1,185`
- **Meta description:** `Book a 3-day Tanzania safari from Arusha to Lake Manyara and Ngorongoro Crater. 5 accommodation options from $1,185 per person. Request a quote today.`
- **Slug:** `/3-days-lake-manyara-ngorongoro-safari` (the earlier local draft slug was renamed, not duplicated)

Owner-supplied keyword candidates — **all unverified, no volume or ranking data**:

- **Primary candidate:** `3 days Tanzania safari`
- **Secondary candidates:** `Lake Manyara and Ngorongoro safari`, `Ngorongoro Crater safari from Arusha`, `Arusha safari packages`
- **Long-tail / commercial candidates (to validate):** `3 day safari Arusha Lake Manyara Ngorongoro price`, `book 3 day Manyara Ngorongoro safari`, `Tanzania safari quote`, `short safari from Arusha`

Owner-supplied image-alt ideas — use only where the actual image matches: `Tree-climbing lion in Lake Manyara National Park`, `Wildlife in Ngorongoro Crater, Tanzania`, `Safari lodge near Lake Manyara`.

- **Structured data plan:** existing `TouristTrip` + single `Offer` uses `$tour->price` (lowest tier, $1,185). To expose all five prices requires a shared-view change to `AggregateOffer`/multiple `Offer` nodes — needs approval. `FAQPage` only after FAQs are confirmed; `BreadcrumbList`. No `aggregateRating` or `Review` — there are no verified reviews for this tour.

## 4. Draft content (safe portions only; not for publication)

### 4.1 Tour title and descriptions — OWNER-SUPPLIED, applied to local draft

- **Package title:** `3 Days Tanzania Safari: Arusha, Lake Manyara & Ngorongoro Crater`
- **Price display:** `From $1,185 per person (5 accommodation options)` — stored in `price_note` verbatim, deliberately without a `[PENDING]` marker because `price_note` is publicly rendered. The owner's pending note about group-size basis and season validity is recorded in Section 6.
- **Short description (EN):** "Experience two of Northern Tanzania's best wildlife areas in just 3 days. Visit Lake Manyara National Park, known for its tree-climbing lions, birdlife and groundwater forest, and Ngorongoro Crater, a UNESCO World Heritage Site with some of Africa's densest wildlife. Choose from 5 accommodation levels, from comfortable hotels to luxury stays."
- **Full description (EN):** The owner's two-paragraph version (Lake Manyara scenery and wildlife; Ngorongoro caldera and wildlife; select E1–E5; "Prices are quoted per person") is stored verbatim as HTML.
- **Short description (SW):** The first two sentences of the owner's Kiswahili summary are stored. The third sentence about pending items is admin-only and is not in any public field.
- **Full description (SW):** A faithful translation of the owner's English full description is stored in `tour_translations` (`locale='sw'`). It must be approved by the owner before publication; `sw` is not a supported public locale yet.

**Important conflict to resolve:** the copy says "per person" twice, while the owner also marked the group-size basis as `[PENDING]`. Confirm whether `$1,185` is based on 2 adults sharing, solo occupancy or another basis before publishing.

### 4.2 Accommodation comparison — applied

The five-option table in Section 1 is stored verbatim in `accommodation_options`, with stable IDs `acc_3day_1`…`acc_3day_5`, one default tier, and `day_3 = "None"` in every tier. The existing public tour page already renders a radio-card selector, updates all displayed prices and rewrites the booking URL with `?tier=<id>`. Required checks before release:
- All five options visible simultaneously with prices `USD 1,185` … `USD 1,925` unchanged.
- Day 0 / Day 1 / Day 2 / Day 3 columns labelled, with `None` shown for Day 3.
- Day 0 vs Day 1 arrangement must be explained once confirmed; do not publish a night-by-night plan that assumes they are the same stay.

### 4.3 Itinerary — PROPOSED ONLY, NOT STORED OR PUBLISHED

The owner supplied a **proposed structure** explicitly marked "[PENDING CONFIRMATION]":

| Day | Proposed structure (owner) | Status |
|---|---|---|
| Day 1 | Arusha to Lake Manyara National Park, game drive | Pending confirmation |
| Day 2 | Ngorongoro Crater game drive | Pending confirmation |
| Day 3 | Return to Arusha | Pending confirmation |

This is not stored in the `itinerary` field, because the owner said "Confirm it against your real operation." The Day 0 column from the sheet also remains unexplained. Required before storing an itinerary:

| Day | Stops | Activities | Overnight | Meals | Optional note |
|---|---|---|---|---|---|
| 0 / 1 | Confirm meaning of Day 0 | Confirm | Option-selected property | Confirm | — |
| Manyara | Confirm park order | Confirm | Option-selected Day 1/Day 2 property | Confirm | — |
| Ngorongoro | Confirm park order | Confirm | Option-selected property | Confirm | — |
| Final | Confirm end point | Confirm | None | Confirm | — |

### 4.4 Highlights — OWNER-SUPPLIED, applied

- Lake Manyara National Park: tree-climbing lions, rich birdlife and a groundwater forest.
- Ngorongoro Crater: a UNESCO World Heritage Site with some of Africa's densest wildlife.
- Five accommodation levels (E1–E5) with exact displayed prices for easy comparison.
- A compact Northern Circuit safari designed for travellers with limited time.

No awards, certifications, hotel partnerships, reviews or guide names are claimed.

### 4.5 Included / excluded — TEMPLATE ONLY (blocked)

Do not publish until confirmed. Required fields to supply:
- Included: vehicle type, guide, park fees, meals, transfers, accommodation basis, drinking water, etc.
- Excluded: international/domestic flights, tips, personal expenses, insurance, visa, optional activities, etc.
- Price basis: per person / per couple / per group.

### 4.6 Frequently asked questions — DRAFT (answers must be confirmed)

| Question (candidate) | Draft answer status |
|---|---|
| How long is the safari? | Safe: three days, as supplied. |
| Which places are included? | Safe: Arusha, Lake Manyara, Ngorongoro. Exact park order pending confirmation. |
| What are the five accommodation options? | Safe: see comparison table; exact names/prices preserved. |
| Are the prices per person, per couple or per group? | **Blocked — owner confirmation required.** |
| Is the safari vehicle included and which vehicle? | **Blocked — owner confirmation required.** |
| What meals and park fees are included? | **Blocked — owner confirmation required.** |
| What is the Day 0 / Day 1 accommodation arrangement? | **Blocked — owner confirmation required.** |
| How do I request a quote or book? | Will reuse existing Twina enquiry/quote flow; exact link to be inserted after architecture audit. |

### 4.7 Internal links and related content

Verified URLs available from the audit (no invented URLs):

- `/destinations/lake-manyara-national-park` (active destination, not featured)
- `/destinations/ngorongoro` (active, featured)
- `/tours/tour/christmas-new-year-tanzania-safari-2026-2027.html` (published 3-day safari with five tiers)
- `/tours/tour/serengeto-wildlife-safari-experience.html` (published safari)
- `/tours` (listing), `/custom-safari` (tailor-made request), `/booking/policies`, `/faqs`, `/contact`

The existing show page computes `$relatedTours` but does not render it. Adding a related-tours block is a shared-view change requiring separate approval.

## 5. Measurement plan (after publication)

Track separately in a monthly sheet:
- GSC: impressions, clicks, CTR, average position, target-country split, query set for this URL.
- GA4: sessions, country, engagement, WhatsApp clicks, quote requests, enquiry submissions, bookings.
- Internal DB: leads, `TripPlan`/`Proposal` references, booking conversion, revenue per tour.
- Cadence: weekly for first 8 weeks, then monthly. Improve content using actual query/enquiry data, not guesses.
- Do not claim rankings or traffic improvements before data exists.

## 6. Missing information requiring owner confirmation

1. Are prices per person, per couple or per group?
2. Is the safari vehicle included, and which vehicle is used?
3. Exact day-by-day activities and park sequence (Day 0–Day 3).
4. Meals, park fees, transfers, inclusions and exclusions.
5. Are the listed accommodation names and arrangements confirmed, and is Day 0 the same overnight as Day 1?
6. Where exactly does the tour start and end, and on which day?
7. Provide GSC read access or Performance export, and GA4 read access or export.
8. Provide any genuine customer enquiries/queries for this route, if available.
9. Confirm who writes/approves the Kiswahili copy (no machine fallback).
10. Supply images with usage rights and accurate alt text.

## 7. Costs and approvals

- No paid API, subscription or research service has been purchased.
- No search API credits used; the HTTP 402 was not bypassed.
- **Unavoidable costs so far: none.**
- Optional future costs requiring your written approval: paid SEO data tool (Ahrefs/Semrush), additional PDF renderer/hosting if DomPDF cannot match the brochure design, or human translation services.

## 8. What has been completed

- Architecture audit completed.
- Exact five-option price/accommodation data captured without alteration and stored in a local unpublished draft (Section 10).
- Source/evidence status documented; no invented volumes or impressions.
- Unverified keyword framework for 12 priority markets plus East Africa, with language independence noted.
- Draft EN/SW titles, descriptions, accommodation grid, itinerary template, highlights, FAQ scaffold, structured-data plan and measurement plan.
- Clear blocker list and zero production changes.

## 9. What is NOT completed

- No production tour record, Blade page, price field or sitemap/llms entry created.
- No itinerary activities, inclusions or price basis invented.
- No keyword validated; no market volume or impression figure reported.
- No GSC/GA4/Keyword Planner/Trends data obtained.
- No competitor content verified.
- Nothing published.

## 10. Draft implementation completed locally (not deployed)

- Created `database/seeders/ThreeDayArushaManyaraNgorongoroTourSeeder.php`.
- Ran it on the **local development SQLite database only**: one unpublished `Tour` (id 7, `is_published=0`) was created; no existing tour was overwritten.
- After the owner supplied admin-ready content on 30 Nov 2026, the same draft was updated (not duplicated) to slug `3-days-lake-manyara-ngorongoro-safari` with the supplied title, short/full descriptions, highlights, SEO title, meta description and price display string.
- Verified the five exact tiers are stored in `accommodation_options` with prices `1185, 1283, 1370, 1603, 1925`, stable IDs `acc_3day_1`…`acc_3day_5`, `day_0`…`day_3` keys and `day_3 = "None"` in every option. Hotel names are verbatim.
- Verified **no `[PENDING]` string is present in any public-facing field** (`title`, `short_description`, `description`, `meta_title`, `meta_description`, `price_note`, `highlights`). Pending items live only in this dossier.
- Stored owner-derived Swahili title/short description/full description in `tour_translations` (`locale='sw'`); the owner's admin-only pending sentence was excluded. It cannot surface publicly until a real Swahili locale/URL is approved.
- The seeder is idempotent (looks up either slug) and is **uncommitted**. It has not been run on production and must not be deployed until the confirmation questions are answered.

## 11. Missing items — request to owner (30 Nov 2026)

These are the exact blockers. None has been guessed or filled with generic text.

| # | Missing item | Why it blocks | Where it is held now |
|---:|---|---|---|
| 1 | **ANSWERED (30 Nov):** price is per adult, from US$1,185 (E1). No group-size discount rule is assumed. | Applied to `price_note`, description, meta description and Swahili fields. | §12 |
| 2 | Still needed: rate validity / season validity dates for quotations | The best viewing season (June–October) is confirmed, but rate-card validity dates are not. | §12 |
| 3 | Meaning of "Day 0" and whether Day 0 and Day 1 are the same overnight | Cannot build a truthful night-by-night table or itinerary | Dossier §1, §4.3 |
| 4 | Exact day-by-day activities and park sequence | Proposed Day 1/2/3 structure is explicitly pending; no itinerary stored | Dossier §4.3 |
| 5 | Inclusions and exclusions, item by item (park/conservation fees, meals, water, guide, transfers, taxes; excluded flights, tips, insurance, visa, optional activities) | Section must stay hidden until each item is confirmed | Dossier §4.5 |
| 6 | **Partly answered:** 4x4 safari vehicle and licensed guide confirmed. Private/shared and maximum passengers still pending. | Applied to inclusions; capacity not assumed. | §12 |
| 7 | Meals per day (B/L/D) | Required for itinerary cards and meal summary | Dossier §4.3 |
| 8 | Exact start and end point of the safari and on which day | Required for transfers, itinerary and FAQs | Dossier §4.3 |
| 9 | Confirmation of accommodation names/arrangements as actually bookable | We must not claim hotel partnerships or availability | Dossier §1 |
| 10 | Owner approval of the Swahili wording | No English fallback is allowed; a human owner must approve | `tour_translations`, dossier §4.1 |
| 11 | Images with usage rights + accurate alt text | Alt-text ideas supplied, but images are not present | Dossier §3.5 |
| 12 | GSC read access/export and GA4 access/export; any real enquiries for this route | All keyword figures are currently unverified | Dossier §3.1 |
| 13 | Approval for optional shared-view changes: related-tours block, public quote CTA, `AggregateOffer` price range, real `sw` locale/hreflang | These modify templates used by other tours | Dossier §2.8 |

**Nothing is published until the remaining unanswered items are resolved.** Items 11–13 can be prepared in parallel once you approve the shared-view changes.

## 12. Question 1 — ANSWERED and applied (30 Nov 2026)

Owner confirmation applied to the local unpublished draft:

- **Duration:** 3 Days / 2 Nights, departing from Arusha. `duration_days=3`, `duration_nights=2`.
- **Price basis:** per adult. Starting price **US$1,185 per adult (Option E1)**. The other four option prices remain exactly `1,283 / 1,370 / 1,603 / 1,925`. No group-size discount or extra pricing rule assumed.
- **Inclusions confirmed and stored:** national park fees (Lake Manyara and Ngorongoro), licensed safari guide, 4x4 safari vehicle with fuel, meals, drinking water, accommodation per selected option (E1–E5), airport transfers and pick-up/drop-off in Arusha, VAT.
- **Season:** best wildlife viewing is generally June to October (dry season). Stored as `seasonal_tag` and in Good-to-know in both languages. This is a general statement, not a wildlife guarantee.
- The shared tour page now shows **"per adult"** for this package only. The hard-coded "Price based on Private Double Room" label remains suppressed because night allocation is still pending.
- **Still not confirmed under Q1:** itinerary and park sequence remain blocked. Meal arrangements, vehicle capacity and the meaning of Day 0 were answered in Section 13 and are now stored.

## 13. Further owner answers — applied (30 Nov 2026)

### Applied to the draft

- **Vehicle:** private 4×4 Toyota Land Cruiser safari with pop-up roof; up to 6 passengers plus 1 professional driver-guide; exclusively for the group, not shared. "Guaranteed window seats for all 6 passengers, subject to vehicle configuration" stored verbatim in Good-to-know and the vehicle FAQ.
- **Day 0:** confirmed as the **Arrival Day** — arrival in Arusha before the safari, no safari that day, hotel rest, safari starts the following morning. Customer-facing label is now **"Arrival Day"** for this package; "Day 0" is no longer printed on this package. The internal JSON key `day_0` is unchanged because the existing booking/UI schema uses it.
- **Meals:** Day 1 lunch + dinner; Day 2 breakfast + lunch + dinner; Day 3 breakfast + lunch. Subject to confirmed accommodation/safari arrangements; special dietary requirements in advance. Stored in description, inclusions and FAQs (EN + SW).
- **Exclusions:** international flights, visa fees, travel insurance, personal expenses, alcoholic/premium beverages, tips and gratuities, optional activities, and any service not listed under inclusions. Stored in `exclusions` (EN + SW).
- **At-a-glance facts:** start Arusha City or Moshi Town; airports JRO or ARK; end Arusha, Moshi, JRO or ARK; optional pre-safari overnight in Arusha; Night 1 near Lake Manyara; Night 2 in Karatu / Ngorongoro highlands; wildlife list; best for first-time visitors, families, couples, photographers, wildlife lovers and short safari holidays. Stored in Good-to-know (EN) and FAQs.
- **Rate validity:** 1 December 2026 – 31 December 2027, subject to availability and change due to park fees, accommodation, taxes or suppliers. Stored in `price_note`, Good-to-know, description and FAQs.
- **Price range schema:** authorized and implemented as an **opt-in `AggregateOffer`** for this package only: `lowPrice=1185`, `highPrice=1925`, `offerCount=5`, `priceCurrency=USD`, visible range in `price_note`. Other tours keep a single `Offer`.
- **GSC/GA4:** ownership authorization received in principle, but **no credentials, service account or property access is available in this environment**; nothing was accessed. No password sharing or ownership transfer performed.
- **Images:** instruction to use only original/licensed images with records noted; no images supplied yet.

### Conflicts that need owner resolution before publication

1. **Arusha National Park** appears in the new "Safari Name" and "Main Attractions", but the confirmed park-fee inclusion covers only Lake Manyara and Ngorongoro, and the original five-option package/title did not include Arusha National Park. I did **not** add it to the title, highlights or inclusions. Confirm whether it is genuinely part of this 3-day/2-night route, with fees and a day-by-day slot.
2. **Night 2 location** is described as Karatu or Ngorongoro highlands, while Option E4 lists **Manyara Serena Safari Lodge** (near Lake Manyara). Confirm final property/area per option; current text says "or similar" and "properties confirmed before booking".
3. **Accommodation name casing** in the latest message differs from the original sheet (e.g. "Omega view Lodge", "Gran melia Arusha", "Heart and soul, Lodge"). I kept the **original sheet spellings** as the stated source of truth. Confirm if the new casing should replace them.
4. **"Guaranteed window seats … subject to vehicle configuration"** is contradictory as written; stored verbatim as supplied. Suggest resolving the wording before publication.
5. **"Arrival Day" label** was applied to this package only. Confirm if Twina wants it changed globally on all tours that have a `day_0` key.

### Tests after this batch

- New test `tests/Feature/TourPriceRangeAndArrivalDayTest.php` passes (2 tests, 13 assertions): opted-in tour emits `AggregateOffer` with the real range, shows "Arrival Day"/"per adult", and a non-opted-in tour keeps the single `Offer` and legacy label.

## 14. Owner decisions — all five applied (30 Nov 2026)

1. **Arusha National Park:** not included in route, title, highlights or inclusions. Database verification confirms the string "Arusha National Park" is absent from all draft fields. "Arusha" remains the city/arrival area only.
2. **Option E4:** the original source-sheet selection is preserved — Arusha Serena / Arusha Serena / Manyara Serena Safari Lodge / None. Generic Karatu and Ngorongoro-highlands wording was removed from Good-to-know and the hotel FAQ; verification confirms "Karatu" and "Ngorongoro highlands" are absent from all draft fields.
3. **Accommodation names:** original source-sheet spellings retained (including "Gran Meliá Arusha", "Omega View Lodge", "Heart and Soul Lodge", "Manyara Best View Hotel"). Newer casing variants were not adopted.
4. **Window seats:** the contradictory guarantee was replaced in EN and SW with "Window seats are subject to vehicle configuration and availability. Seating arrangements will be confirmed before departure." Verification confirms "guaranteed window seats" / "guaranteed for all 6" are absent.
5. **Arrival Day:** remains package-specific via `tour_enhancements_slugs`; no global change to other tours.

Re-seeded and re-verified. Full suite still passes (218/218, 1,610 assertions); Pint on changed files passes. Draft remains unpublished; no production write, commit or push.

### Still outstanding

Exact itinerary and park sequence; human Swahili approval; images with usage rights; actual GSC/GA4 access; confirmation that all accommodation arrangements are bookable. The package stays unpublished until these are verified.
