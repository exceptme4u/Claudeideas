<?php
require_once dirname(__DIR__) . '/includes/schema.php';

$country         = "Pakistan";
$flag            = "🇵🇰";
$taxYear         = "2025–2026";
$dataFile        = "/assets/data/pakistan.js";
$pageTitle       = "Pakistan Salary Calculator {$taxYear} — Free Take-Home Pay Tool";
$metaDescription = "Calculate your exact take-home salary in Pakistan after income tax and EOBI deductions. Updated for FY {$taxYear} tax slabs. Free, instant, accurate.";
$canonicalUrl    = "https://yourdomain.com/salary-calculator/pakistan";

$faqs = [
  ["q" => "How is income tax calculated on salary in Pakistan?",           "a" => "Pakistan uses progressive income tax slabs. For FY 2025–26, salaries up to PKR 600,000/year are exempt. Above that, rates range from 5% to 35%."],
  ["q" => "What is EOBI deduction?",                                        "a" => "EOBI is 1% of basic salary per month (max PKR 600/month). It funds the Employee Old-Age Benefits Institution pension scheme."],
  ["q" => "What is the tax-free salary limit in Pakistan 2026?",           "a" => "Annual income up to PKR 600,000 (PKR 50,000/month) is completely tax-free for salaried individuals in FY 2025–2026."],
  ["q" => "How much tax on PKR 100,000 monthly salary in Pakistan?",       "a" => "At PKR 1,200,000 annual (PKR 100,000/month), income tax is approximately PKR 30,000/year or PKR 2,500/month. Use the calculator above for exact figures."],
  ["q" => "Do I need to file a tax return if tax is withheld by employer?", "a" => "Yes. Even with employer withholding, you must file an annual income tax return with FBR if your income exceeds the taxable threshold."],
];

$relatedCountries = [
  ["name" => "UAE",           "url" => "/salary-calculator/uae",            "flag" => "🇦🇪"],
  ["name" => "Saudi Arabia",  "url" => "/salary-calculator/saudi-arabia",   "flag" => "🇸🇦"],
  ["name" => "United Kingdom","url" => "/salary-calculator/united-kingdom", "flag" => "🇬🇧"],
  ["name" => "India",         "url" => "/salary-calculator/india",          "flag" => "🇮🇳"],
  ["name" => "Philippines",   "url" => "/salary-calculator/philippines",    "flag" => "🇵🇭"],
];

$schemaMarkup  = buildWebAppSchema("Pakistan Salary Calculator", $metaDescription, $canonicalUrl);
$schemaMarkup .= buildFaqSchema($faqs);

include dirname(__DIR__) . '/includes/header.php';
include dirname(__DIR__) . '/includes/adsense.php';
?>

<section class="page-hero">
  <div class="container">
    <h1><?= $flag ?> Pakistan Salary Calculator <?= $taxYear ?></h1>
    <p>Calculate your exact monthly and annual take-home pay after income tax and EOBI.</p>
    <span class="last-updated">Last updated: July 2025 (FBR Finance Act 2025)</span>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="calculator-card">

      <div class="input-group">
        <label for="grossSalary">Enter Your Gross Salary (PKR)</label>
        <div class="input-row">
          <input type="number" id="grossSalary" placeholder="e.g. 100,000" min="0" step="1000">
        </div>
      </div>

      <div class="input-group">
        <label>Salary Period</label>
        <div class="toggle-group">
          <button class="active" data-period="monthly">Monthly</button>
          <button data-period="annual">Annual</button>
        </div>
      </div>

      <button class="btn-calculate" id="btnCalculate">Calculate Take-Home Pay</button>

      <div class="results-section" id="resultsSection">
        <div class="net-pay-highlight">
          <div class="label">Monthly Take-Home</div>
          <div class="amount" id="netMonthly">—</div>
          <div class="label" style="margin-top:0.5rem;">Annual Take-Home</div>
          <div class="amount" id="netAnnual" style="font-size:1.3rem;color:#374151;">—</div>
        </div>

        <div class="chart-container">
          <canvas id="salaryChart" width="200" height="200"></canvas>
        </div>
        <div class="chart-legend" id="chartLegend"></div>

        <table class="breakdown-table">
          <thead>
            <tr><th>Item</th><th>Amount (PKR)</th></tr>
          </thead>
          <tbody id="breakdownBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<?= adUnit('below-results') ?>

<section class="examples-section">
  <div class="container">
    <h2>Common Pakistan Salary Examples (Monthly)</h2>
    <div style="overflow-x:auto;">
      <table class="examples-table" id="examplesTable">
        <thead>
          <tr>
            <th>Gross Salary</th>
            <th>Income Tax</th>
            <th>EOBI</th>
            <th>Net Take-Home</th>
          </tr>
        </thead>
        <tbody id="examplesBody">
          <tr><td colspan="4" style="text-align:center;padding:1rem;color:#6b7280;">Loading examples...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="faq-section">
  <div class="container" style="max-width:780px;">
    <h2>Frequently Asked Questions</h2>
    <?php foreach ($faqs as $i => $faq): ?>
      <div class="faq-item">
        <button class="faq-question"><?= htmlspecialchars($faq['q']) ?></button>
        <div class="faq-answer"><?= htmlspecialchars($faq['a']) ?></div>
      </div>
      <?php if ($i === 2): ?>
        <?= adUnit('in-faq') ?>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="related-section">
  <div class="container">
    <h2>Salary Calculators for Other Countries</h2>
    <div class="related-grid">
      <?php foreach ($relatedCountries as $rc): ?>
        <a href="<?= $rc['url'] ?>" class="related-card"><?= $rc['flag'] ?> <?= $rc['name'] ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Country tax data -->
<script src="/assets/data/pakistan.js"></script>
<!-- Calculator engine -->
<script src="/assets/js/utils.js"></script>
<script src="/assets/js/charts.js"></script>
<script src="/assets/js/calculator.js"></script>
<!-- Pre-populate examples table -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tbody = document.getElementById('examplesBody');
  tbody.innerHTML = '';
  TAX_DATA.examples.forEach(function(ex) {
    const annual = ex.gross * 12;
    const tax    = calculateIncomeTax(annual, TAX_DATA.slabs);
    const deds   = calculateDeductions(annual, TAX_DATA.deductions);
    const totalD = deds.reduce((s, d) => s + d.amount, 0);
    const net    = (annual - tax - totalD) / 12;
    const sym    = TAX_DATA.currencySymbol;
    const fmt    = n => formatCurrency(n, TAX_DATA.currency, sym);
    tbody.innerHTML += `<tr>
      <td>${fmt(ex.gross)}</td>
      <td>${fmt(tax / 12)}</td>
      <td>${fmt(totalD / 12)}</td>
      <td><strong>${fmt(net)}</strong></td>
    </tr>`;
  });
});
</script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
