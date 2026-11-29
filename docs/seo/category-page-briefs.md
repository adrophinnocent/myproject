# 8 indexable category landing pages — briefs

## Why these pages are needed

`/tours?tour_type=family-safaris` and `/tours?destination=serengeti` are currently `noindex, follow` and canonicalised to `/tours`. That is correct for filters, but it means Twina has **no indexable page** targeting “family safaris”, “luxury Tanzania safari”, “Kilimanjaro trekking”, etc. Each brief below is a **new, standalone URL** with unique copy, not a renamed query string. Keep the filters as they are.

## Implementation rules for all 8

- New route + controller action or static view; **self-canonical**, `index, follow`, included in `sitemap.xml` and `llms.txt`.
- `CollectionPage` + `ItemList` + `BreadcrumbList` + `FAQPage` schema. Do **not** add `aggregateRating` or `Review` without verified reviews.
- 900–1,400 words of genuinely unique copy above/below the tour cards. Cards alone are thin content.
- Every page links to: 4–8 relevant tours, 1–2 planning guides, 1–2 destination pages, Contact/Custom Safari.
- Add a short “How this category differs” paragraph to avoid cannibalising the tour pages and the existing planning guides.
- Feature current published tours by **title**, verify slugs at build time. Never hard-code a tour that is unpublished.
- Hero image: original safari/trek photo, descriptive alt text, WebP, explicit width/height.
- KPI after launch: impressions for the primary keyword, tour-page click-through, quote/WhatsApp conversions.

---

### 1. Tanzania Safari Tours
- **URL:** `/tanzania-safari-tours`
- **Primary keyword:** tanzania safari tours · **Secondary:** tanzania safari packages, serengeti safari tour, safari from Arusha, private tanzania safari
- **Title:** Tanzania Safari Tours & Packages | Twina Safaris
- **Meta description:** Compare private and small-group Tanzania safari tours with clear prices, Serengeti and Ngorongoro routes, and local guides. Get a written quote.
- **H1:** Tanzania Safari Tours Built Around Your Dates
- **Sections:** what a Tanzania safari includes; parks covered (Serengeti, Ngorongoro, Tarangire, Lake Manyara); private vs small-group; 3/5/7/10-day options; how pricing works; best months; booking process; FAQs.
- **Tours to feature:** Affordable 3-Day Tanzania Safari; Serengeti & Ngorongoro Classic; Christmas & New Year Safari; Luxury Serengeti Safaris.
- **Internal links:** `/tanzania-safari-cost`, `/best-time-for-tanzania-safari`, `/serengeti-safari`, `/ngorongoro-tour`, `/destinations`.
- **FAQs:** How many days do I need? Is a private safari worth it? Which parks are included? When should I book? Are prices per person?
- **Cannibalisation guard:** this is the hub; detailed day-by-day itineraries stay on tour pages.

### 2. Kilimanjaro Trekking
- **URL:** `/kilimanjaro-trekking`
- **Primary keyword:** kilimanjaro trekking tours · **Secondary:** climb Kilimanjaro packages, Machame route trek, Kilimanjaro trekking company, 7 day Kilimanjaro
- **Title:** Kilimanjaro Trekking Routes & Packages | Twina Safaris
- **Meta description:** Compare Kilimanjaro trekking routes, durations and indicative prices with local Moshi guides. Get route advice and a written quote before you book.
- **H1:** Climb Kilimanjaro With a Local Moshi Team
- **Sections:** route comparison table (Machame, Lemosho, Marangu, Rongai); 5–9 day options; altitude and acclimatisation; permits and fees; what is included; fitness level; descent/rescue plan; FAQs.
- **Tours to feature:** 7-Day Machame Route Climb; 8-Day Machame Route Trek; Climb Africa's Highest Peak.
- **Internal links:** `/kilimanjaro-trekking-company` guide, `/blog/kilimanjaro-routes-compared`, `/blog/kilimanjaro-cost-2027`, `/blog/kilimanjaro-packing-list`.
- **FAQs:** Which route is best for beginners? How much does it cost? What if I cannot reach the summit? Do I need insurance? When is the best month?
- **Cannibalisation guard:** the existing `/kilimanjaro-trekking-company` guide stays as the “how to choose” article; this page is the commercial hub.

### 3. Zanzibar Holidays
- **URL:** `/zanzibar-holidays`
- **Primary keyword:** zanzibar holiday packages · **Secondary:** zanzibar beach holiday, stone town tour, safari and zanzibar, zanzibar honeymoon
- **Title:** Zanzibar Holiday Packages & Beach Safaris | Twina Safaris
- **Meta description:** Plan Zanzibar beach holidays, Stone Town culture and safari-plus-beach combinations with clear prices, local transfers and tailor-made itineraries.
- **H1:** Zanzibar Beach Holidays, Tailor-Made
- **Sections:** beach areas; Stone Town culture; safari + Zanzibar combinations; 3–10 day options; transfers and flights; best weather; costs; FAQs.
- **Tours to feature:** 5 Days Explore Zanzibar Island; Luxury Honeymoon Safari & Zanzibar; Stone Town Cultural Tour (if published).
- **Internal links:** `/zanzibar-holiday-packages` guide, `/blog/zanzibar-vs-safari-which-first`, `/blog/tanzania-honeymoon-safari-zanzibar`, `/destinations/zanzibar`.
- **FAQs:** How many days in Zanzibar? Is it safe? Can we combine it with a safari? Do we need a visa? What is the best month?
- **Cannibalisation guard:** the existing guide is the planning article; this is the booking hub.

### 4. Luxury Tanzania Safaris
- **URL:** `/luxury-tanzania-safaris`
- **Primary keyword:** luxury Tanzania safari · **Secondary:** exclusive safari Tanzania, high-end safari lodges, private luxury safari, luxury honeymoon safari
- **Title:** Luxury Tanzania Safaris & Private Lodges | Twina Safaris
- **Meta description:** Compare luxury Tanzania safaris with private guides, premium lodges and tailor-made itineraries in Serengeti and Ngorongoro. Request a written quote.
- **H1:** Private, High-End Safaris Without the Middleman
- **Sections:** what “luxury” means here (private vehicle, lodge tiers, guiding); best lodges/parks; privacy and scheduling; price ranges; what is included; combining with Zanzibar; FAQs.
- **Tours to feature:** Luxury Serengeti Safaris; Luxury Honeymoon Safari & Zanzibar; Serengeti & Ngorongoro Classic.
- **Internal links:** `/tanzania-safari-cost`, honeymoon category, Zanzibar category, real reviews (once verified).
- **FAQs:** Is a private safari worth the cost? Which lodges do you use? Can we customise? Are prices per person? What is excluded?
- **Cannibalisation guard:** keep “luxury” claims factual — no invented awards, ratings, or celebrity clients.

### 5. Tanzania Family Safaris
- **URL:** `/tanzania-family-safaris`
- **Primary keyword:** tanzania family safari · **Secondary:** safari with kids, family safari packages, child-friendly lodges, tanzania holiday with children
- **Title:** Tanzania Family Safaris for All Ages | Twina Safaris
- **Meta description:** Plan a Tanzania family safari with child-friendly parks, comfortable lodges and private guides. Compare itineraries, prices and the best months for families.
- **H1:** Family Safaris Designed Around Your Kids
- **Sections:** best parks for children; age guidance; lodge vs tented; itinerary lengths; safety and health; food and downtime; school-holiday pricing; FAQs.
- **Tours to feature:** 6-Day Tanzania Family Adventure Safari; Tanzania Family Safari Packages; Serengeti & Ngorongoro Classic.
- **Internal links:** `/blog/tanzania-family-safari-guide`, `/best-time-for-tanzania-safari`, `/tanzania-safari-cost`, family tours.
- **FAQs:** What age is suitable? Are private safaris better for kids? Which parks avoid long drives? What about malaria? Can we combine Zanzibar?
- **Cannibalisation guard:** the 6-day and 7-day family tours must keep distinct titles and meta descriptions (P0 migration fixed one duplicate).

### 6. Tanzania Honeymoon Safaris
- **URL:** `/tanzania-honeymoon-safaris`
- **Primary keyword:** tanzania honeymoon safari · **Secondary:** honeymoon safari and zanzibar, luxury honeymoon Tanzania, safari honeymoon package
- **Title:** Tanzania Honeymoon Safaris & Zanzibar | Twina Safaris
- **Meta description:** Plan a Tanzania honeymoon safari with private game drives, romantic lodges and optional Zanzibar beach time. Compare itineraries and indicative prices.
- **H1:** Safari Honeymoons, Followed by the Coast
- **Sections:** why Tanzania for a honeymoon; private vs shared; lodge privacy; 7/10/14-day splits; safari-to-beach logistics; best months; pricing; FAQs.
- **Tours to feature:** Luxury Honeymoon Safari in Tanzania & Zanzibar; Luxury Serengeti Safaris; 5 Days Explore Zanzibar.
- **Internal links:** `/blog/tanzania-honeymoon-safari-zanzibar`, `/blog/zanzibar-vs-safari-which-first`, luxury category, Zanzibar category.
- **FAQs:** How many days? Is it better before or after Zanzibar? Which lodges are romantic? What is included? Can we customise?
- **Cannibalisation guard:** avoid repeating the full 10-day article; link to it for depth.

### 7. Tanzania Day Trips
- **URL:** `/tanzania-day-trips`
- **Primary keyword:** tanzania day trips · **Secondary:** day trip from Arusha, Moshi day tours, Tarangire day trip, cultural day tour Tanzania
- **Title:** Tanzania Day Trips From Arusha & Moshi | Twina Safaris
- **Meta description:** Book Tanzania day trips from Arusha and Moshi — Tarangire, Ngorongoro, local culture and more — with local guides, clear prices and easy transfers.
- **H1:** Short Trips, Real Safari Experience
- **Sections:** where day trips start; park day trips; cultural visits; what is realistic in one day; inclusions/transfers; pricing; who it suits; FAQs.
- **Tours to feature:** 3 Days Tarangire & Ngorongoro & Maasai (as a short option, if published); Stone Town Cultural Tour; affordable 3-day safari.
- **Internal links:** `/destinations`, `/tanzania-safari-tours`, `/tanzania-safari-cost`, Contact.
- **FAQs:** Which day trip is best? How early do we leave? Is lunch included? Can we extend overnight? Do we need park fees separately?
- **Cannibalisation guard:** be honest about long drive times — a “day trip” to Ngorongoro is very early and tiring.

### 8. Group & Budget Safaris
- **URL:** `/tanzania-group-safaris`
- **Primary keyword:** tanzania group safari · **Secondary:** budget tanzania safari, shared safari, affordable safari packages, small group safari Tanzania
- **Title:** Group & Budget Tanzania Safaris | Twina Safaris
- **Meta description:** Compare group and budget Tanzania safaris with shared vehicles, fixed departures and transparent prices. See what is included and request a quote.
- **H1:** Great Safaris at a Lower Per-Person Cost
- **Sections:** how shared safaris reduce cost; group sizes; fixed vs custom departures; camping vs lodge budget; what is included/excluded; hidden costs to watch; best-value months; FAQs.
- **Tours to feature:** Affordable 3-Day Tanzania Safari; 3 Days Tarangire & Ngorongoro & Maasai; Serengeti & Ngorongoro Classic.
- **Internal links:** `/tanzania-safari-tours`, `/tanzania-safari-cost`, `/best-time-for-tanzania-safari`, booking policies.
- **FAQs:** How many people per vehicle? Can I join an existing group? Are park fees included? Is camping comfortable? Can I upgrade to private?
- **Cannibalisation guard:** never imply the lowest price; position as transparent value, not a race to the bottom.

---

## Launch order

1. `/tanzania-safari-tours`, `/kilimanjaro-trekking`, `/zanzibar-holidays` (highest commercial intent).
2. `/tanzania-family-safaris`, `/tanzania-honeymoon-safaris`, `/luxury-tanzania-safaris`.
3. `/tanzania-day-trips`, `/tanzania-group-safaris`.

After each launch: add the URL to `SitemapController`, `llms.txt` core pages, navigation/footer where relevant, and request indexing in GSC.
