# Skill 01 — Global Salary & Tax Calculator

**Status:** In Progress (Phase 1)
**Priority:** Highest — this is the site's core tool

---

## What It Does

Calculates exact take-home (net) salary from gross salary for a given country. Shows:
- Income tax deduction (with slab breakdown)
- Social security / pension / health insurance deductions
- Net monthly and annual pay
- Visual donut chart of gross vs. deductions vs. net
- Pre-calculated examples table for common salary amounts

---

## Countries to Build (Phase 1 — 10 pages)

| Country | URL | Tax System | Key Deductions |
|---|---|---|---|
| Pakistan | `/salary-calculator/pakistan` | Income tax slabs (FY 2025–26) | Income Tax + EOBI + SESSI |
| UAE | `/salary-calculator/uae` | No income tax | GPSSA (nationals only), Housing allowance shown |
| Philippines | `/salary-calculator/philippines` | TRAIN Law tax slabs | SSS + PhilHealth + Pag-IBIG |
| India | `/salary-calculator/india` | New + Old tax regime (user chooses) | PF + ESI + Professional Tax |
| Nigeria | `/salary-calculator/nigeria` | PAYE progressive tax | NHF + Pension (8%) |
| Saudi Arabia | `/salary-calculator/saudi-arabia` | No income tax (expats) | GOSI (Saudis only), IQAMA fee note |
| Kenya | `/salary-calculator/kenya` | KRA PAYE bands | NHIF + NSSF + HELB |
| Bangladesh | `/salary-calculator/bangladesh` | NBR income tax slabs | Provident fund |
| United Kingdom | `/salary-calculator/united-kingdom` | PAYE + NI contributions | Income Tax + National Insurance |
| United States | `/salary-calculator/united-states` | Federal + State (California as default) | Federal tax + State tax + FICA |

---

## Files to Create

### Data Files (one per country)
```
cpanel/assets/data/pakistan.js
cpanel/assets/data/uae.js
cpanel/assets/data/philippines.js
cpanel/assets/data/india.js
cpanel/assets/data/nigeria.js
cpanel/assets/data/saudi-arabia.js
cpanel/assets/data/kenya.js
cpanel/assets/data/bangladesh.js
cpanel/assets/data/united-kingdom.js
cpanel/assets/data/united-states.js
```

Each data file exports a JS object with:
```js
const TAX_DATA = {
  country: "Pakistan",
  currency: "PKR",
  currencySymbol: "₨",
  taxYear: "2025–2026",
  lastUpdated: "July 2025",
  slabs: [
    { min: 0, max: 600000, rate: 0, fixedTax: 0 },
    { min: 600001, max: 1200000, rate: 0.05, fixedTax: 0 },
    // ...
  ],
  deductions: [
    { name: "EOBI", rate: 0.01, max: null, label: "Employee Old-Age Benefits" },
    // ...
  ],
  faqs: [
    { q: "How is income tax calculated in Pakistan?", a: "..." },
    // ...
  ]
};
```

### JS Files
```
cpanel/assets/js/calculator.js   ← Core calculation engine (shared across all countries)
cpanel/assets/js/charts.js       ← Donut chart renderer (Canvas API, no library needed)
cpanel/assets/js/utils.js        ← Currency formatting, number helpers
```

### PHP Pages
```
cpanel/salary-calculator/index.php       ← All countries listing page
cpanel/salary-calculator/pakistan.php
cpanel/salary-calculator/uae.php
cpanel/salary-calculator/philippines.php
cpanel/salary-calculator/india.php
cpanel/salary-calculator/nigeria.php
cpanel/salary-calculator/saudi-arabia.php
cpanel/salary-calculator/kenya.php
cpanel/salary-calculator/bangladesh.php
cpanel/salary-calculator/united-kingdom.php
cpanel/salary-calculator/united-states.php
```

### Include Files
```
cpanel/includes/header.php    ← <head>, meta tags, AdSense head script
cpanel/includes/footer.php    ← Footer HTML, copyright, AdSense footer
cpanel/includes/schema.php    ← FAQPage + WebApplication JSON-LD
cpanel/includes/adsense.php   ← AdSense unit code blocks
```

---

## Page Structure (each country page)

```
[Header — includes/header.php]
  ↓
[Hero: H1 + subtitle + last updated badge]
  ↓
[Calculator Widget]
  - Gross salary input (monthly / annual toggle)
  - "Calculate" button (or live as you type)
  - Results section:
    - Net Pay (large, prominent)
    - Breakdown table (each deduction line)
    - Donut chart (gross vs. deductions vs. net)
  ↓
[AdSense Unit 1 — below results]
  ↓
[Pre-calculated Examples Table]
  Common salaries | Gross | Tax | Deductions | Net
  ↓
[FAQ Section]
  5–8 questions targeting long-tail keywords
  [AdSense Unit 2 — between FAQ answers]
  ↓
[Related Calculators — links to other country pages]
  ↓
[Footer — includes/footer.php]
```

---

## SEO Targets Per Country

| Country | Primary Keyword | Monthly Searches | Long-tail Examples |
|---|---|---|---|
| Pakistan | pakistan salary calculator 2026 | 40,500 | "tax on 100000 salary pakistan", "net salary after tax pakistan" |
| UAE | uae salary calculator | 22,000 | "dubai take home pay", "uae salary after deductions" |
| Philippines | philippines salary calculator | 33,100 | "sss philhealth pagibig calculator", "train law tax calculator 2026" |
| India | india salary calculator | 110,000 | "india take home salary calculator", "new tax regime calculator 2026" |
| Nigeria | nigeria salary calculator | 18,100 | "nigeria paye calculator", "income tax calculator nigeria 2026" |
| Saudi Arabia | saudi arabia salary calculator | 12,000 | "saudi salary after gosi", "ksa take home pay expat" |
| Kenya | kenya salary calculator | 9,900 | "kenya paye calculator kra", "nhif nssf calculator kenya" |
| Bangladesh | bangladesh salary calculator | 6,600 | "income tax calculator bangladesh", "salary after tax bangladesh" |
| UK | uk salary calculator | 301,000 | "uk take home pay calculator", "salary after tax and ni uk" |
| USA | us salary calculator | 823,000 | "california take home pay", "federal tax calculator 2026" |

---

## AdSense Notes

Finance category = high CPM. Place ads:
1. Immediately below the calculator results box
2. Between FAQ question 3 and 4
3. Sidebar (desktop only, sticky)

Do NOT place ads inside the calculator widget itself — it breaks UX and trust.

---

## Verification Checklist

Before marking this skill as complete:
- [ ] All 10 country pages load correctly
- [ ] Tax calculations verified against official sources for each country
- [ ] Mobile layout tested (calculator usable on 375px screen)
- [ ] Lighthouse score 90+ on mobile for each page
- [ ] All meta tags unique per page
- [ ] Schema markup validated at search.google.com/test/rich-results
- [ ] Sitemap updated with all new URLs
- [ ] Internal links between country pages working
- [ ] AdSense units placed and rendering
- [ ] .htaccess clean URLs working (no .php in browser URL)
