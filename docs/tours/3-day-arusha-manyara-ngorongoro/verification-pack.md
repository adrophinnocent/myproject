# Verification pack — 3 Days: Arusha, Lake Manyara & Ngorongoro

Date: 30 Nov 2026 · Status: **draft / unpublished**. No tour data, other tours, templates or production systems were changed in this round.

This pack covers the five remaining verification priorities. Items requiring owner or supplier input are marked **AWAITING**. Nothing below is invented or treated as confirmed.

---

## 1. Proposed 3-day / 2-night itinerary — AWAITING APPROVAL

Built only from owner-confirmed facts: Arrival Day meaning, 2 safari nights, confirmed meal plan, accommodation columns E1–E5, start/end options, and the two parks whose fees are included. **No driving times, route distances, activities, park order or extra stops have been invented.**

| Stage | Proposed content (from confirmed data) | Status |
|---|---|---|
| Arrival Day (optional, not counted in the 2 nights) | Arrive at JRO or ARK; transfer to the option-selected Arusha hotel (`day_0`); rest. No safari. Safari starts the following morning. Meal arrangements on Arrival Day are **not** in the confirmed meal plan. | Meaning confirmed; optional status confirmed |
| Day 1 | Safari begins. Meals: **lunch and dinner**. Accommodation from the sheet `day_1` column (currently the same Arusha hotel as Arrival Day for all five options). Proposed park: **Lake Manyara National Park**. | Meals + hotel confirmed from sheet; **park order proposed only — approval required** |
| Day 2 | Meals: **breakfast, lunch and dinner**. Accommodation from the sheet `day_2` column: E1 Omega View Lodge; E2 Olea Farm Lodge; E3 Heart and Soul Lodge; E4 Manyara Serena Safari Lodge; E5 Manyara Best View Hotel. Proposed park: **Ngorongoro Crater**. | Meals + hotels confirmed from sheet; **park order proposed only — approval required** |
| Day 3 | Meals: **breakfast and lunch**. No accommodation (`day_3 = None`). End in Arusha, Moshi, JRO Airport or Arusha Airport. | Meals + "None" confirmed; exact end point **AWAITING** |

### Conflicts that must be resolved before the route is finalized

1. **Day 1 hotel vs "Night 1 near Lake Manyara".** The sheet puts an Arusha hotel in `day_1` for every option, but the supplied "Safari at a Glance" says Night 1 is near Lake Manyara. Only one can be true. The proposed itinerary currently keeps the sheet value and does not claim a Lake Manyara overnight.
2. **Two nights vs Arrival Day hotel.** `day_0` is the optional Arrival Day hotel; the two counted nights are `day_1` and `day_2`. Please confirm this interpretation.
3. **Arusha National Park is excluded** by owner decision. No activities or fees for it are included.
4. **Day 3 end point** is listed as four possibilities. Confirm the actual default and transfer arrangements.
5. The earlier "Day 1 Arusha → Lake Manyara game drive; Day 2 Ngorongoro game drive; Day 3 return to Arusha" was supplied as a *proposed structure only* and has never been confirmed. I have not stored it as an itinerary.

**Approval request:** please confirm or correct the proposed park order (Day 1 Lake Manyara, Day 2 Ngorongoro), resolve the Day 1 hotel conflict, confirm the night counting, and state the default Day 3 end point. Only after approval will an itinerary be written to the tour record.

---

## 2. Swahili translation review — AI consistency check done, human review AWAITING

All Swahili customer-facing fields were checked for: presence in every translatable field, no English fallback, no `[PENDING]` text, no invented prices, and consistency with the owner's decisions (no Arusha National Park, per-adult wording, original accommodation names, revised window-seat wording).

**This is not a human-language certification.** I am not a qualified Swahili reviewer, so the following need a human speaker:

| Term / string | Concern | Reviewer action |
|---|---|---|
| `Kreta ya Ngorongoro` (title, short description) vs earlier `Kasoko ya Ngorongoro` | Two possible renderings of "Crater". Owner's Kiswahili summary used "Kreta". | Choose the brand standard. |
| `Hifadhi ya Taifa ya Ziwa Manyara` | Verify official Swahili naming. | Confirm or replace. |
| `mtu mzima` for "adult" | Verify natural commercial wording for Tanzanian/East African visitors. | Confirm or replace. |
| `Siku ya Kuwasili` | Verify it reads naturally as "Arrival Day". | Confirm or replace. |
| `Viti vya dirisha vinategemea mpangilio wa gari na upatikanaji…` | Verify the revised window-seat wording reads naturally. | Confirm or replace. |
| `Ada za mbuga za taifa`, `gari la kibinafsi`, `mwongozo aliye na leseni` | Terminology consistency across description, inclusions and FAQs. | Confirm or replace. |

**Needed from you:** name a qualified Swahili reviewer, or approve engagement of a professional translator (a cost item). Until then the Swahili build must not be published.

---

## 3. Commercial image usage rights — AWAITING ASSETS AND RECORDS

Findings from the repository:
- The draft tour has **no image assigned** (`featured_image` is null; tier `image` values are null).
- The repository contains generic image directories (`public/images`, `public/storage`) but **no image licence, attribution or usage-rights register** was found.
- No screenshots or image files were supplied for this tour.

**Verified:** nothing. **Not verified:** every existing or candidate image.

Required before images are added:
1. Original Twina Safaris photographs with ownership/copyright confirmation, **or** licensed stock with provider, licence ID, commercial-use permission and attribution requirements recorded.
2. Written record kept for each image (source, licence, date, file used).
3. Descriptive filenames and meaningful alt text; alt text must match the actual image, not the suggested ideas alone.
4. Performance check: compressed cover under 1 MB, page weight appropriate, responsive sizes and lazy loading where relevant.

Suggested alt-text ideas remain candidates only: `Tree-climbing lion in Lake Manyara National Park`, `Wildlife in Ngorongoro Crater, Tanzania`, `Safari lodge near Lake Manyara`. They must be matched to real images before use.

---

## 4. GSC and GA4 permissions — specification only, no passwords

Authorization has been received in principle, but **no credentials, service account, property access or reports are available in this environment**. Nothing was accessed and no password was requested.

Required grants (to be done by the property owner in Google's own admin screens):

| System | Exact permission | Where | Notes |
|---|---|---|---|
| Google Search Console | Add the developer's Google account as **Full User** (or Restricted User with Performance/Analytics access) for property `twinasafaris.com` | GSC → Settings → Users and permissions | Confirm the exact property URL (`twinasafaris.com` vs a `https://` or `www` property). Site verification meta tag already exists. |
| Google Analytics 4 | Add the same Google account with **Viewer** role (Analyst only if exploration/segment work is needed) for property `G-GEY4FQ1KJ2` | GA4 Admin → Property Access Management | Confirm the property ID. GA4 has no views. |
| Google Ads / Keyword Planner *(optional)* | **Viewer/Standard** access to the Google Ads account | Google Ads → Account access | Only if market volume research is required. Needs separate approval; no purchase of credits. |
| API access *(optional)* | Service-account email granted Viewer on GSC/GA4 | Google Cloud + GSC/GA4 admin | No passwords; no ownership transfer. Only if automated reporting is requested. |

Once access is live, the keyword framework can be populated with actual GSC impressions, GA4 country/session data and validated queries. Until then all keyword phrases remain unverified candidates.

---

## 5. Option E4 accommodation availability — AWAITING SUPPLIER CONFIRMATION

Current preserved E4 data: `day_0 = Arusha Serena`, `day_1 = Arusha Serena`, `day_2 = Manyara Serena Safari Lodge`, `day_3 = None`; price **US$1,603 per adult** (unchanged).

No supplier system, contract, rate sheet or availability feed is accessible here, so availability and booking arrangements **cannot be verified by me**.

Required written confirmation from Operations/supplier:

1. Is **Arusha Serena** confirmed for the Arrival Day hotel and again for `day_1`? That implies two Arusha Serena nights if `day_0` is used. Confirm whether `day_0` is optional and whether one or two nights are actually booked.
2. Is **Manyara Serena Safari Lodge** confirmed for `day_2`?
3. Do these properties match the "Night 1 near Lake Manyara" statement, or should that statement be removed/corrected?
4. Confirm the E4 rate of **US$1,603 per adult**, season validity 1 Dec 2026 – 31 Dec 2027, board basis and included meals.
5. Confirm cancellation/date-change terms and whether names are contractual or "or similar".
6. Confirm the exact Day 3 end point and transfer arrangement for E4 guests.

No substitution with generic Karatu or Ngorongoro-highlands wording is permitted without owner approval; E4 values remain as above.

---

## Publication readiness status

| Area | Status |
|---|---|
| Tour data, prices, five options, confirmed inclusions/exclusions, vehicle, meal plan, rate validity, Arrival Day, price-range schema | Ready in local draft |
| Itinerary / park sequence | **AWAITING APPROVAL** |
| Swahili human review | **AWAITING REVIEWER** |
| Image rights | **AWAITING ASSETS + RECORDS** |
| GSC / GA4 data | **AWAITING PERMISSIONS** |
| E4 availability | **AWAITING SUPPLIER CONFIRMATION** |

## 6. Accommodation verification register — owner review required

The five options below are filled from the **original source sheet** and the existing draft. They are recorded as **source data only** — not as confirmed availability, confirmed bookings, confirmed board basis or confirmed cancellation terms. All prices are unchanged.

| Option | Price (per adult) | day_0 | day_1 | day_2 | day_3 | Verification status |
|---|---:|---|---|---|---|---|
| E1 | US$1,185 | Charity Hotel | Charity Hotel, Arusha | Omega View Lodge | None | Source data recorded; everything else **PENDING VERIFICATION** |
| E2 | US$1,283 | Summit Lodge | Summit Lodge | Olea Farm Lodge | None | Source data recorded; everything else **PENDING VERIFICATION** |
| E3 | US$1,370 | Kibo Palace Hotel | Kibo Palace Hotel | Heart and Soul Lodge | None | Source data recorded; everything else **PENDING VERIFICATION** |
| E4 | US$1,603 | Arusha Serena | Arusha Serena | Manyara Serena Safari Lodge | None | Preserved exactly; everything else **PENDING VERIFICATION** |
| E5 | US$1,925 | Gran Meliá Arusha | Gran Meliá Arusha | Manyara Best View Hotel | None | Source data recorded; everything else **PENDING VERIFICATION** |

Explicitly **not established** and therefore left pending:
- availability for any travel date;
- whether `day_0` is an optional pre-safari night and how it interacts with the 2 counted nights;
- why `day_1` is an Arusha hotel for every option while the at-a-glance note says Night 1 is near Lake Manyara;
- board basis / meal basis per property;
- cancellation, date-change and re-booking terms;
- whether property names are contractual or "or similar";
- whether any supplier contract or rate confirmation exists.

No availability, booking confirmation, board basis or cancellation term has been invented. Owner will review and correct these fields before publication.

## 7. Images — none assigned

All image fields remain empty by owner instruction. No image was searched for, uploaded, assigned or generated. Admin upload capability is verified separately (see test below); actual images will be uploaded by the owner through the Admin dashboard.

**Verified:** `Admin\TourController::update()` accepts `accommodation_options.{index}.image_upload`, stores the file under `storage/app/public/tours/accommodations`, and saves the resulting URL in the tier's `image` field. `edit.blade.php` uses `enctype="multipart/form-data"` and includes the file input for each tier. A focused test `tests/Feature/AdminTourAccommodationImageUploadTest.php` passes.

**Not ready for publication.** The package remains `is_published = 0`. No production write, commit or push has been made.
