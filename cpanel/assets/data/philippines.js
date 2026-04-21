/**
 * Philippines salary & tax data — 2026
 * Tax system: TRAIN Law (Republic Act 10963)
 * Mandatory deductions: SSS, PhilHealth, Pag-IBIG (HDMF)
 * Source: BIR, SSS, PhilHealth, HDMF official tables
 */
const TAX_DATA = {
  country:         "Philippines",
  currency:        "PHP",
  currencySymbol:  "₱",
  taxYear:         "2026",
  lastUpdated:     "January 2026",

  // TRAIN Law annual tax table
  slabs: [
    { min: 0,         max: 250000,   rate: 0,     fixedTax: 0 },
    { min: 250000,    max: 400000,   rate: 0.20,  fixedTax: 0 },
    { min: 400000,    max: 800000,   rate: 0.25,  fixedTax: 30000 },
    { min: 800000,    max: 2000000,  rate: 0.30,  fixedTax: 130000 },
    { min: 2000000,   max: 8000000,  rate: 0.32,  fixedTax: 490000 },
    { min: 8000000,   max: null,     rate: 0.35,  fixedTax: 2410000 },
  ],

  deductions: [
    {
      name: "SSS",
      label: "SSS Contribution (Social Security)",
      rate: 0.045,
      max: 20250, // annual cap based on 2024 table (PHP 1,125 × 18 max)
    },
    {
      name: "PhilHealth",
      label: "PhilHealth (Health Insurance)",
      rate: 0.025,
      max: 25000, // annual PhilHealth cap
    },
    {
      name: "Pag-IBIG",
      label: "Pag-IBIG / HDMF (Housing Fund)",
      rate: 0.02,
      max: 1200, // annual cap: PHP 100/month
    },
  ],

  examples: [
    { gross: 15000 },
    { gross: 20000 },
    { gross: 30000 },
    { gross: 50000 },
    { gross: 80000 },
    { gross: 100000 },
    { gross: 150000 },
  ],

  faqs: [
    {
      q: "How is income tax calculated in the Philippines under TRAIN Law?",
      a: "Under the TRAIN Law, annual income up to PHP 250,000 is tax-exempt. Above that, rates range from 20% to 35% depending on your income bracket. The tax is computed annually and divided by 12 for monthly deduction."
    },
    {
      q: "How much is SSS contribution in 2026?",
      a: "Employee SSS contribution is 4.5% of monthly salary credit. The monthly salary credit ranges from PHP 4,000 to PHP 25,000. Employers contribute an additional 9.5%."
    },
    {
      q: "What is PhilHealth contribution rate in 2026?",
      a: "PhilHealth premium rate is 5% of basic monthly salary, shared equally between employee (2.5%) and employer (2.5%). The maximum monthly basic salary for contribution purposes is PHP 100,000."
    },
    {
      q: "Is the 13th month pay taxable in the Philippines?",
      a: "13th month pay and other bonuses are tax-exempt up to PHP 90,000 per year. Any amount exceeding PHP 90,000 is subject to income tax."
    },
    {
      q: "How much is Pag-IBIG deduction from salary?",
      a: "Employee Pag-IBIG (HDMF) contribution is 2% of monthly compensation, with a maximum of PHP 100 per month (PHP 1,200 annually). Employers match the full PHP 100 per month."
    },
  ],
};
