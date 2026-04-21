/**
 * United Kingdom salary & tax data — Tax Year 2025–2026
 * PAYE income tax + National Insurance contributions
 * Source: HMRC gov.uk
 * Update: Every April when new UK tax year begins
 */
const TAX_DATA = {
  country:         "United Kingdom",
  currency:        "GBP",
  currencySymbol:  "£",
  taxYear:         "2025–2026",
  lastUpdated:     "April 2025",

  // UK Income Tax bands (England, Wales, N. Ireland)
  // Personal Allowance £12,570 is the tax-free amount
  slabs: [
    { min: 0,       max: 12570,  rate: 0,    fixedTax: 0 },
    { min: 12570,   max: 50270,  rate: 0.20, fixedTax: 0 },
    { min: 50270,   max: 125140, rate: 0.40, fixedTax: 7540 },
    { min: 125140,  max: null,   rate: 0.45, fixedTax: 42384 },
  ],

  // National Insurance contributions (Class 1 Employee)
  deductions: [
    {
      name: "NI",
      label: "National Insurance (Class 1)",
      rate: 0.08,    // 8% on earnings £12,570–£50,270 (simplified average)
      max: null,
      // Note: NI is 8% between primary threshold (£12,570) and upper earnings limit (£50,270)
      // then 2% above £50,270. This is simplified — full implementation in calculator.js
    },
  ],

  examples: [
    { gross: 20000 },
    { gross: 30000 },
    { gross: 40000 },
    { gross: 50000 },
    { gross: 75000 },
    { gross: 100000 },
    { gross: 150000 },
  ],

  faqs: [
    {
      q: "What is the personal allowance for UK income tax in 2025–2026?",
      a: "The personal allowance for 2025–26 is £12,570. This means the first £12,570 of your annual income is completely tax-free. The allowance reduces by £1 for every £2 earned above £100,000 and disappears entirely above £125,140."
    },
    {
      q: "How are UK income tax bands applied to my salary?",
      a: "UK income tax is progressive. You pay 20% (Basic Rate) on earnings from £12,571 to £50,270, 40% (Higher Rate) from £50,271 to £125,140, and 45% (Additional Rate) above £125,140. You never pay the higher rate on your entire income — only on the portion above each threshold."
    },
    {
      q: "What is National Insurance and how much do I pay?",
      a: "National Insurance (NI) is a contribution toward state pension, NHS, and social security. For 2025–26, employees pay 8% NI on earnings between £12,570 and £50,270, and 2% on earnings above £50,270. NI is separate from income tax."
    },
    {
      q: "How much is take-home pay on a £30,000 salary in the UK?",
      a: "On a £30,000 salary in 2025–26, you'll pay approximately £3,486 income tax and £1,384 National Insurance, giving a take-home of around £25,130 annually (£2,094/month). Use the calculator above for your exact amount."
    },
    {
      q: "Does student loan repayment affect take-home pay?",
      a: "Yes. Student loan repayments are deducted from salary above a threshold (Plan 2: £27,295/year at 9%). This calculator does not include student loan deductions — enter your gross salary and subtract your loan repayment separately."
    },
  ],
};
