/**
 * Nigeria salary & tax data — 2026
 * PAYE personal income tax + NHF + Pension
 * Source: FIRS, PenCom, FMBN
 */
const TAX_DATA = {
  country:         "Nigeria",
  currency:        "NGN",
  currencySymbol:  "₦",
  taxYear:         "2026",
  lastUpdated:     "January 2026",

  // PAYE progressive tax bands (annual income in NGN)
  // Relief allowance: ₦200,000 + 20% of gross income (applied before tax)
  slabs: [
    { min: 0,          max: 300000,   rate: 0.07,  fixedTax: 0 },
    { min: 300000,     max: 600000,   rate: 0.11,  fixedTax: 21000 },
    { min: 600000,     max: 1100000,  rate: 0.15,  fixedTax: 54000 },
    { min: 1100000,    max: 1600000,  rate: 0.19,  fixedTax: 129000 },
    { min: 1600000,    max: 3200000,  rate: 0.21,  fixedTax: 224000 },
    { min: 3200000,    max: null,     rate: 0.24,  fixedTax: 560000 },
  ],

  deductions: [
    {
      name: "Pension",
      label: "Employee Pension Contribution (8%)",
      rate: 0.08,
      max: null,
    },
    {
      name: "NHF",
      label: "National Housing Fund (2.5%)",
      rate: 0.025,
      max: null,
    },
  ],

  examples: [
    { gross: 100000 },
    { gross: 200000 },
    { gross: 300000 },
    { gross: 500000 },
    { gross: 800000 },
    { gross: 1000000 },
    { gross: 2000000 },
  ],

  faqs: [
    {
      q: "How is PAYE tax calculated in Nigeria?",
      a: "Nigeria's PAYE tax is calculated on taxable income after deducting relief allowance (₦200,000 + 20% of gross income) and pension contributions. Tax rates range from 7% to 24% across six income bands."
    },
    {
      q: "What is the pension deduction rate in Nigeria?",
      a: "Under the Contributory Pension Scheme, employees contribute 8% of monthly emolument (basic, housing, and transport allowances). Employers contribute a minimum of 10%."
    },
    {
      q: "What is NHF deduction from salary?",
      a: "National Housing Fund (NHF) contribution is 2.5% of monthly basic salary for Nigerian employees earning ₦3,000 or more per month. It helps you qualify for federal mortgage loans."
    },
    {
      q: "Is there a minimum wage in Nigeria?",
      a: "Yes. The national minimum wage in Nigeria was reviewed in 2024. Always check the latest gazette from the Federal Ministry of Labour for the current minimum wage figure."
    },
    {
      q: "Do expatriates in Nigeria pay income tax?",
      a: "Yes. Expatriates working in Nigeria are subject to PAYE on income earned in Nigeria. Those on short-term assignments (under 183 days in a 12-month period) may be exempt under certain tax treaties."
    },
  ],
};
