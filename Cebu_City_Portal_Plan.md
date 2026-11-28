
# A City Portal for Cebu — Strategy & Launch Guide (full plan, Markdown edition)

**Deep analysis and step-by-step guide to launching the English-language go-to source for Cebu — for tourists, residents, expats and English-speaking locals — and turning it into a relationship engine with Cebu’s business community.**

- Prepared for **Luca Grilli** · Americana Dev LLC · Cebu City, Philippines
- PDF edition: 25 November 2026 · Markdown edition: 25 November 2026 (adds §13.5, the legal update on the Filipino IT company, and §16, the build spec for Claude Code)
- Figures marked **ESTIMATE** or **ASSUMPTION** are planning numbers, not facts. Legal and visa notes are general information, **not legal advice**. Citations like [n] link to the sources listed in §15.

## Contents

1. Executive summary & honest verdict
2. Market & audience analysis
3. Competitor & inspiration analysis
4. Positioning, name ideas, tone & brand
5. Full site map
6. Homepage, block by block
7. Starter topic list (110 ideas)
8. Content strategy that survives AI answers
9. The ‘people with money’ playbook
10. Operations: time, team, workflow
11. Timeline, milestones & KPIs
12. Business plan & 24-month scenarios
13. Legal & visa cautions (not legal advice), including the update on the Filipino IT Consulting company
14. Risks, kill criteria & first 30 days
15. Sources
16. Build spec for Claude Code (v1): a starting point

> **How to read this document.** Sections 1–4 answer “should I do this and what is it?”. Sections 5–8 describe the product (site map, homepage, topics, content strategy). Section 9 is the part that matters most for your real goal: meeting people with money. Sections 10–12 are about time, team and money. Section 13 is the legal reality check — read it before you sell anything to a Philippine business. Section 14 ends with a 30-day checklist.

> **Legend used in the topic list:** `EVERGREEN` written once, refreshed 1–2× a year · `WEEKLY` recurring, time-sensitive · `SEASONAL` annual event or season · `DATA` a database/tracker that you keep updated (your strongest moat).

# 01 · Executive summary & honest verdict

## The idea in one paragraph

Build the independent, English-language “what’s on and how it works” guide to Metro Cebu: a weekly curated *What’s On* (events, openings, markets), practical guides for visitors and newcomers (Prague.tv-style “first week” checklist and district guides), and — the strategic core — a **Business & People** section of interviews and rankings featuring the owners, developers, hoteliers and restaurateurs who shape Cebu. The portal is the stage; the interviews, newsletter and meetups are how you meet the people you actually want to meet.

## Why the gap is real

- **Manila has curated weekly guides; Cebu does not.** What’s On MNL publishes hand-picked weekly events with times, venues and prices; SPOT.ph and When In Manila run large lifestyle newsrooms; Time Out covers Manila. For Cebu, the weekly events layer is split between Facebook pages, auto-aggregators (e.g. AllEvents) and news-style lifestyle columns (SunStar, CDN). We found **no Cebu equivalent of What’s On MNL or SPOT.ph** during this review.
- **Existing Cebu sites are narrow.** SettleCebu and CebuExpat target relocating foreigners (visas, property); Cebu.ph and CebuDestinations target tourists; the Provincial Tourism site is promotional. None combines weekly city life + newcomer guides + business people.
- **The audience is large and growing.** Cebu recorded 5.5 million visitor arrivals in 2025 (of 6.99 million in Central Visayas)[[1]](https://visitcentralvisayas.ph/tourism-data/); Mactan-Cebu airport handled 11.6 million passengers[[2]](https://aboitizeyes.aboitiz.com/infrastructure/aboitiz-infracapital-airports-welcome-over-16m-passengers-in-2025/); Metro Cebu has about 3.2 million residents[[3]](https://en.wikipedia.org/wiki/Metro_Cebu).

> **Honest verdict: worth doing — as a relationship and authority engine, not as a money business.**
>
> - **As a media business** it will likely lose money for 12–18 months and, in our base-case ESTIMATE, earn about $2,300/month by month 24. Display ads on a largely Philippine audience pay little.
> - **As a networking machine** it is excellent value: one interview a week = 50 business owners a year who have sat down with you, been flattered by a well-made profile and shared it. Even 3–5 Americana Dev projects from that network would outweigh the portal’s losses (base-case ESTIMATE: ~4 projects ≈ $32,000 of project value over 24 months).
> - **The biggest risk is legal, not editorial.** On a tourist visa you should not work locally or sell sponsorships to Philippine businesses yourself, and Philippine law reserves mass-media ownership to Filipinos. Structure it correctly from day one (Section 13) and talk to a Cebu lawyer before you invoice anyone local.
> - **The second biggest risk is your time.** The plan works on ~6–8 hours/week of your time only if a part-time Filipino writer/photographer and a VA do the recurring work, and AI does drafts and research — never the final word.

## Five key recommendations

1. **Positioning:** *“Cebu, explained by people who live here.”* The independent English guide to what’s on, where to go, how to live — and who is building Cebu. Lead with the weekly *What’s On* and the *Builders of Cebu* interviews; evergreen guides fill in the rest.
2. **Start newsletter-first, not traffic-first.** Two emails: *This Week in Cebu* (Thursday, everyone) and *Cebu Business Brief* (Monday, LinkedIn plus email). Email subscribers are owned audience that AI answers and Facebook algorithms cannot take away.
3. **Build things Google’s AI cannot copy:** a verified events calendar, a verified directory, a new-developments tracker, first-hand photos and original interviews and rankings.
4. **Do 10 interviews before launch day** and target 50 in year one. Add a monthly small-format “Builders Breakfast” from month 6, co-hosted with a Filipino partner or venue.
5. **Fix the legal structure before selling anything locally:** run the site as an English “guide/magazine” under the US LLC with foreign-sourced revenue at first (affiliates, ads, foreign sponsors); bring in a Filipino partner/entity for local sales later, on a lawyer’s advice.

# 02 · Market & audience analysis

We used only published numbers and link each one. Where no reliable number exists, we say so. Do not quote these figures to sponsors without re-checking the source.

## Headline numbers (verified sources)

- **5.50M** — visitor arrivals, Cebu Province, 2025 (DOT-7)[[1]](https://visitcentralvisayas.ph/tourism-data/)
- **2.55M** — foreign arrivals, Central Visayas, 2025[[1]](https://visitcentralvisayas.ph/tourism-data/)
- **11.6M** — passengers through Mactan-Cebu airport, 2025[[2]](https://aboitizeyes.aboitiz.com/infrastructure/aboitiz-infracapital-airports-welcome-over-16m-passengers-in-2025/)
- **3.21M** — Metro Cebu population (PSA 2024 census)[[3]](https://en.wikipedia.org/wiki/Metro_Cebu)

| Indicator | Figure | Notes / source |
| --- | --- | --- |
| Visitor arrivals, Central Visayas, 2025 | 6,994,184 | 63% domestic, 36.5% foreign; +8.4% on 2024 (DOT-7 via DEPDev VII)[[1]](https://visitcentralvisayas.ph/tourism-data/). A later DOT-7 presentation cites 7,025,288 for 2025[[4]](https://cebudailynews.inquirer.net/786825/cebu-hosted-3-78m-of-central-visayas-4-49m-tourist-arrivals-in-2026) — figures get revised. |
| Cebu Province share of 2025 arrivals | 5,500,017 (78.6%) | [[1]](https://visitcentralvisayas.ph/tourism-data/) |
| Top foreign markets, Central Visayas 2025 | S. Korea, Japan, USA, China, Taiwan | Japan +50% year on year; USA ~261–268k. Australia, Germany, UK, France and Canada round out the top 10[[5]](https://cebudailynews.inquirer.net/716477/foreign-arrivals-in-central-visayas-south-korea-still-leads-japan-rises-fast)[[4]](https://cebudailynews.inquirer.net/786825/cebu-hosted-3-78m-of-central-visayas-4-49m-tourist-arrivals-in-2026). Sources disagree on the Korean total (566k vs ~966k), so treat it as uncertain. |
| Arrivals Jan–Sep 2026, by city | Mandaue 1.19M · Cebu City 1.11M · Lapu-Lapu 0.46M | DOT-7 at the Cebu City Tourism Summit, 20 Nov 2026[[4]](https://cebudailynews.inquirer.net/786825/cebu-hosted-3-78m-of-central-visayas-4-49m-tourist-arrivals-in-2026) |
| Tourism receipts 2025, Cebu | ₱93.6 billion | Of ₱119.8B for Central Visayas[[4]](https://cebudailynews.inquirer.net/786825/cebu-hosted-3-78m-of-central-visayas-4-49m-tourist-arrivals-in-2026) |
| Cebu City population | 965,332 | PSA 2024 census[[6]](https://en.wikipedia.org/wiki/Cebu_City) |
| Philippines internet users | 98.0M (83.8%) | DataReportal, late 2025; social media user identities: 95.8M[[7]](https://datareportal.com/reports/digital-2026-philippines) |
| Cebu IT-BPM workforce | ~160k–230k FTE | Estimates vary by source and date[[8]](https://www.philstar.com/the-freeman/cebu-business/2025/07/31/2462049/cebu-still-leads-top-bpo-hub-outside-metro-manila)[[9]](https://www.sunstar.com.ph/cebu/cebu-solidifies-lead-in-it-bpm-boom). This is a large English-working, salaried local audience. |
| Foreign residents / expats in Cebu | **Unknown** | We found no reliable official count. Facebook group sizes (e.g. “Cebu Expats”, reported at 20k+ members[[10]](https://3d-universal.com/en/blogs/expat-communities-and-events-in-cebu.html)) show interest, but include non-residents and duplicates. |
| Returning OFWs / balikbayan in Cebu | **Unknown at city level** | MCIA is positioning itself as the Visayas–Mindanao OFW gateway (CEB Balik kiosk)[[2]](https://aboitizeyes.aboitiz.com/infrastructure/aboitiz-infracapital-airports-welcome-over-16m-passengers-in-2025/), but there is no Cebu-specific count. |

## Audience segments

| Segment | What they need | What brings them back | Value to you |
| --- | --- | --- | --- |
| **Tourists** (domestic and foreign; short stays, Mactan resorts, island trips) | Airport → city, day trips, where to eat, what’s on during their dates, honest prices, safety | Usually they don’t come back. They arrive once from Google or social media, so the goal is to capture their email or Instagram follow. | Volume, affiliate bookings (hotels, tours), brand awareness |
| **Expats, retirees, digital nomads** | Neighbourhoods, rent, visas, healthcare, banking, internet, community | Weekly What’s On, new openings, community events | Loyal readers; higher spending; often business owners or investors themselves |
| **English-speaking locals** (young professionals, IT-BPM workers, students, families) | What to do this weekend, new restaurants, concerts, markets, deals | Weekly picks, “new & noteworthy”, lists and rankings | Largest repeat audience, social shares, local advertisers’ target market |
| **Business community** (owners, developers, hoteliers, restaurateurs, investors) | Visibility, recognition, market intelligence, deal flow, talent | Being featured; Business Brief; rankings; meetups | **Your #1 strategic segment**: clients, partners, investors |
| **OFWs / balikbayan / diaspora** | What’s new back home, property, investing, family trips | Property tracker, “what changed in Cebu” pieces | Property and investment readers; reachable by email from abroad |

> **Implication:** Tourists bring traffic. Locals and expats bring loyalty. Business people bring the outcome you actually want. Design the homepage and newsletter so that all three meet the Business & People content.

# 03 · Competitor & inspiration analysis

All sites were opened and reviewed on 25 Nov 2026. Notes describe their homepages and structure as seen that day.

| Site | What they do well | Gaps | What to take |
| --- | --- | --- | --- |
| **Prague.tv** — Inspiration (Prague) | Very clear structure: “Start here: your first week” 8-step checklist; 42 district guides; topic hubs (Renting, Money & Work, Food, Weekend Trips, Nightlife); a **new developments** listing with developer and move-in date | English newcomer focus; less on weekly events | Copy: first-week checklist, district grid, developments tracker |
| **What’s On MNL** — Inspiration (Manila) | “Chosen by editors who live here”; 5 weekly picks with time, venue and price; Today & Tomorrow strip; weekend picks; recurring markets; practical ‘entrance fee’ explainers | Manila only; limited business/people content | Copy: weekly picks format, recurring-markets list, practical explainers |
| **Time Out Manila** — Inspiration (global brand) | Strong ‘best of’ rankings and lists; trusted brand; restaurants, bars, things to do | Thin, slow-updating city coverage; not Cebu | Copy: ranked lists with clear criteria |
| **When In Manila** — Inspiration (lifestyle magazine) | High volume; events, ticket prices, launches; heavy sponsored/brand content | Sponsored content can weaken trust; Manila-centric | Learn: brand partnerships — but label them clearly |
| **SPOT.ph** — Inspiration (Summit Media) | Urban lifestyle authority; food lists (‘10 must-try…’); long-form people profiles (chefs, founders); Cheap Eats; Style + Society | Large newsroom; Manila focus | Copy: people profiles that double as relationship-builders |
| **SettleCebu** — Cebu competitor | 29 researched guides; peso+USD prices; 5 expat hubs compared; weekly rentals; arrival checklist; videos | Expat/relocation only; no events, no locals, no business people | Differentiate: whole city, weekly, people |
| **CebuExpat** — Cebu competitor | Condo listings open to foreigners; visa/banking guides; sells listings to agents | Property-led; small guide count | Differentiate: independent editorial, broader audience |
| **Cebu.ph** — Cebu competitor | Strong domain; tourist guide: places, food, where to stay, practical info | Generic travel content; no weekly layer, no residents | Differentiate: fresh, first-hand, weekly |
| **CebuDestinations** — Cebu competitor | 310 destinations “charted”; ‘doable in a day?’ verdicts; itinerary builder; dish guide; annual events calendar | Tourism-only; annual not weekly | Learn: data-driven verdicts; don’t compete head-on on islands |
| **tourism.cebu.gov.ph** — Official | Authoritative provincial info, festivals, LGU pages, directory of DOT-accredited stays | Promotional, not critical, not weekly | Use as a source; cite it; maybe partner |
| **SunStar / CDN lifestyle** — Local news media | Daily Cebu lifestyle stories, columns, openings, music | News format; not a service guide; no curated weekly picks | Potential partners and sources, not targets |
| **AllEvents.in (Cebu)** — Aggregator | Automatic event listings | No curation, uneven quality, no editorial voice | Beat with verified, hand-picked listings |
| **Cebu Facebook groups** — Community | Where questions are actually asked (expats, foodies, buy-and-sell, condo groups); fast and free | Noisy, repetitive, unsearchable, rumours, no verification | Join and help, link sparingly; launch your own group later |

## Monetization patterns observed

- **Manila lifestyle media** (When In Manila, SPOT.ph): display ads plus sponsored/branded features (e.g. bank and brand articles), event partnerships.
- **Cebu expat sites**: lead generation (CebuExpat sells visibility to property agents; SettleCebu offers paid soft-landing help and email capture).
- **Travel guides** (Cebu.ph, CebuDestinations): hotel and tour affiliate links, itinerary tools.
- **Prague.tv**: a developments directory with “details & prices” (likely developer leads), plus guides.

> **The gap, stated plainly:** no English-language site combines (1) a curated *weekly* What’s On for Cebu, (2) newcomer/visitor guides at Prague.tv depth, and (3) a *Business & People* section profiling the people who build Cebu. You can own the combination. Don’t try to beat CebuDestinations on islands or SettleCebu on visas in year one. Link to them where they are good, and win on freshness and people.

# 04 · Positioning, name ideas, tone & brand

## Recommended positioning

> **“Cebu, explained by people who live here.”**  
> The independent English guide to what’s on this week, where to go, how to live — and the people building Cebu.

- **For whom:** anyone who reads English and is in or coming to Cebu: visitors, residents, expats, and Cebuanos.
- **Against what:** scattered Facebook posts, generic AI travel summaries, and expat-only sites.
- **Proof points:** verified listings (“checked this week”), first-hand photos, named authors, real interviews, transparent “how we rank”.
- **Hard rule:** a *guide/magazine*, not a news outlet. No politics, crime or breaking news. That lowers legal exposure and keeps the brand friendly to business owners.

## Name ideas (ideas only — check domain, trademark and social handles)

We ran a quick automated registry (RDAP) check for some .com names on 25 Nov 2026. That only shows whether a domain is registered at all. It is not a trademark search and not legal clearance. Re-check before buying, and check .ph and .com.ph names with the .PH registry.

| Name | Feel | .com status (RDAP, 25 Nov 2026) | Notes |
| --- | --- | --- | --- |
| **What’s On Cebu** | Instantly clear, events-first | whatsoncebu.com: no registration found | Strong SEO phrase. Generic, so it is hard to trademark. Close to “What’s On MNL” in style. |
| **Cebu This Week** | Newsletter-native | cebuthisweek.com: no registration found | Great as newsletter name even if site has another |
| **The Cebuan** | Magazine, people-led | thecebuan.com: no registration found | “Cebuano” is the usual demonym; “Cebuan” reads as a brand. Test with locals. |
| **Cebu Now** | Fresh, broad | cebunow.com: no registration found | Generic |
| **The Cebu Edit** | Curated, premium | thecebuedit.com: no registration found | Good for business/lifestyle crossover |
| **Sugbo Now** | Local pride (Sugbo = old name of Cebu) | sugbonow.com: no registration found | Locals love it; visitors may not recognise it |
| Cebu Insider / Live Cebu / Cebu Compass / Know Cebu / cebu.tv | — | Already registered | Avoid, or approach the owners only if the name is essential |

**Suggested combination:** brand *What’s On Cebu* (or *The Cebuan* if you want more of a magazine feel) + newsletters *This Week in Cebu* and *Cebu Business Brief* + interview series *Builders of Cebu*. Before committing, do a 10-person gut check with locals and expats.

## Tone of voice

### We are

- Warm, useful, specific (prices in ₱, times, addresses)
- Honest (“skip it if…”, “worth it when…”)
- Respectful of Cebuano culture; we use Bisaya words and explain them
- Proud of Cebu, not a Manila copy

### We are not

- Clickbait, gossip, politics, crime
- An expat bubble that talks down to locals
- A brochure: we don’t write paid praise without a label
- AI filler: every piece has a human who went there

## Brand basics

- **Visual:** sea blue + mango/sunset orange; clean white space; big first-hand photos. Logo: simple wordmark; an icon that works as a 1:1 avatar.
- **Signature formats:** “5 picks this week”, “Checked this week ✓” badges, “Doable in a day?” verdicts, “Builders of Cebu” portrait style (same framing and light every time, so the series is recognisable).
- **Trust pages from day one:** About, Editorial standards, How we rank, Sponsored-content policy, Corrections, Privacy.

# 05 · Full site map

Every section and sub-section you could eventually have. **MVP (first 90 days)** needs only: What’s On, Eat & Drink, Neighbourhoods (6 core areas), First Time in Cebu, Business & People, and the newsletter. Add the rest gradually.

### What’s On
- This week: 5 editor picks
- This weekend
- Today & tomorrow
- Events calendar (filter: date, area, type, free)
- Concerts & big gigs
- Art & exhibitions
- Markets & bazaars (recurring)
- Festivals & fiestas calendar (Sinulog etc.)
- Submit an event (free, verified)

### Eat & Drink
- New openings
- Best-of lists (lechon, coffee, brunch, Italian, Korean, Japanese…)
- Cebuano food decoded
- Bars, rooftops & nightlife
- Cheap eats
- Business-lunch & private-dining spots
- Restaurant reviews (first-hand)
- Happy hours & deals

### Neighbourhoods
- Metro Cebu explained (map)
- Cebu City: IT Park, Lahug, Cebu Business Park/Ayala, Banilad, Talamban, Busay, Downtown/Colon, Parian, Guadalupe, Mabolo, SRP
- Mandaue & Mandani Bay, North Reclamation
- Mactan / Lapu-Lapu: Newtown, resort strip, Punta Engaño
- Talisay, Minglanilla, Consolacion, Liloan
- Neighbourhood matcher (who fits where)

### Islands & Day Trips
- Doable in a day? (ranked by effort)
- South: Moalboal, Badian/Kawasan, Oslob, heritage towns
- North: Bantayan, Malapascua
- Camotes; Bohol & Siquijor from Cebu
- Mountains & hikes
- Ferries & transfers
- Ethical wildlife guide

### First Time in Cebu
- Start here: first-week checklist (visitor & newcomer tracks)
- Airport → city
- SIM/eSIM, money, Grab & transport
- Safety & scams
- Weather by month
- Itineraries: 1, 3, 7 days
- Bisaya phrases & etiquette

### Living in Cebu
- Cost of living (real budgets)
- Renting: where to look, contracts
- Internet, utilities, brownouts
- Healthcare, hospitals, insurance
- Schools & childcare
- Visas & immigration overview (links to lawyers)
- Banking & ACR I-Card
- Community, clubs, sports, dating
- Pets, gyms, coworking

### Money & Work
- Cebu economy explained
- IT-BPM & tech sector
- Salaries & hiring
- Starting a business (overview + professionals)
- Taxes overview
- Remote work (with legal caveats)

### Property & Developments
- New developments tracker (developer, location, status, turnover year)
- Buying as a foreigner (condo 40% rule)
- Pre-selling vs RFO
- Area deep dives
- Infrastructure watch (CCLEX, BRT, etc.)
- Developer interviews

### Business & People
- Builders of Cebu (weekly interview)
- Founders, hoteliers, restaurateurs, developers
- Family businesses & history
- Cebu lists & rankings (annual)
- Cebu Business Brief (newsletter archive)
- Business events calendar (chambers, conferences)
- Builders Breakfast (meetups)

### Directory (verified)
- Restaurants & cafés
- Doctors, dentists, clinics (English-speaking)
- Lawyers, accountants, visa help
- Coworking & services
- Shops & groceries (imported goods)
- Tour operators (accredited)
- “Verified on [date]” badge; claim your listing (later, see Section 13)

### Culture & Shopping
- History & heritage walks
- Sinulog explained
- Music, artists, makers
- Malls guide
- Pasalubong & local products
- Festivals by town

### Newsletter & Community
- This Week in Cebu (Thu)
- Cebu Business Brief (Mon)
- WhatsApp/Viber channel
- Facebook group
- Reader tips & corrections
- About · Editorial standards · How we rank · Sponsored policy · Contact · Partner with us

## Navigation (top menu)

**What’s On** · **Eat & Drink** · **Neighbourhoods** · **Day Trips** · **Live Here** (Living + Money & Work + Property) · **People** (Business & People) · **Directory** · Newsletter

Keep the top menu to about 7 items. “First Time in Cebu” lives as a prominent homepage block and footer link rather than a menu item.

# 06 · Homepage, block by block

A wireframe in words, top to bottom. Inspired by What’s On MNL (weekly picks), Prague.tv (first-week checklist, district grid, developments) and SPOT.ph (people features). On mobile, which is most of your traffic in the Philippines, the blocks stack in the same order.

Wireframe (desktop; on mobile the blocks stack in the same order):

```
┌──────────────────────────────────────────────────────────────────────────┐
│ [1] HEADER  Logo · 7-item menu · Search · [Get the Thursday email]       │
│     "Week of 23–29 November · Updated Thursday"                          │
├───────────────────────────────────────────────┬──────────────────────────┤
│ [2] HERO: THIS WEEK IN CEBU — 5 PICKS         │ [3] TODAY & TOMORROW     │
│  ┌───────────────────────┐ ┌──────┐ ┌──────┐  │  5–8 compact listings    │
│  │ Pick #1 (big photo)   │ │ #2   │ │ #3   │  │  time · venue            │
│  │ cat·area·when·₱·why   │ ├──────┤ ├──────┤  │  → full calendar         │
│  └───────────────────────┘ │ #4   │ │ #5   │  │                          │
│  "Chosen by editors who live here"           │                          │
├───────────────────────────────────────────────┴──────────────────────────┤
│ [4] NEWSLETTER STRIP  "Every Thursday: the 5 best things…" [email][Join] │
│     + WhatsApp channel link · social proof (once true)                   │
├─────────────────────────────────────┬────────────────────────────────────┤
│ [5] THIS WEEKEND (Fri–Sun)          │ [6] NEW & NOTEWORTHY               │
│  6 picks + recurring markets        │  3–4 openings · "checked on [date]"│
├─────────────────────────────────────┴────────────────────────────────────┤
│ [7] BUILDERS OF CEBU — interview spotlight                               │
│  [portrait]  "pull quote" — Name, Role, Company   → Read the interview   │
│  [thumb] [thumb] [thumb]  (3 recent profiles)                            │
├─────────────────────────────────────┬────────────────────────────────────┤
│ [8] START HERE: YOUR FIRST WEEK     │ [9] NEIGHBOURHOODS GRID            │
│  tabs: (Visiting) (Moving here)     │  IT Park · CBP · Banilad/Talamban  │
│  1. Airport → city  2. SIM …        │  Lahug/Busay · Downtown & Parian   │
│                                     │  SRP · Mandaue/Mandani · Mactan    │
├─────────────────────────────────────┼────────────────────────────────────┤
│ [10] EAT & DRINK: THE LISTS         │ [11] DOABLE IN A DAY? TRIPS        │
│  ranked lists + "How we rank"       │  4 cards: time · ₱/person · verdict│
├─────────────────────────────────────┼────────────────────────────────────┤
│ [12] NEW DEVELOPMENTS TRACKER       │ [13] LIVE HERE: PRACTICAL GUIDES   │
│  project · area · developer ·       │  Cost of living · Renting ·        │
│  status · turnover year → Details   │  Healthcare · Internet · Visas     │
├─────────────────────────────────────┼────────────────────────────────────┤
│ [14] CEBU BUSINESS BRIEF            │ [15] DIRECTORY SEARCH              │
│  Monday signup + latest 3 items     │  "Find an English-speaking…"       │
│  LinkedIn follow                    │  verified badge · date checked     │
├─────────────────────────────────────┴────────────────────────────────────┤
│ [16] EVENTS FOR THE BUSINESS COMMUNITY  chambers · conferences · Breakfast│
├──────────────────────────────────────────────────────────────────────────┤
│ [17] FOOTER  About · Editorial standards · How we rank · Sponsored policy │
│  Corrections · Submit an event · Partner with us · Privacy · Socials      │
│  "An independent publication by [entity]"                                │
└──────────────────────────────────────────────────────────────────────────┘
```

Block details:

1. **Header**: logo · menu (7 items) · search · orange “Get the Thursday email” button. Small date line: “Week of 23–29 November · Updated Thursday”.
2. **Hero: This week in Cebu, 5 picks**: one large photo card for pick #1 and 4 smaller cards. Each card shows category, area, date/time, venue, price (₱) and a one-line “why go”. Label: “Chosen by editors who live here.”
3. **Side rail: Today & tomorrow**: 5–8 compact listings with time and venue, plus a link to the full calendar.
4. **Newsletter strip #1**: “Every Thursday: the 5 best things to do in Cebu this weekend. Free.” Email field and WhatsApp channel link. Add social proof (“Join 1,240 readers”) once it’s true.
5. **This weekend (Fri–Sun)**: 6 hand-picked items plus recurring markets (e.g. weekend markets with times).
6. **New & noteworthy**: 3–4 new openings (restaurants, cafés, bars, shops), each with a first-hand photo and “checked on [date]”.
7. **Builders of Cebu: interview spotlight**: big portrait, pull quote, name, role and company, “Read the interview →”, and 3 recent profile thumbnails. This is the block that makes business owners want to be featured.
8. **Start here: your first week in Cebu**: a Prague.tv-style numbered checklist with two tabs. *Visiting*: airport → city, SIM, Grab, money, safety, 3-day itinerary. *Moving here*: district, rent, bank, ACR I-Card, healthcare, internet.
9. **Neighbourhoods grid**: tiles for IT Park · Cebu Business Park · Banilad/Talamban · Lahug/Busay · Downtown & Parian · SRP · Mandaue/Mandani Bay · Mactan. Each tile has a one-line personality and “best for”.
10. **Eat & Drink: the lists**: rotating ranked lists (Best lechon, Best coffee in IT Park, Best Italian…), each with “How we rank”.
11. **Doable in a day? Islands & trips**: 4 cards with travel time, cost per person and a verdict. Links to the day-trip hub.
12. **New developments tracker**: Prague.tv-style cards showing project, area, developer, status and turnover year, with “Details →”. Facts only, sourced; no investment advice.
13. **Live here: practical guides**: Cost of living · Renting · Healthcare · Internet · Visas overview (with legal disclaimer).
14. **Cebu Business Brief**: Monday business newsletter signup, the latest 3 items (openings, expansions, events, appointments) and a LinkedIn follow button.
15. **Directory search**: “Find an English-speaking dentist, lawyer, coworking…”, with a verified badge and the date checked.
16. **Events for the business community**: next chamber events, conferences, and the Builders Breakfast (when running).
17. **Footer**: About · Editorial standards · How we rank · Sponsored-content policy · Corrections · Submit an event · Partner with us · Privacy · Socials (FB, IG, TikTok, LinkedIn, YouTube) · “An independent publication by [entity]”.

> **Design rules:** (1) The homepage changes every Thursday, so a stale homepage kills trust. (2) Every listing shows a “checked on” date. (3) Ads never above block 4. (4) Sponsored items are labelled “Partner” in the same position every time.

# 07 · Starter topic list (110 ideas)

Concrete article ideas, grouped by section. Aim for **~30 evergreen pieces before public launch**, then 2–3 new evergreen pieces a week alongside the weekly formats. Everything tagged `DATA` is a living database. Those are your defence against AI answers and copycats.

### What’s On (weekly backbone)

1. This week in Cebu: 5 editor picks `WEEKLY`
2. This weekend: 6 things worth leaving the house for `WEEKLY`
3. Free things to do in Cebu this week `WEEKLY`
4. New openings this month: restaurants, cafés, bars `WEEKLY`
5. Concerts & big gigs in Cebu: the running calendar `DATA`
6. Weekend markets in Cebu: complete list with schedules `DATA`
7. Art exhibitions & gallery openings this month `WEEKLY`
8. Happy hours & deals this week `WEEKLY`
9. Sinulog 2027 survival guide: dates, routes, where to watch, what to avoid `SEASONAL`
10. Christmas in Cebu: lights, bazaars, Simbang Gabi `SEASONAL`
11. New Year’s Eve in Cebu: fireworks spots and parties `SEASONAL`
12. Holy Week in Cebu: what’s open, traffic, where to go `SEASONAL`
13. Fiesta calendar: every town’s festival by month `DATA`
14. Kids & family: what’s on this month `WEEKLY`

### Eat & Drink

15. Cebu lechon ranked: we tasted 12 (first-hand) `EVERGREEN`
16. Best coffee shops in IT Park `EVERGREEN`
17. Best brunch in Metro Cebu `EVERGREEN`
18. Sutukil in Mactan: where and how to order `EVERGREEN`
19. Cebu’s best rooftop and sea-view bars `EVERGREEN`
20. Late-night food: open after midnight `EVERGREEN`
21. Larsian and Cebu street food: an ordering guide `EVERGREEN`
22. Best Korean restaurants in Cebu `EVERGREEN`
23. Best Japanese restaurants in Cebu `EVERGREEN`
24. The honest guide to Italian food in Cebu (by an Italian) `EVERGREEN`
25. Best restaurants for a business lunch `EVERGREEN`
26. Fine dining and tasting menus in Cebu `EVERGREEN`
27. Cheap eats under ₱200 `EVERGREEN`
28. Vegetarian and vegan Cebu `EVERGREEN`
29. 15 Cebuano dishes decoded `EVERGREEN`
30. Pasalubong: dried mangoes, danggit, otap — where to buy `EVERGREEN`

### Neighbourhoods

31. Metro Cebu explained in 5 minutes (cities, districts, map) `EVERGREEN`
32. IT Park: living, eating, working `EVERGREEN`
33. Cebu Business Park and Ayala Center `EVERGREEN`
34. Banilad and Talamban: the family districts `EVERGREEN`
35. Lahug and Busay: city views and the uplands `EVERGREEN`
36. Downtown, Colon and Parian: the heritage core `EVERGREEN`
37. SRP: SM Seaside, Il Corso and the new south `EVERGREEN`
38. Mandaue and Mandani Bay `EVERGREEN`
39. Mactan: Newtown, resorts and real life in Lapu-Lapu `EVERGREEN`
40. Talisay and Minglanilla: the affordable south `EVERGREEN`
41. Which neighbourhood fits you? A decision matrix `EVERGREEN`

### Islands & Day Trips

42. Doable in a day? 20 trips from Cebu City ranked by effort `EVERGREEN`
43. Moalboal: sardine run, turtles, where to stay `EVERGREEN`
44. Oslob whale sharks: the facts and the ethics `EVERGREEN`
45. Kawasan Falls and Badian canyoneering `EVERGREEN`
46. Bantayan Island: a long-weekend plan `EVERGREEN`
47. Malapascua and the thresher sharks `EVERGREEN`
48. Camotes Islands guide `EVERGREEN`
49. Bohol from Cebu: ferries compared `EVERGREEN`
50. Island hopping from Mactan: what is legit and what it costs `EVERGREEN`
51. Osmeña Peak and the best hikes `EVERGREEN`
52. Cebu heritage towns road trip: Carcar, Argao, Boljoon `EVERGREEN`
53. Rainy and typhoon season travel: what changes `SEASONAL`

### First Time in Cebu

54. Mactan airport to the city: every option, honestly compared `EVERGREEN`
55. SIM or eSIM in Cebu: what to buy `EVERGREEN`
56. Getting around: Grab, taxis, jeepneys, buses `EVERGREEN`
57. Money in Cebu: ATMs, cards, e-wallets, exchange `EVERGREEN`
58. Is Cebu safe? An honest guide `EVERGREEN`
59. 3 days in Cebu: the first-timer itinerary `EVERGREEN`
60. 20 things to know before your first trip to Cebu `EVERGREEN`
61. Basic Bisaya phrases that make people smile `EVERGREEN`
62. Cebu weather month by month `EVERGREEN`
63. Tipping and etiquette in Cebu `EVERGREEN`

### Living in Cebu

64. Cost of living in Cebu: three real monthly budgets `EVERGREEN`
65. Renting a condo: where to look and contract red flags `EVERGREEN`
66. Internet by neighbourhood: fiber providers compared `DATA`
67. Hospitals and clinics: where foreigners go `EVERGREEN`
68. International schools compared `EVERGREEN`
69. Visa options for living in Cebu: an overview (with lawyers) `EVERGREEN`
70. Tourist visa extensions in Cebu: the process, updated `EVERGREEN`
71. Opening a bank account as a foreigner `EVERGREEN`
72. Coworking spaces in Cebu ranked `DATA`
73. Brownouts and water interruptions: how to prepare `EVERGREEN`
74. Clubs, sports leagues and communities to join `EVERGREEN`
75. Moving to Cebu with pets `EVERGREEN`

### Money, Work & Property

76. Cebu’s economy explained for newcomers `EVERGREEN`
77. Inside Cebu’s IT-BPM industry `EVERGREEN`
78. Salaries in Cebu: what the data says `EVERGREEN`
79. Starting a business in Cebu: the overview (and who to ask) `EVERGREEN`
80. Hiring in Cebu: freelancers vs employees `EVERGREEN`
81. New developments in Metro Cebu: the tracker `DATA`
82. Buying a condo as a foreigner: the 40% rule explained `EVERGREEN`
83. Pre-selling vs ready-for-occupancy `EVERGREEN`
84. Infrastructure watch: CCLEX, BRT and what changes `EVERGREEN`
85. What rental yields really look like: available data `EVERGREEN`

### Business & People

86. Builders of Cebu: weekly interview `WEEKLY`
87. Cebu Business Brief: weekly roundup `WEEKLY`
88. Business events this week: chambers, conferences, launches `WEEKLY`
89. Cebu’s family businesses: the series `EVERGREEN`
90. Restaurateurs of Cebu: 10 interviews `EVERGREEN`
91. Hoteliers’ outlook: interviews before peak season `SEASONAL`
92. Developers who are reshaping the skyline `EVERGREEN`
93. Cebu founders and startups to watch `EVERGREEN`
94. Cebu 50: people shaping the city (annual list) `SEASONAL`
95. Best new restaurants of the year (annual awards) `SEASONAL`
96. Digital report card: how Cebu hotels and restaurants show up online `DATA`
97. State of Cebu hospitality: annual reader and owner survey `DATA`
98. Women in Cebu business `EVERGREEN`
99. Expat entrepreneurs in Cebu (with legal caveats) `EVERGREEN`

### Culture, Shopping & Directory

100. Cebu history in 10 places `EVERGREEN`
101. Heritage walk: Parian and Colon `EVERGREEN`
102. Sinulog explained: the faith behind the festival `EVERGREEN`
103. Cebuano bands and artists to know `EVERGREEN`
104. Malls of Cebu: which one for what `EVERGREEN`
105. Where to buy imported groceries `DATA`
106. English-speaking doctors and dentists (verified) `DATA`
107. Lawyers and accountants for foreigners (verified) `DATA`
108. Aircon service, movers, cleaners: who people trust `DATA`
109. Cebu-made: furniture, guitars and design brands `EVERGREEN`
110. Gift guide: made in Cebu `SEASONAL`

# 08 · Content strategy that survives AI answers

Google’s AI summaries already answer generic questions (“best beaches in Cebu”, “cost of living in Cebu”) without a click. Pew Research found users clicked a result in 8% of visits when an AI summary appeared, versus 15% without one[[11]](https://www.pewresearch.org/short-reads/2025/07/22/google-users-are-less-likely-to-click-on-links-when-an-ai-summary-appears-in-the-results/). A 2026 portal therefore cannot depend on generic SEO articles. It needs things AI cannot produce and channels it doesn’t control.

## 1. Own unique, verifiable data

| Asset | Why AI can’t replace it | Effort |
| --- | --- | --- |
| **Verified events calendar** | Freshness. AI summaries lag and get dates wrong; you publish “checked this week”. | VA: 6–8 h/week |
| **Verified directory** | Phone, hours and price checked by a human on a date | VA: rolling, 30 listings/week |
| **New developments tracker** | Structured, sourced facts nobody else compiles in English | Writer: 2 h/week |
| **First-hand photos & tests** | “We tried 12 lechon places”: original experience and images | Photographer: weekly |
| **Interviews** | Original quotes; the subject shares it to their network | You: 2 h/week |
| **Rankings & annual awards** | Opinionated, transparent criteria, a moment people talk about | Quarterly / annual |
| **Reader & owner surveys** | New numbers that others (and AI) will cite back to you | 2× a year |

## 2. Newsletter = the product

- **This Week in Cebu** (Thursday 7am): 5 picks, 3 openings, 1 interview, 1 practical tip, 1 partner slot (later). Target reading time: 3 minutes.
- **Cebu Business Brief** (Monday): openings and expansions, appointments, business events, one interview, one number of the week. Publish as a LinkedIn newsletter plus email.
- Growth: signup on every page, a “first-week checklist” PDF in exchange for email, cross-promotion with interviewees, QR codes at events (with venue permission).

## 3. Social: one idea, four formats

| Channel | Role | Format | Cadence |
| --- | --- | --- | --- |
| **Facebook** | The dominant platform in the Philippines (95.8M social identities, late 2025[[7]](https://datareportal.com/reports/digital-2026-philippines)); locals and expat groups | Weekly picks post, album of first-hand photos, event shares; your own group later | 5–7/week |
| **Instagram** | Visual proof, food, places; tourists | Carousels (“5 picks”), Reels of openings, Stories with links | 4–5/week |
| **TikTok** | Discovery among young locals and visitors | 30-second “Is it worth it?” reviews, prices on screen | 3/week |
| **LinkedIn** | Business community (your strategic goal) | Interview excerpts, Business Brief, your personal posts as editor | 3/week + newsletter |
| **WhatsApp / Viber channel** | Direct reach, no algorithm | Thursday picks link | 1–2/week |

## 4. Facebook groups: a behaviour code

Answer questions helpfully. Link only when your guide genuinely answers the question. Never spam. Credit group members’ tips (with permission). After about 6 months, start a “Cebu This Week” group that you moderate. A well-run group can become the community layer competitors don’t have.

## 5. Editorial quality rules (AI use)

- AI may: research outlines, first drafts of evergreen guides, translations, headline options, summaries of press releases, data cleaning.
- Humans must: visit places, take photos, verify every fact/price/date, write opinions and verdicts, conduct interviews, and sign the article.
- Every article shows an author, a “last checked” date and sources. Fix errors publicly and quickly.

# 09 · The ‘people with money’ playbook

This is the real business case. The portal gives you a legitimate, flattering reason to ask a busy owner for 45 minutes. Done well, each interview starts a relationship, and some of those relationships become clients, partners or investors for Americana Dev.

## The flywheel

```
1. Feature (Interview / list / award)  →  2. Share (They share it with their network)  →  3. Meet (Breakfasts, events, follow-ups)  →  4. Help (You notice digital problems)  →  5. Refer (Clients and introductions)  →  back to 1
```

## A. Builders of Cebu: the interview series

- **Who:** restaurant groups, hotel GMs and owners, developers, family conglomerates (second and third generation), founders, IT-BPM leaders, architects and designers, hospital and school directors, foreign investors.
- **Format:** 45-minute conversation at their venue; professional portrait; 1,200-word profile + 60-second video clip + LinkedIn carousel. Fixed 12 questions (story, Cebu’s future, advice, favourite places in Cebu) + 3 custom.
- **Ask:** “We’re profiling the people building Cebu, and you’re on our list.” Free, no strings. Never pitch services in the interview.
- **Pipeline:** keep a simple list of 150 target names: who, company, sector, who can introduce you, status.
- **Sources of names:** chamber directories and events (CCCI reports 800+ member companies[[12]](https://cebuchamber.org/); Mandaue Chamber 500+[[13]](https://www.mandauechamber.org/)), SunStar/Freeman business pages, developer launch events, restaurant openings, hotel GM appointments, LinkedIn.

## B. Lists, rankings & awards (people love to be on lists)

- **Cebu 50: people shaping the city** (annual; nominations open to readers, a small independent panel).
- **Best new restaurants of the year**, **Best places to work in Cebu hospitality**, **Developments to watch**.
- Publish clear criteria. **Never sell placement on a ranking**, or you destroy the asset.

## C. Cebu Business Brief (newsletter)

A weekly 3-minute read for owners and managers. It becomes the reason senior people open something from you every Monday. Over time it can carry one sponsor slot (structure permitting, see Section 13).

## D. Meetups & events

- **Builders Breakfast** (monthly from ~month 6): 12–20 people, invitation-only, hosted by a featured restaurant or hotel. One 15-minute conversation with a featured guest, then networking. Keep it small and high quality.
- **Annual awards night** (month 12–18): partner with a hotel and a Filipino co-organiser, who handles ticketing and local sales.
- Attend: chamber forums, business conferences, developer launches, tourism summits (e.g. the Cebu City Tourism Summit[[4]](https://cebudailynews.inquirer.net/786825/cebu-hosted-3-78m-of-central-visayas-4-49m-tourist-arrivals-in-2026)). Go as editor: ask questions and take notes.
- Partner, don’t compete: offer chambers and associations (CCCI, Mandaue Chamber, sector groups such as IT-BPM, hotel/restaurant and foreign business associations; verify current names and contacts) free event listings and coverage.

## E. How this turns into Americana Dev clients (without being creepy)

1. **Separate hats:** editor first. Never tie coverage to buying services. Put a disclosure on the About page: “The publisher also runs a software company.”
2. **The natural opening:** after a profile is published, send a thank-you with stats on how many people read it. Owners often ask “how do you do this?” — that is your opening.
3. **The Digital Report Card** (a data piece): an annual review of how Cebu’s hotels and restaurants show up online (site speed, booking flow, mobile). Featured businesses can request their own detailed report, which is a soft lead magnet.
4. **Contracts and invoices go through Americana Dev LLC (US).** Keep client relationships with foreign entities or remote engagements where possible. Before taking a Philippine client, check with a lawyer how to do it compliantly (Section 13).
5. **Track it:** a simple CRM column, “met via portal”, so you can measure the real return of the project.

> **Realistic expectation (ESTIMATE):** 50 interviews plus 12 breakfasts in year one is roughly 150–250 meaningful business contacts. With a conversion rate of 2–3% to a paid project, that is 3–6 projects over 24 months. That is the base-case assumption of 4 projects × $8,000 used in Section 12.

# 10 · Operations: time, team, workflow

## Your time budget: 6–8 hours per week

| Task | Hours/week | Notes |
| --- | --- | --- |
| One interview (prep, meeting, review the draft) | 2.0 | Writer transcribes and drafts; you edit tone and facts |
| Editorial meeting + choosing the 5 weekly picks | 1.0 | Tuesday, 30–60 minutes with writer and VA |
| Editing / approving articles and newsletter | 1.5 | Final read of everything published |
| Networking (events, coffees, follow-ups) | 2.0 | This is the goal, so protect it |
| LinkedIn posts as editor | 0.5 | AI helps draft; your voice |
| **Total** | **7.0** | Months 0–1 setup: expect 10–12 h/week |

## Small team (Filipino, part-time, remote-friendly)

| Role | Responsibilities | Load | Cost (ASSUMPTION) |
| --- | --- | --- | --- |
| **Writer-photographer** (Cebu-based; English-fluent; loves food and events) | Visits places, photos, drafts guides and openings, transcribes interviews, social media posts | ~20 h/week | US$350–700/month depending on experience |
| **VA / researcher** (can be remote) | Events calendar, directory verification calls, newsletter assembly, scheduling interviews, CRM | ~10–15 h/week | US$200–450/month |
| **Optional later:** video editor, second writer, sales partner (Filipino entity) | Reels/TikTok, more coverage, local sponsorship sales | as needed | per piece / commission |

Cost ranges are planning assumptions for freelancers. Check current local rates when you hire. Engage contractors through the US LLC, with written contracts. Ask your lawyer and accountant about the right arrangement (contractor vs employee) in the Philippines.

## Weekly rhythm

| Day | What happens | Who |
| --- | --- | --- |
| Mon | Cebu Business Brief goes out. VA collects next week’s events (FB pages, venues, ticketing sites, submissions). | VA, you approve |
| Tue | Editorial meeting: pick the 5 + weekend 6; assign visits; interview of the week confirmed. | All |
| Wed | Writer visits/photos; AI-assisted drafts; you edit. Directory verification calls. | Writer, VA |
| Thu | **Homepage refresh + This Week in Cebu newsletter (7am)**; social posts. | Writer, VA |
| Fri | Interview published (with video clip) + LinkedIn push; evergreen piece published. | You, writer |
| Sat–Sun | Writer at 1–2 events/markets for first-hand content (comp time on weekdays). | Writer |

## Annual editorial calendar (anchor moments)

| Month | Anchor | Month | Anchor |
| --- | --- | --- | --- |
| Jan | Sinulog (biggest traffic month; tourism peaks in January) | Jul | Mid-year “best new restaurants so far”; rainy-season guides |
| Feb | Valentine’s dining; Chinese New Year | Aug | Back-to-school; schools guide |
| Mar–Apr | Summer beaches; Holy Week guide; Kadaugan sa Mactan | Sep–Oct | Cebu 50 nominations; Halloween; developer launch season |
| May | Fiesta season; island trips | Nov | Christmas bazaars; awards night prep |
| Jun | Rainy-season indoor guides; mid-year property update | Dec | Christmas & NYE; year-in-review; “Cebu 50” published |

# 11 · Timeline, milestones & KPIs

Timeline (from the PDF’s Gantt chart):

| Phase | Months | Bar (M0 → M24, one ▇ per month) |
|---|---|---|
| Setup | M0–1 | `▇` |
| MVP + first 10 interviews | M1–3 | `·▇▇` |
| Grow the weekly habit | M3–6 | `···▇▇▇` |
| Community + first revenue | M6–12 | `······▇▇▇▇▇▇` |
| Scale or pivot | M12–24 | `············▇▇▇▇▇▇▇▇▇▇▇▇` |

**Milestones:** M1 Launch · M3 10 interviews · M6 first Builders Breakfast · M12 Cebu 50 list published and local-sales structure decided · M18 Awards night · M24 Review.

| Phase | What you do | Milestones |
| --- | --- | --- |
| **M0–1 Setup** | Lawyer consult (visa + structure). Choose name; buy domains; reserve social handles. Write About and editorial-standards pages. Hire writer-photographer + VA. Build target list of 150 people. Book the first 10 interviews. Draft 15 evergreen guides. Set up newsletter + simple CRM. | Legal memo in hand · team hired · 10 interviews booked · soft launch to friends |
| **M1–3 MVP** | Public launch with: weekly What’s On, 30 evergreen guides, 6 neighbourhood guides, first-week checklist, 10 published interviews. Start both newsletters. FB/IG/LinkedIn daily rhythm. | 10 interviews live · 12 weekly issues sent · 30 guides · 300–1,000 subscribers |
| **M3–6 Habit** | Events calendar and directory v1 (200 verified listings). Developments tracker. TikTok. First rankings (lechon, coffee). Affiliate links on stay and day-trip guides. Approach chambers for event-listing partnerships. | 25 interviews · directory 200 · first ranking published · first Breakfast planned |
| **M6–12 Community + first revenue** | Monthly Builders Breakfast. Facebook group. Display ads. Foreign or brand newsletter sponsors. Cebu 50 nominations. **Decide the local-sales structure** (Filipino partner/entity) before selling to local businesses. | 50 interviews · 6 breakfasts · Cebu 50 published · structure decided · first Americana lead |
| **M12–24 Scale or pivot** | Annual awards night with partners. Second writer. Partner-run sponsored features and directory upgrades. Annual Digital Report Card and hospitality survey. Formal review at M18 and M24 against kill criteria. | 100 interviews · awards held · revenue covering costs (base case ~M18) · 3–6 Americana projects |

## KPIs by phase (targets are ASSUMPTIONS for planning; base case)

| KPI | M3 | M6 | M12 | M24 |
| --- | --- | --- | --- | --- |
| Interviews published (cumulative) | 10 | 25 | 50 | 100 |
| Newsletter subscribers (both lists) | 500 | 1,000 | 3,500 | 10,000 |
| Monthly website users | 2,000 | 8,000 | 25,000 | 80,000 |
| Newsletter open rate | >45% | >45% | >40% | >40% |
| Verified directory listings | 50 | 200 | 500 | 1,200 |
| Business contacts in CRM (met in person) | 20 | 60 | 150 | 350 |
| Americana Dev qualified leads / projects won (cumulative) | 0 | 2 / 0 | 6 / 1 | 15 / 4 |
| Portal revenue per month (ESTIMATE, base model) | $0 | $100 | $600 | $2,300 |

# 12 · Business plan & 24-month scenarios

> **Everything in this section is an ESTIMATE built on ASSUMPTIONS, not a forecast of fact.** Numbers are in US dollars, rounded to the nearest $100. They exclude the value of your own time and any taxes. Local revenue lines (sponsored features, directory, events) assume a compliant structure is in place from month 12 (Section 13). Without that structure, set those lines to zero.

## Revenue streams

| Stream | How it works | When | Legal note |
| --- | --- | --- | --- |
| **Affiliates** (e.g. Agoda, Booking.com, Klook) | Commission on hotel and tour bookings from stay guides and day-trip pages. Rates vary by program, so check each program’s current terms. | From M4 | Paid by foreign platforms to the US LLC: the lowest-risk stream |
| **Display ads** | Programmatic ads; low RPM on Philippine traffic (we assume ~$2–3 per 1,000 pageviews) | From M6 | Foreign ad network paying the US LLC |
| **Newsletter sponsorships** | One clearly labelled slot per issue; best buyers are international brands, airlines, travel and remote-work services | From M9 | Prefer foreign sponsors at first |
| **Sponsored features & directory upgrades** | Labelled “Partner” stories; enhanced listings (photos, menu, booking link). Never paid rankings. | From M12 | **Local sales via a Filipino partner/entity only** |
| **Events** | Breakfast sponsorship by a venue; awards night tickets and sponsors | From M12 | Co-organised and ticketed by a Filipino partner |
| **Lead-gen for Americana Dev** | The strategic return: projects from relationships (not counted as portal revenue) | From M6 | Contract structure: see Section 13 |

## Monthly cost assumptions

| Cost line (per month unless noted) | Conservative | Base | Optimistic |
| --- | --- | --- | --- |
| Writer/photographer (part-time) | $350 | $550 | $700 |
| Second writer (from M12) | — | — | $500 |
| VA: calendar & directory | $200 | $350 | $450 |
| Tools, hosting, newsletter, AI | $80 | $150 | $250 |
| Networking & meetups | $50 | $150 | $300 |
| Social promotion | $50 | $100 | $250 |
| Accounting/compliance (from M12) | $50 | $100 | $150 |
| One-off setup in M1 (legal consult, domains, branding, camera gear) | $2,100 | $3,100 | $4,100 |

Revenue lines ramp linearly from their start month to the month-24 level shown in the revenue-mix table. Costs start in month 1–3 as listed.

## Three scenarios: headline results (24 months, ESTIMATES)

| Metric | Conservative | Base | Optimistic |
| --- | --- | --- | --- |
| Portal revenue, year 1 | $500 | $2,200 | $5,900 |
| Portal revenue, year 2 | $3,000 | $18,100 | $52,400 |
| **Portal revenue, 24 months** | $3,500 | $20,300 | $58,300 |
| Costs, 24 months (incl. setup) | $19,600 | $34,400 | $57,400 |
| **Portal net result, 24 months** | −$16,100 | −$14,000 | $900 |
| Monthly revenue in month 24 | $400 | $2,300 | $6,700 |
| Monthly costs in month 24 | $800 | $1,400 | $2,600 |
| Monthly break-even (revenue ≥ costs) | not within 24 months | M18 | M15 |
| Americana Dev projects won via portal (assumed) | 1 × $5,000 | 4 × $8,000 | 8 × $10,000 |
| **Project value for Americana Dev (gross, ESTIMATE)** | **$5,000** | **$32,000** | **$80,000** |
| Traffic assumption at M24 (monthly users / subscribers) | 25k / 3k | 80k / 10k | 200k / 25k |

**Monthly portal revenue vs monthly costs by scenario (ESTIMATES; this table replaces the PDF chart; M1 costs include one-off setup):**

| Month | Conservative revenue | Conservative costs | Base revenue | Base costs | Optimistic revenue | Optimistic costs |
|---|---:|---:|---:|---:|---:|---:|
| M1 | $0 | $2,200 | $0 | $3,200 | $0 | $4,400 |
| M2 | $0 | $700 | $0 | $1,200 | $0 | $1,700 |
| M3 | $0 | $700 | $0 | $1,300 | $0 | $2,000 |
| M4 | $0 | $700 | $0 | $1,300 | $100 | $2,000 |
| M6 | $0 | $700 | $100 | $1,300 | $300 | $2,000 |
| M9 | $100 | $700 | $300 | $1,300 | $800 | $2,000 |
| M12 | $100 | $800 | $600 | $1,400 | $1,600 | $2,600 |
| M15 | $200 | $800 | $1,000 | $1,400 | $2,900 | $2,600 |
| M18 | $200 | $800 | $1,400 | $1,400 | $4,200 | $2,600 |
| M21 | $300 | $800 | $1,900 | $1,400 | $5,400 | $2,600 |
| M24 | $400 | $800 | $2,300 | $1,400 | $6,700 | $2,600 |

Chart: monthly portal revenue (solid) vs monthly costs (dashed) per scenario, ESTIMATES. Month-1 setup costs are left out of the chart for readability.

## Revenue mix: month 24 (monthly) and 24-month total (ESTIMATES)

| Stream | Conservative M24/mo | Conservative 24-mo | Base M24/mo | Base 24-mo | Optimistic M24/mo | Optimistic 24-mo |
|---|---:|---:|---:|---:|---:|---:|
| Affiliates (hotels/tours) | $200 | $1,600 | $600 | $6,600 | $1,500 | $16,500 |
| Display ads | $100 | $1,000 | $400 | $4,000 | $1,200 | $12,000 |
| Newsletter sponsorships | $100 | $800 | $400 | $3,400 | $1,200 | $10,200 |
| Sponsored features & directory | $0 | $0 | $600 | $4,200 | $1,800 | $12,600 |
| Events & meetups (net) | $0 | $0 | $300 | $2,100 | $1,000 | $7,000 |
| **Total** | **$400** | **$3,500** | **$2,300** | **$20,300** | **$6,700** | **$58,300** |

> **Reading the numbers:** In the base case the portal costs you about $14,000 net over 24 months (roughly $600/month) and covers its monthly costs from around M18. The investment is justified if the relationships produce even 2 decent Americana Dev projects. In the conservative case, cut costs (VA only, write more yourself) and lean even harder on interviews. In the optimistic case, the portal becomes a small, self-funding media asset with real resale and partnership value.

## Key assumptions to test early

- Can you book 10 interviews in 30 days? (This tests the networking thesis directly.)
- Do newsletter opens stay above 40%? (This tests whether the content is wanted.)
- Can the writer-photographer produce 3 publishable pieces a week? (This tests operations.)
- Does any interviewee ask about your digital work within 6 months? (This tests the lead-gen thesis.)

# 13 · Legal & visa cautions

> **Not legal advice.** This summarises public sources as of November 2026 so you can have a well-prepared conversation with a lawyer. Philippine rules change, and how they are interpreted depends on facts. **Before you invoice any Philippine business, run paid events, or hire locally, consult a Cebu immigration lawyer and a corporate lawyer.**

## 1. Your visa status

- A temporary visitor (9(a)) visa is for tourism and permitted visitor activities, not employment. Visa-free nationals can extend their stay, up to a cumulative maximum (36 months is commonly cited), at BI discretion[[14]](https://immigration.gov.ph/visas/visa-waiver/).
- To work for a Philippine employer, foreigners generally need a **9(g) pre-arranged employment visa** petitioned by a Philippine-based company[[15]](https://immigration.gov.ph/pre-4-arranged-employment-visa-9g/)[[16]](https://immigration.gov.ph/faqs/), and the employer must first obtain a DOLE **Alien Employment Permit (AEP)**, which includes a labour-market test (publication of the vacancy)[[17]](https://www.alburolaw.com/wp-content/uploads/2025/09/012125-DO-248-25-New-Rules-and-Regulations-on-the-Employment-of-Foreign-Nationals-in-the-Philippines.pdf). Tourist visas can be converted to 9(g) at the BI[[18]](https://consular.dfa.gov.ph/visa-faqs/). Short engagements may use a Special Work Permit (ask your lawyer).
- The **Digital Nomad Visa** was authorised by EO 86[[19]](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/5/98965), but reports as of late 2026 say it is not yet operational (no implementing guidelines or application channel)[[20]](https://guide.genki.world/philippines-digital-nomad-visa/). Don’t plan around it until the DFA opens applications.
- **Grey zones to raise with the lawyer:** (a) running a website from Cebu for a US company; (b) doing in-person interviews and photo shoots; (c) organising or hosting events; (d) selling sponsorships to, or doing paid projects for, Cebu businesses. Items (c) and especially (d) look most like local work.

## 2. Mass-media ownership

- The Constitution (Art. XVI, Sec. 11) limits ownership and management of **mass media** to Filipino citizens or wholly Filipino-owned and managed entities[[21]](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/45/25590). The same section limits the **advertising industry** to entities at least 70% Filipino-owned, with Filipino executive officers[[21]](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/45/25590).
- The Foreign Investment Negative List keeps mass media at 0% foreign equity, **“except recording and internet business”**[[22]](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/5/95421). That internet exception is narrow: DOJ Opinion No. 40 (1998) defines “internet business” as access providers that only carry messages, not create content[[23]](https://chanrobles.com/ecommercedojopiniono0401998.htm). The 13th Negative List (EO 113, effective May 2026) keeps the same reservation, according to a 2026 law-firm summary[[24]](https://ttfc.law/blog/2026-04-16-foreign-ownership-rights-foreign-investors-philippines/).
- The SEC has treated digital platforms that disseminate information to the public as mass media[[25]](https://ablola.co/2017/07/24/sec-opinion-no-17-07-foreign-equity-limits-for-mass-media-platforms/). **So it is genuinely unclear, and arguably risky, whether a Cebu-focused content website run by a foreigner counts as “mass media”**, especially if it operates through a Philippine company or sells advertising locally.

## 3. Safer structure (to validate with a lawyer)

| Phase | Structure | Why |
| --- | --- | --- |
| **Now (M0–12)** | Site owned and operated by **Americana Dev LLC (US)**; positioned as a lifestyle **guide/magazine** (no news, politics or crime). Revenue only from foreign sources: affiliates, international ad networks, foreign sponsors. Contributors engaged by the US LLC under written contracts. No invoices to Philippine businesses. | No Philippine entity and no local sales; minimises the mass-media, advertising and work-permit issues (it does not eliminate them) |
| **Later (M9–18)** | A **Filipino partner or Filipino-owned entity** handles local sales (sponsored features, directory upgrades, events, ticketing), possibly under a licence or content agreement. Lawyer to check anti-dummy and control issues: a Filipino entity must be genuinely Filipino-controlled, not a front. | Local revenue without a foreigner owning or managing a local media business |
| **If you stay long-term** | Explore a proper visa (e.g. 9(g) through a legitimate employer, investor routes, or others your lawyer recommends). | Lets you work openly and take Philippine clients |

## 4. Other compliance basics

- **Data privacy:** newsletter lists, directory data and CRM contain personal data, so follow the Data Privacy Act (RA 10173)[[26]](https://privacy.gov.ph/data-privacy-act/). Publish a privacy notice, get consent, and don’t buy lists.
- **Disclosure:** label sponsored content and affiliate links clearly. It is required for trust anyway.
- **Photos and people:** get written consent for portraits; respect venue rules; credit sources.
- **Defamation:** honest reviews are fine, but stick to verifiable facts and fair opinion. Avoid naming individuals in negative contexts. Cyber-libel is a criminal offence in the Philippines, so ask your lawyer how it applies to reviews.
- **Property content:** facts only; no investment advice and no acting as a broker or agent (real-estate brokerage is a regulated profession).
- **Taxes:** US LLC income and your personal tax residency need an accountant’s view (US and Philippine rules).

> **Questions to bring to the lawyer (one 1–2 hour consult):** (1) Can I run this site from Cebu under my US LLC on my current visa? Which activities should I avoid? (2) Is an English lifestyle guide “mass media” for Art. XVI purposes? (3) What is the cleanest way for a Filipino partner to sell local sponsorships and events? (4) What is my best visa path if this grows? (5) Can Americana Dev take Philippine clients, and how? (6) Data-privacy registration needs?

## 5. Update after the PDF: your 40% stake in a Filipino “IT Consulting” company

> **Not legal advice.** This adds facts from a later conversation. You are a **40% shareholder in a Philippine company registered with the SEC as “IT Consulting”**. The points below are checked against the sources already gathered for §13 (plus the Anti-Dummy Law and Revised Corporation Code). A Cebu corporate lawyer must confirm them.

### Can the Filipino IT company own or run the portal? Most likely no.

| Issue | Rule | What it means for a company with 40% foreign equity |
|---|---|---|
| **Mass media** | Ownership *and management* limited to Filipino citizens or entities **wholly** Filipino-owned and managed [[21]](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/45/25590). On the Negative List at 0% foreign equity; the “internet business” exception covers access providers, not content publishers [[22]](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/5/95421)[[24]](https://ttfc.law/blog/2026-04-16-foreign-ownership-rights-foreign-investors-philippines/). The SEC has treated content-disseminating digital platforms as mass media [[25]](https://ablola.co/2017/07/24/sec-opinion-no-17-07-foreign-equity-limits-for-mass-media-platforms/). | If the portal counts as mass media, a company that is 40% foreign-owned cannot own it, and you, as a foreigner, could not manage it. |
| **Advertising** | Only entities at least **70% Filipino-owned** (max 30% foreign equity) may engage in the advertising industry; foreign board seats are limited to proportionate equity; **all executive and managing officers must be Filipino** [[21]](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/45/25590). | 40% foreign equity is above the 30% cap, so selling ads or sponsorships through this company is a problem. |
| **Primary purpose (SEC)** | The company’s Articles of Incorporation state an IT-consulting purpose. Adding publishing or advertising requires amending the Articles, which needs board and stockholder approval and SEC approval (Revised Corporation Code, Sec. 15) [[30]](https://lawphil.net/statutes/repacts/ra2019/ra_11232_2019.html). | An amendment alone doesn’t fix the ownership problem. It just makes the company’s purpose match the activity. |
| **Mayor’s/business permit** | Local business permits are issued per line of business by the city (LGU). A new activity generally needs the permit updated. Confirm with the Cebu City business permits office. | More paperwork, and it still doesn’t solve the ownership rules above. |
| **Anti-Dummy Law (CA 108)** | Prohibits Filipinos lending their names or citizenship to evade nationality rules, prohibits simulating Filipino ownership, and prohibits foreigners intervening in management, operation, administration or control of reserved activities (as officer, employee or labourer, paid or not; only authorized technical personnel are excepted). Penalties: **5–15 years’ imprisonment**, fines of at least the value of the right (min. ₱5,000), and forfeiture; corporate officers are liable [[27]](http://www.lis.dar.gov.ph/documents/3040)[[28]](https://jur.ph/law/summary/amending-c-a-no-108-as-amended-anti-dummy-law)[[29]](https://www.lexmundi.com/media/n0qf1apg/guide_philippines.pdf). Control through contracts (management, content, airtime/sales arrangements) can also be attacked [[31]](https://ndvlaw.com/the-constitutional-ban-on-foreign-ownership-in-philippine-broadcasting/). | **Never use nominees, dummies, “trust” shareholders or side agreements** to make a foreign-controlled portal look Filipino. |

### Your personal work authorization (unchanged by being a shareholder)

- Owning 40% of a Philippine company does **not** authorise you to work in it. To work for or in any Philippine company, including as an operating officer, you still need a **9(g) pre-arranged employment visa** [[15]](https://immigration.gov.ph/pre-4-arranged-employment-visa-9g/)[[16]](https://immigration.gov.ph/faqs/) and a DOLE **Alien Employment Permit (AEP)** [[17]](https://www.alburolaw.com/wp-content/uploads/2025/09/012125-DO-248-25-New-Rules-and-Regulations-on-the-Employment-of-Foreign-Nationals-in-the-Philippines.pdf).
- Under DOLE DO 248 (2025), foreign nationals hired into corporate-officer positions named in the Articles, By-laws or GIS are exempt only from the **publication** (labour-market test) step, **not** from needing an AEP [[17]](https://www.alburolaw.com/wp-content/uploads/2025/09/012125-DO-248-25-New-Rules-and-Regulations-on-the-Employment-of-Foreign-Nationals-in-the-Philippines.pdf).
- Even with a 9(g) and AEP, the Anti-Dummy Law still bars you from managing a mass-media business [[27]](http://www.lis.dar.gov.ph/documents/3040)[[29]](https://www.lexmundi.com/media/n0qf1apg/guide_philippines.pdf).

### Structure options (to validate with a lawyer)

| | Option (a): separate Filipino media entity | Option (b): portal stays under Americana Dev LLC |
|---|---|---|
| **Who owns and runs the portal** | A **separate, genuinely 100% Filipino-owned and Filipino-managed** entity (real Filipino partners with their own capital and real editorial and commercial control) | **Americana Dev LLC (US)**, positioned as a lifestyle guide/magazine, not news |
| **Local sales** (sponsored features, directory upgrades, events) | Done by the Filipino entity | None. Foreign-only revenue (affiliates, international ad networks, foreign sponsors) |
| **Your role** | Supplier, not manager: your IT company or Americana Dev LLC provides **tech, design and hosting under an arm’s-length service contract**, with no editorial, management or sales control | Publisher abroad. Work-permit questions about doing the work from Cebu remain open (see §13.1) |
| **Where IT projects from contacts go** | To your IT company (if you’re authorised to work there) or to Americana Dev LLC | **Route IT projects from portal contacts to the Filipino IT Consulting company** (whose purpose fits) or to Americana Dev LLC |
| **Main risks** | The contract must not become de facto control (Anti-Dummy Law, control by contract); you need a trustworthy partner | Mass-media classification still unclear; no local revenue; your own visa status |
| **When** | Later (M9–18), when local revenue is worth it | Now (M0–12) |

**Lawyer checklist (additions):** (1) Does our IT company’s current purpose and permit cover web development for Philippine clients? (2) Can I legally work there today, or do I need a 9(g) + AEP first? (3) If we set up a separate Filipino media entity, which service-contract terms keep it compliant? (4) Is option (b) acceptable while I live in Cebu on a tourist visa?

# 14 · Risks, kill criteria & first 30 days

## Risk register

| Risk | Likelihood | Impact | Mitigation |
| --- | --- | --- | --- |
| Visa or work-permit problem | Medium | Very high | Lawyer before launch; no local invoicing; Filipino partner for local sales |
| Mass-media / foreign-ownership challenge | Low–medium | High | Guide not news; US entity; foreign revenue; legal memo on file |
| Your time gets eaten by client work | High | High | Fixed 7 h/week calendar block; team does recurring work; newsletter-first scope |
| Weak traffic due to AI answers | High | Medium | Data assets, newsletter and social; traffic is not the main goal |
| Writer leaves / quality drops | Medium | Medium | Style guide, templates, a bench of 2–3 freelancers |
| Seen as “foreign expat site” | Medium | Medium | Filipino writers and bylines; Cebuano voices; cover locals’ interests, not only expats’ |
| Conflict of interest (coverage ↔ Americana sales) | Medium | High (trust) | Disclosure; never sell rankings; editorial independence policy |
| Competitor copies the format | Medium | Low–medium | Relationships and an archive of interviews can’t be copied; move fast |
| Negative-review dispute / legal threat | Low | Medium | Fact-checking, fair language, corrections policy |

## Kill (or pivot) criteria: decide honestly

| Checkpoint | Stop or pivot if… | Pivot option |
| --- | --- | --- |
| **Day 30** | The lawyer says the structure is not workable on your visa, or you can’t book 5 interviews | Run only the Business Brief + interviews as a LinkedIn newsletter |
| **Month 6** | <15 interviews published, <500 subscribers, or open rate <30% | Narrow to Business & People only (B2B newsletter) |
| **Month 12** | Zero qualified Americana leads *and* <2,000 subscribers | Hand the portal to a Filipino partner for a revenue share or sell it; keep the network |
| **Month 18** | Monthly loss still >$1,000 with no lead flow | Cut to VA + newsletter only, or close |

## First 30 days: action checklist

### Week 1: Decide & protect

- [ ] Book a Cebu immigration + corporate lawyer consult (bring the questions in Section 13)
- [ ] Shortlist 3 names; gut-check with 10 people
- [ ] Check domains and trademarks; buy domain(s); reserve FB, IG, TikTok, LinkedIn, YouTube handles
- [ ] Write the one-page editorial charter (positioning, tone, independence, sponsored policy)

### Week 2: Team & targets

- [ ] Post briefs for writer-photographer and VA; run paid test assignments (1 article, 10 event listings)
- [ ] Build the target list of 150 “Builders of Cebu” names
- [ ] Write the 12 standard interview questions and the consent/release form
- [ ] Send the first 20 interview invitations; aim to book 10

### Week 3: Content core

- [ ] Don’t publish yet. Draft 15 evergreen guides (first-week checklist, airport, SIM, Grab, money, 6 neighbourhoods, 3 food lists)
- [ ] Do the first 3 interviews + portraits
- [ ] Collect the next 4 weeks of events into a simple calendar sheet
- [ ] Design newsletter templates for both emails

### Week 4: Soft launch

- [ ] Send issue #0 of This Week in Cebu to 50 friends and contacts; ask for feedback
- [ ] Publish the first interview + 10 guides; announce on LinkedIn as editor
- [ ] Join and contribute to 5 Cebu Facebook groups (helpful, no spam)
- [ ] Attend 1 chamber or business event as editor; set up CRM with a “met via portal” column
- [ ] Review: interviews booked? Team working? Lawyer’s answer? Then decide go/no-go for public launch

# 15 · Sources

Websites reviewed for structure (opened 25 Nov 2026): <https://prague.tv/>, <https://whatsonmnl.com/>, <https://www.timeout.com/manila>, <https://www.wheninmanila.com/>, <https://www.spot.ph/>, <https://settlecebu.com/>, <https://cebu.ph/>, <https://tourism.cebu.gov.ph/>, <https://cebudestinations.com/>, <https://www.cebuexpat.com/>, <https://www.sunstar.com.ph/cebu/lifestyle>, <https://cebudailynews.inquirer.net/>, <https://allevents.in/cebu-ph>. Domain checks used public RDAP (rdap.verisign.com) on 25 Nov 2026.

1. Visit Central Visayas – Tourism data (DOT-7 via DEPDev VII, full-year 2025) — <https://visitcentralvisayas.ph/tourism-data/>
2. Aboitiz InfraCapital – MCIA handled 11.6M passengers in 2025 — <https://aboitizeyes.aboitiz.com/infrastructure/aboitiz-infracapital-airports-welcome-over-16m-passengers-in-2025/>
3. Wikipedia – Metro Cebu (PSA 2024 census figures) — <https://en.wikipedia.org/wiki/Metro_Cebu>
4. Cebu Daily News – Cebu hosted 3.78M of Central Visayas’ 4.49M arrivals, Jan–Sep 2026 (Nov 2026) — <https://cebudailynews.inquirer.net/786825/cebu-hosted-3-78m-of-central-visayas-4-49m-tourist-arrivals-in-2026>
5. Cebu Daily News – Foreign arrivals in Central Visayas 2025 (Apr 2026) — <https://cebudailynews.inquirer.net/716477/foreign-arrivals-in-central-visayas-south-korea-still-leads-japan-rises-fast>
6. Wikipedia – Cebu City (PSA 2024 census: 965,332) — <https://en.wikipedia.org/wiki/Cebu_City>
7. DataReportal – Digital 2026: The Philippines — <https://datareportal.com/reports/digital-2026-philippines>
8. The Freeman – Cebu still leads as top BPO hub outside Metro Manila (Jul 2025) — <https://www.philstar.com/the-freeman/cebu-business/2025/07/31/2462049/cebu-still-leads-top-bpo-hub-outside-metro-manila>
9. SunStar – Cebu solidifies lead in IT-BPM boom — <https://www.sunstar.com.ph/cebu/cebu-solidifies-lead-in-it-bpm-boom>
10. 3D Academy blog – Expat communities and events in Cebu (cites Cebu Expats FB group size) — <https://3d-universal.com/en/blogs/expat-communities-and-events-in-cebu.html>
11. Pew Research Center – Google users are less likely to click on links when an AI summary appears (Jul 2025) — <https://www.pewresearch.org/short-reads/2025/07/22/google-users-are-less-likely-to-click-on-links-when-an-ai-summary-appears-in-the-results/>
12. Cebu Chamber of Commerce and Industry (CCCI) — <https://cebuchamber.org/>
13. Mandaue Chamber of Commerce and Industry — <https://www.mandauechamber.org/>
14. Bureau of Immigration – Temporary Visitor (9A) visa waiver & extensions — <https://immigration.gov.ph/visas/visa-waiver/>
15. Bureau of Immigration – Pre-arranged Employment Visa 9(g) — <https://immigration.gov.ph/pre-4-arranged-employment-visa-9g/>
16. Bureau of Immigration – FAQs — <https://immigration.gov.ph/faqs/>
17. DOLE Department Order No. 248, s. 2025 – Rules on employment of foreign nationals (AEP) — <https://www.alburolaw.com/wp-content/uploads/2025/09/012125-DO-248-25-New-Rules-and-Regulations-on-the-Employment-of-Foreign-Nationals-in-the-Philippines.pdf>
18. DFA Office of Consular Affairs – Visa FAQs (tourist-to-work visa) — <https://consular.dfa.gov.ph/visa-faqs/>
19. EO No. 86 – Digital Nomad Visa (Supreme Court E-Library) — <https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/5/98965>
20. Genki – Philippines digital nomad visa 2026: status (not yet operational) — <https://guide.genki.world/philippines-digital-nomad-visa/>
21. 1987 Constitution, Art. XVI (Sec. 11: mass media & advertising) – Supreme Court E-Library — <https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/45/25590>
22. Executive Order No. 175 – 12th Regular Foreign Investment Negative List — <https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/5/95421>
23. DOJ Opinion No. 40, s. 1998 – Is the Internet mass media? (Chan Robles) — <https://chanrobles.com/ecommercedojopiniono0401998.htm>
24. TTFC Law – Foreign ownership rights in the Philippines, 2026 guide (13th Negative List, EO 113) — <https://ttfc.law/blog/2026-04-16-foreign-ownership-rights-foreign-investors-philippines/>
25. Ablola & Co. – summary of SEC Opinion No. 17-07 (digital platforms as mass media) — <https://ablola.co/2017/07/24/sec-opinion-no-17-07-foreign-equity-limits-for-mass-media-platforms/>
26. National Privacy Commission – Data Privacy Act of 2012 (RA 10173) — <https://privacy.gov.ph/data-privacy-act/>
27. Commonwealth Act No. 108 (Anti-Dummy Law) as amended – text of Secs. 1 and 2-A (DAR Legal Information System) — <http://www.lis.dar.gov.ph/documents/3040>
28. Jur.ph – Summary: Amending C.A. No. 108, as amended (Anti-Dummy Law) — <https://jur.ph/law/summary/amending-c-a-no-108-as-amended-anti-dummy-law>
29. Lex Mundi – Country Guide Philippines (Anti-Dummy Law section: foreign management, directors, penalties) — <https://www.lexmundi.com/media/n0qf1apg/guide_philippines.pdf>
30. Republic Act No. 11232 – Revised Corporation Code (Sec. 15, amendment of Articles of Incorporation) – Lawphil — <https://lawphil.net/statutes/repacts/ra2019/ra_11232_2019.html>
31. NDV Law – The constitutional ban on foreign ownership in Philippine broadcasting (control via contracts) — <https://ndvlaw.com/the-constitutional-ban-on-foreign-ownership-in-philippine-broadcasting/>

Affiliate programs mentioned (check current terms): [partners.agoda.com](https://partners.agoda.com/) · [Booking.com Affiliate Partner Programme](https://www.booking.com/affiliate-program/v2/index.html) · [affiliate.klook.com](https://affiliate.klook.com/).

# 16 · Build spec for Claude Code (v1): a starting point

> **Status: STARTING POINT, not a final spec.** This translates the plan above into something buildable. It is **stack-agnostic**: the plan doesn’t require any framework (Luca works in Laravel and Django; either fits). Anything marked *later* is out of scope for v1. Where the plan implies a rule (e.g. “checked on” dates, sponsored labels, never-paid rankings), it is written as a **requirement**. Business, legal and editorial rationale lives in §1–§14; the brand name is a placeholder (`{SITE}`) until the domain and trademark are confirmed (§4).

## 16.1 Product goals for v1 (from §1, §5, §11)

1. Publish a **weekly What’s On** (5 picks + weekend picks + today/tomorrow) that refreshes every Thursday.
2. Publish **evergreen guides** (first-week checklist, neighbourhoods, eat & drink lists), about 30 at launch.
3. Publish **Builders of Cebu interviews** (10 at launch, then weekly).
4. Capture **newsletter signups** for two lists: *This Week in Cebu* (Thu) and *Cebu Business Brief* (Mon).
5. Make every listing show **who checked it and when**, and keep editorial and sponsored content visibly separate.
6. Be fast on mobile (most traffic will be mobile in the Philippines).

## 16.2 Site map / routes

Slugs are suggestions. All list pages are paginated and filterable where noted. `v1` = must ship at launch; `v1.1` = within months 3–6; `later` = months 6–24.

| Route | Page | Content source | Phase |
|---|---|---|---|
| `/` | Homepage (blocks in §16.3) | mixed | v1 |
| `/whats-on/` | What’s On hub: this week’s 5 picks, weekend, today & tomorrow | Event + curated pick sets | v1 |
| `/whats-on/this-week/` · `/whats-on/this-weekend/` · `/whats-on/today/` | Curated views | Event | v1 |
| `/events/` | Events calendar (filters: date range, area, category, free, recurring) | Event | v1 (simple list) → v1.1 (calendar UI + filters) |
| `/events/{slug}/` | Event detail | Event | v1 |
| `/events/submit/` | Submit an event (free; goes to moderation) | Event (status=submitted) | v1.1 |
| `/eat-drink/` · `/eat-drink/{slug}/` | Eat & Drink hub, articles, reviews | Article, RankingList | v1 |
| `/neighbourhoods/` · `/neighbourhoods/{area-slug}/` | Area index (+ map later) and area guide | Area | v1 (6 core areas) |
| `/day-trips/` · `/day-trips/{slug}/` | Islands & day trips hub, “Doable in a day?” | Article (+ trip fields) | v1.1 |
| `/first-time/` | Start here: first-week checklist (tabs: Visiting / Moving here) | Checklist (ordered Articles) | v1 |
| `/live/` | Live Here hub: Living, Money & Work, Property | Article | v1 (few guides) |
| `/live/developments/` · `/live/developments/{slug}/` | New developments tracker | Development | v1.1 |
| `/people/` · `/people/{slug}/` | Business & People hub; Builders of Cebu interviews | Interview, Person, Organization | v1 |
| `/lists/` · `/lists/{slug}/` | Rankings & lists (Best lechon…, Cebu 50) | RankingList | v1 (1–3 lists) |
| `/directory/` · `/directory/{category}/` · `/directory/{category}/{slug}/` | Verified directory | Venue | v1.1 (start ~50 listings, target 200 by M6) |
| `/newsletter/` · `/newsletter/{list}/` · `/newsletter/{list}/{issue-slug}/` | Signup pages + issue archive | NewsletterIssue | v1 |
| `/search/` | Site search | all published types | v1 (basic) |
| `/culture/` | Culture & shopping guides | Article | later |
| `/business-events/` | Business events calendar (chambers, conferences, Builders Breakfast) | Event (audience=business) | v1.1 |
| `/about/` · `/editorial-standards/` · `/how-we-rank/` · `/sponsored-content-policy/` · `/corrections/` · `/privacy/` · `/contact/` · `/partner-with-us/` | Trust & legal pages (required from day one, §4, §13) | Page | v1 (`/partner-with-us/` later, only after the legal structure is decided, §13) |
| `/authors/{slug}/` | Author pages (named authors are a trust signal) | Person (author) | v1 |
| `/tags/{slug}/` | Tag archives | Tag | v1 |

**Top navigation (7 items + CTA):** What’s On · Eat & Drink · Neighbourhoods · Day Trips · Live Here · People · Directory · **[Newsletter]**. “First Time in Cebu” is a homepage block and footer link, not a menu item.

## 16.3 Homepage blocks (in order)

| # | Block | Data / query | Rules | v1? |
|---|---|---|---|---|
| 1 | Header | menu, search, newsletter CTA, “Week of {Mon}–{Sun} · Updated Thursday” | — | v1 |
| 2 | Hero: This week, 5 picks | current `PickSet(type=week)`: 5 ordered Events/Articles | 1 large + 4 small cards; each shows category, area, when, venue, ₱ price, one-line “why go” | v1 |
| 3 | Today & tomorrow | Events where date ∈ [today, tomorrow], status=published, ordered by start | 5–8 items; link to `/events/` | v1 |
| 4 | Newsletter strip #1 | signup form (list = This Week in Cebu) + WhatsApp channel link | No ads above this block | v1 |
| 5 | This weekend | `PickSet(type=weekend)`: 6 items + recurring markets | — | v1 |
| 6 | New & noteworthy | latest 3–4 Venues/Articles flagged `is_new_opening` | Shows “checked on {date}” | v1 |
| 7 | Builders of Cebu spotlight | featured Interview + 3 recent | portrait, pull quote, name, role, company | v1 |
| 8 | Start here: first week | Checklist (2 tabs: Visiting / Moving here), ordered steps | numbered | v1 |
| 9 | Neighbourhoods grid | 8 Areas (featured) | tile: name, one-liner, “best for” | v1 |
| 10 | Eat & Drink lists | 3 RankingLists (rotating) | each links to “How we rank” | v1 |
| 11 | Doable in a day? | 4 trip Articles | travel time, ₱/person, verdict | v1.1 |
| 12 | New developments tracker | 4–6 Developments | facts only + source link + “as of” date | v1.1 |
| 13 | Live here: practical guides | 5 pinned Articles | visa guide shows legal disclaimer | v1 |
| 14 | Cebu Business Brief | signup (list = Business Brief) + latest 3 brief items | LinkedIn follow link | v1 |
| 15 | Directory search | search box scoped to Venue | verified badge + date checked | v1.1 |
| 16 | Business community events | next 3 Events with `audience=business` | — | v1.1 |
| 17 | Footer | trust pages, submit event, socials, “An independent publication by {ENTITY}” | {ENTITY} depends on the legal structure (§13) | v1 |

**Global rules:** (a) Sponsored items always carry a “Partner” label in a fixed position. (b) Ads never appear above block 4. (c) The homepage is “stale” if the current week’s PickSet isn’t published by Thursday 07:00 Asia/Manila, so show an admin warning.

## 16.4 Content types and fields

Common fields on all editorial types: `id`, `title`, `slug`, `status` (draft · in_review · scheduled · published · archived), `author(s)` → Person, `editor` → user, `published_at`, `updated_at`, **`last_checked_at`** + `checked_by` (shown publicly), `sections[]`, `areas[]`, `tags[]`, `hero_image` (+ `credit`, `alt`, `is_first_hand` bool), `seo_title`, `seo_description`, `canonical_url`, **`is_sponsored`** (bool) + `sponsor` → Organization + `disclosure_text`, `has_affiliate_links` (bool), `sources[]` (label + URL), `ai_assisted` (bool, internal) and `human_verified` (bool, required before publish).

### Article (guides, reviews, lists in prose, explainers)

| Field | Type | Notes |
|---|---|---|
| `subtitle` / `dek` | text | |
| `body` | rich text / blocks | supports embedded Venue, Event, Map, Callout, Affiliate box |
| `kind` | enum | guide · review · news-style roundup (non-political) · explainer · itinerary · trip |
| `content_cadence` | enum | **evergreen · weekly · seasonal · data** (matches §7 tags) |
| `reading_time` | int | computed |
| `trip_fields` | group | `distance_km`, `travel_time`, `cost_per_person_php`, `verdict` (yes-easily · tight-but-yes · stay-overnight) for day trips |
| `related[]` | refs | |
| `legal_disclaimer` | enum | none · visa · property · health (renders a standard notice) |

### Event

| Field | Type | Notes |
|---|---|---|
| `start_at`, `end_at` | datetime (Asia/Manila) | |
| `recurrence` | rule | weekly markets etc. |
| `venue` | → Venue (or free-text address + geo) | |
| `area` | → Area | |
| `category` | enum | concert · food · market · art · festival · nightlife · family · sports · business · community |
| `price_min_php`, `price_max_php`, `is_free` | numbers/bool | |
| `ticket_url`, `organizer` | url, → Organization | |
| `why_go` | short text (≤140 chars) | used on pick cards |
| `audience` | enum | general · business |
| `source` | enum + url | editor · submission · organizer · FB page |
| `verification_status` | enum | unverified · verified (with `last_checked_at`) |

### PickSet (curated weekly selections)

`type` (week · weekend · today), `week_start`, ordered `items[]` (→ Event or Article, max 5 or 6), `editor_note`, `status`, `publish_at` (default Thu 07:00 Asia/Manila).

### Venue / Directory listing

| Field | Type | Notes |
|---|---|---|
| `name`, `category`, `subcategory` | text, enum | restaurant · café · bar · doctor · dentist · clinic · lawyer · accountant · coworking · shop · grocery · tour operator · service |
| `address`, `geo` (lat/lng), `area` | | |
| `phone`, `website`, `social_links`, `booking_url` | | |
| `opening_hours` | structured | |
| `price_level` | ₱ to ₱₱₱₱ | |
| `languages` | list | e.g. English |
| `accreditation` | text | e.g. DOT-accredited, where relevant |
| **`verified`**, **`last_checked_at`**, `checked_by`, `check_method` | bool, date, user, enum (phone · visit · official site) | shown as a badge |
| `is_new_opening`, `opened_on` | bool, date | |
| `listing_tier` | enum | free (v1) · enhanced (*later*, only after the local-sales structure exists, §13) |
| `claimed_by` | → user | *later* |

### Area / Neighbourhood

`name`, `city` (Cebu City · Mandaue · Lapu-Lapu · Talisay · …), `parent_area`, `one_liner`, `best_for` (tags), `intro`, `body` (guide), `geo_boundary` or center point, `highlights[]` (→ Venue/Article), `rent_notes` (text + sources + as-of date), `transport_notes`, `featured_on_home` (bool), `sort_order`.
Initial set (§5/§7): IT Park, Cebu Business Park/Ayala, Banilad & Talamban, Lahug & Busay, Downtown/Colon & Parian, SRP, Mandaue & Mandani Bay, Mactan/Lapu-Lapu, Talisay & Minglanilla (+ Guadalupe, Mabolo, Consolacion, Liloan later).

### Interview / Profile (Builders of Cebu)

| Field | Type | Notes |
|---|---|---|
| `person` | → Person | name, role, photo, bio, LinkedIn, consent on file |
| `organization` | → Organization | company, sector, website |
| `sector` | enum | hospitality · F&B · real estate · family business · IT-BPM · startup · design · health · education · other |
| `pull_quote` | text | for homepage card |
| `portrait` | image | consistent style; `photo_release_signed` (bool, required) |
| `body` | Q&A blocks or prose | fixed 12 questions + 3 custom (§9) |
| `video_clip_url` | url | 60-second clip |
| `interview_date`, `location` | | |
| `series` | enum | Builders of Cebu · Restaurateurs · Hoteliers · Developers · Founders |
| `approved_by_subject` | bool | optional fact-check step |

**Internal only (never public):** `crm_status`, `introduced_by`, `follow_up_notes`. Better: keep these in a separate CRM, not the CMS, so the editorial and commercial hats stay separate (§9E).

### Development / Property project

`name`, `developer` (→ Organization), `area`, `address/geo`, `type` (condo · township · mixed-use · house & lot), `status` (pre-selling · under construction · RFO · completed), `turnover_year`, `units_or_towers` (optional), `price_range_php` + `price_as_of` + `price_source_url` (optional; facts only), `official_url`, `sources[]`, `last_checked_at`, `foreign_ownership_note` (standard text on the 40% condo rule; no advice). **Rule:** no investment advice, no broker/agent behaviour, no lead forms to developers in v1 (§13).

### NewsletterIssue

`list` (this-week · business-brief), `issue_number`, `send_at`, `subject`, `preheader`, `sections[]` (picks · openings · interview · tip · business items · number of the week · partner slot), referenced items (→ Event/Article/Interview), `partner_slot` (→ sponsor; *later*), `web_version_slug`, `status`. Stats (opens, clicks) come from the email provider.

### RankingList (lists & awards)

`title`, `slug`, `year/edition`, `criteria` (rich text; links to `/how-we-rank/`), `method` (tested · panel · reader nominations), `panel[]`, ordered `entries[]` with `rank`, `item` (→ Venue/Person/Organization/Development), `blurb`, `photo`, `tested_on`; `published_at`, `last_checked_at`. **Hard rule:** entries can’t be sponsored (validation: `is_sponsored` must be false on RankingList).

### Supporting types

- **Person**: authors, interviewees, panel members (`name`, `role`, `bio`, `photo`, `links`, `is_staff`).
- **Organization**: companies, sponsors, developers, venues’ owners, chambers.
- **Checklist**: ordered steps (`step_no`, `label` e.g. “Day 1 · Land”, → Article), `track` (visiting · moving-here).
- **Page**: static trust and legal pages.
- **Redirect**, **Media** (image library with credit, alt, first-hand flag).

## 16.5 Taxonomies

| Taxonomy | Values (initial) | Applies to |
|---|---|---|
| **Section** | What’s On · Eat & Drink · Neighbourhoods · Islands & Day Trips · First Time in Cebu · Living in Cebu · Money & Work · Property & Developments · Business & People · Directory · Culture & Shopping | Article, Event, Interview, RankingList |
| **Area** (hierarchical: City → Area) | see Area list above; Province-level: South Cebu, North Cebu, Bantayan, Camotes, Bohol (for trips) | all location-aware types |
| **Tag** (free, curated) | e.g. lechon, coffee, brunch, rooftop, family, free, budget, Sinulog, Christmas, coworking, visa | all |
| **Cadence** | evergreen · weekly · seasonal · data | Article |
| **Event category** | see Event | Event |
| **Audience** | visitors · residents · expats · locals · business | Article, Event (optional, for newsletter targeting) |

## 16.6 Newsletter signup

- Two lists: **This Week in Cebu** (weekly, Thursday 07:00 Asia/Manila) and **Cebu Business Brief** (weekly, Monday). Users can pick one or both.
- Forms: header CTA, homepage blocks 4 and 14, end of every article, `/newsletter/` pages, and an exit/scroll prompt (*later*, tasteful).
- Lead magnet: “First-week checklist” PDF delivered after confirmation (v1.1).
- **Double opt-in**, a clear consent text linked to `/privacy/`, and one-click unsubscribe (Data Privacy Act, §13). Store consent timestamp, source page and list.
- Integrate with an external email service provider via API. Keep the provider swappable. The web archive of each issue is generated from `NewsletterIssue`.
- Also link a WhatsApp/Viber channel (external link only in v1).

## 16.7 Search

- v1: full-text search across published Article, Event (upcoming first), Venue, Area, Interview and RankingList, with type filters and area filter. Typo tolerance is nice-to-have.
- Directory search (block 15): Venue only, with category + area facets, `verified` filter.
- Events: date-range and category filters on `/events/`.
- Don’t index drafts, submitted events, or internal fields.

## 16.8 SEO basics

**Global:** clean slugs, canonical URLs, XML sitemaps (split by type), robots.txt, Open Graph/Twitter cards, `hreflang` not needed (English only), breadcrumbs, fast mobile pages, descriptive alt text, author pages, visible “last checked” dates, internal links between Areas ↔ Venues ↔ Articles. Site-wide JSON-LD: `Organization` (publisher) and `WebSite` with `SearchAction`. Use `BreadcrumbList` on all inner pages.

| Content type | schema.org type(s) | Key properties |
|---|---|---|
| Article (guide/review) | `Article` (or `BlogPosting`); reviews add `Review` with `itemReviewed` → the Venue | headline, author (`Person`), datePublished, dateModified, image, publisher |
| Event | `Event` (+ `eventStatus`, `eventAttendanceMode`) | startDate, endDate, location (`Place` with address/geo), offers (price, priceCurrency `PHP`, url), organizer, image |
| Venue | `LocalBusiness` subtype: `Restaurant`/`CafeOrCoffeeShop`/`BarOrPub`, `Dentist`, `MedicalClinic`, `LegalService`, `AccountingService`, `Store`, `TouristInformationCenter`… | name, address, geo, telephone, openingHoursSpecification, priceRange, url, sameAs |
| Area / Neighbourhood | `Place` (with `containedInPlace` → city as `City`/`AdministrativeArea`) wrapped in an `Article` for the guide | name, geo, description |
| Interview / Profile | `Article` with `about` → `Person` (+ `worksFor` → `Organization`); optionally `ProfilePage` for the person page | headline, author, about, image |
| Development | `Place` / `ApartmentComplex` (or `Residence`) + `Organization` for developer | name, address, geo, url. No `Offer` with prices unless sourced and dated |
| NewsletterIssue (web archive) | `Article` (or `CreativeWork`) | headline, datePublished, isPartOf (the newsletter as `CreativeWorkSeries`) |
| RankingList | `ItemList` (`ListItem` with `position`) inside an `Article` | itemListElement, numberOfItems |
| Checklist (first week) | `ItemList` or `HowTo` (steps) | step name/position/url |
| Author pages | `ProfilePage` + `Person` | |

Sponsored pages: mark with a visible label. Affiliate and sponsored links use `rel="sponsored"`, and user-submitted links use `rel="ugc"`.

## 16.9 Admin / editorial workflow

**Roles:** Admin (Luca) · Editor (Luca) · Writer-photographer · VA/Researcher · Contributor (*later*). Permissions: writers create and edit their drafts; the VA manages Events, Venues and PickSets; only Editors publish, schedule and approve sponsored items.

**States:** `draft → in_review → (changes_requested) → approved → scheduled → published → archived`. Publishing is blocked unless `human_verified = true`, `last_checked_at` is set (Events, Venues, Developments, RankingLists), image credits and alt texts exist, and sponsored items have `sponsor` + `disclosure_text`.

**Weekly cadence support (from §10):**

| Day (Asia/Manila) | System support |
|---|---|
| Mon | Business Brief issue built from items flagged `business_brief=true`; send. VA imports and creates next week’s Events (from submissions and research) |
| Tue | Editorial board view: candidate events for the week, drag to order into the `week` and `weekend` PickSets; assignment of visits |
| Wed | Writers draft (AI-assisted allowed; `ai_assisted` flag); Editor review queue; VA runs a **verification queue** (Venues/Events sorted by oldest `last_checked_at`) |
| Thu | 07:00 scheduled publish of PickSets → homepage refresh; This Week in Cebu issue generated and sent; stale-homepage alert if missing |
| Fri | Interview scheduled publish; evergreen piece publish |

**Other admin features:** editorial calendar view (by publish date and cadence), a “stale content” report (e.g. Venue `last_checked_at` older than 90 days, Article older than 12 months), a corrections log (public `/corrections/` fed from it), event-submission moderation queue (v1.1), revision history, scheduled publishing, image library with credit and first-hand flag, simple analytics dashboard (pageviews, signups by source, top pages), and CSV import/export for Events and Venues.

**AI usage rule (from §8):** AI may draft outlines, first drafts, summaries and headline options. A human must verify every fact, price and date, visit places for reviews, conduct interviews, and sign the article. The system enforces this with the `human_verified` gate.

## 16.10 Non-functional requirements

- Mobile-first, lightweight pages, lazy-loaded images, responsive images. Target good Core Web Vitals.
- Accessibility: semantic headings, alt text, keyboard navigation, sufficient contrast.
- Timezone: store UTC, display **Asia/Manila**. Currency **PHP (₱)**, with optional USD in guides.
- Privacy: cookie/consent notice where analytics or ads need it; privacy page; data-subject requests by email (Data Privacy Act).
- Backups, staging environment, error monitoring.
- Ads/affiliates: ad slots defined as components that can be turned off; none above homepage block 4; affiliate links flagged in content and `rel="sponsored"`.

## 16.11 What’s in v1 vs later

| Area | v1 (launch, M1–3) | v1.1 (M3–6) | Later (M6–24) |
|---|---|---|---|
| What’s On | 5 picks, weekend, today/tomorrow, simple event list & detail | calendar UI with filters, event submission + moderation, recurring events | business events hub, ticketing via partner (§13) |
| Guides | ~30 evergreen Articles, first-week checklist, 6 Area guides | day-trips hub with verdict cards, more Areas | culture & shopping, area map |
| People | Interview type, Builders of Cebu hub, author pages | — | Cebu 50 nominations form, awards microsite |
| Lists | 1–3 RankingLists + How we rank page | quarterly rankings | annual awards, reader surveys |
| Directory | (Venues used inside articles) | public directory with ~200 verified listings, directory search | claimed listings, enhanced listings (**only via compliant local-sales entity**, §13) |
| Property | Live-here guides | Developments tracker | developer interviews, infrastructure watch |
| Newsletter | 2 lists, double opt-in, web archive | lead-magnet PDF, signup-source tracking | partner slots in issues (foreign sponsors first) |
| Monetization | none (or affiliate links in stay/trip guides) | affiliates, display ads (component switch) | newsletter sponsorships, sponsored features (“Partner” label) |
| Community | social links, WhatsApp channel link | — | Facebook group (external), Builders Breakfast pages, RSVP |
| Admin | roles, workflow states, scheduling, verification fields, corrections log | verification queue, stale-content report, CSV import | CRM integration (kept separate from CMS), analytics dashboard expansion |

## 16.12 Open questions for Luca before coding

1. Final brand name and domain (§4)? Until then, use `{SITE}`.
2. Which entity publishes the site (Americana Dev LLC under option (b), or a Filipino media entity under option (a), §13.5)? This affects footer, privacy page, ads and payout setup.
3. Email service provider, analytics and ad network preferences?
4. Should we have one CMS for everything, or a headless CMS plus a front end? (Stack choice is deliberately left open here.)
5. Do launch content (30 guides, 10 interviews) and the first PickSets need importing from documents or spreadsheets?
