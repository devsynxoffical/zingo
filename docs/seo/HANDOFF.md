# Zingo Assist SEO: hand-off notes (7 Dec 2026)

Read this first if you are continuing the SEO work (for example in Antigravity). Also read `docs/seo/owner-decisions.md`, which overrides anything else.

## 1. The project

| | |
|---|---|
| Site | https://zingoassist.us (non-www is canonical; www and http 301 to it) |
| Business | Remote real estate virtual assistants for US agents, teams, investors and property managers |
| Positioning | **Real estate only** (owner decision 30 Nov). General VA pages stay noindexed. |
| Repo | github.com/devsynxoffical/zingo, branch `main` |
| Stack | Laravel 11, Blade views, no build step for CSS/JS |
| Deploy | Every push to `main` deploys to the live server over FTPS (`.github/workflows/deploy.yml`). If a run fails with "Timeout (control socket)", the host is rate-limiting GitHub: re-run the failed job once. `docs/**`, `.github/**`, `scripts/**` and `vendor/**` are not uploaded. |
| Search data | Google Search Console via OpenSEO (project id `79c102e8-e6b4-44b0-a5e0-a1dd2821f0c6`) |

## 2. Owner rules (summary of owner-decisions.md)

- Verified changes go straight to `main` and live; no approval step. Verify locally first, then verify on the live site.
- Commit as `ranarehan77736-hash <ranarehan77736@gmail.com>`, with no AI attribution lines.
- Real estate positioning only. No invented prices, results, testimonials or client numbers. Prices are shown only as labelled 2026 market ranges ($8 to $15/hr managed offshore, $25 to $45/hr US-based).
- Existing testimonials stay (owner confirmed they are real). GA4 postponed (no measurement ID yet). Google Business Profile skipped for now.
- The old twice-daily automated agent stays paused.
- Content style: quick answer box, question-style H2s, FAQ with matching FAQPage schema, sources, "Last reviewed" note, no em dashes.

## 3. Where things live

| What | Where |
|---|---|
| Routes | `routes/web.php` |
| Sitemap list (XML + HTML sitemap) | `sitemapPages()` in `app/Http/Controllers/WebController.php` |
| Blog post list (cards, related posts) | `config/blog.php` + cards in `resources/views/blog.blade.php` |
| Service/landing pages | `resources/views/services/*.blade.php`, rendered by `partials/landing.blade.php` from a `$page` array |
| Key facts tables (AEO/GEO) | `resources/data/glance.php` + `partials/at-a-glance.blade.php` |
| Quick answer block | `partials/quick-answer.blade.php` |
| Per-page schema | `partials/schema-page.blade.php` (Service/BlogPosting/WebPage + FAQPage + BreadcrumbList) |
| State rules data (8 states) | `resources/data/assistant-rules.php` (incl. per-state `seo_title` / `seo_meta`) |
| AI-crawler summary | `public/llms.txt` |
| Main stylesheet | Edit `public/assets/css/style.css`, then run `python3 scripts/minify_css.py public/assets/css/style.css public/assets/css/style.min.css` (the site loads `style.min.css`) |
| Lead form services list | `resources/views/partials/lead-form.blade.php` |

To add a blog post: copy `resources/views/blog/isa_cost.blade.php`, then add the route, a controller method, a `sitemapPages()` entry, a `config/blog.php` entry, a card in `blog.blade.php`, a line in `llms.txt`, and links from 2 related indexed pages. Mark the row "Published" in `docs/seo/daily-blog-plan.md`.

## 4. How to verify

**Locally** (`cp .env.example .env`, set SESSION_DRIVER=file, CACHE_STORE=file, DB_CONNECTION=sqlite, `php artisan key:generate`, `php artisan serve`): every sitemap URL returns 200 with exactly one H1; titles are 60 characters or fewer and unique; descriptions are 155 or fewer; JSON-LD is valid and the FAQ text is visible on the page; there are no broken internal links, no JS errors, and no horizontal scroll at 390 px width.

**Live site:** run the `live-audit.yml` workflow. It takes optional inputs `paths` (space-separated) and `checks` (`/path|text that must appear;/path2|text2`). Example:

```
gh workflow run live-audit.yml -R devsynxoffical/zingo -f paths="/blog/real-estate-isa-cost" -f checks="/blog/real-estate-isa-cost|How Much Does a Real Estate ISA Cost"
```

Each check prints `LIVE OK` or `LIVE MISS` in the run log. Avoid `;` inside check text, because `;` separates checks.

## 5. Done (26 Nov to 7 Dec 2026)

| Date | Work |
|---|---|
| 30 Nov | AEO/GEO on 6 older posts and the service pages (quick answers, key facts, FAQ schema, question H2s); removed links to noindexed pages; `llms.txt` updated |
| 30 Nov | Mobile sideways-scroll fix on 18 pages (AOS slide-ins; `html { overflow-x: clip }`) |
| 30 Nov | Real estate positioning applied to lead generation, Our Services, CRM and About; fixed a 500 error on the ISA vs VA post; owner decisions recorded |
| 3 Dec | Speed: removed unused Swiper, isotope, lightcase and TweenMax (JS per page roughly halved); cursor effect desktop-only |
| 3 Dec | CTR: question-style titles and descriptions for the 8 state rules pages and the hub; Texas and Colorado FAQs |
| 3 Dec | Rules hub: 8-task comparison table, data-driven "task by task" section, new FAQs; Texas and California internal links from the service pages |
| 3 Dec | Cost guides: "pricing" title, monthly pricing table, offshore FAQ; TC fees title and FAQs; PM cost guide links to the main guide |
| 3 Dec | CSS per page from about 873 KB to 631 KB (minified style.css, animate-lite.css, line-awesome removed) |
| 4 Dec | Live-audit workflow can verify any page or text on the live site; FAQ title double-escape fixed |
| 4 Dec | Titles: "Outsourced Real Estate ISA Services"; TC checklist "SOP Template" |
| 4 Dec | New page: /real-estate-answering-service (indexed 4 Dec) |
| 4 Dec | Investor VA page expanded to about 2,100 words; new post /blog/property-management-virtual-assistant-tasks (indexed 6 Dec) |
| 4 Dec | 12 outreach pitches written: `docs/seo/outreach-pitches.md` |
| 6 Dec | (devsynx) SEO audit in `docs/seo/audit-2026-12-06/`; offer box on the rules pages; width and height on all images |
| 7 Dec | New buyer-intent post /blog/real-estate-isa-cost; weekly report `docs/seo/reports/weekly-2026-12-07.md` |
| 7 Dec | Wholesale cold calling page: pricing section, typical day, tools, 'Services' in title; ISA page: 'What is an ISA in real estate?' FAQ; new post /blog/how-to-hire-a-real-estate-virtual-assistant |
| 7 Dec | New post /blog/real-estate-lead-follow-up-plan (day 1 to day 90 cadence), linked from speed to lead and the ISA page |
| 7 Dec | New posts /blog/zillow-lead-follow-up, /blog/wholesale-cold-calling-scripts, /blog/real-estate-do-not-call-rules, linked from the ISA, wholesale, cold calling and expired/FSBO pages |
| 8 Dec | New post /blog/listing-coordinator-checklist (34 steps), linked from the listing coordinator page, TC checklist tool and tasks checklist post |
| 8 Dec | New posts /blog/weekly-seller-update-template, /blog/open-house-follow-up-scripts, /blog/real-estate-crm-cleanup-checklist (calendar rows 17, 18, 20), linked from the listing coordinator, ISA and CRM pages and related posts |
| 17 Dec | Weekly report `docs/seo/reports/weekly-2026-12-14.md`; new post /blog/virtual-assistant-mls-access (calendar row 6), linked from the Florida rules FAQ and the listing checklist |
| 18 Dec | Compact header on blog, rules and FAQ pages (was an 850px empty hero). DNC post title 'Exemptions (2026)' + open house sign-in FAQ. Lead follow-up plan: definition section, 'by lead source' table, exact-phrase anchors from speed to lead, ISA, CRM pages. Texas, Zillow and answering service left unchanged (queries are a competitor brand or too little data). |
| 21 Dec | Weekly report `docs/seo/reports/weekly-2026-12-21.md`; new post /blog/virtual-leasing-assistant (from GSC query 'virtual leasing assistant'), linked from the PM page and PM tasks post |
| 24 Dec | Speed: deferred JS, self-hosted fonts (`assets/css/fonts.css`, 3 preloads; CLS 0.15 -> 0 on Texas), self-hosted Bootstrap 5 on home, 54 WebP copies served by `app/Http/Middleware/WebpImages.php` (og:image keeps JPG/PNG; add a .webp next to any new large image), hero text without AOS fade. Content: `rules/partials/compare.blade.php` on all state pages (computed from assistant-rules.php only), TC page solo-agent/shared-inbox section + virtual vs in-house table + FAQs from `$tcFaqs`, FAQ page grouped (19 Qs, real estate first), decorative alt="". Official state sites (dre.ca.gov, grec, ncrec, azre, dos.ny.gov, dre.colorado.gov) are not reachable from this environment, so no new state facts were added |
| 24 Dec | TC checklist tool: intake form, daily checklist + document follow-up rule, quality control audit, handover template, SOP outline, service agreement topics, 3 FAQs, jump links (targets GSC queries at positions 17-55). Request indexing for /tools/transaction-coordinator-checklist |
| 24 Dec | TC fees post: paid-at-closing models (with Colorado CP-20 RESPA note), per-file cost column for hourly plans, fee vs software section, pricing guide for coordinators, 2 FAQs. Request indexing for /blog/transaction-coordinator-fees |
| 24 Dec | RE VA cost post: packages (3 models), team pricing, CRM VA role, rate vs salary, 3 FAQs; title adds 'Rates'. Request indexing for /blog/real-estate-virtual-assistant-cost |
| 24 Dec | Virtual ISA: ISA vs VA post gets a virtual ISA section (lead-source workflows, live transfer vs booked, set-up steps, 3 FAQs, title 'Real Estate Virtual ISA vs Virtual Assistant'); ISA services page gets a team workflow section, 3 FAQs, title 'Virtual Real Estate ISA Services for Teams'. Request indexing for both |
| 24 Dec | Texas rules page: 'Can an unlicensed assistant call leads in Texas?' now has its own H2 and direct answer right after the summary (was buried under the step-by-step H2). New `bodies_top` flag in assistant-rules.php; Florida unchanged. Request indexing for /real-estate-assistant-rules/texas |
| 28 Dec | Investor VA page: 'Where to find an investor VA, and your first 30 days' section, 2 FAQs, link from the wholesale cold calling page. ISA cost post: virtual ISA pricing for realtors and lead caller pay sections, 2 FAQs, title 'Real Estate ISA Cost and Virtual ISA Pricing (2026)'. Video editing page noindexed and removed from the sitemap (general VA page). Request indexing for /real-estate-investor-virtual-assistant and /blog/real-estate-isa-cost |
| 28 Dec | Weekly run: report docs/seo/reports/weekly-2026-12-28.md (impressions 1,388 → 2,888, clicks 6 → 6). New post /blog/real-estate-virtual-assistant-kpis (KPIs by role, weekly scorecard, 5 FAQs), linked from how-to-hire and SOP template posts, blog index, sitemap, llms.txt. inspect_urls: /blog/virtual-assistant-mls-access and /listing-coordinator-virtual-assistant are "unknown to Google", need Request indexing. | Live, 5979d0a, live audit 6 OK |
| 28 Dec | New post /blog/property-management-answering-service (answering service vs VA table, after-hours emergency steps, using both, rules, 5 FAQs; no invented answering-service prices). Linked from answering service page, RE VA hub, blog index, sitemap, llms.txt. Previewed on claude/pm-answering-service, owner approved. | Live, d53b401, live audit 6 OK |
| 28 Dec | Tasks post /blog/tasks-to-outsource-to-a-virtual-assistant improved: shorter intro, handover-order table, 7-item ready-to-delegate checklist (title promised one), what not to outsource, real estate tasks with 6 internal links, freelance vs agency (labelled ranges only), 2 new FAQs (10 total), dateModified 28 Dec. Verified local and live (deploy 52263240753, audit 52263369985). Add to next indexing list. |
| 28 Dec | New post /blog/transaction-coordinator-vs-listing-coordinator (comparison table, duties of each role, hand-off checklist at signed contract, who-does-what table, one person or two, licensing, 5 FAQs; CTA to listing coordinator page). Linked from tc_vs_va and re_va_tasks_checklist (both older than 14 days). TC SOP topic skipped: tc_checklist already targets "SOP Template" (changed 24 Dec); improve it after 7 Jan instead. Verified local and live (deploy 52287736067, audit 52287858779). Add to next indexing list. |

Results so far: impressions roughly doubled week on week (738 to 1,406), and clicks went from 6 to 15 (22 Nov to 5 Dec).

## 6. Still to do

### Owner (off-site, only the owner can do these)
1. Free listings with an identical name, website and phone: Clutch (highest priority, plus 2 to 3 client reviews), GoodFirms, Crunchbase, BBB, Apple Business Connect, Bing Places.
2. Send the outreach pitches in `docs/seo/outreach-pitches.md`, 3 to 5 a day, with one follow-up after 7 days. Send Clever last.
3. Indexing log: 24 Dec requested by owner: /real-estate-transaction-coordinator-services, /faq, /real-estate-assistant-rules/california. 25 Dec requested by owner (11): /real-estate-assistant-rules/texas, /real-estate-isa-services, /blog/real-estate-isa-vs-virtual-assistant, /blog/real-estate-virtual-assistant-cost, /tools/transaction-coordinator-checklist, /blog/transaction-coordinator-fees, /real-estate-assistant-rules/arizona, /colorado, /georgia, /new-york, /north-carolina. Still to request: /blog/virtual-leasing-assistant, /blog/virtual-assistant-mls-access, /listing-coordinator-virtual-assistant, /real-estate-investor-virtual-assistant, /blog/real-estate-isa-cost, plus the pages devsynx changed on 25 Dec (/blog/real-estate-lead-follow-up-plan, /blog/property-management-virtual-assistant-cost, /blog/real-estate-do-not-call-rules, /real-estate-assistant-rules).
   Older list: request indexing in Search Console (about 10 a day): /listing-coordinator-virtual-assistant (discovered, not indexed), /blog/real-estate-isa-cost, /blog/how-to-hire-a-real-estate-virtual-assistant, /wholesale-real-estate-cold-calling, /blog/listing-coordinator-checklist, and the three 8 Dec posts.
4. GA4 measurement ID, when available, so leads can be tracked (code is ready; set `GA4_MEASUREMENT_ID` in the server `.env` or `config/seo.php`).
5. Optional: a free PageSpeed API key for the live-audit workflow, real case studies with permission, and verified team facts for E-E-A-T.

### Code (next steps)
1. One strong buyer-intent page per week (audit #11). "Cold calling for wholesalers pricing" and "what is an ISA" are now covered on the wholesale and ISA pages. Calendar rows 17, 18 and 20 are published; pick the next unpublished rows. Prefer buyer-intent topics. A "virtual transaction coordinator for Florida agents" page needs owner confirmation first (state service pages are owner-gated). Also see `daily-blog-plan.md`.
2. 4 Jan 2027: 30-day recheck in `docs/seo/audit-2026-12-06/ACTION-PLAN.md` (service queries in the top 20, non-brand clicks, third-party mentions, old Florida URLs gone from GSC).
3. Watch the new pages: does /real-estate-answering-service take over "real estate answering service" from the hub (position 4.8 today)? Do the 3 to 4 Dec title changes lift CTR on Texas, Arizona and Colorado (page 1, 0 clicks)?
4. Do not chase the head term "real estate virtual assistant". Do not buy links.

## 7. Scheduled task (Claude Code)

A Claude Code scheduled task, "Zingo weekly SEO report + blog post", runs every Monday at 11:36 (Asia/Karachi). It writes a weekly report to `docs/seo/reports/` and publishes one blog post. **If Antigravity takes over publishing, pause that task (or limit it to the report) so two tools do not edit the site at the same time.**

## Two tools work on this site (confirmed by owner 28 Dec 2026)
- Claude Code commits as `ranarehan77736-hash` and logs work in this file.
- Antigravity commits as `devsynx` and logs work as C-rows in docs/seo/2026-11-19-investigation.md (C32-C36 on 25 Dec: lead follow-up checklists, PM cost comparison table, CAN-SPAM section on the DNC post, "non-licensed assistant" synonym on the rules hub).
- Before editing, run `git pull` and `git log --since="14 days ago" --format="%h %ad %an %s" --date=short`. Do not re-edit a page the other tool changed in the last 14 days unless the owner asks; otherwise results cannot be measured.
