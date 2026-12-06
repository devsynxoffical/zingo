# zingoassist.us SEO audit (6 Dec 2026)

Tool: Claude SEO v2.7.1 (AgriciDaniel/claude-seo), plus Google Search Console (via OpenSEO), a live-site check from GitHub Actions, and web searches.

## Executive verdict

**The site is not broken, and results are not literally zero. But it earns almost no business traffic, for four reasons that have nothing to do with on-page code:**

1. **No authority and no footprint on the web.** A web search for "zingoassist.us" or "Zingo Assist" returns nothing about the company. No directory, review site, partner or article mentions it. The service pages compete with Upwork, Fiverr and established VA companies, so they sit at positions 25 to 63. Pages on Google's page 3 to 6 get no clicks.
2. **Most visibility comes from the wrong audience.** 60% of impressions (1,265 of about 2,100 in 28 days) go to the unlicensed-assistant rules pages. Many of those searches are real estate licensing **exam questions** pasted into Google, so the searchers are students, not buyers. The 10 service pages got only 8% of impressions (179) and 2 clicks.
3. **Most pages are brand new to Google.** The rules pages, cost guides and investor page were indexed between 25 Nov and early December. Impressions jumped from about 3 a day (September to mid-November) to about 250 a day in two weeks. Rankings for new pages on a new, unlinked domain usually take months to climb.
4. **Nothing measures leads.** GA4 is off (owner decision), so there's no conversion data. The site can't show whether the 24 clicks turned into enquiries, and the owner can't show which pages make money.

The technical setup is healthy, and none of the four causes above can be fixed by more on-page edits or more blog posts alone.

## Coverage and data limitations

| Source | Status |
|---|---|
| Google Search Console, 28 days (6 Nov to 3 Dec) and 3 months | Collected |
| Live site status, redirects, robots, sitemap, gzip, metadata (GitHub Actions run 47678657398 and a follow-up run) | Collected |
| On-page checks (`page_checks.py`) on all 55 sitemap URLs | Collected (local copy of the same code; the sandbox network blocks the live host) |
| Backlinks (Moz, Bing, Common Crawl, OpenSEO) | **Not available**: no API keys, Common Crawl unreachable, OpenSEO has 0 credits. The "no authority" finding rests on the web-search check and on rankings, not on a link count. |
| PageSpeed / Core Web Vitals | **Not measured**: the PageSpeed API daily quota was exceeded and there's no API key. CrUX field data: not enough real users. |
| GA4 / conversions | **Not available**: GA4 is not installed (owner decision 30 Nov). |
| AI assistant citations | Not measured (no paid tracker). The web search for the brand returned nothing, so AI assistants have no third-party sources about Zingo to cite. |

## Search Console: what the data says

**Totals:**
- Last 28 days: about 2,100 impressions and 24 clicks.
- 19 Nov to 3 Dec: 1,954 impressions and 17 clicks.
- 3 Sep to 18 Nov: under 10 impressions a day and 9 clicks in total.

| Group | Impressions (28d) | Clicks | Avg position | Comment |
|---|---|---|---|---|
| Rules pages (hub + 8 states) | 869 | 4 | 6 to 15 | Good positions, CTR near 0. Texas: 174 impressions at 9.5, 0 clicks. |
| Old Florida URLs (now 301s) | 396 | 2 | 14 to 18 | Redirects verified live; Google has not consolidated them yet. |
| Cost and fee guides | 312 | 0 | 22 to 46 | Real commercial-research demand, but positions 22 to 46. |
| Service pages (hub, ISA, TC, listing, cold calling, wholesale, expired, PM, investor, Tampa) | 179 | 2 | 2 to 47 | Positions 2 to 8 are brand or odd queries; real service queries sit at 25 to 55. |
| Home | 116 | 14 | 5.8 | Mostly the brand query "zingo assist" (16 impressions, 5 clicks) and non-US visitors. |
| Noindexed pages still shown | 59 | 0 | | Will drop out as Google recrawls. |

**Commercial queries the business needs**, with the current position:

| Query | Position |
|---|---|
| real estate virtual assistant pricing | 56.5 (51 impressions) |
| virtual assistant for real estate investors | 53.5 (26 impressions) |
| how much do transaction coordinators charge | 44.6 |
| transaction coordinator cost | 56.3 |
| outsourced ISA services for real estate teams | 35.5 |
| real estate cold calling services for wholesalers | 30.4 |
| property management virtual assistant cost | 37.3 |
| real estate virtual assistant (head term) | Not in the query list at all |

**Clicks by country:** 11 of the 24 clicks came from outside the US (Pakistan 3, plus Bangladesh, Chile, Japan, Kenya, Nigeria, the Philippines and Sweden). These are likely staff, brand or job-seeker visits. US non-brand clicks are in single digits.

**Brand confusion:** "zingo ai", "zingo company", "zingo search engine" and "glocal assist" show the name is shared with other companies.

## Category findings

### Technical SEO (healthy)
- All key URLs return 200 live, with a self-canonical and `index, follow`. The noindexed pages correctly say `noindex, follow`.
- http → https, www → non-www and old blog URLs redirect with a single 301.
- Gzip is on (homepage 112 KB → 22 KB). Server response time is about 0.36 to 0.48 s.
- The live Googlebot fetch found no spam or cloaking keywords.
- robots.txt allows search engines and AI crawlers; sitemap.xml (55 URLs) and llms.txt return 200.
- **Medium:** images have no width and height attributes on all 55 pages, a small layout-shift risk.
- **Low:**
  - Heading levels skip on 15 pages (template).
  - 2 thin titles (privacy policy, site map).
  - Generic anchor text on 2 pages.

### Content (good quality, wrong balance)
- Service pages are long (1,100 to 2,500 words), with quick answers, fact tables, FAQs and sources.
- **The content mix is tilted toward legal and informational topics** (rules pages, laws, SOPs). These win impressions from students and agents doing research, not from people hiring an assistant.
- **No proof that buyers trust:**
  - Testimonials use first names only.
  - There are no case studies with results, no named team members on service pages, and no client logos.
  - There are no Zingo prices, only market ranges.

### On-page (clean)
- One H1 per page, unique titles of 60 characters or fewer, descriptions of 155 or fewer, valid JSON-LD (Organization, Service, FAQPage, BreadcrumbList).

### Schema (good)
- Organization has address, phone, sameAs (LinkedIn, Facebook, Instagram) and knowsAbout. There are no review or aggregate-rating markups, which is correct while there are no verifiable reviews.

### Performance
- Not measured this time because of the PSI quota. An earlier session cut the CSS from about 873 KB to about 631 KB and removed four unused JS libraries.

### AI search (GEO)
- On-site work is in place: llms.txt, quick answers, fact tables, crawler access.
- **Off-site, the brand doesn't exist** for AI assistants. They cite brands that third-party pages describe, and the web search found none for Zingo Assist.

## Why it isn't working, in one picture

```
Google sees:   new domain + almost no links + no reviews + no mentions
Result:        service pages rank 25-60 (page 3-6) -> no buyer clicks
Meanwhile:     rules pages rank 6-15 for exam/legal questions -> impressions but no buyers
And:           no GA4 -> nobody can see which visits became enquiries
```

## What will change the results (in order of impact)

1. **Get the business known off-site.** This means listings (Clutch, GoodFirms, BBB, Bing Places, Apple Business Connect), real client reviews, and the 12 outreach pitches already drafted in `docs/seo/`. Google Business Profile was skipped by owner decision on 30 Nov; for a business with a St. Petersburg address, that is the single biggest local lever being left out.
2. **Turn the rules-page traffic into leads.** Every state page reaches agents and brokers. Add a clear "compliant assistant for your state" offer that links to the service page.
3. **Target long-tail commercial searches where a new site can win**, not the head term. Examples: "outsourced ISA for real estate teams", "virtual transaction coordinator for [state]", "cold calling for wholesalers", "property management VA cost".
4. **Measure.** Install GA4 (or a privacy-friendly alternative), track form submissions, and connect Bing Webmaster Tools.
5. **Give it time.** Most pages are 1 to 2 weeks old in Google. Judge the new pages on 4 Jan 2027, not now.

See `ACTION-PLAN.md` for the step-by-step plan.
