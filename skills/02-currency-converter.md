# Skill 02 — Currency Converter

**Status:** Pending (Phase 2 — build after Skill 01 is complete)
**Priority:** High

---

## What It Does

Live currency converter with:
- Real-time exchange rates (free API)
- Historical rate chart (7-day, 30-day, 1-year)
- Popular currency pairs on homepage
- Dedicated pages for high-traffic pairs (USD to PKR, GBP to INR, etc.)

---

## Pages to Create

### Main Tool
- `/currency-converter/` — General converter (any currency to any)

### High-Traffic Pair Pages (dedicated SEO pages)
| URL | Monthly Searches | Notes |
|---|---|---|
| `/currency-converter/usd-to-pkr` | 1.2M | Extremely high volume |
| `/currency-converter/usd-to-inr` | 2.1M | Top priority |
| `/currency-converter/gbp-to-pkr` | 450K | UK expats sending to Pakistan |
| `/currency-converter/sar-to-pkr` | 600K | Saudi expat remittances |
| `/currency-converter/aed-to-pkr` | 800K | UAE to Pakistan remittances |
| `/currency-converter/usd-to-bdt` | 300K | Bangladesh |
| `/currency-converter/gbp-to-inr` | 700K | UK–India remittances |
| `/currency-converter/eur-to-pkr` | 200K | Europe to Pakistan |
| `/currency-converter/cad-to-pkr` | 250K | Canada to Pakistan |
| `/currency-converter/aud-to-pkr` | 180K | Australia to Pakistan |

---

## API

Use **ExchangeRate-API** (free tier: 1,500 requests/month) or **Fixer.io** (free tier).
- Fetch rates once per hour, cache in a PHP session or flat file
- Do NOT call API on every page load

---

## Files to Create

```
cpanel/currency-converter/
├── index.php                  ← Main converter page
└── [pair].php                 ← e.g., usd-to-pkr.php (or dynamic routing via .htaccess)

cpanel/assets/js/currency.js   ← Currency converter logic
cpanel/assets/data/currencies.js  ← List of all supported currencies
cpanel/includes/rates-cache.php   ← API fetcher + file cache
```

---

## SEO Targets

- "usd to pkr today"
- "1 dollar to pakistani rupee"
- "dollar rate today in pakistan"
- "pound to rupee today"
- "saudi riyal to pakistani rupee today"

---

## Verification Checklist

- [ ] Live rates updating correctly
- [ ] Historical chart rendering
- [ ] All pair pages loading
- [ ] API caching working (not burning request quota)
- [ ] Mobile layout tested
- [ ] Lighthouse 90+ on mobile
