# 90-day content calendar — Twina Safaris

Goal: build enough depth, freshness and internal link structure to win **long-tail and source-market queries** first. Head terms such as “best Tanzania safari company” are a 12–24 month objective and are not the target of this calendar.

> Search volumes are **not validated**. Before each piece is written, check the proposed keyword in Google Search Console, Bing Webmaster and (if available) Ahrefs/Semrush. Adjust the title to the wording real users type.

## Foundations (Week 0, before article 1)

| Task | Why | Owner |
|---|---|---|
| Verify GSC property + submit `sitemap.xml`; add Bing Webmaster + IndexNow key | Without this we cannot measure queries or indexing | Marketing |
| Confirm GA4 events: WhatsApp click, quote submit, AI-chat fallback | Conversion measurement | Dev |
| Cloudflare: allow verified Googlebot/Bingbot/GPTBot/OAI-SearchBot; purge cache | Crawl access | Admin |
| Collect/verify 10 real reviews and permissions to quote them | E-E-A-T and trust | Operations |
| Create Author/Team page with real guide bios, certifications, TATO/licence (only if true) | E-E-A-T | Operations |
| Ship the 8 category landing pages (see `category-page-briefs.md`) | Commercial page coverage | Dev + Content |

## Week-by-week plan

Every new article: 1,500–2,200 words, `BlogPosting` schema, `datePublished`/`dateModified`, author box, ≥4 FAQs, price table where relevant, original image, 5–8 internal links, WhatsApp + quote CTA.

| Week | Page / URL | Primary keyword | Intent | Sections to include | Internal links | CTA |
|---:|---|---|---|---|---|---|
| 1 | **Refresh** existing guide `/tanzania-safari-cost` | tanzania safari cost / safari price 2027 | Commercial | Updated 2027 price table by duration; per-day ranges; what is included/excluded; park fees; seasonal supplements; deposit/balance | `/tours`, `/booking/policies`, 3 tour pages | “Get a written quote” |
| 2 | **Refresh** existing guide `/best-time-for-tanzania-safari` | best time to visit Tanzania / great migration months | Informational | Month-by-month table; migration routes; weather; crowd/price trade-offs; green season | Serengeti, Ngorongoro, Kilimanjaro guides | “Match dates to a tour” |
| 3 | New `/blog/7-day-tanzania-safari-itinerary` | 7 day Tanzania safari itinerary | Commercial/Informational | Day-by-day; Serengeti–Ngorongoro–Tarangire; drive times; lodges; costs; what to pack; FAQ | `/tanzania-safari-cost`, Serengeti/Ngorongoro guides, relevant tours | “Customise this itinerary” |
| 4 | New `/blog/kilimanjaro-routes-compared` | Kilimanjaro routes compared / Machame vs Lemosho | Commercial | Route table (days, success rate, difficulty, scenery, cost); beginner recommendation; altitude profile; permit rules | Kilimanjaro guide, Machame tour pages | “Ask which route fits you” |
| 5 | New `/blog/kilimanjaro-cost-2027` | how much does it cost to climb Kilimanjaro | Commercial | Full cost breakdown; permits; guides/porter fees; gear rental; tips; budget vs private; deposit terms | `/tanzania-safari-cost`, Kilimanjaro category page, Machame tours | “Request a route quote” |
| 6 | New `/blog/kilimanjaro-packing-list` | Kilimanjaro packing list | Informational | Layer system; mandatory gear; rental vs buy; duffel weight; altitude health; day-by-day kit | Route comparison, cost guide, Kilimanjaro category | “Download/ask for checklist” |
| 7 | New `/blog/tanzania-family-safari-guide` | Tanzania family safari / safari with kids | Commercial | Best parks for children; lodge vs tented; itinerary lengths; safety; age notes; food; school-holiday pricing | Family tours, family category page, best-time guide | “Plan a family trip” |
| 8 | New `/blog/tanzania-honeymoon-safari-zanzibar` | Tanzania honeymoon safari and Zanzibar | Commercial | 10-day sample; safari-to-beach logistics; lodge privacy; costs; best months; combining flights | Honeymoon category, Zanzibar category, honeymoon tour | “Plan our honeymoon” |
| 9 | New `/blog/zanzibar-vs-safari-which-first` | Zanzibar or safari first | Informational | pros/cons; weather windows; visa/transfer logic; 7/10/14-day splits; cost comparison | Zanzibar category, safari category, best-time guide | “Build a combined trip” |
| 10 | New `/blog/serengeti-vs-masai-mara` | Serengeti vs Masai Mara | Informational | migration timing; crowd levels; costs; park fees; accessibility; which suits first-timers | Serengeti guide, Ngorongoro guide, safari tours | “Pick your park with us” |
| 11 | New `/blog/tanzania-safari-visa-safety-health` | Tanzania safari visa, safety and health | Informational | visa/eTA; required vaccines; malaria guidance (link to official sources); insurance; emergency contacts; what to book locally | FAQs, booking policies, contact page | “Ask a local operator” |
| 12 | New `/blog/how-to-choose-tanzania-safari-operator` | how to choose a Tanzania safari company / is operator legit | Commercial/Brand | red flags; licence/TATO verification (only if true); what a written quote must contain; direct-vs-OTA pricing; question checklist | About, real reviews, booking policies, contact | “Talk to our team” |

## Weekly repeatable tasks (do these every week, not just once)

- Add 3–5 internal links from the new article into tours/destinations/guides, and 2 links back from older pages to the new article.
- Update `dateModified` on any refreshed page; keep prices consistent with the tour database.
- Ask 3 recent guests for a review with a named source; publish only verified reviews (never invent quotes or star ratings).
- Log 10 AI prompts (see `p0-code-fixes-and-deploy.md`) and record whether ChatGPT/Gemini/Perplexity mention or cite the site.
- Check GSC: impressions, clicks, average position, indexing errors. Drop or rewrite pages with zero impressions after 6 weeks.

## After day 90

- Refresh the top 10 pages quarterly with new prices, dates and guest questions.
- Start the 2–3 priority languages from `category-page-briefs.md` only after real human translations and localized URLs exist; never add hreflang to a session-only language switcher.
- Continue with 2–4 new articles per month and 5–10 new verified reviews per month.
