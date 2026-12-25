# Zingo Assist: Performance Investigation & Recovery Plan (Nov 19, 2026)

This is a data-first investigation. It does not assume the earlier SEO work was right.

**Sources:**
- Google Search Console (GSC) via OpenSEO (first-party data)
- URL Inspection for all 48 sitemap URLs
- A live-site audit run from GitHub's network (`live-audit.yml`, run 44475767789)
- Code review
- Live SERP checks

**Not available:**
- **GA4:** no GA4 property for zingoassist.us exists in the connected Google account.
- **Backlink and keyword-volume tools:** OpenSEO has only 2 credits.
- **PageSpeed Insights:** the anonymous API daily quota was exhausted.

---

## 1. Baseline

### 1.1 Search Console: period comparisons

| Period | Dates | Clicks | Impressions | CTR |
|---|---|---|---|---|
| Last 28 days | Oct 22 – Nov 18 | **8** | **92** | 8.7% |
| Previous 28 days | Sep 24 – Oct 21 | 0 | 52 | 0% |
| Last 3 months | Aug 20 – Nov 18 | **8** | **245** | 3.3% |
| Previous 3 months | May 21 – Aug 19 | 0 | 5 | 0% |

**What the numbers actually say**
- The site's first Google impression ever was **Aug 18, 2026**. The "previous 3 months" is effectively zero because the site was not in Google yet.
- The 28-day trend is up (52 → 92 impressions, 0 → 8 clicks). But **all 8 clicks and ~95% of impressions are brand searches** ("zingo assist", "zingo company").
- **Non-brand queries in 3 months:** only 3 ("seo vs ppc small business" at position 90, "why full-time va is better" at position 38, "sowingo" at position 52, irrelevant), with 4 impressions in total. **The site has no non-brand search visibility.**
- **Geography (all time):**
  - USA: 143 impressions, 4 clicks, position 3.5 on mobile and 8.1 on desktop.
  - Pakistan: 40 impressions, 1 click.
  - About 25 other countries account for the rest.
  - Much of the brand traffic is likely the team itself, since the company has a Pakistan-based team.

### 1.2 Index coverage (URL Inspection, all 48 sitemap URLs, Nov 19)

| State | Count | URLs |
|---|---|---|
| **Indexed** | **20 (42%)** | `/`, `/real-estate-virtual-assistant`*, `/real-estate-isa-services`*, `/wholesale-real-estate-cold-calling`*, `/real-estate-virtual-assistant-tampa-st-petersburg-fl`*, `/blog/real-estate-virtual-assistant-cost`*, `/blog/unlicensed-real-estate-assistant-florida`*, `/blog/florida-real-estate-cold-calling-laws`*, `/editorial-policy`*, `/about-us`, `/personal-assistance-services`, `/graphic-design-services`, `/mobile-app-development-services`, `/business-it-support-services`, `/blog`, `/blog/seo-vs-ppc`, `/blog/digital-marketing-budget`, `/blog/va-vs-full-time`, `/privacy-policy`, `/terms-conditions` |
| Discovered, not indexed | 20 | `/our-services`, `/real-estate-cold-calling-services`, `/real-estate-transaction-coordinator-services`, `/virtual-property-management-services`, `/lead-generation-services`, `/accounting-and-bookkeeping-services`, `/crm-management-services`, `/real-estate-digital-marketing-agency`, `/real-estate-seo-services`, `/real-estate-web-development-services`, `/video-editing-services`, `/blog/transaction-coordinator-vs-virtual-assistant`, `/blog/10-signs-you-need-a-virtual-assistant`, `/blog/benefits-outsourcing-business-tasks`, `/blog/why-your-business-needs-a-virtual-assistant`, `/blog/crm-management-2025`, `/blog/seo-strategies`, `/blog/optimize-website-seo`, `/blog/website-redesign-checklist`, `/blog/how-to-become-a-virtual-assistant` |
| Unknown to Google | 7 | `/virtual-business-assistance-services`, `/contact-us`, `/blog/tasks-to-outsource-to-a-virtual-assistant`, `/blog/crm-powered-workflow`, `/blog/content-marketing-tips`, `/blog/web-dev-trends-2025`, `/blog/free-va-trial` |
| Excluded (stale `noindex`, crawled Jul 31) | 1 | `/faq` |

\* = indexed within 24 hours of the Nov 18 go-live and the indexing requests. This is the one clearly measurable effect of the recent work.

### 1.3 Live technical state (from GitHub's network, Nov 19 06:56 UTC)

| Check | Result |
|---|---|
| Status codes, robots meta, canonicals on 11 key pages | All 200, `index, follow`, self-canonical ✅ |
| `www` → bare, `/blog2`, `/blog/top-5-tasks` | 301 ✅ |
| Gzip | Works (homepage 107 KB → 20 KB) ✅ |
| Spam or cloaked content served to Googlebot | None found ✅ |
| **`http://zingoassist.us/`** | **200, no redirect to https** ❌ (duplicate host) |
| **Server response time (TTFB)** | 0.43–0.94 s; homepage 0.94 s ⚠️ (Google recommends under 0.8 s) |
| **`<title>` on 10 pages** | **Double-escaped `&amp;amp;`** ❌, e.g. "Rates &amp;amp; ROI" (a bug from the Nov 17–18 work) |

### 1.4 Conversion tracking
- **No analytics or conversion tracking exists on the site.** There's no GA4, Tag Manager or Meta pixel in any template, and no GA4 property in the connected account. **It is currently impossible to know how many visitors become leads.**
- The lead forms work in code. Locally, both `POST /api/send_email` (contact form) and `POST /api/trail_mail` (trial popup) return success and generate the email. Live delivery depends on the server's mail configuration, which I can't test without sending a real email to `sales@zingoassist.us`.

---

## 2. Why the site is not performing: root causes, ranked by impact

1. **The domain has almost no authority or reputation.**
   - Evidence: the only referring pages Google reports are three sister sites (alphaaheadllc.com, alphaxdispatch.com, spaceupsolutions.com).
   - A web search for "zingo assist" returns the Zingo board game and Zoho Assist, with **no third-party mention of the business**.
   - Google first showed the site on Aug 18, 2026.
   - With no links and no brand footprint, Google crawls and indexes sparingly (20 of 48 URLs not crawled yet) and won't rank the site for competitive terms.
   - **No amount of on-page work fixes this on its own.**
2. **The site was compromised (webshell plus remote-code loader) until Nov 18.** Hacked sites are crawled cautiously, and this probably contributed to months of "Discovered – not indexed". It was cleaned on Nov 18; recovery takes weeks.
3. **Too many pages for a site with this little authority, and many are off-focus.**
   - There are 48 indexable URLs. Of these, 7 service pages (app development, IT support, video editing, graphic design, real estate SEO / web development / digital marketing) and 9 blog posts (SEO, PPC, web dev trends, content marketing, website redesign, CRM 2025…) are outside the core offer: real estate and business virtual assistants.
   - None of them earned a single non-brand impression in 3 months.
   - They spread a very small crawl budget and blur topical focus.
4. **The earlier keyword targeting was partly over-optimistic.**
   - Head terms ("real estate virtual assistant", "real estate ISA services") are owned by MyOutDesk, Stealth Agents and Wing, which have years of links and reviews. A brand-new domain realistically can't rank for these in months.
   - "Wholesale real estate cold calling" was labelled a "weak SERP" on Nov 17 because Fiverr gigs rank. That was wrong: Fiverr is one of the strongest domains on the web.
   - **What is realistic:** local intent (Tampa / St. Petersburg / Florida), Florida-specific compliance questions, and very long-tail, question-style queries. The Tampa page and the two Florida guides were indexed fastest, which supports this.
5. **Content quality signals are weak in places.**
   - **14 blog posts end with the same copy-pasted 5-question FAQ** about hiring a VA, including posts about SEO, PPC and web development.
   - Content length and duplication are otherwise fine: 1,000–1,900 words per page, with pairwise duplication ≤ 9%.
   - **Missing trust signals that competitors show:** named experts, real reviews (Google, Clutch), case studies with numbers, published pricing.
6. **No measurement, so no feedback loop.** Without GA4 or lead tracking, neither SEO nor the website can be judged on business results.
7. **Small technical defects** (Section 1.3): no http → https redirect, double-escaped titles on 10 pages, slow-ish TTFB.

### Was the earlier SEO work effective?
- **Too early to judge rankings.** The Nov 17–18 work only went live on Nov 18 09:19 UTC because deployment was blocked until then.
- **Measurable effect so far:** 8 new real estate URLs indexed within a day, from 12 indexed pages to 20.
- **No ranking or impression gains can be attributed yet.**
- **Mistakes in that work:**
  - It introduced the double-escaping bug.
  - It over-rated the wholesale-calling SERP.
  - It added 6 pages to a site whose real constraint is authority, not page count. The pages themselves are the strongest on the site, but more pages do not fix authority.

---

## 3. Opportunities ranked by business impact

| # | Opportunity | Business impact | Effort | Owner | Status |
|---|---|---|---|---|---|
| 1 | Fix double-escaped titles on 10 URLs (3 already indexed) | Medium: clean SERP titles and CTR | S | Dev | **Doing now** |
| 2 | 301 http → https | Medium: removes duplicate host, consolidates signals | S | Dev | **Doing now** |
| 3 | Lead measurement: GA4 + `generate_lead` events on both forms + click-to-call | **High**: without it, business growth can't be proven | S (code) + owner creates GA4 property | Dev + Owner | **Code doing now, activates when the GA4 ID is added** |
| 4 | Brand and authority: Google Business Profile, Clutch/GoodFirms/Outsource Accelerator/Real Estate Bees profiles, 5–10 real client reviews, local chamber listing | **Highest long-term**: the root cause of low indexing and ranking | M | Owner | Plan below |
| 5 | Request indexing in GSC for `/faq` and the 4 core service pages | Medium | XS | Owner | Pending |
| 6 | Focus the site: noindex or retire off-focus pages (decision needed, see 4.3) | Medium: concentrates crawl and topical signals | S | Owner decision → Dev | Proposed |
| 7 | Remove the copy-pasted FAQ from 9 off-topic posts (or retire those posts with #6) | Low–Medium | S | Dev | Waits for #6 |
| 8 | Trust content: 2–3 real case studies, real reviews, a named expert author, published starting prices | High for conversion and GEO | M | Owner provides facts | Waiting on owner |
| 9 | TTFB: enable Laravel config/route/view caching on the server (`php artisan optimize`) | Low–Medium | XS | Owner (cPanel Terminal) | Proposed |

---

## 4. Page-by-page recovery strategy

### 4.1 Core money pages (keep, strengthen)

| URL | Index | GSC (3 mo) | Problem | Action | Validation |
|---|---|---|---|---|---|
| `/` | Indexed | 2 clicks / 16 impressions ("zingo assist", position 1.4) | Brand-only; homepage CTR 12.5% at position 1.4 is low for a brand query | Keep; title already rewritten (live since Nov 18). Watch brand CTR | GSC brand CTR, 28 days |
| `/real-estate-virtual-assistant` | Indexed (Nov 18) | none yet | Head term too competitive for this domain now | Keep as hub; target long-tail ("real estate virtual assistant for small teams/Florida"); add reviews and case studies when available | GSC queries & position for the page at 14 / 28 days |
| `/real-estate-virtual-assistant-tampa-st-petersburg-fl` | Indexed (Nov 18) | none yet | Title double-escaped | **Fix title (#1)**; support with Google Business Profile (#4) | Live title; GSC local queries |
| `/real-estate-isa-services` | Indexed (Nov 18) | none yet | Competitive head term | Keep; long-tail and FAQ queries | GSC |
| `/real-estate-cold-calling-services` | Discovered, not indexed | — | Not crawled | Request indexing (#5); keep internal links | URL Inspection |
| `/real-estate-transaction-coordinator-services` | Discovered, not indexed | — | Not crawled | Request indexing (#5) | URL Inspection |
| `/virtual-property-management-services` | Discovered, not indexed | — | Not crawled | Request indexing (#5) | URL Inspection |
| `/wholesale-real-estate-cold-calling` | Indexed | — | SERP dominated by Fiverr (very high authority) | Keep, low expectations; target investor long-tail | GSC |
| `/virtual-business-assistance-services`, `/personal-assistance-services` | Unknown / Indexed | `/personal-assistance-services`: 35 brand impressions, 0 clicks | Gets brand impressions without being relevant to them | Keep | GSC |
| `/contact-us` | Unknown | — | Conversion page not known to Google; no lead tracking | Lead tracking (#3); request indexing | GA4 `generate_lead` |
| `/faq` | Stale noindex | — | Google still has July's noindex | Request indexing (#5) | URL Inspection |

### 4.2 Supporting real estate content (keep)

| URL | Status | Action |
|---|---|---|
| `/blog/real-estate-virtual-assistant-cost` | Indexed | **Fix title (#1)**. Strongest commercial guide; add real Zingo starting prices when provided |
| `/blog/florida-real-estate-cold-calling-laws` | Indexed | **Fix title (#1)**. Florida-specific, realistic to rank |
| `/blog/unlicensed-real-estate-assistant-florida` | Indexed | Keep; realistic long-tail |
| `/blog/transaction-coordinator-vs-virtual-assistant` | Discovered | Keep; request indexing later |

### 4.3 Off-focus pages: decision needed from the owner

**No non-brand impressions in 3 months** (except `/blog/seo-vs-ppc`, 2 impressions at position 90):

- **Service pages:** `/mobile-app-development-services`, `/business-it-support-services`, `/video-editing-services`, `/graphic-design-services`, `/real-estate-seo-services`, `/real-estate-web-development-services`, `/real-estate-digital-marketing-agency`
- **Blog posts:** `/blog/seo-strategies`, `/blog/seo-vs-ppc`, `/blog/optimize-website-seo`, `/blog/content-marketing-tips`, `/blog/digital-marketing-budget`, `/blog/web-dev-trends-2025`, `/blog/website-redesign-checklist`, `/blog/crm-management-2025`, `/blog/crm-powered-workflow`, `/blog/how-to-become-a-virtual-assistant` (job-seeker intent, not buyers)

**Recommendation:** if these services aren't a real revenue line, set the pages to `noindex, follow` and remove them from the sitemap. Keep them reachable for visitors. That concentrates Google's limited crawling on the pages that sell. **Not done without your decision.**

---

## 5. Change log: before → after, with validation

| ID | Date | Change | Affected URLs | Reason / evidence | Before | Validation method | After |
|---|---|---|---|---|---|---|---|
| C1 | 2026-11-19 | Decode stored titles and descriptions once before escaping (fix double-escaped `&`) | `/lead-generation-services`, `/accounting-and-bookkeeping-services`, `/real-estate-seo-services`, `/real-estate-virtual-assistant-tampa-st-petersburg-fl`, `/faq`, `/blog`, `/blog/real-estate-virtual-assistant-cost`, `/blog/florida-real-estate-cold-calling-laws`, `/editorial-policy`, `/terms-conditions` | Live audit: `<title>…Rates &amp;amp; ROI` | 10 URLs double-escaped | Local render scan of all sitemap URLs + live audit re-run | Local: 0 of 48 ✅. **Live ✅ (Nov 19 07:19 UTC, live-audit run 44478716965):** `/faq`, `/blog/real-estate-virtual-assistant-cost`, `/real-estate-virtual-assistant-tampa-st-petersburg-fl` now serve a single `&amp;` |
| C2 | 2026-11-19 | 301 http → https | all URLs (`http://zingoassist.us/*`) | Live audit: `http://zingoassist.us/` → 200 | 200 | Unit matrix (http:80 → 301; https → 200; X-Forwarded-Proto https → 200, no loop; www → 301) + live audit | **Live ✅ (Nov 19 07:19 UTC):** `http://zingoassist.us/` → 301 `https://zingoassist.us/`; `http://www.…/faq` → 301 `https://zingoassist.us/faq` |
| C4 | 2026-11-19 | Contact page: "Start Chat" / "Book Now" showed "coming soon" alerts → now open the consultation form (renamed "Message Us"); trial popup closed silently on success → now shows a confirmation | `/contact-us`, trial popup on all pages | Code review: dead-end CTAs on the main conversion page; no feedback after a trial request | 2 dead-end buttons; silent success | Playwright: no alert, focus moves to `#name`; trial shows "Thank you!…" | ✅ verified locally (Nov 19) |
| C3 | 2026-11-19 | GA4 + lead event tracking (`generate_lead` on contact and trial form success, `click_to_call` on `tel:` links); inactive until a GA4 measurement ID is configured | all pages; `/contact-us`; trial popup | No analytics or conversion data exists | No tracking | Playwright with a test ID: `generate_lead {form_id: contact|free_trial}`, `cta_click`, `click_to_call` pushed to dataLayer; 0 JS errors. Off by default (0 tags without an ID) | Code ✅ verified; live data pending the owner's GA4 ID |
| C5 | 2026-11-19 | Landing template upgrade for real estate money pages: lead form in the hero, trust strip, image overview, interactive tabs, team gallery, final CTA with a second form. Leads post to the existing contact endpoint with a `[Page: …]` tag | `/real-estate-virtual-assistant`, `/real-estate-isa-services`, `/wholesale-real-estate-cold-calling`, `/real-estate-virtual-assistant-tampa-st-petersburg-fl` and all pages using `partials/landing` | Money pages had no form above the fold; the only conversion path was a click through to `/contact-us` | 0 inline forms; text-only layout | Playwright: form validates, posts JSON, shows thank-you, fires `generate_lead {form_id: landing}`; once GA4 is live, compare leads by `page_path` 28 days before vs after | ✅ verified locally; lead data pending GA4 |
| C6 | 2026-11-19 | 3 new pages: listing coordinator VA, expired & FSBO cold calling, real estate VA ROI calculator (interactive) | `/listing-coordinator-virtual-assistant`, `/expired-fsbo-cold-calling-services`, `/real-estate-va-roi-calculator` | Gaps in the real estate cluster: specific, lower-competition intents next to the core pages; a tool page can attract links and convert "cost" searchers | Pages did not exist | Sitemap (51 URLs), 1 H1, valid Service/FAQ schema, linked from all pages; GSC URL Inspection after 7 days; impressions per URL after 28 days | ✅ live: all 3 return 200, index/follow, self-canonical (07:19 UTC); IndexNow accepted 17 URLs (HTTP 200); Google indexing pending |
| C7 | 2026-11-19 | Trial popup made global with unique IDs; `trail.js` guarded | all pages | `trail.js` threw a null `addEventListener` error on ~44 pages, so the header "Book Free consultation" CTA did nothing there | JS error on ~44 pages; dead header CTA | Playwright on 10 page types: 0 JS errors, the header CTA opens the popup | ✅ verified locally |
| C8 | 2026-11-19 | **Lead forms were broken on the live site.** Server `.env` had a Windows `DB_DATABASE` path (every submission returned a 500 error), `MAIL_MAILER=log` (emails never sent) and `APP_DEBUG=true` (stack traces public). Fixed: absolute DB path, production mode, debug off, mail through the host's sendmail (the stored SMTP login is rejected by the mail server). The controller now logs, stores and emails each lead independently, so one failure never loses a lead; email subject is "New website lead: …" with Reply-To set to the lead | all forms (`/api/send_email`, `/api/trail_mail`) | Live form test, Nov 19 16:48 UTC: `QueryException: database file D:\xampp\… does not exist` | 0% of submissions delivered | `form-test.yml` run 44571687762: HTTP 200 success for both forms; server log shows both leads, no DB or email errors | ✅ live (Nov 19 16:56 UTC); owner to confirm the 2 TEST emails arrived in sales@ |
| C13 | 2026-11-23 | Noindex 9 off-topic blog posts and 2 off-topic service pages; sitemap 54 → 45 URLs; off-topic posts excluded from related articles | see `docs/seo/2026-11-23-plan-implementation.md` | Plan (23 Nov): off-topic content blurs what the site is about | indexable | robots meta rendered `noindex, follow`; URLs absent from sitemap | ✅ local; live after deploy |
| C14 | 2026-11-23 | Property management page: new title, meta and 5 plan FAQs (title, meta and FAQ only under the 7-day rule) | `/virtual-property-management-services` | P1 keywords "property management virtual assistant" (720/mo, KD 7) | generic title and FAQs | GSC position for PM queries over 28 days | ✅ local |
| C15 | 2026-11-23 | New guides: unlicensed assistant rules by state; Texas cold calls (TREC sourced); linked from the FL post and the hub via FAQs | `/blog/what-can-an-unlicensed-real-estate-assistant-do`, `/blog/can-an-unlicensed-assistant-make-cold-calls-in-texas` | GSC: Zingo already ranks 1–3 for unlicensed-assistant queries; the Texas query had 7 impressions at position 62 | did not exist | indexing and positions for the unlicensed cluster and the Texas query | ✅ local |
| C16 | 2026-11-24 | Structure plan week 1: noindex job-seeker post and 2 general business pages; header menu without noindexed pages; footer link swap; new HTML site map `/sitemap` sharing one page list with `sitemap.xml` | see `docs/seo/2026-11-24-structure-plan.md` | Plan (24 Nov): off-lane pages pull the site away from real estate; HTML sitemap requested | 45 sitemap URLs, 21 menu items | robots meta rendered; sitemap 43 URLs; `/sitemap` 200 | ✅ local |
| C17 | 2026-11-24 | Structure plan weeks 2 to 8: PM page rewrite; TC page quick answer and updated line; rules hub plus 8 state rules pages (FL and TX posts merged with 301s, all-states guide 301 to the hub); investor VA page; TC checklist moved to /tools with 301; header "Rules by State"; homepage, hub, role pages and blog footer linking | see `docs/seo/2026-11-24-structure-plan.md` | Plan (24 Nov): state rules content is the site's proven entry point; TC (2,900/mo) and PM (720/mo) are the biggest low-KD terms | 43 sitemap URLs | 49 sitemap URLs, all 200 with one H1 and valid FAQ schema; 5 old URLs return 301; 0 broken or redirecting internal links; mobile checked | ✅ local |
| C18 | 2026-11-24 | ISA scripts post and VA tasks checklist: link with generic anchor "what an unlicensed real estate assistant can do" now points to the rules hub | Florida rules page | Monitor run #13: anchor said all states but the target was Florida (merge remap) | target /real-estate-assistant-rules/florida | target /real-estate-assistant-rules; both pages 200 | ✅ local |
| C19 | 2026-11-25 | 2 new posts: /blog/property-management-virtual-assistant-cost and /blog/transaction-coordinator-fees; linked from the PM and TC service pages, the cost guide, TC vs VA, the blog index and the sitemap. Link-building plan in docs/seo/link-building-plan.md | none | GSC: "property management virtual assistant cost" (pos 43 to 47, served by the generic cost guide and the calculator) and "virtual real estate transaction coordinator pricing" (pos 44); both on the 23 Nov content calendar | 49 sitemap URLs | 51 sitemap URLs, all 200 with one H1, valid JSON-LD and no duplicate titles; new descriptions 144 and 146 chars; 0 broken links; no mobile overflow; 0 JS errors | ✅ local |
| C20 | 2026-11-25 | Meta descriptions shortened on 22 pages (home, 13 service/tool/location/company pages, 8 posts); titles shortened on 5 pages (home, expired/FSBO calling, wholesale calling, FAQ, 10 signs) | descriptions 156 to 168 chars; titles 61 to 64 chars | Owner request; Google cuts snippets at about 155 to 160 characters and titles at about 60 | 22 descriptions over 155, 5 titles over 60 | all 51 descriptions 155 or less, all titles 60 or less, no duplicates; og:description matches; one H1 and valid JSON-LD on every page | ✅ local |
| C21 | 2026-11-26 | VA tasks checklist: FAQ (visible and FAQPage schema) "What SOPs does a real estate virtual assistant need?" plus a pointer to it from the hand-over steps | 4 FAQs | GSC: "what are must-have sops for real estate virtual assistants?" at position 5 and "real estate virtual assistant sop template" at 34.5, both landing on this page, which had no direct answer | 4 FAQs | 5 FAQs, schema matches visible text, one H1, 0 JS errors, no mobile overflow | ✅ local |
| C22 | 2026-11-27 | Rules hub: FAQ "Can an unlicensed assistant call leads in Texas?" (visible and FAQPage schema) with a link to /real-estate-assistant-rules/texas | 5 FAQs | GSC: "can an unlicensed assistant call leads texas" now lands on the indexed hub at position 28 (old Florida post: 51); the Texas page is still unknown to Google | 5 FAQs | 6 FAQs, schema matches the visible text, one H1, no mobile overflow, 0 JS errors | ✅ local |
| C23 | 2026-11-27 | Blog footer related services (real estate posts): added "Listing Coordinator" | not in the related-services strip (linked only from header/nav and 17 body links) | Inspection: listing coordinator is the only priority page still unknown to Google while 5 pages linked from posts and the hub were indexed on 27 Nov | header + 17 in-content links | + contextual links from every real estate post; 51/51 pages 200, one H1, valid JSON-LD, no mobile overflow | ✅ local |
| C24 | 2026-11-28 | Cost guide: FAQ "How much does a real estate virtual assistant make?" (ZipRecruiter US average $24.40/hr, May 2026; most postings $20 to $30), plus a ZipRecruiter source; Last reviewed updated | 6 FAQs | GSC: "real estate virtual assistant salary" lands on the cost guide (18 → 12) but the page only covered client cost | 6 FAQs | 7 FAQs, schema matches the visible text, one H1, no mobile overflow, 0 JS errors | ✅ local |
| C25 | 2026-11-28 | Cost guide: FAQ "What do real estate virtual assistant monthly packages look like?" (80 h / 160 h blocks using the guide's existing ranges, plus what to check in a package) | 7 FAQs | GSC 27 to 28 Nov: "monthly packages" (42), "packages pricing" (71), "service packages" (68), "monthly pricing" (30.5) and "monthly cost" (32) all land on the cost guide, which never mentioned packages | 7 FAQs | 8 FAQs, schema matches the visible text, one H1, no mobile overflow, 0 JS errors | ✅ local |
| C26 | 2026-11-29 | "At a glance" key-facts table on 11 landing pages (data in resources/data/glance.php); quick answers added to cold calling, PM and home; "Updated: November 2026" on hub, expired/FSBO, wholesale, PM and Tampa | no facts tables; 3 pages without a quick answer | Owner: work on landing pages, AEO and GEO. Facts tables give answer engines short quotable rows | no glance tables | 11 pages with glance; 52/52 URLs 200, one H1, valid JSON-LD; no horizontal scroll on mobile | ✅ local |
| C27 | 2026-11-29 | public/llms.txt rewritten: current URLs only, key facts, 8 state rule summaries, guides, tools | listed redirected and noindexed URLs, no rules pages | GEO: llms.txt pointed AI crawlers at 301s and noindexed pages | stale | current | ✅ |
| C28 | 2026-11-29 | New post /blog/real-estate-virtual-assistant-sop-template (daily blog #1); linked from the hub, the VA tasks checklist, the blog index, related posts and llms.txt | none | GSC: "real estate virtual assistant sop template" (11 to 34), "must-have SOPs for real estate VAs" (5), "transaction coordinator sop template" (36.5) | 51 sitemap URLs | 52; titles 60 or less, descriptions 155 or less, FAQ schema matches the visible text, 0 broken links | ✅ local |
| C29 | 2026-11-30 | TC services page: 9 generic H2s rewritten as search questions ("What Are Real Estate Transaction Coordinator Services?", "How Much Does a Virtual Transaction Coordinator Cost?", etc.) | generic headings ("About...", "Core Components...", "FAQs") | Daily plan landing task 1; page indexed 29 Nov; TC fee and cost queries show the site at 38 to 67 | generic H2s | question H2s; 52/52 URLs 200, one H1, valid JSON-LD; no horizontal scroll | ✅ local |
| C30 | 2026-12-06 | Offer box "Need a compliant real estate assistant in [state]?" (links to the VA, TC and listing coordinator pages plus free consultation) on the rules hub and all 8 state pages; width/height added to 191 images on 36 templates (3 dynamic via getimagesize) plus a zero-specificity height:auto rule | no offer near the top; no image dimensions | Audit 6 Dec: rules pages hold 60% of impressions but send no service traffic; page_checks flagged missing image dimensions on 55/55 pages | 0 offer boxes; images without size on 55 pages | 9 offer boxes; 0 images without size; 495 rendered images checked at 1366 and 390 px, 0 distorted, no horizontal scroll; 55/55 URLs 200, one H1, valid JSON-LD | ✅ local |
| C31 | 2026-12-10 | GA4 enabled with G-CE52ZLYPL7 (property 568973307) via config/seo.php fallback; existing events go live: generate_lead (landing, contact, free-trial forms), click_to_call, click_email, cta_click, file_download, preferred_source_click | GA4 off (no ID) | Audit 6 Dec: leads not measured | no analytics | gtag loads on every page with the ID | ✅ local |
| C32 | 2026-12-25 | Lead follow-up plan: new "Lead follow-up checklists" section (H3 checklist for a real estate team; H3 checklist for a property management company, rental prospects and owner leads, Fair Housing note), FAQ "What should a lead follow-up checklist include?", title "Real Estate Lead Follow-Up Plan and Checklist: Day 1 to 90" (58), new description (145), HUD source, dateModified 2026-12-25 | no checklists | GSC 18 to 24 Dec: "checklist for following up with leads at a property management company" 69 impr pos 8.6, "... at a real estate team" 41 impr pos 8.9, "real estate lead follow up" 48 impr pos 14.6; post grew 5 to 284 impr between the 25 Nov-8 Dec and 9-22 Dec windows | pos 8.6 / 8.9 | target top 5 | pending |
| C33 | 2026-12-25 | PM VA cost post: new section and table "Virtual assistant, leasing assistant or answering service: which fits your budget?" (billing model and scope, no new prices), FAQ on virtual leasing assistant cost (existing market ranges only), dateModified and review date 2026-12-25 | not covered | GSC: page fell from 55 impr (pos 22.6, 25 Nov-8 Dec) to 0 (9-22 Dec); last Google crawl 27 Nov; prior queries included PM answering service cost and PM assistant pricing; no duplicate content with the RE VA cost guide (8% 6-word shingle overlap) | 0 impr | recover | pending |
| C34 | 2026-12-25 | DNC rules post: new H2 "Does the CAN-SPAM Act apply to real estate emails?" with the FTC requirements, FAQ entry, FTC CAN-SPAM source, dateModified 2026-12-25 | email not covered | GSC 18 to 24 Dec: "can spam act real estate" 12 impr pos 93.3 on this post | pos 93 | top 30 | pending |
| C35 | 2026-12-25 | Rules hub quick answer adds the synonym "non-licensed assistant"; blog index excerpt em dashes removed | "unlicensed" only | GSC 18 to 24 Dec: "non licensed real estate assistant" 9 impr pos 34 (hub) and 9 impr pos 71.6 (Florida page) | pos 34 | top 20 | pending |
| C36 | 2026-12-25 | Drop review, no code change: TC fees post fell 154 to 3 impr and PM cost 55 to 0 (25 Nov-8 Dec vs 9-22 Dec) while both were ranked at positions 20 to 60, where daily movement is volatile. URL Inspection: both indexed, last crawled 27 Nov, canonical and robots fine. Small state pages (GA, CO, AZ, NC, NY) lost 40 to 65 impr each as broad "unlicensed assistant" queries moved to the rules hub (477 to 1,018 impr, pos 12.3 to 9.8), the intended consolidation. Site total kept rising: 514 impr on 22 Dec, the highest day so far | n/a | GSC page and query exports, URL Inspection API | n/a | n/a | info |
