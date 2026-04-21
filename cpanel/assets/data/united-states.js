/**
 * United States salary & tax data — 2026
 * Federal income tax (single filer, standard deduction)
 * + FICA (Social Security 6.2% + Medicare 1.45%)
 * State tax: California used as default (highest, most searched)
 * Source: IRS, SSA, California FTB
 */
const TAX_DATA = {
  country:         "United States",
  currency:        "USD",
  currencySymbol:  "$",
  taxYear:         "2026",
  lastUpdated:     "January 2026",
  state:           "California (Federal + State)",

  // Federal tax brackets (2026 — single filer, after $15,000 standard deduction est.)
  slabs: [
    { min: 0,        max: 11925,  rate: 0.10, fixedTax: 0 },
    { min: 11925,    max: 48475,  rate: 0.12, fixedTax: 1192.50 },
    { min: 48475,    max: 103350, rate: 0.22, fixedTax: 5578.50 },
    { min: 103350,   max: 197300, rate: 0.24, fixedTax: 17651.50 },
    { min: 197300,   max: 250525, rate: 0.32, fixedTax: 40199.50 },
    { min: 250525,   max: 626350, rate: 0.35, fixedTax: 57231.50 },
    { min: 626350,   max: null,   rate: 0.37, fixedTax: 188769.75 },
  ],

  deductions: [
    {
      name: "Social Security",
      label: "Social Security Tax (6.2%)",
      rate: 0.062,
      max: 10692.40, // 6.2% × $172,460 (2026 wage base estimate)
    },
    {
      name: "Medicare",
      label: "Medicare Tax (1.45%)",
      rate: 0.0145,
      max: null,
    },
    {
      name: "CA State Tax",
      label: "California State Income Tax (avg ~5%)",
      rate: 0.05,
      max: null,
    },
    {
      name: "CA SDI",
      label: "California SDI (1.1%)",
      rate: 0.011,
      max: null,
    },
  ],

  examples: [
    { gross: 50000 },
    { gross: 75000 },
    { gross: 100000 },
    { gross: 125000 },
    { gross: 150000 },
    { gross: 200000 },
    { gross: 300000 },
  ],

  faqs: [
    {
      q: "How is federal income tax calculated in the US?",
      a: "US federal income tax uses progressive brackets. For 2026, rates range from 10% to 37%. You only pay each rate on the portion of income within that bracket, not on your total income. Most employees also receive a standard deduction (~$15,000 for single filers) that reduces taxable income."
    },
    {
      q: "What is FICA tax on my paycheck?",
      a: "FICA stands for Federal Insurance Contributions Act. It includes Social Security tax (6.2% up to the annual wage base) and Medicare tax (1.45% with no cap). Together, FICA totals 7.65% of your gross pay. Your employer pays a matching 7.65%."
    },
    {
      q: "Does California have state income tax?",
      a: "Yes. California has the highest state income tax rates in the US, ranging from 1% to 13.3%. The calculator uses an approximate average effective rate. For precision, your actual California tax depends on your filing status and exact deductions."
    },
    {
      q: "How much do I take home on a $100,000 salary in California?",
      a: "On a $100,000 salary in California (2026), federal + state taxes and FICA deductions typically leave you with approximately $68,000–$72,000 take-home per year ($5,670–$6,000/month), depending on your specific filing situation. Use the calculator for your estimate."
    },
    {
      q: "What is the standard deduction for 2026?",
      a: "The IRS adjusts the standard deduction annually for inflation. The 2026 standard deduction for single filers is estimated at approximately $15,000. This amount is subtracted from your gross income before applying tax brackets."
    },
  ],
};
