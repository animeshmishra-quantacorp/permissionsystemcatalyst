# sis.us Fix Checklist (Framer)

Use this in Framer CMS / site settings. Check items off as shipped.

## P0 — Do first

- [ ] **Remove splash gate**  
  - Make `/` the real homepage (current `/main` content), **or** 301 redirect `/` → `/main`.  
  - Prefer `/` as the homepage and keep `/main` as a redirect for old links.

- [ ] **Force one canonical host**  
  - Pick `https://www.sis.us` **or** `https://sis.us`.  
  - Redirect the other host 301.  
  - Align `og:url` + `rel=canonical` to the chosen host (today `og:url` / canonical point at `https://sis.us/main`).

- [ ] **Fix SIS WOW article slug**  
  - Rename `/blog/starting-a-career-in-web-design` → `/blog/what-is-the-sis-wow` (or equivalent).  
  - 301 the old slug to the new one.  
  - Update Engage article links.

## P1 — SEO & performance

- [ ] **Clean sitemap**  
  - Exclude: `/healthz`, `/coming-soon`, `/coming-soon-2`, `/page`, and any internal staging routes.  
  - Confirm `/swagstore` should be public before leaving it indexed.  
  - Rebuild / republish sitemap after unpublishing hidden pages.

- [ ] **Unique meta per page**

  | Page | Suggested description |
  |------|------------------------|
  | Home | Innovative, tailored security for Fortune-class clients — protection, intelligence, and operations worldwide. |
  | Services | On-site security, executive protection, retail LP, intel, training, site assessments, and secure logistics. |
  | About | Founded in 1999, SIS is a boutique security partner for Fortune 500 brands, events, and executives. |
  | Careers | Join SIS — top-tier training, strong benefits, and careers across security, ops, tech, and admin. |
  | Engage | SIS news, leadership essays from The Pursuit of Excellence, and company updates. |

- [ ] **Jobs page**  
  - Set a real document title (e.g. `Open Roles — Security Industry Specialists`).  
  - Prefetch / deep-link Paycom carefully; consider embedding open roles on `/careers` with ATS apply links (already partially done) and treating `/jobs` as secondary.

- [ ] **Case study canonicals**  
  - Choose `/case-studies/...` as primary.  
  - Canonical blog mirrors to the case-study URL (or unpublish duplicates).

- [ ] **Homepage weight**  
  - Compress hero video/images; lazy-load below-fold media.  
  - Remove unused Framer variants / hidden breakpoints if possible.

## P2 — Content polish

- [ ] Fix typo: **Stategic → Strategic** (Shannon McCaffrey, About → Leadership).  
- [ ] Update footer copyright to **© 2026** (or auto year).  
- [ ] Restore full client attribution on homepage testimonials (remove orphaned trailing dashes).  
- [ ] Proof Engage bylines for duplicated “By”.  
- [ ] Review About leadership bios for truncated / concatenated text in CMS.

## Verification

After publish:

1. `curl -sI https://sis.us/` and `https://www.sis.us/` — confirm single host + homepage 200 (no splash-only body).  
2. `curl -sI https://www.sis.us/blog/starting-a-career-in-web-design` — expect **301** to new slug.  
3. `curl -sI https://www.sis.us/blog/what-is-the-sis-wow` — expect **200**.  
4. Fetch sitemap — confirm junk URLs gone.  
5. View-source each primary page — unique `<title>` + meta description.  
6. Mobile Lighthouse pass on `/` (LCP, CLS, accessibility).

## Out of scope in Framer (note only)

Full CSP / framing headers may require a reverse proxy (Cloudflare, etc.) in front of Framer.
