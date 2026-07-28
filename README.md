# SIS.US Website — Audit & Reference Fixes

Work product for reviewing and improving [sis.us](https://www.sis.us) (Security Industry Specialists).

## Contents

| Path | Purpose |
|------|---------|
| [docs/sis-us-website-audit.md](docs/sis-us-website-audit.md) | Full audit findings (P0–P2) |
| [docs/sis-us-fix-checklist.md](docs/sis-us-fix-checklist.md) | Actionable Framer fix checklist |
| [docs/sis-us-security-hardening.md](docs/sis-us-security-hardening.md) | Defensive hardening, safe self-checks, and authorized-pentest rules of engagement |
| [site/](site/) | Reference static site demonstrating corrected UX/SEO patterns |

## Quick start (reference site)

```bash
cd site
python3 -m http.server 8080
```

Open http://localhost:8080

## What the reference site fixes (vs live Framer)

- Homepage is `/` directly — **no splash “Continue” gate**
- Unique meta descriptions per page
- Canonical host pattern: `https://www.sis.us/...`
- Leadership typo corrected: **Strategic** (not Stategic)
- Dynamic copyright year
- Testimonials include attribution (no orphaned dashes)
- Lighter static pages vs ~823KB Framer `/main` HTML

Live production still needs the Framer checklist applied; this repo does not control sis.us hosting.
