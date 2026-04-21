/**
 * UAE salary data — 2026
 * The UAE has NO personal income tax for expatriates.
 * Emiratis contribute to GPSSA (pension). Expats have no mandatory deductions.
 * Source: UAE Ministry of Human Resources & Emiratisation
 */
const TAX_DATA = {
  country:         "UAE",
  currency:        "AED",
  currencySymbol:  "AED",
  taxYear:         "2026",
  lastUpdated:     "January 2026",

  // No income tax slabs for expats
  slabs: [],

  // No mandatory deductions for expat employees
  // (Emiratis have GPSSA — handled separately on the page)
  deductions: [],

  examples: [
    { gross: 5000 },
    { gross: 8000 },
    { gross: 10000 },
    { gross: 15000 },
    { gross: 20000 },
    { gross: 30000 },
    { gross: 50000 },
  ],

  faqs: [
    {
      q: "Is there income tax on salary in UAE?",
      a: "No. The UAE does not impose personal income tax on salaries for expatriate employees. Your gross salary is your take-home salary (minus any voluntary deductions or employer-specific policies)."
    },
    {
      q: "Do UAE citizens pay income tax?",
      a: "UAE nationals (Emiratis) employed in the private sector contribute to GPSSA (General Pension and Social Security Authority) at 5% of salary (with employers contributing 12.5%). This is a pension scheme, not an income tax."
    },
    {
      q: "What deductions can appear on a UAE payslip?",
      a: "Common voluntary or policy-based deductions include: medical insurance (if employee-funded), accommodation deductions (if employer provides housing and deducts it), and any agreed salary advance repayments."
    },
    {
      q: "Does UAE have VAT and does it affect my salary?",
      a: "UAE has a 5% VAT on goods and services, but this does not affect your salary directly. Your employer cannot deduct VAT from your salary."
    },
    {
      q: "Is there a minimum wage in UAE?",
      a: "The UAE does not currently have a universal minimum wage for expatriates across all sectors, but the government regularly issues wage protection guidelines. Always check the latest MOHRE guidelines."
    },
  ],
};
