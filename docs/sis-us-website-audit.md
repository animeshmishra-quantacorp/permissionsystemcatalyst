# sis.us Website Audit

**Site:** https://www.sis.us  
**Audited:** 2026-07-28  
**Stack:** Framer (SSG), EN + PT locales, Paycom ATS for jobs  
**HQ:** Security Industry Specialists, Inc. — 6071 Bristol Pkwy, Culver City, CA 90230

## Summary

The site is live and core routes return HTTP 200. Positioning as a boutique Fortune-500 security partner is clear. Main gaps are entry UX (splash gate), SEO hygiene (duplicate hosts, weak metas, junk sitemap URLs, bad blog slug), content typos, and a heavy Framer homepage (~823KB HTML).

## Page inventory (checked)

| Path | Status | Notes |
|------|--------|-------|
| `/` | 200 | Splash only — “Continue” → `/main` |
| `/main` | 200 | Real homepage (~823KB HTML) |
| `/services` | 200 | Strong service taxonomy |
| `/about` | 200 | Typo in leadership title |
| `/careers` | 200 | Featured roles + benefits solid |
| `/engage` | 200 | Newsletter/articles + swag |
| `/jobs` | 200 | Paycom wrapper; title “Loading...” (~1.2–1.8s) |
| `/licensing` | 200 | OK |
| Case studies (3) | 200 | Also mirrored under `/blog/` |
| `/blog/starting-a-career-in-web-design` | 200 | **Wrong slug** — content is “What is the SIS WOW” |
| `/blog/what-is-the-sis-wow` | **404** | Expected canonical slug missing |
| Privacy / Terms | 200 | OK |

## Findings

### P0 — High

1. **Splash homepage gate**  
   `/` is not the product story; users must click Continue to reach `/main`. Hurts first impression, SEO, and paid-traffic landing quality.

2. **No single canonical host**  
   `https://sis.us` and `https://www.sis.us` both serve content without forcing one host. Risk of duplicate indexing.

3. **Broken / misleading blog URL**  
   Article titled “What is the SIS WOW” lives at `/blog/starting-a-career-in-web-design`. The sensible slug 404s. Damages trust and share links.

### P1 — Medium

4. **Sitemap pollution**  
   `sitemap_en-US.xml` / `sitemap_pt-BR.xml` include non-marketing URLs: `/healthz`, `/coming-soon`, `/coming-soon-2`, `/page`, plus `/swagstore` if not meant for public crawl.

5. **Identical meta descriptions**  
   Services, About, Careers, Engage all use the same description as Home. Weak SERP differentiation.

6. **Jobs page performance / SEO**  
   `/jobs` is an external ATS shell; document title is `Loading...`. Slow relative to Framer pages.

7. **Heavy homepage payload**  
   `/main` HTML ≈ 823KB with many scripts — watch LCP/TBT on mobile.

8. **Case study URL duplication**  
   Same stories under `/case-studies/...` and `/blog/...` without clear canonical preference.

### P2 — Low

9. **Typo:** “Vice President, **Stategic** & Tactical Operations” (Shannon McCaffrey) → Strategic  
10. **Stale footer:** `© 2024` (should be current year or dynamic)  
11. **Client quotes** on `/main` end with orphaned dashes / missing attribution  
12. **Security headers:** HSTS + `X-Content-Type-Options` present; CSP, `X-Frame-Options`, `Referrer-Policy` absent (Framer-limited)  
13. **Engage bylines** (markdown extraction) showed awkward “By By / By by” patterns — verify in Framer CMS fields

## What’s working

- Clear boutique/security positioning and service breadth  
- Strong careers/benefits narrative (Newsweek diversity callout, training depth)  
- Case studies that show real operational excellence  
- HTTPS + HSTS enabled  
- PT locale present for LATAM footprint  
- Core nav IA is sensible: Home / Services / Careers / About / Engage

## Recommended direction

1. Apply Framer fixes in the [fix checklist](./sis-us-fix-checklist.md).  
2. Use the `/site` reference implementation in this repo as a UX/SEO target for homepage entry, metadata, and content corrections.  
3. Optionally migrate off Framer later if performance/control become priorities; not required to fix P0/P1 items.
