# Package-Driven Brochure & Itinerary Generator — developer response

Prepared from an audit of the current `C:\backup\myproject` Laravel codebase and the supplied brief. Statuses use the brief's vocabulary: **Exists**, **Different**, **Missing**.

## 1. Completed audit (Section 10)

Statuses: **Exists** = already meets the requirement; **Different** = a partial/nearby implementation exists but must be changed or extended; **Missing** = nothing usable exists. Estimates are developer-days to meet the brief.

| # | Capability | Status | Table / field / file | Est. |
|---:|---|---|---|---:|
| 1 | Package with any number of days, each with its own text | **Exists** | `package_itinerary_days` (`tour_package_id`, `day_number`, `title`, `description`, `sort_order`) from `2026_10_10_000000_create_universal_package_and_accommodation_system.php`; model `app/Models/PackageItineraryDay.php`. Also `tours.itinerary` / `safaris.itinerary` JSON. Caveat: legacy `packages.duration` is free text. | 1 |
| 2 | Bilingual text (EN and SW) on every customer-facing field | **Different** | `translations`, `tour_translations`, `app/Traits/Translatable.php`; supported locales in `config/app.php` are `en,de,fr,es,it,zh,nl` — **no `sw`**. `lang/` has no `sw.json`. | 6 |
| 3 | Stops with coordinates and types | **Different** | No `stops` table. Nearest: `tours.latitude`, `longitude`, `location_name`, `map_location`; `pickup_locations` JSON with `name/lat/lng`. No stop type or per-itinerary stop entity. | 3 |
| 4 | Transport legs (road, flight, boat) with distance | **Different** | Only descriptive strings: `tours.transport_type`, `transport_included`, `proposals.transport_type`; free-text `Proposal::getRouteChainAttribute()`. No legs table, distance, duration or mode enum. | 4 |
| 5 | Accommodation library assigned per night | **Exists** | `accommodations`, `room_types`, `package_itinerary_days.accommodation_id`, `accommodation_notes`, `package_room_options`; admin CRUD in `AccommodationController`, `RoomTypeController`, `TourPackageAdminController`. | 1 |
| 6 | Meal flags per day | **Different** | `package_itinerary_days.meals` is a nullable string (`'Breakfast, Lunch, Dinner'`); same in `ChristmasSafariTourSeeder.php` and `tours/show.blade.php`. No boolean B/L/D flags. | 1 |
| 7 | Rate card by season, group size, child, single supplement | **Different** | `tours.seasonal_pricing` JSON, `child_price`, `group_discount`, `group_size_min/max`; `tour_packages.adult_price/child_price/single_supplement/deposit_percentage`; `Tour::getCurrentPriceAttribute()` matches season by month. No unified rate-card table or group-size band pricing. | 4 |
| 8 | Add-on catalogue attached to packages | **Different** | `tours.extras` / `safaris.extras` JSON, `bookings.selected_extras`, `extras_total`; admin editor in `Admin\TourController`. No add-on catalogue and no extras on `tour_packages`. | 3 |
| 9 | Departures with status (Available / Limited / Full) | **Different** | `tours.available_slots`, `start_date`, `end_date`, `availability_dates`, `availability_notes`, `limited_offer`. No `departures` table or three-state status. | 3 |
| 10 | Policy set (deposit %, balance days, cancellation tiers) with override | **Different** | Deposit constants `Booking::DEPOSIT_PERCENTAGE=30`, `BALANCE_DUE_DAYS_BEFORE_DEPARTURE=65`; `Setting::get('deposit_percentage')`, `tours.deposit_percent`, `tour_packages.deposit_percentage`; `proposals.deposit_percentage/balance_due_date/cancellation_policy/refund_policy`. Cancellation tiers are **hard-coded HTML** in `booking/policies.blade.php:68-82` and `terms.blade.php:32`. No policy/tier tables. | 4 |
| 11 | Automatic payment schedule and reminders | **Different** | Data fields exist (`bookings.balance_amount`, `balance_due_date`, `deposit_required/paid`); unused `app/Mail/TourReminder.php`; `routes/console.php` has no scheduler. The policy page falsely claims reminders are automatic. | 5 |
| 12 | Automatic refund calculation | **Missing** | No calculation anywhere. Only `booking_payments.status = refunded` label and prose in `proposals.refund_policy`; admin refuses to cancel fully paid bookings but never computes a refund. | 3 |
| 13 | Review module with consent and sub-ratings | **Different** | `reviews` table (`rating`, `title`, `content`, `name`, `country`, `is_approved`, `is_featured`), `Review` model, public submission forces `is_approved=false`. **No consent field, no sub-ratings, no verified-booking link.** Both `reviews` and `testimonials` seeders contain fabricated demo content. | 3 |
| 14 | FAQ and Good-to-know content editable by staff | **Different** | `faqs` table + admin CRUD + `tour_id/destination_id/category_id` scoping. “Good to know” is only `tours.good_to_know`/`safaris.good_to_know` JSON plus per-tour `faqs` JSON; no standalone entity, no bilingual editor. | 2 |
| 15 | Two offices (Arusha and Moshi) with address and hours | **Missing** | No `offices` table, no `hours` field. One location hard-coded as `Moshi, Kilimanjaro` in `contact.blade.php:128,196`, footer, email layout; `Arusha` appears only as trip fallback. No opening hours anywhere. | 2 |
| 16 | 24-hour emergency number stored as company data | **Missing** | No emergency setting. `contact.blade.php` shows an “Emergency Line” badge but reuses `site_phone`. `SettingSeeder.php` has `site_phone`, `site_whatsapp` only. | 0.5 |
| 17 | Quote and booking reference generator, quote validity | **Exists** | `Proposal::generateNextReferenceCode()` → `TW-YYYY-NNNN`; `full_reference` appends `-V<n>`; `proposals.valid_until` enforced in `Public\ProposalController.php:61-63`; `Booking::generateNextReferenceCode()` → `TWN-YYYY-XXXXXX`. No class literally named `Quote` — `Proposal` is the quote equivalent. | 1 |
| 18 | Guest details, insurance upload and verification | **Different** | Guest name/email/phone/nationality exist on `bookings` and `proposals`. No passport/insurance upload column, no verification workflow; insurance only appears as policy prose. | 4 |
| 19 | PDF generation per quote, stored with version and timestamp | **Different** | `barryvdh/laravel-dompdf ^3.1` + `app/Services/PdfService.php`; proposal PDF streams as `Safari-Proposal-<full_reference>-<client>.pdf`. PDFs are **never persisted** (temp files deleted); no `pdf_path`/`generated_at` column. Version exists on `proposals.version`, not on a stored document. | 3 |
| 20 | WhatsApp deep link and QR with the quote reference pre-filled | **Different** | `Proposal::getWhatsappMessageUrlAttribute()` → `api.whatsapp.com/send?...` but the message contains the **URL, not the reference**; `wa.me` links elsewhere, one includes `booking_reference`. **No QR library or generator at all.** | 2 |
| 21 | Package builder with preview, publish and version history | **Different** | `Admin\TourPackageAdminController` CRUD + `is_active` labelled “Publish Package Immediately”; no preview. `duplicate()` is a plain clone; no version/revision/rollback for packages. Versioning exists only for `proposals` and `custom_safari_inquiries`. | 5 |
| 22 | Current multi-language implementation | **Different** | Supported locales `en,de,fr,es,it,zh,nl` (no `sw`); session-only `/lang/{locale}` and `?lang=`; canonical stays English; hreflang intentionally absent; `SeoHelper::alternateUrls()` returns `[]`; `Translatable` returns English whenever a translation is missing; proposal PDF never calls `translate()`. | 5 |

### Cross-cutting audit findings

- **PDF engine already present:** `barryvdh/laravel-dompdf ^3.1` (`composer.json:10`), `dompdf/dompdf v3.1.5`. No WeasyPrint, mPDF, Snappy or Browsershot. DomPDF is acceptable only if it reproduces the supplied design with embedded fonts and a deterministic vector base map; this must be proven early.
- **Closest structured scaffolding:** `tour_packages`, `package_itinerary_days`, `accommodations`, `room_types` already model per-day package itineraries with accommodation. `proposals` / `proposal_templates` add per-day `route`, `meal_plan`, `activities`, pricing and versioning. These should be evolved, not rebuilt.
- **Free-text itinerary is not a source of truth:** `itinerary` JSON contains only `title`, `description`, a comma-separated `meals` string and prose `activities`; no stops, coordinates, leg types or distances.
- **Fake reviews exist in two modules:** `TestimonialSeeder` and `ReviewSeeder` contain fabricated 5-star rows. Testimonials were unpublished in the P0 work; reviews default to `is_approved=false`. Neither has consent or sub-ratings.
- **No offices, hours or emergency number:** only one hard-coded Moshi location and a generic `settings` key/value map.
- **Quote validity already exists via `Proposal`**, so the new Quote entity can wrap or replace it rather than start from zero.
- **No QR generator** and no package version history; both are net-new.
- **Policy page currently claims automatic reminders that do not exist** — this is a correctness issue independent of the new generator.

## 2. Questions for Twina and conflicts with the current system

### Business decisions needed before implementation can be finalised (from Section 13)

1. **Package list and real data** — which packages load first, with days, stops, lodges, meals and rate rows? The brief says Serengeti & Ngorongoro is the seed fixture; we need its exact lodge names and per-day text in both languages.
2. **Prices, seasons and group-size brackets** — real rate cards, child rates, single supplements, extra-day rates, validity dates, and the USD→TZS display rate source/frequency.
3. **Accommodation/suppliers** — real property names, areas, categories, board basis and photos.
4. **Emergency 24-hour number** — not currently stored as company data.
5. **Two offices** — physical address, phone and opening hours for both Arusha and Moshi.
6. **Second date-change fee** — policy value required.
7. **Final cancellation tiers** — must cover every day count from 0 upward, including the currently undefined day 14.
8. **Two FAQ statements** — confirm/deny: (a) safety for women travelling alone or in pairs, (b) luggage storage in Arusha. We will not publish unverified claims.
9. **Genuine reviews with written permission** — the current testimonial seed data is demo copy (Sarah Mitchell, Marco & Julia, Kim & Family). It was unpublished in the P0 work but must be replaced only by real, consented Twina guest reviews with consent flags and approval workflow.
10. **Kiswahili text owner** — who writes/approves every Swahili field? The brief forbids English fallback in the Swahili PDF, so a missing translation must block the build.

### Additional questions raised by the codebase audit

11. **PDF engine decision** — the repo already uses `barryvdh/laravel-dompdf` (DomPDF 3.1.5). The supplied design was made with WeasyPrint. Confirm whether we (a) keep DomPDF and prove it can reproduce the design with embedded Crimson Text/Inter and a deterministic vector base map, or (b) add a WeasyPrint/Chromium renderer. Option (b) adds install and hosting work.
12. **Canonical package model** — we already have `tour_packages` + `package_itinerary_days` (per-day text, accommodation, prices) and `proposals` (per-day route/meal/activities, versioning, PDF). Should the new `Package` be an evolution of `tour_packages`, or a new table that supersedes both `tour_packages` and the flat `Tour`/`Safari` records? This determines the migration and redirect plan.
13. **Legacy content migration** — the site has `Tour`/`Safari` records with flat `price`, `duration_days`, free-form `itinerary` JSON and legacy `.html` URLs. Should these become `Package` records (with 301 redirects) or run in parallel until retired? Duplicate indexable URLs must be avoided.
14. **Quote visibility** — are quotes admin-only links, or can guests open them? Confirm reference format and valid-until enforcement expiry behaviour.
15. **Payment reminders channel/schedule** — email only, or WhatsApp too? How many days before deposit/balance/final documents?
16. **Guest data retention** — passports, health forms and insurance uploads need encryption, access control, retention period and audit log. Confirm retention policy.
17. **Roles mapping** — current admin users need explicit Sales / Operations / Finance / Admin roles with field-level permissions before the builder ships.
18. **WhatsApp QR target** — confirm the number is `+255 795 482 197` and that the pre-filled message template should include the quote reference.
19. **Review consent capture** — how is written permission recorded (checkbox, signed form, email)? The PDF must only print approved + consented + genuine reviews.

### Conflicts / risks with the current system

- **Single source of truth does not yet exist for itineraries.** `itinerary` columns are free-text JSON with a comma-separated `meals` string; there are no stop entities, coordinates, leg types or distances. `tour_packages`/`package_itinerary_days` are the closest structured base and should be evolved, not duplicated.
- **Language switching is session-only.** `/lang/de` changes UI labels but not URL or content; canonical stays English, hreflang is absent. `app/Traits/Translatable.php` returns English whenever a translation is missing. The brief's “no English fallback in the Swahili PDF” cannot be satisfied by the current trait; publish/PDF validation must block missing Swahili fields.
- **Reviews are not compliant with the brief.** `reviews` and `testimonials` both contain seeded fake rows. Neither module has consent, sub-ratings, travel month or verified-booking linkage.
- **Policies are effectively hard-coded.** Deposit constants and global setting exist; cancellation tiers are hard-coded in Blade. The public policy page even claims automatic reminders that are not implemented.
- **Several items exist only as partial/adjacent implementations.** Rate cards, add-ons, departures, guest insurance, stored PDF documents and WhatsApp deep links exist in fragments (mostly on `tours`/`proposals`), but not as the unified, package-driven, bilingual structures the brief requires. Offices, emergency number, refund calculation and QR are genuinely net-new.
- **Template must hold no content.** Existing Blade views contain hard-coded company/footer copy; the brochure engine must read every string from fields, including global defaults with package overrides.

## 3. Milestone plan with dates

Plan starts Mon 30 Nov 2026. Dates assume Section 13 decisions arrive by **11 Dec 2026**; late data moves M2–M5 accordingly.

| Milestone | Dates | Deliverable | Exit criteria |
|---|---|---|---|
| M0 — Decisions & template freeze | 30 Nov – 11 Dec 2026 | Signed-off data dictionary, token map from the supplied PDF, PDF engine choice, real package/rate/lodge inputs | All Section 13 decisions received; no open content question blocks M1 |
| M1 — Data model & migrations | 14 Dec – 31 Dec 2026 | Evolve `tour_packages`/`package_itinerary_days` into the canonical package model; add stops, legs, accommodation night assignment, rate cards, add-ons, departures, policy sets + tiers, content blocks, compliant reviews, quote/versioned PDF records, offices and company data. Bilingual `*_en`/`*_sw` columns; replace the English-fallback trait for customer-facing fields. Seed package 1 loaded. | Migrations are additive/idempotent; seed package validates against Section 9 day/leg table |
| M2 — Admin package builder | 4 Jan – 5 Feb 2027 | CRUD + duplicate, drag-to-reorder days, bilingual side-by-side editors with character counters, map-backed stop picker, legs, accommodation, meals, rates, add-ons, departures, policies, FAQ/good-to-know, draft preview with DRAFT mark, publish validation, version history/rollback, roles | Staff can create a package without a developer; publish blocks on missing EN or SW field |
| M3 — PDF template engine | 8 Feb – 12 Mar 2027 | Prove or replace the existing DomPDF renderer; A4 template, embedded fonts/tokens, auto-pagination, day cards, derived facts, route map from stops/legs, lodging merge, pricing/refund, reviews, QR, header/footer with calculated total, stored PDFs (version/lang/timestamp) | Seed package = 7 days/6 nights/4 destinations/11 pages; 3-day and 14-day fixtures pass; <15 s draft, <5 MB |
| M4 — Website & quote integration | 15 Mar – 16 Apr 2027 | Package pages from same data, brochure download + email after enquiry, quote reference/validity, payment schedule + reminders, refund calculation, consented reviews display, schema.org TouristTrip/Offer/Review, encryption + audit log | Quote→booking flow works; expired quotes blocked; refund tiers gap rejected |
| M5 — Test, demo & rollout | 19 Apr – 14 May 2027 | Full regression suite, both-language PDFs, staff training, phased launch, backup restore test | All Section 12 acceptance criteria checked; demo package generated end to end |

## 4. Demo

The end-to-end demo (seed package plus one newly created package) is scheduled for **M5 (19 Apr – 14 May 2027)**. A **technical draft** of the Section 9 seed fixture can be produced at the end of **M3**, because DomPDF and the `tour_packages`/`package_itinerary_days` scaffolding already exist. It cannot be called final until:

- the canonical package schema and strict Swahili validation exist (M1/M2),
- the PDF template reproduces the supplied design (M3), and
- the real seed data is supplied: lodge names, prices, Kiswahili text, office addresses/hours and emergency number (Section 13).

We will not fabricate prices, reviews or Swahili translations for the demo.
