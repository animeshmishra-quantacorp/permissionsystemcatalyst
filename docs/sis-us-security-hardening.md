# sis.us Security Hardening & Testing Guide

Defensive guidance for the owner of Security Industry Specialists (sis.us).

> **Scope note:** This document is defensive. It covers (1) safe self-checks an owner can run on their own accounts/domain, (2) hardening steps, and (3) rules-of-engagement for an *authorized* penetration test performed by a qualified firm. It does **not** contain exploit instructions, and it does not authorize attacking third-party platforms (Framer, FormAssembly, Paycom) — those require the vendor's permission.

## 1. Architecture (attack surface reality)

- **Marketing site:** Framer (static SSG). No owned database, no admin login on `sis.us`, no file upload.
- **Contact / AP portal:** FormAssembly (`sis.tfaforms.net`).
- **Jobs / applicants:** Paycom ATS.
- **Analytics:** Google Tag Manager, Framer events.

Because the site is static, classic web-app attacks (SQL injection, upload bypass) do **not** apply to `sis.us` itself. The realistic "homepage replaced" risks are **account takeover** (Framer, DNS, registrar, Google) and **third-party script abuse** (GTM).

## 2. Priority fixes (do these first)

| # | Action | Where |
|---|--------|-------|
| 1 | Enable MFA (authenticator app or hardware key, not SMS) | Framer, Google/email, domain registrar, DNS provider, GTM |
| 2 | Reset Framer password; audit & remove stale collaborators | Framer team settings |
| 3 | Enable registrar lock / registry lock | Domain registrar |
| 4 | Remove access for former employees/agencies | All platforms |
| 5 | Audit Google Tag Manager users; enable 2FA | GTM |

## 3. Site hardening (Framer / CDN)

- [ ] Fix **CORS**: stop reflecting arbitrary `Origin` with `Access-Control-Allow-Credentials: true`.
- [ ] Add security headers (via Framer settings or a Cloudflare proxy in front):
  - `Content-Security-Policy`
  - `X-Frame-Options: SAMEORIGIN` (or CSP `frame-ancestors`)
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy`
- [ ] Unpublish internal pages: `/healthz`, `/coming-soon`, `/coming-soon-2`, `/page`.
- [ ] Add `/.well-known/security.txt` with a security contact.
- [ ] Choose one canonical host (redirect the other of `sis.us` / `www.sis.us`).

### Example `security.txt`

```
Contact: mailto:security@sis.us
Expires: 2027-01-01T00:00:00Z
Preferred-Languages: en
```

## 4. Safe self-checks (owner-runnable, non-intrusive)

These read public info or your own accounts only. They are **not** attacks.

```bash
# TLS grade and config (external SaaS, read-only)
#   https://www.ssllabs.com/ssltest/analyze.html?d=sis.us

# Security headers (read-only)
#   https://securityheaders.com/?q=https://www.sis.us

# Confirm HTTP -> HTTPS redirect and headers
curl -sI http://sis.us/ | head
curl -sI https://www.sis.us/ | head

# Check which internal pages are public
for p in /healthz /coming-soon /coming-soon-2 /page; do
  echo "$p -> $(curl -s -o /dev/null -w '%{http_code}' https://www.sis.us$p)"
done

# DNS / registrar review (read-only)
dig sis.us ANY +noall +answer
whois sis.us | grep -iE 'status|registrar|expiry'
```

Account audits (do in each dashboard, no tooling needed):
- Framer: Settings → Members → confirm every account + MFA status.
- Registrar/DNS: confirm lock enabled, contact email, and MFA.
- Google: myaccount.google.com → Security → 2-Step Verification + third-party access.

## 5. Rules of engagement for an AUTHORIZED penetration test

Give this to a qualified pentest firm or a HackerOne/Bugcrowd engagement. Do **not** test third-party platforms without their written consent.

- **In scope (with your written authorization):** `sis.us`, `www.sis.us` (Framer-hosted content you own).
- **Out of scope (needs vendor consent):** `*.tfaforms.net` (FormAssembly), `*.paycomonline.net` (Paycom), Framer platform infrastructure, Google infrastructure.
- **Authorization:** signed engagement letter naming the entity, assets, dates, and tester.
- **Constraints:** no destructive tests, no data modification, no DoS, throttled requests, test window agreed in writing.
- **Handling findings:** report via encrypted channel; coordinated disclosure; no public disclosure without owner sign-off.
- **Evidence for the current blackmail:** preserve all attacker messages, headers, and timestamps; involve legal counsel and consider a report to law enforcement (e.g. FBI IC3 in the US). Do not pay.

## 6. Why the blackmail claim is likely low-credibility

A static Framer marketing site exposes very little to exploit. Unless the attacker demonstrates **specific proof** (e.g. a valid Framer session, DNS control, or leaked credentials), a generic "your site is vulnerable" claim is most consistent with a bluff. Ask them to prove exactly what they accessed — real attackers can; bluffers cannot.
