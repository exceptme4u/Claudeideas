/**
 * Saudi Arabia salary data — 2026
 * No personal income tax for expats.
 * Saudi nationals contribute to GOSI (General Organization for Social Insurance).
 * Source: GOSI, Saudi Ministry of HR
 */
const TAX_DATA = {
  country:         "Saudi Arabia",
  currency:        "SAR",
  currencySymbol:  "SAR",
  taxYear:         "2026",
  lastUpdated:     "January 2026",

  slabs: [], // No income tax

  deductions: [], // No mandatory deductions for expat employees

  examples: [
    { gross: 3000 },
    { gross: 5000 },
    { gross: 8000 },
    { gross: 10000 },
    { gross: 15000 },
    { gross: 20000 },
    { gross: 30000 },
  ],

  faqs: [
    {
      q: "Is there income tax on salary in Saudi Arabia?",
      a: "No. Saudi Arabia does not impose personal income tax on salaries, whether for Saudi nationals or expatriate employees. Your gross salary equals your take-home pay (subject to any contractual deductions)."
    },
    {
      q: "What is GOSI and who pays it?",
      a: "GOSI (General Organization for Social Insurance) is a mandatory social insurance scheme for Saudi nationals only. Employees contribute 9% and employers contribute 11.75%. Expatriate employees do not contribute to GOSI."
    },
    {
      q: "Are there any deductions from expat salaries in Saudi Arabia?",
      a: "There are no statutory payroll deductions for expat employees. However, some employers provide accommodation and deduct it from salary. Always review your employment contract for any agreed deductions."
    },
    {
      q: "Does Saudi Arabia have VAT and does it affect salaries?",
      a: "Saudi Arabia introduced 15% VAT in 2020 (on goods and services), but VAT is not deducted from employee salaries. It affects purchasing power but not your payslip."
    },
    {
      q: "What is the end-of-service gratuity in Saudi Arabia?",
      a: "Under Saudi Labour Law, employees who complete at least 2 years of service are entitled to an end-of-service gratuity: 1/2 month salary per year for the first 5 years, and 1 month salary per year after 5 years."
    },
  ],
};
