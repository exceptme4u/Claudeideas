/**
 * Kenya salary & tax data — 2026
 * PAYE income tax + NHIF + NSSF + Housing Levy
 * Source: KRA, NHIF, NSSF
 */
const TAX_DATA = {
  country:         "Kenya",
  currency:        "KES",
  currencySymbol:  "KSh",
  taxYear:         "2026",
  lastUpdated:     "July 2025",

  // KRA PAYE bands (monthly income in KES, converted to annual for consistency)
  slabs: [
    { min: 0,         max: 288000,   rate: 0.10,  fixedTax: 0 },
    { min: 288000,    max: 388000,   rate: 0.25,  fixedTax: 28800 },
    { min: 388000,    max: 6000000,  rate: 0.30,  fixedTax: 53800 },
    { min: 6000000,   max: null,     rate: 0.35,  fixedTax: 1737400 },
  ],

  deductions: [
    {
      name: "NHIF",
      label: "NHIF (Health Insurance Fund)",
      rate: 0.0275, // 2.75% of gross salary (SHA rate from 2024)
      max: null,
    },
    {
      name: "NSSF",
      label: "NSSF Tier I + Tier II (Pension)",
      fixedAmount: 4320, // Tier I: KES 360/month flat; Tier II varies — simplified
      rate: null,
      max: null,
    },
    {
      name: "Housing Levy",
      label: "Affordable Housing Levy (1.5%)",
      rate: 0.015,
      max: null,
    },
  ],

  examples: [
    { gross: 30000 },
    { gross: 50000 },
    { gross: 80000 },
    { gross: 100000 },
    { gross: 150000 },
    { gross: 200000 },
    { gross: 300000 },
  ],

  faqs: [
    {
      q: "How is PAYE calculated in Kenya?",
      a: "Kenya's PAYE uses progressive tax bands. For 2026, income up to KSh 24,000/month (KSh 288,000/year) is taxed at 10%, the next band at 25%, and above KSh 32,333/month at 30%. Additionally, a personal relief of KSh 2,400/month reduces your final tax bill."
    },
    {
      q: "What is the NHIF contribution in Kenya 2026?",
      a: "NHIF (now SHA) contribution is 2.75% of gross salary with no cap. This replaced the old fixed-amount NHIF table. The new Social Health Authority (SHA) deduction applies from October 2024."
    },
    {
      q: "What is NSSF and how much is deducted?",
      a: "NSSF (National Social Security Fund) contributions have two tiers. Tier I is a flat KSh 360/month contribution. Tier II is 6% of pensionable pay above the lower earnings limit. The total deduction varies based on salary."
    },
    {
      q: "What is the affordable housing levy in Kenya?",
      a: "The Affordable Housing Levy (introduced in 2023) is 1.5% of gross monthly salary deducted from the employee, with a matching 1.5% from the employer. It funds government housing projects."
    },
    {
      q: "Is there a personal tax relief in Kenya?",
      a: "Yes. Every Kenyan taxpayer receives a personal relief of KSh 2,400 per month (KSh 28,800 per year) that is deducted from their computed PAYE tax. This effectively makes the first ~KSh 24,000 of monthly income tax-free."
    },
  ],
};
