# SalaryCalc — Global Salary & Tax Calculator Hub

## Project Overview

A high-traffic, AdSense-monetized website built around global salary and tax calculators. The goal is to dominate underserved markets (Pakistan, UAE, Philippines, India, Nigeria, etc.) where millions of users search monthly but find poor-quality tools.

**Revenue Model:** Google AdSense (Finance category CPM: $5–12)
**Hosting:** cPanel (Apache + PHP)
**Tech Stack:** PHP + Vanilla JS + Plain CSS

---

## Folder Structure

```
/                          ← Git repo root
├── CLAUDE.md              ← This file (project documentation)
├── skills/                ← Implementation specs for each tool (build one by one)
│   ├── README.md
│   ├── 01-salary-calculator.md
│   ├── 02-currency-converter.md
│   ├── 03-time-zone-converter.md
│   └── 04-loan-calculator.md
└── cpanel/                ← Everything in here goes into public_html/ on cPanel
    ├── .htaccess
    ├── index.php
    ├── robots.txt
    ├── sitemap.xml
    ├── salary-calculator/
    │   ├── index.php      ← All countries listing page
    │   ├── pakistan.php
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
    │   ├── header.php     ← Reusable head + meta + AdSense head code
    │   ├── footer.php     ← Reusable footer + AdSense footer code
    │   ├── schema.php     ← JSON-LD schema markup generator
    │   └── adsense.php    ← AdSense unit definitions
    ├── assets/
    │   ├── css/
    │   │   └── style.css  ← All site styles (mobile-first)
    │   ├── js/
    │   │   ├── calculator.js  ← Core tax calculation engine
    │   │   ├── charts.js      ← Donut chart for tax breakdown
    │   │   └── utils.js       ← Shared helper functions
    │   └── data/
    │       ├── pakistan.js    ← Pakistan tax slabs & rates (JS object)
    │       ├── uae.js
    │       ├── philippines.js
    │       ├── india.js
    │       ├── nigeria.js
    │       ├── saudi-arabia.js
    │       ├── kenya.js
    │       ├── bangladesh.js
    │       ├── united-kingdom.js
    │       └── united-states.js
    └── img/               ← Logo, favicon, OG images
```

---

## Deployment to cPanel

1. Upload everything inside `cpanel/` to your `public_html/` directory
2. The `.htaccess` handles clean URLs, HTTPS redirect, and caching
3. No database needed — all calculations are done in the browser via JS
4. No Node.js needed — pure PHP + JS

```
Local:  cpanel/index.php          → cPanel: public_html/index.php
Local:  cpanel/salary-calculator/ → cPanel: public_html/salary-calculator/
Local:  cpanel/assets/            → cPanel: public_html/assets/
```

---

## Development Phases

### Phase 1 — Salary Calculator (Current)
Skill file: `skills/01-salary-calculator.md`
- Build all 10 country salary calculators
- Launch homepage + all country pages
- Integrate AdSense
- Submit sitemap to Google Search Console

### Phase 2 — Currency Converter
Skill file: `skills/02-currency-converter.md`
- Add live currency conversion using a free API
- Target: "USD to PKR", "GBP to INR", etc.

### Phase 3 — Time Zone Converter
Skill file: `skills/03-time-zone-converter.md`
- Visual world clock
- Meeting time planner
- Target: remote work, gaming, travel audiences

### Phase 4 — Loan & Mortgage Calculator
Skill file: `skills/04-loan-calculator.md`
- Country-specific loan calculators
- EMI calculator for Pakistan, India, etc.

---

## SEO Strategy

### Per-Page Targets
Each country page targets:
- Primary: "[Country] salary calculator [year]"
- Secondary: "[Country] take home pay calculator"
- Long-tail: "how much tax on [amount] salary in [country]"

### On-Page Requirements (every country page must have)
- [ ] Unique `<title>` tag with country + year
- [ ] Unique meta description with specific numbers
- [ ] H1 matching primary keyword
- [ ] FAQPage schema markup
- [ ] WebApplication schema markup
- [ ] Pre-calculated examples table (boosts long-tail rankings)
- [ ] Internal links to 3+ related country pages

### Content Freshness
- Update tax slabs when governments release new budgets
- Add "Last updated: [Month Year]" on each page
- Pakistan: July | UK: April | US: January | Philippines: January

---

## AdSense Placement Rules

Max 3 ads per page:
1. **Below calculator result** — highest attention, user just got their answer
2. **Between FAQ answers** — inline, non-intrusive
3. **Sidebar (desktop only)** — sticky 300×250, hidden on mobile

Revenue Projections:
| Monthly Visitors | Est. AdSense Revenue |
|---|---|
| 50,000 | $250 – $600 |
| 100,000 | $500 – $1,200 |
| 300,000 | $1,500 – $3,600 |
| 500,000 | $2,500 – $6,000 |

---

## Tech Rules

- **No JS frameworks** — vanilla JS only (faster page load = better Core Web Vitals)
- **No CSS frameworks** — plain CSS only (smaller file = faster)
- **No database** — tax data stored in JS files in `assets/data/`
- **PHP for templates only** — `include()` for header/footer, `echo` for dynamic meta tags
- **Target Lighthouse score:** 90+ on mobile

---

## Skills Build Order

Build and test one skill at a time before moving to the next:

1. `skills/01-salary-calculator.md` ← START HERE
2. `skills/02-currency-converter.md`
3. `skills/03-time-zone-converter.md`
4. `skills/04-loan-calculator.md`
