# SalaryCalc — Global Salary & Tax Calculator Hub

## What We Are Building & Why

A high-traffic, AdSense-monetized website built around global salary and tax calculators. The goal is to dominate underserved markets (Pakistan, UAE, Philippines, India, Nigeria, etc.) where millions of users search monthly but find poor-quality, outdated, or ugly tools.

**Revenue Model:** Google AdSense — Finance category CPM: $5–12 (one of the highest categories)
**Hosting:** cPanel (Apache + PHP) — no Node.js available, no database needed
**Tech Stack:** PHP + Vanilla JS + Plain CSS

---

## Why This Niche Was Chosen

### The Research

We analyzed the converter/calculator tool market and found these facts:

- **91.8% of all Google searches are long-tail** — competitors mostly target short-tail keywords and miss the bulk of traffic
- **31.5% of internet users run ad blockers** — mostly because competitor sites have 8–12 ads per page; we run max 3
- Existing calculator sites (Calculator.net, Bankrate, NerdWallet) load slowly because ads consume ~50% of bandwidth — our lightweight stack beats them on Core Web Vitals = better Google ranking

### Why Salary Calculator Beats Other Finance Options

We evaluated 4 finance niches before choosing:

| Niche | Traffic | CPM | Competition | Our Verdict |
|---|---|---|---|---|
| **Salary & Tax Calculator** | Very High (50M+/mo global) | $5–12 | Medium — weak globally | ✅ CHOSEN |
| Mortgage Calculator | Very High | $8–15 | Very High — Bankrate/NerdWallet own Google | ❌ Too hard to rank |
| Investment Calculator | High | $6–10 | Medium | ❌ Lower volume |
| Expat/Remittance Tools | Medium | $5–8 | Low | ❌ Too niche to start |

**The key insight:** Bankrate and NerdWallet only dominate US/UK salary searches. For Pakistan, UAE, Philippines, Nigeria, India, Kenya, Bangladesh — the existing tools are terrible, outdated, and ugly. These markets have millions of monthly searches and almost zero quality competition.

### The Competitive Gap

What existing salary calculator sites do wrong:
1. **Brutal ad overload** — ironically reduces AdSense revenue because users bounce immediately
2. **Slow page loads** — bad Core Web Vitals = Google punishes ranking
3. **No context** — bare input/output widget with no explanation of deductions
4. **Missing long-tail content** — no FAQ sections, no pre-calculated examples tables
5. **Desktop-centric** — most salary searches happen on mobile, but competitor sites break on small screens
6. **Outdated tax data** — many sites show 3–4 year old tax slabs

---

## What Makes Our Site Better (The Differentiation Strategy)

Every country page must have these elements that competitors lack:

1. **Visual donut chart** — shows exactly where your money goes (competitors show plain numbers)
2. **Pre-calculated examples table** — users find their salary without even typing; targets long-tail searches like "tax on 100000 salary pakistan"
3. **FAQ section with schema markup** — triggers Google's FAQPage rich results, increases CTR
4. **"Last updated" badge** — builds trust, signals fresh content to Google
5. **Deduction explanations** — tooltip/explanation for each line item (what is EOBI? what is PhilHealth?)
6. **Monthly ↔ Annual toggle** — competitors often only support one mode
7. **Mobile-first design** — full calculator functionality on 375px screens
8. **Max 3 ads, well-placed** — below result (highest attention), in FAQ (native), sidebar desktop only

---

## Target Markets & SEO Keyword Data

### Phase 1 Countries (Priority Order)

| Country | Monthly Searches (Primary KW) | Competition | Why Priority |
|---|---|---|---|
| **Pakistan** | ~40,500 ("pakistan salary calculator") | Low | Almost no quality tools exist |
| **UAE** | ~22,000 ("uae salary calculator") | Low | Expat workers need deduction breakdowns |
| **Philippines** | ~33,100 ("philippines salary calculator") | Low | SSS/PhilHealth/Pag-IBIG confusion = high demand |
| **India** | ~110,000 ("india salary calculator") | Medium | Massive volume; new tax regime confusion |
| **Nigeria** | ~18,100 ("nigeria salary calculator") | Low | PAYE system, almost no quality tools |
| **Saudi Arabia** | ~12,000 ("saudi salary calculator") | Low | Expats want confirmation of no-tax status |
| **Kenya** | ~9,900 ("kenya salary calculator") | Low | New SHA/NHIF changes create fresh demand |
| **Bangladesh** | ~6,600 ("bangladesh salary calculator") | Low | Almost no quality tools exist |
| **United Kingdom** | ~301,000 ("uk salary calculator") | Medium | High volume; existing tools have poor UX |
| **United States** | ~823,000 ("us salary calculator") | High | Target state-specific pages to avoid head-on competition |

### Long-Tail Strategy (Where We Win Fast)

These queries have HIGH volume and nearly ZERO competition:
- "how much tax on 100000 salary in pakistan"
- "uae salary after deductions 2026"
- "philippines take home pay calculator sss philhealth pagibig"
- "kenya paye calculator kra 2026"
- "india new tax regime calculator 2026"
- "bangladesh income tax calculator 2026"

The pre-calculated examples table on each page directly targets these queries — Google can index each row as a potential answer.

### Expansion Pages (Phase 2 within Skill 01)
- City-specific: `/salary-calculator/dubai`, `/salary-calculator/lahore`
- Comparison: `/salary-calculator/pakistan-vs-uae`
- Role-specific: `/salary-calculator/software-engineer-pakistan`

---

## Content Strategy Per Page

Each country page must follow this structure (DO NOT deviate):

```
[Hero: H1 + subtitle + last updated badge]
     ↓
[Calculator widget — gross input, period toggle, calculate button]
     ↓
[Results: net pay highlight + donut chart + breakdown table]
     ↓
[AdSense Unit 1 — below results (highest attention moment)]
     ↓
[Pre-calculated Examples Table — 6-8 common salary amounts]
     ↓
[FAQ Section — 5 questions targeting long-tail keywords]
     [AdSense Unit 2 — between FAQ question 3 and 4]
     ↓
[Related Calculators — links to 5 other country pages]
     ↓
[Footer]
```

**Why this order matters:**
- User gets value (their answer) BEFORE seeing an ad — reduces bounce
- Examples table captures users who don't want to type anything
- FAQ captures long-tail search traffic and earns FAQPage rich results
- Related calculators drive internal linking (boosts all pages' rankings)

---

## AdSense Strategy

**Max 3 ads per page — placed for maximum revenue, minimum annoyance:**

| Position | Format | Why Here |
|---|---|---|
| Below calculator result | 728×90 leaderboard (desktop) / 320×50 (mobile) | User just got their answer — highest attention moment |
| Between FAQ answers (after Q3) | 336×280 rectangle | Native-looking, mid-content placement |
| Sidebar (desktop only) | 300×250 sticky | Passive revenue, never shown on mobile |

**Revenue Projections (Finance CPM: $5–12):**
| Monthly Visitors | Est. Monthly AdSense Revenue |
|---|---|
| 50,000 | $250 – $600 |
| 100,000 | $500 – $1,200 |
| 300,000 | $1,500 – $3,600 |
| 500,000 | $2,500 – $6,000 |

**AdSense Approval Requirements (must be live before applying):**
- `/about.php` — who runs the site
- `/privacy-policy.php` — mandatory, explains data/cookie usage
- `/contact.php` — contact form or email
- At least 10–15 pages of real content (our 10 country pages cover this)
- No placeholder or "coming soon" content visible

---

## SEO On-Page Checklist (Every Country Page Must Have)

- [ ] Unique `<title>` — format: "[Country] Salary Calculator [Year] — Take-Home Pay After Tax"
- [ ] Unique meta description — include specific numbers/deductions for that country
- [ ] H1 matching primary keyword exactly
- [ ] "Last updated: [Month Year]" visible on page
- [ ] FAQPage JSON-LD schema (via `includes/schema.php`)
- [ ] WebApplication JSON-LD schema (via `includes/schema.php`)
- [ ] Canonical URL set correctly
- [ ] Internal links to at least 5 related country pages
- [ ] Pre-calculated examples table with 6–8 salary amounts
- [ ] At least 5 FAQ questions targeting long-tail keyword variants
- [ ] OG image set for social sharing

### Content Freshness Schedule
Update tax slabs when governments announce new budgets:
| Country | Budget Month | Action |
|---|---|---|
| Pakistan | July | Update FBR slabs, increment tax year |
| United Kingdom | April | Update HMRC bands + NI rates |
| United States | January | Update IRS brackets + FICA wage base |
| Philippines | January | Update BIR/SSS/PhilHealth tables |
| India | February (Union Budget) | Update new + old regime slabs |
| Kenya | June | Update KRA PAYE bands |
| Bangladesh | June | Update NBR slabs |
| Nigeria | January | Check FIRS PAYE bands |
| UAE / Saudi | No income tax — review GOSI rates annually | |

---

## Git Rules (Non-Negotiable)

- **One repo only** — this is the single Git repository for the entire project. Never run `git init` inside any subfolder (cpanel/, skills/, or anywhere else). Doing so creates a nested repo which breaks version control for the whole project.
- **Always work on the designated branch** — check `git branch` before making any commits
- **Never commit `node_modules/`, `.env`, or credentials** — none of these should exist in this project anyway given the no-framework rule

---

## Tech Rules (Non-Negotiable)

- **No JS frameworks** — vanilla JS only. Reason: zero overhead = fastest Core Web Vitals = better ranking
- **No CSS frameworks** — plain CSS only. Reason: smaller file = faster load
- **No database** — tax data in JS files under `assets/data/`. Reason: no DB = no server processing = instant load
- **PHP for templates only** — `include()` for header/footer, `echo` for dynamic meta tags
- **`include_once` / `require_once`** — always use these for includes to prevent fatal errors on double-include
- **Target Lighthouse score:** 90+ on mobile for every page
- **Images:** WebP format preferred, always include `width` and `height` attributes to prevent layout shift (CLS)

---

## Folder Structure

```
/                              ← Git repo root
├── CLAUDE.md                  ← This file — read before touching any code
├── skills/                    ← Implementation specs — read the relevant one before building
│   ├── README.md
│   ├── 01-salary-calculator.md   ← CURRENT PHASE
│   ├── 02-currency-converter.md
│   ├── 03-time-zone-converter.md
│   └── 04-loan-calculator.md
└── cpanel/                    ← Upload contents of this folder to public_html/ on cPanel
    ├── .htaccess              ← Clean URLs, HTTPS, caching, security headers
    ├── index.php              ← Homepage
    ├── robots.txt
    ├── sitemap.xml
    ├── about.php              ← Required for AdSense approval
    ├── contact.php            ← Required for AdSense approval
    ├── privacy-policy.php     ← Required for AdSense approval
    ├── 404.php                ← Custom error page
    ├── salary-calculator/
    │   ├── index.php          ← All countries listing page
    │   ├── pakistan.php       ← FULLY BUILT (template reference)
    │   ├── uae.php
    │   ├── philippines.php
    │   ├── india.php
    │   ├── nigeria.php
    │   ├── saudi-arabia.php
    │   ├── kenya.php
    │   ├── bangladesh.php
    │   ├── united-kingdom.php
    │   └── united-states.php
    ├── includes/
    │   ├── header.php         ← Reusable <head>, meta tags, AdSense script tag
    │   ├── footer.php         ← Reusable footer HTML
    │   ├── schema.php         ← JSON-LD schema generators (WebApp + FAQ)
    │   └── adsense.php        ← adUnit() function — use include_once only
    ├── assets/
    │   ├── css/style.css      ← All styles, mobile-first, no framework
    │   ├── js/
    │   │   ├── calculator.js  ← Core tax engine (calculateIncomeTax, calculateDeductions, renderResults)
    │   │   ├── charts.js      ← Donut chart renderer using Canvas API
    │   │   └── utils.js       ← formatCurrency, parseAmount, initFaqs, initPeriodToggle
    │   └── data/              ← One JS file per country, exports TAX_DATA object
    │       ├── pakistan.js
    │       ├── uae.js
    │       ├── philippines.js
    │       ├── india.js
    │       ├── nigeria.js
    │       ├── saudi-arabia.js
    │       ├── kenya.js
    │       ├── bangladesh.js
    │       ├── united-kingdom.js
    │       └── united-states.js
    └── img/                   ← favicon.png, og-default.png, logo.png
```

---

## Deployment to cPanel

```
Local path               →  cPanel public_html/ path
─────────────────────────────────────────────────
cpanel/index.php         →  public_html/index.php
cpanel/salary-calculator →  public_html/salary-calculator/
cpanel/assets/           →  public_html/assets/
cpanel/includes/         →  public_html/includes/
cpanel/img/              →  public_html/img/
cpanel/.htaccess         →  public_html/.htaccess
```

Steps:
1. Upload everything inside `cpanel/` to `public_html/` via cPanel File Manager or FTP
2. `.htaccess` handles clean URLs (no `.php` extension in browser), HTTPS redirect, gzip, caching
3. No Node.js, no database, no build step — upload and it works

---

## Development Phases & Build Order

Build and fully complete one skill before starting the next. "Complete" means: all pages live, verified calculations, Lighthouse 90+, AdSense placed.

### Phase 1 — Salary Calculator ← CURRENT
Skill file: `skills/01-salary-calculator.md`
- [x] Project structure created
- [x] Tax data files created for all 10 countries
- [x] pakistan.php fully built (use as template for other pages)
- [ ] Complete FAQs + examples table on uae, philippines, india, nigeria, saudi-arabia, kenya, bangladesh, united-kingdom, united-states
- [ ] About, Privacy Policy, Contact, 404 pages
- [ ] Fix adsense.php double-include bug (use include_once in footer.php)
- [ ] Add favicon.png and og-default.png to img/
- [ ] Update sitemap.xml with real domain
- [ ] Submit sitemap to Google Search Console

### Phase 2 — Currency Converter
Skill file: `skills/02-currency-converter.md`
- Live rates via free API (ExchangeRate-API or Fixer.io), cached hourly in PHP
- High-traffic pair pages: USD to PKR, AED to PKR, GBP to INR, SAR to PKR, etc.

### Phase 3 — Time Zone Converter
Skill file: `skills/03-time-zone-converter.md`
- Main converter + world clock + meeting planner
- City-pair pages for remote work / gaming audiences
- Uses browser native `Intl.DateTimeFormat` — zero JS libraries needed

### Phase 4 — Loan & EMI Calculator
Skill file: `skills/04-loan-calculator.md`
- EMI calculator + full amortization table
- Country pages: Pakistan, India, UAE, Philippines, UK, Nigeria
- Extra payment simulator ("pay PKR 5,000 extra/month → saves X, pays off Y months early")

---

## Known Issues & Pending Fixes

| Issue | File | Fix Needed |
|---|---|---|
| `adUnit()` redeclare fatal error | `cpanel/includes/footer.php` line 31 | Change `include` to `include_once` |
| Country pages 2–10 missing FAQ section | All country pages except pakistan.php | Add `$faqs` array + FAQ HTML matching pakistan.php pattern |
| Country pages 2–10 missing examples table | All country pages except pakistan.php | Add examples table + inline JS matching pakistan.php pattern |
| Missing required pages | cpanel/ root | Create about.php, contact.php, privacy-policy.php, 404.php |
| Missing images | cpanel/img/ | Add favicon.png, og-default.png (min 1200×630px) |
| Placeholder domain | All PHP files | Replace `yourdomain.com` with real domain before launch |
| `.htaccess` missing 404 directive | cpanel/.htaccess | Add `ErrorDocument 404 /404.php` |
