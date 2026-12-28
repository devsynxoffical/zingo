# Daily blog, indexing and AEO/GEO plan (from 29 Nov 2026)

> **NOTE (updated 7 Dec 2026).** The old twice-daily automated SEO agent (commits as "devsynx", monitor runs) was paused by the owner on 30 Nov 2026 and must stay paused. Sessions the owner directs (Claude Code, Antigravity) may work on the site; read `docs/seo/HANDOFF.md` and follow `docs/seo/owner-decisions.md`.
>
> Before any future work: `main` was rewritten on 30 Nov 2026. Run `git fetch origin && git reset --hard origin/main` first; never merge the old history back in.

The owner asked on 29 Nov to drop the 7-day rule, publish a blog post every day, and work on the landing pages and on AEO and GEO.

## Where we start (honest baseline, GSC)

| | Value |
|---|---|
| Best day so far | 28 Nov: 254 impressions (still incomplete), 0 clicks |
| Clicks, last 7 days | 1 |
| Indexed priority pages | Hub, ISA, PM, investor, rules hub + all 8 state pages, PM cost, TC fees, TC checklist |
| Not indexed | TC services (discovered or unknown), listing coordinator (discovered) |
| AEO / GEO measurement | **Not measured yet.** OpenSEO's AI-visibility tools need credits and the account has 0. Nothing in this plan claims an AI citation until one is actually observed. |

"Performance is zero" is true for clicks, not for visibility. Impressions grew from about 5 a day (17 Nov) to 254 (28 Nov). The site is young and has almost no backlinks. The gap is rankings (average position 15 to 30) and authority. The levers are below.

## 1. Daily blog: rules for every post

1. **One post per day**, published by the 12:40 UTC monitor run.
2. **Evidence first.** Each topic is backed by a real GSC query or a missing piece in a money page's content cluster. The source is noted in the calendar.
3. **No duplicates.** Before writing, check `config/blog.php` and the sitemap. If an existing page already answers the query, improve that page instead and move to the next topic.
4. **Format (AEO):**
   - A "Quick answer" box of 40 to 60 words that answers the title question directly.
   - Question-style H2s.
   - At least one table or numbered list.
   - 4 to 6 FAQs, with FAQ schema matching the visible text.
   - A sources section with official or primary sources.
   - "Last reviewed" date.
   - About 1,200 to 2,000 words.
5. **No invented numbers.** Every figure is either cited or labeled as an example calculation.
6. **Links:**
   - The post links to 1 money page (its CTA), 2 related posts and the rules hub where licensing comes up.
   - At least 2 already-indexed pages link back to the post. Google discovers new pages fastest from the indexed hub, rules and blog pages.
7. **Wiring:** route, controller, `sitemapPages()`, `config/blog.php`, blog index card, `public/llms.txt`.
8. **Checks:**
   - All sitemap URLs return 200 with one H1.
   - Titles are 60 characters or fewer and unique; descriptions 155 or fewer.
   - Valid JSON-LD, no broken links, no em dashes.
   - Desktop and mobile screenshots; no sideways scroll.
9. **Deploy and index:**
   - Push to main.
   - IndexNow for the post and every page that changed.
   - Add the URL to the owner's GSC "request indexing" list, the only manual Google option. The Google Indexing API is not used.
10. **Log** each post in `docs/seo/monitoring/log.md` and the change log.

## 2. Indexing workflow (every day)

| Step | Who | Tool |
|---|---|---|
| XML sitemap and HTML `/sitemap` update automatically | Code | `sitemapPages()` |
| Links from indexed pages (hub, blog index, related posts, rules pages) | Claude | Code |
| Bing, Yandex and other engines notified | Claude | IndexNow (`submit_indexnow_urls`) |
| Google: URL Inspection, then "Request indexing" | **Owner** | Search Console (about 10 a day allowed) |
| Coverage checked 24 to 72 hours later | Claude | `inspect_urls`, recorded in the run log |

## 3. 30-day calendar

The evidence column cites the GSC query (and position) or the cluster gap. The first unpublished row is the next post. If GSC shows a stronger new topic, it goes to the top.

| # | Date | Title (working) | Main target | Money page | Evidence |
|---|---|---|---|---|---|
| 1 | 29 Nov | Real Estate Virtual Assistant SOP Template (8 Examples) | real estate VA SOP template | Real estate VA hub | "real estate virtual assistant sop template" (11 to 34), "must-have SOPs for real estate VAs" (5) **Published** |
| 2 | 30 Nov | Real Estate ISA vs Virtual Assistant: Which Do You Need? | ISA vs VA | ISA | ISA page queries at 38 to 55; 23 Nov plan |
| 3 | 1 Dec | Transaction Coordinator SOP and Workflow Template | TC SOP template | TC services | "transaction coordinator sop template" (36.5), "quality control checklist" (59) | **Skipped: the TC checklist tool now targets "SOP template"**
| 4 | 2 Dec | 25 Tasks to Give a Property Management Virtual Assistant | PM VA tasks | PM | PM cost guide queries at 7 to 22; 23 Nov plan **Published 4 Dec** (/blog/property-management-virtual-assistant-tasks) |
| 5 | 3 Dec | Listing Coordinator Checklist: From Signed Listing to Live | listing coordinator checklist | Listing coordinator | Listing coordinator page not indexed yet, needs supporting content and links **Published 8 Dec** (/blog/listing-coordinator-checklist) |
| 6 | 4 Dec | Can a Virtual Assistant Access the MLS? Rules and Safe Setup | VA MLS access | Hub / rules | Published 17 Dec: /blog/virtual-assistant-mls-access |
| 7 | 5 Dec | Property Management Answering Service vs Virtual Assistant | PM answering service cost | PM | "cost of property management answering service" (40) **Published 28 Dec** (/blog/property-management-answering-service) |
| 8 | 6 Dec | How to Hire a Real Estate Virtual Assistant (Interview Questions) | hire a real estate VA | Hub | Hub cluster gap; commercial intent **Published 7 Dec** (/blog/how-to-hire-a-real-estate-virtual-assistant) |
| 9 | 7 Dec | Zillow Lead Follow-Up: ISA Scripts and Timing | Zillow lead follow-up | ISA | "isa virtual assistant for zillow leads" (54) **Published 7 Dec** (/blog/zillow-lead-follow-up) |
| 10 | 8 Dec | Do Not Call Rules for Real Estate Agents (National Guide) | real estate DNC rules | Cold calling | "do not call registry exemptions real estate" (61), "fine for calling DNC" (54) **Published 7 Dec** (/blog/real-estate-do-not-call-rules) |
| 11 | 9 Dec | How to Onboard a Real Estate VA in 7 Days | onboard real estate VA | Hub | 23 Nov plan; supports the SOP post |
| 12 | 10 Dec | Wholesale Cold Calling Scripts for Motivated Sellers | wholesale cold calling script | Wholesale | "real estate cold calling services for wholesalers" (26 to 33) **Published 7 Dec** (/blog/wholesale-cold-calling-scripts) |
| 13 | 11 Dec | Skip Tracing for Real Estate Investors: How a VA Runs It | skip tracing VA | Investor | Investor page queries at 50 to 58 |
| 14 | 12 Dec | Real Estate Lead Follow-Up Plan (Day 1 to Day 90) | real estate follow-up plan | ISA | "virtual assistant for lead follow up" (27) **Published 7 Dec** (/blog/real-estate-lead-follow-up-plan) |
| 15 | 13 Dec | What Is an ISA in Real Estate? Duties, Pay and Metrics | what is an ISA | ISA | "virtual real estate isa" (55), "outsourced isa services" (38) **Skipped: covered by the ISA vs VA post and a new FAQ on the ISA page (7 Dec)** |
| 16 | 14 Dec | Transaction Coordinator vs Listing Coordinator | TC vs listing coordinator | Listing / TC | Cluster gap between two money pages  **Published 28 Dec** |
| 17 | 15 Dec | Weekly Seller Update Template for Listing Agents | seller update template | Listing coordinator | Published 8 Dec: /blog/weekly-seller-update-template |
| 18 | 16 Dec | Open House Follow-Up Scripts and Timeline | open house follow-up | ISA | Published 8 Dec: /blog/open-house-follow-up-scripts |
| 19 | 17 Dec | Circle Prospecting Scripts for Agents | circle prospecting script | Cold calling | Cold calling page lead type |
| 20 | 18 Dec | Real Estate CRM Cleanup Checklist | CRM cleanup | Hub | Published 8 Dec: /blog/real-estate-crm-cleanup-checklist |
| 21b | 21 Dec | What Does a Virtual Leasing Assistant Do? Tasks and Rules | virtual leasing assistant | PM | Published 21 Dec: /blog/virtual-leasing-assistant (GSC: "virtual leasing assistant" 14 impr at 51) |
| 21 | 19 Dec | Tenant Communication Templates for Property Managers | tenant communication templates | PM | PM cluster |
| 22 | 20 Dec | Fair Housing Basics for Property Management Assistants | fair housing PM assistant | PM | PM compliance section |
| 23 | 21 Dec | Real Estate VA KPIs: What to Track Weekly | real estate VA KPIs | Hub | Hub cluster **Published 28 Dec** (/blog/real-estate-virtual-assistant-kpis) |
| 24 | 22 Dec | How Much Does a Real Estate ISA Cost? | real estate ISA cost | ISA | "isa virtual assistant for realtors pricing" (29), "real estate isa virtual assistant pricing" (61) **Published 7 Dec** (/blog/real-estate-isa-cost) |
| 25 | 23 Dec | Expired Listing Letter and Call Sequence | expired listing follow-up | Expired/FSBO | Cluster gap (scripts post exists, so this covers the sequence only) |
| 26 | 24 Dec | Dispositions: How Investors Market Deals to a Buyers List | wholesale dispositions | Investor | Investor cluster |
| 27 | 26 Dec | Lease Renewal Checklist for Property Managers | lease renewal checklist | PM | PM cluster |
| 28 | 27 Dec | Real Estate Social Media Tasks to Delegate | real estate social media VA | Hub | Hub cluster |
| 29 | 28 Dec | Best Real Estate CRMs for Teams with an Assistant | real estate CRM for teams | Hub | Tools section of the hub |
| 30 | 29 Dec | Real Estate VA Time Zones and Coverage Explained | VA time zone coverage | Hub | FAQ demand on the hub |

## 4. Landing pages (done 29 Nov, ongoing)

- **"At a glance" key-facts table** on 11 pages: home, real estate VA hub, ISA, TC, listing coordinator, cold calling, expired/FSBO, wholesale, PM, investor and Tampa.
  - One data file, `resources/data/glance.php`, so the facts stay consistent everywhere.
  - Rows cover what it is, who it's for, tasks, typical cost (market range), tools, compliance, coverage and trial.
  - Short, quotable rows like these are what answer engines and AI overviews extract.
- **Quick answers** added where missing: cold calling, PM, home.
- **"Updated: November 2026"** added to the hub, expired/FSBO, wholesale, PM and Tampa pages.
- **Next landing tasks** (one per day, alongside the post):
  1. ~~TC page: question H2s~~ **Done 30 Nov (C29).**
  2. Cold calling page: the same H2 rewrite plus a compliance FAQ for Texas and Florida.
  3. Home: a short "How it works" in 3 steps and links to the 3 most-searched guides.
  4. Each money page: a "Related guides" block linking its cluster posts from the calendar.
  5. Owner-gated: real testimonials, real prices, a Zingo-only phone number. These are the biggest conversion and trust gaps.

## 5. AEO and GEO checklist

| Item | Status |
|---|---|
| AI crawlers allowed in robots.txt (GPTBot, OAI-SearchBot, ClaudeBot, PerplexityBot, Google-Extended) | Done earlier |
| `llms.txt` with current URLs, key facts and state rule summaries | **Rewritten 29 Nov** (it still listed redirected and noindexed URLs) |
| Organization schema with address, phone, sameAs (LinkedIn, Facebook, Instagram), knowsAbout | Done earlier |
| FAQ schema matching the visible FAQs on every money page and post | Done |
| Quick answers and key-facts tables on money pages | **Done 29 Nov** |
| Original, citable data: rules by state, TC checklist, ROI calculator | Done; promote them (link-building plan) |
| Entity consistency: same name, address and phone everywhere (GBP, Bing, Apple, Clutch) | **Owner**: link-building plan Step 1 |
| Brand mentions on third-party sites (AI engines lean on these heavily) | **Owner**: link-building plan Steps 2 to 4 |
| Measuring AI citations | Blocked: needs OpenSEO credits, or the owner can manually ask ChatGPT, Perplexity and Google AI Mode the 10 questions below once a week and note whether zingoassist.us is cited |

**Weekly manual AI check (owner, 10 minutes).** Ask each of these questions in ChatGPT (with search), Perplexity and Google AI Mode, and note whether Zingo Assist is cited:
1. What can an unlicensed real estate assistant do in Texas?
2. Can an unlicensed assistant make cold calls in Florida?
3. How much does a real estate virtual assistant cost?
4. How much does a transaction coordinator charge per file?
5. Who pays the transaction coordinator fee?
6. How much does a property management virtual assistant cost?
7. What is a real estate ISA?
8. Transaction coordinator checklist template
9. Real estate virtual assistant SOP template
10. Best real estate virtual assistant companies

## 6. What we measure

- **Weekly (GSC):**
  - impressions, clicks and click-through rate per page
  - queries at positions 4 to 20
  - indexed count
  - new posts' first impressions
- **Monthly:**
  - leads from the forms (owner)
  - the manual AI-citation check
  - backlinks gained
