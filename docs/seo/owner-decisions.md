# Owner decisions

> **NOTE (updated 7 Dec 2026).** The old twice-daily automated SEO agent (commits as "devsynx", monitor runs) was paused by the owner on 30 Nov 2026 and must stay paused. Sessions the owner directs (Claude Code, Antigravity) may work on the site; read `docs/seo/HANDOFF.md` and follow `docs/seo/owner-decisions.md`.
>
> Before any future work: `main` was rewritten on 30 Nov 2026. Run `git fetch origin && git reset --hard origin/main` first; never merge the old history back in.

Record confirmed owner decisions here. The scheduled SEO tasks only build owner-gated pages (locations, state service pages, Alpha Ahead redirects, real prices, phone numbers) after an entry exists below.

| Date | Decision | Details |
|---|---|---|
| 2026-11-30 | Pause the old automated SEO agent | Owner asked to stop the old twice-daily automated agent. It stays paused. Owner-directed sessions (Claude Code, Antigravity) are allowed; see the 7 Dec entry. |
| 2026-11-30 | Positioning: real estate virtual assistants only | Zingo targets US real estate agents, teams, brokers, investors and property managers. General VA services stay noindexed; no general-VA landing pages. Lead generation and CRM pages are real estate first (B2B mentioned only as secondary). |
| 2026-11-30 | GA4: postponed | Owner has no GA4 access yet. Tracking code stays off until a measurement ID is provided. |
| 2026-11-30 | Pricing: keep market ranges | No verified Zingo price list. Keep labelled 2026 market ranges plus "request a quote"; do not publish invented prices. |
| 2026-11-30 | Testimonials: keep | Owner confirms testimonials already on the site are real. Keep them; do not add new ones without a real source. |
| 2026-11-30 | Deploy directly, no approval step | Owner (ranarehan77736-hash) asked that every verified change is pushed straight to `main` and goes live without asking first. Commits are authored as `ranarehan77736-hash <ranarehan77736@gmail.com>` with no Claude attribution. |
| 2026-12-04 | Google Business Profile: skipped | Owner chose not to create a Google Business Profile for now. Do not remind about GBP; focus on Clutch, GoodFirms, Crunchbase and outreach instead. |
| 2026-12-07 | Work continues in Antigravity | Owner will continue the SEO work in Antigravity. Hand-off notes: `docs/seo/HANDOFF.md`. The same rules apply: real estate positioning, verified changes go straight to main, commits as ranarehan77736-hash, no invented prices, testimonials or results. |
| 2026-12-10 | GA4: enabled | Owner provided web stream G-CE52ZLYPL7 (property 568973307) for zingoassist.us. Tag is on all pages; generate_lead fires on the landing, contact and free-trial forms. |
| 2026-12-28 | Always send links | With every preview, send the owner clickable links: the page URL on zingoassist.us that will change and the GitHub commit link of the preview branch, plus screenshots. After going live, send the live page link again so the owner can check it. |
