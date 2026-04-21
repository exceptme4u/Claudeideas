/**
 * India salary & tax data — FY 2025–2026 (AY 2026–27)
 * New Tax Regime (default from FY 2023-24 onwards)
 * Deductions: EPF, ESI, Professional Tax
 * Source: Income Tax India, EPFO, ESIC
 */
const TAX_DATA = {
  country:         "India",
  currency:        "INR",
  currencySymbol:  "₹",
  taxYear:         "2025–2026",
  lastUpdated:     "April 2025",

  // New Tax Regime slabs (post-Budget 2025 — standard deduction ₹75,000 applied)
  slabs: [
    { min: 0,         max: 400000,   rate: 0,     fixedTax: 0 },
    { min: 400000,    max: 800000,   rate: 0.05,  fixedTax: 0 },
    { min: 800000,    max: 1200000,  rate: 0.10,  fixedTax: 20000 },
    { min: 1200000,   max: 1600000,  rate: 0.15,  fixedTax: 60000 },
    { min: 1600000,   max: 2000000,  rate: 0.20,  fixedTax: 120000 },
    { min: 2000000,   max: 2400000,  rate: 0.25,  fixedTax: 200000 },
    { min: 2400000,   max: null,     rate: 0.30,  fixedTax: 300000 },
  ],

  deductions: [
    {
      name: "EPF",
      label: "EPF Employee Contribution (12%)",
      rate: 0.12,
      max: 21600, // annual cap based on ₹15,000 basic wage ceiling × 12%
    },
    {
      name: "Professional Tax",
      label: "Professional Tax (avg)",
      fixedAmount: 2400, // ₹200/month typical; varies by state
      rate: null,
      max: null,
    },
  ],

  examples: [
    { gross: 25000 },
    { gross: 40000 },
    { gross: 60000 },
    { gross: 100000 },
    { gross: 150000 },
    { gross: 200000 },
    { gross: 300000 },
  ],

  faqs: [
    {
      q: "Which tax regime is better — new or old in India 2026?",
      a: "For most salaried employees with limited deductions, the New Tax Regime offers lower rates and is the default from FY 2023-24. However, if you claim HRA, Section 80C investments, and home loan interest, the Old Regime may still give lower tax. Use a tax comparison calculator to decide."
    },
    {
      q: "What is EPF deduction from salary?",
      a: "Employee Provident Fund (EPF) requires 12% of basic salary + DA to be contributed by the employee. The employer contributes another 12% (8.33% goes to EPS pension scheme, 3.67% to EPF). The statutory ceiling for PF calculation is a basic wage of ₹15,000/month."
    },
    {
      q: "Is there a standard deduction for salaried employees in India 2026?",
      a: "Yes. Under the New Tax Regime, salaried employees get a standard deduction of ₹75,000 per year (increased from ₹50,000 in Union Budget 2024). This is automatically applied when calculating your taxable income."
    },
    {
      q: "How much income tax will I pay on ₹1 lakh per month salary?",
      a: "On an annual salary of ₹12 lakh, under the New Tax Regime (with ₹75,000 standard deduction), your taxable income is ₹11.25 lakh. The approximate annual income tax is around ₹1,12,500. Use the calculator above for the exact figure."
    },
    {
      q: "What is Professional Tax and who pays it?",
      a: "Professional Tax is a state-level tax levied on salaries. It varies by state — Maharashtra charges a maximum of ₹2,500/year, Karnataka ₹2,400/year. Not all states levy it. Your employer deducts it directly from your salary."
    },
  ],
};
