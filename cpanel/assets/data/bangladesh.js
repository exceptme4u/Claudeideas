/**
 * Bangladesh salary & tax data — FY 2025–2026
 * Source: National Board of Revenue (NBR), Bangladesh
 * Update: Every June when national budget is announced
 */
const TAX_DATA = {
  country:         "Bangladesh",
  currency:        "BDT",
  currencySymbol:  "৳",
  taxYear:         "2025–2026",
  lastUpdated:     "June 2025",

  // Progressive income tax slabs (annual income in BDT)
  // Tax-free threshold: BDT 3,50,000 (general taxpayer)
  slabs: [
    { min: 0,          max: 350000,   rate: 0,     fixedTax: 0 },
    { min: 350000,     max: 450000,   rate: 0.05,  fixedTax: 0 },
    { min: 450000,     max: 750000,   rate: 0.10,  fixedTax: 5000 },
    { min: 750000,     max: 1150000,  rate: 0.15,  fixedTax: 35000 },
    { min: 1150000,    max: 1650000,  rate: 0.20,  fixedTax: 95000 },
    { min: 1650000,    max: null,     rate: 0.25,  fixedTax: 195000 },
  ],

  deductions: [
    {
      name: "PF",
      label: "Provident Fund (10% of basic)",
      rate: 0.05, // Approximate: 10% of basic, which is ~50% of gross → effective ~5%
      max: null,
    },
  ],

  examples: [
    { gross: 20000 },
    { gross: 30000 },
    { gross: 50000 },
    { gross: 80000 },
    { gross: 100000 },
    { gross: 150000 },
    { gross: 200000 },
  ],

  faqs: [
    {
      q: "What is the tax-free income threshold in Bangladesh 2026?",
      a: "For FY 2025–26, the tax-free income threshold in Bangladesh is BDT 3,50,000 (BDT 3.5 lakh) for general taxpayers. Women and senior citizens (65+) have a higher threshold of BDT 4,00,000."
    },
    {
      q: "What is the minimum tax in Bangladesh?",
      a: "A minimum tax of BDT 5,000 applies if you are a taxpayer residing in Dhaka or Chittagong city corporation areas, even if your calculated tax is zero or lower. Other cities have minimum taxes of BDT 3,000–4,000."
    },
    {
      q: "How is provident fund deducted in Bangladesh?",
      a: "Most formal sector employers maintain a Recognized Provident Fund (RPF). Employees typically contribute 10% of basic salary, matched by the employer. PF contributions can qualify as an investment allowance to reduce taxable income."
    },
    {
      q: "Is festival bonus (Eid bonus) taxable in Bangladesh?",
      a: "Festival bonuses (usually equivalent to 1 month's basic salary for each Eid) are taxable as part of total annual income. However, they may qualify for investment tax rebate if the total income including bonus is invested in eligible instruments."
    },
    {
      q: "Do I need to file an income tax return in Bangladesh?",
      a: "Yes. Any person with a Taxpayer Identification Number (TIN) must file an income tax return, even if no tax is due. Filing is mandatory for government service recipients, bank account holders above certain balances, and company directors."
    },
  ],
};
