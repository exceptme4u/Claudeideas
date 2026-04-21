<?php
require_once dirname(__DIR__) . '/includes/schema.php';

$pageTitle       = "UK Salary Calculator 2025–26 — Income Tax & National Insurance Take-Home Pay";
$metaDescription = "Calculate your UK take-home salary for 2025-26. Includes income tax and National Insurance (NI) deductions. Free, accurate, and updated for the current tax year.";
$canonicalUrl    = "https://yourdomain.com/salary-calculator/united-kingdom";

$schemaMarkup = buildWebAppSchema("UK Salary Calculator", $metaDescription, $canonicalUrl);

include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>🇬🇧 UK Salary Calculator 2025–26</h1>
    <p>Calculate your take-home pay after income tax and National Insurance contributions.</p>
    <span class="last-updated">Last updated: April 2025 (HMRC 2025–26 rates)</span>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="calculator-card">
      <div class="input-group">
        <label for="grossSalary">Annual or Monthly Gross Salary (£)</label>
        <div class="input-row">
          <input type="number" id="grossSalary" placeholder="e.g. 35,000" min="0" step="1000">
        </div>
      </div>
      <div class="input-group">
        <label>Salary Period</label>
        <div class="toggle-group">
          <button data-period="annual" class="active">Annual</button>
          <button data-period="monthly">Monthly</button>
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
        <table class="breakdown-table">
          <thead><tr><th>Item</th><th>Amount (£)</th></tr></thead>
          <tbody id="breakdownBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<section class="related-section">
  <div class="container">
    <h2>Salary Calculators for Other Countries</h2>
    <div class="related-grid">
      <a href="/salary-calculator/united-states"  class="related-card">🇺🇸 United States</a>
      <a href="/salary-calculator/india"          class="related-card">🇮🇳 India</a>
      <a href="/salary-calculator/uae"            class="related-card">🇦🇪 UAE</a>
      <a href="/salary-calculator/pakistan"       class="related-card">🇵🇰 Pakistan</a>
      <a href="/salary-calculator/nigeria"        class="related-card">🇳🇬 Nigeria</a>
    </div>
  </div>
</section>

<script src="/assets/data/united-kingdom.js"></script>
<script src="/assets/js/utils.js"></script>
<script src="/assets/js/charts.js"></script>
<script src="/assets/js/calculator.js"></script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
