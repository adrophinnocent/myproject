# Admin handover — 3 Days: Arusha, Lake Manyara & Ngorongoro

Status: **local unpublished draft only**. No production write, commit, push or deployment.

## 1. Where to review

Local app URL (from `.env`): `http://127.0.0.1:8000`

If the local server is not running:

```powershell
cd C:\backup\myproject
php artisan serve
```

| Purpose | Location |
|---|---|
| Draft record | Tour ID **7**, slug `3-days-lake-manyara-ngorongoro-safari` |
| Admin edit / review / upload | `http://127.0.0.1:8000/admin/tours/7/edit` |
| Admin tour list | `http://127.0.0.1:8000/admin/tours` |
| Public page | Not available while `is_published = 0`. After approval: `/tours/tour/3-days-lake-manyara-ngorongoro-safari.html` |

A **PENDING VERIFICATION** panel appears at the top of the edit form for this package only. The same list is stored in the editable `availability_notes` field (Availability tab) and in `verification-pack.md`.

## 2. Editable fields in Admin

The edit form uses tabs; every field below is editable.

| Tab | Editable fields |
|---|---|
| Basic Info | `title`, `slug`, `short_description`, `description`, `highlights[]` |
| Pricing | `price`, `price_note` (public price line), `child_price`, `group_discount`, `deposit_percent`, `currency` |
| Destination | `category_id`, `destination_id`, map/location fields |
| Duration | `duration_days`, `duration_nights` |
| Experience | `difficulty_level`, `tour_type`, `group_size_min`, `group_size_max`, `min_age`, `max_age`, `languages_offered[]` |
| Itinerary | Manual day builder (title, description, accommodation, meals, images) or `itinerary_raw` JSON mode; `itinerary_images[]` |
| Inclusions | `inclusions[]`, `exclusions[]`, `what_to_bring[]`, `good_to_know[]` |
| Extras | `extras[]` |
| Accommodations | Repeater per tier: `id` (hidden), `name`, `price`, `hotels.day_0`…`day_3`, `existing_image` (hidden), `image_upload` (file), `is_active`, `is_default` (hidden) |
| FAQs | `faqs[]` |
| Media | `featured_image`, `featured_image_upload`, `gallery_images[]`, `gallery_library`, `video_url` |
| Availability | `start_date`, `end_date`, `available_slots`, `availability_dates[]`, `availability_notes`, `seasonal_tag`, `seasonal_pricing[]`, `limited_offer` |
| Marketing | `is_featured`, `is_bestseller`, `is_new` |
| SEO | `meta_title`, `meta_description`, `meta_keywords` |
| Logistics | `departure_location`, `departure_time`, `meeting_point`, `pickup_included`, `airport_pickup`, `transport_included`, `transport_type`, `accommodation_type`, `assigned_guide`, `special_notes` |
| Translate | Kiswahili (`sw`) plus `de`, `fr`, `es`, `it`, `zh`, `nl`: `title`, `short_description`, `description`, `highlights_json`, `inclusions_json`, `exclusions_json`, `faqs_json`, `itinerary_json` |
| Publishing | `is_published` — **leave unchecked** until you approve |

## 3. Image upload verification

- Form uses `enctype="multipart/form-data"`.
- Per-tier file input: `accommodation_options[{index}][image_upload]`.
- Stored under `storage/app/public/tours/accommodations`, URL saved into the tier's `image` field.
- All image fields are currently **empty** by instruction. Upload your own images through the Accommodations and Media tabs.
- Verified by `tests/Feature/AdminTourAccommodationImageUploadTest.php`.

## 4. Pending verification reminders

- Itinerary / park sequence not finalized.
- Hotel allocation / night sequence conflict (`day_1` Arusha vs "Night 1 near Lake Manyara").
- Availability, board basis, cancellation terms, contractual names.
- Day 3 end point and transfers.
- Human approval of Kiswahili text.
- Images with usage rights.
- GSC / GA4 permissions (documented, no passwords).

## 5. Safety

The package remains `is_published = 0`. No other tour was modified. No prices changed. No production write, commit or push.
