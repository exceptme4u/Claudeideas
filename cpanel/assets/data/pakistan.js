/**
 * Pakistan salary & tax data — FY 2025–2026
 * Source: Federal Board of Revenue (FBR) Finance Act 2025
 * Update: Every July when new federal budget is announced
 */
const TAX_DATA = {
  country:         "Pakistan",
  currency:        "PKR",
  currencySymbol:  "₨",
  taxYear:         "2025–2026",
  lastUpdated:     "July 2025",

  // Progressive income tax slabs (annual income in PKR)
  slabs: [
    { min: 0,         max: 600000,   rate: 0,     fixedTax: 0 },
    { min: 600000,    max: 1200000,  rate: 0.05,  fixedTax: 0 },
    { min: 1200000,   max: 2400000,  rate: 0.15,  fixedTax: 30000 },
    { min: 2400000,   max: 3600000,  rate: 0.25,  fixedTax: 210000 },
    { min: 3600000,   max: 6000000,  rate: 0.30,  fixedTax: 510000 },
    { min: 6000000,   max: null,     rate: 0.35,  fixedTax: 1230000 },
  ],

  // Other mandatory deductions
  deductions: [
    {
      name: "EOBI",
      label: "EOBI (Employee Old-Age Benefits)",
      rate: 0.01,
      max: 7200, // annual cap: PKR 600/month max
    },
  ],

  // Pre-calculated examples for the examples table
  examples: [
    { gross: 50000 },
    { gross: 80000 },
    { gross: 100000 },
    { gross: 150000 },
    { gross: 200000 },
    { gross: 300000 },
    { gross: 500000 },
  ],

  faqs: [
    {
      q: "How is income tax calculated on salary in Pakistan?",
      a: "Pakistan uses a progressive income tax system. For FY 2025–26, salaries up to PKR 600,000 per year are exempt. Above that, tax is applied in slabs — 5% up to PKR 1.2M, 15% up to PKR 2.4M, and so on up to 35% for annual income above PKR 6 million."
    },
    {
      q: "What is EOBI deduction in Pakistan salary?",
      a: "EOBI (Employees' Old-Age Benefits Institution) is deducted at 1% of basic salary per month, with a maximum of PKR 600 per month (PKR 7,200 annually). It is a mandatory pension contribution for private sector employees."
    },
    {
      q: "Is there a tax exemption on salary in Pakistan 2026?",
      a: "Yes. Annual income up to PKR 600,000 (PKR 50,000 per month) is completely exempt from income tax in Pakistan under the FY 2025–2026 tax slabs."
    },
    {
      q: "How much tax will I pay on PKR 100,000 monthly salary in Pakistan?",
      a: "On a monthly salary of PKR 100,000 (annual: PKR 1,200,000), you fall in the 15% tax slab. Your annual income tax would be approximately PKR 30,000, or PKR 2,500 per month. Use the calculator above for your exact figures."
    },
    {
      q: "Do I need to file a tax return if tax is already deducted from my salary?",
      a: "Yes. Even if your employer deducts tax at source (withholding tax), you are required to file an annual income tax return with the FBR if your annual income exceeds the taxable threshold."
    },
  ],
};
