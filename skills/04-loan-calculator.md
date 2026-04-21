# Skill 04 — Loan & EMI Calculator

**Status:** Pending (Phase 4 — build after Skill 03 is complete)
**Priority:** Medium

---

## What It Does

- Calculate EMI (Equated Monthly Installment) for any loan
- Full amortization schedule (month-by-month breakdown)
- Total interest paid visualization
- Compare two loan options side by side
- Country-specific: home loans, car loans, personal loans

---

## Pages to Create

### Main Tools
- `/loan-calculator/` — General EMI calculator
- `/loan-calculator/home-loan` — Mortgage/home loan calculator
- `/loan-calculator/car-loan` — Auto loan calculator
- `/loan-calculator/personal-loan` — Personal loan calculator

### Country-Specific Pages
| URL | Monthly Searches | Notes |
|---|---|---|
| `/loan-calculator/pakistan` | 33,100 | House loan, car loan |
| `/loan-calculator/india` | 201,000 | Home loan EMI very high volume |
| `/loan-calculator/uae` | 18,100 | Personal loan, car loan |
| `/loan-calculator/philippines` | 22,200 | Personal loan, home loan |
| `/loan-calculator/kenya` | 9,900 | Personal loan |
| `/loan-calculator/nigeria` | 14,800 | Personal loan, mortgage |
| `/loan-calculator/united-kingdom` | 90,500 | Mortgage, personal loan |

---

## What Makes Ours Different

- **Amortization table** — full month-by-month breakdown (competitors hide this or make it confusing)
- **Total interest chart** — visual bar showing principal vs. total interest
- **Extra payment simulator** — "what if I pay PKR 5,000 extra per month?" (saves X in interest, pays off Y months early)
- **Comparison tool** — compare bank A vs. bank B loan offers side by side

---

## Files to Create

```
cpanel/loan-calculator/
├── index.php              ← General EMI calculator
├── home-loan.php
├── car-loan.php
├── personal-loan.php
├── pakistan.php
├── india.php
├── uae.php
├── philippines.php
├── kenya.php
├── nigeria.php
└── united-kingdom.php

cpanel/assets/js/loan.js   ← EMI formula + amortization schedule generator
```

---

## EMI Formula

```
EMI = P × r × (1 + r)^n / ((1 + r)^n - 1)

Where:
P = Principal loan amount
r = Monthly interest rate (annual rate / 12 / 100)
n = Number of monthly installments
```

---

## SEO Targets

- "emi calculator pakistan"
- "home loan emi calculator india"
- "personal loan calculator uae"
- "mortgage calculator uk with overpayment"
- "car loan calculator philippines"
- "amortization schedule calculator"

---

## Verification Checklist

- [ ] EMI calculation matches bank calculators for each country
- [ ] Amortization table generates correctly
- [ ] Extra payment simulator working
- [ ] Country pages with local interest rate defaults
- [ ] Mobile layout tested
- [ ] Lighthouse 90+ on mobile
