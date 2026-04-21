# Skill 03 — Time Zone Converter

**Status:** Pending (Phase 3 — build after Skill 02 is complete)
**Priority:** Medium-High

---

## What It Does

- Convert any time between two cities/time zones
- Visual world clock showing multiple cities simultaneously
- Meeting planner (find the best overlap time for teams in different zones)
- Gaming/streaming event scheduler ("what time is the match in my city?")

---

## Pages to Create

### Main Tools
- `/time-zone-converter/` — Main converter (city A → city B)
- `/world-clock/` — Live clocks for 20 major cities
- `/meeting-planner/` — Find best meeting time across time zones

### High-Traffic City Pair Pages
| URL | Monthly Searches | Use Case |
|---|---|---|
| `/time-zone-converter/new-york-to-london` | 90,500 | Business |
| `/time-zone-converter/dubai-to-pakistan` | 110,000 | Expats |
| `/time-zone-converter/new-york-to-india` | 74,000 | Tech teams |
| `/time-zone-converter/london-to-india` | 60,500 | Business |
| `/time-zone-converter/los-angeles-to-london` | 40,500 | Business/media |
| `/time-zone-converter/dubai-to-india` | 49,500 | Gulf expats |
| `/time-zone-converter/new-york-to-pakistan` | 27,100 | Diaspora |

---

## What Makes Ours Different

- **No clutter** — competitors (worldtimebuddy.com) are visually overwhelming
- **Mobile-first** — clean single-screen experience
- **Meeting planner** — drag-and-drop time slider showing all zones at once
- **DST aware** — automatically adjusts for daylight saving changes
- **Share a time** — generate a shareable link that shows time in recipient's local zone

---

## Files to Create

```
cpanel/time-zone-converter/
├── index.php              ← Main converter
├── world-clock.php        ← Live world clock
├── meeting-planner.php    ← Team meeting time finder
└── [city-to-city].php     ← Pair pages (or .htaccess dynamic routing)

cpanel/assets/js/timezone.js   ← Uses browser Intl.DateTimeFormat API (no library needed)
cpanel/assets/data/cities.js   ← City → IANA timezone mapping
```

---

## Tech Note

Use the browser's native `Intl.DateTimeFormat` API for timezone conversion — no library needed, zero overhead, 100% accurate including DST.

---

## SEO Targets

- "new york time to india time"
- "dubai time now pakistan"
- "what time is it in london when it is 9am in new york"
- "meeting time converter"
- "world clock multiple cities"

---

## Verification Checklist

- [ ] DST transitions handled correctly
- [ ] All city pair pages loading
- [ ] Mobile clock display readable
- [ ] Meeting planner works across 3+ cities
- [ ] Lighthouse 90+ on mobile
