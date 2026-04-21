<?php
require_once dirname(__DIR__) . '/includes/schema.php';

$pageTitle       = "Bangladesh Salary Calculator 2025–26 — Income Tax & Take-Home Pay";
$metaDescription = "Calculate your Bangladesh take-home salary after NBR income tax and provident fund deductions. Free and accurate salary calculator for FY 2025-2026.";
$canonicalUrl    = "https://yourdomain.com/salary-calculator/bangladesh";

$schemaMarkup = buildWebAppSchema("Bangladesh Salary Calculator", $metaDescription, $canonicalUrl);

include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>🇧🇩 Bangladesh Salary Calculator 2025–26</h1>
    <p>Calculate your exact take-home pay after income tax and provident fund deductions.</p>
    <span class="last-updated">Last updated: June 2025 (National Budget 2025–26)</span>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="calculator-card">
      <div class="input-group">
        <label for="grossSalary">Monthly Gross Salary (৳)</label>
        <div class="input-row">
          <input type="number" id="grossSalary" placeholder="e.g. 50,000" min="0" step="1000">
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
        <table class="breakdown-table">
          <thead><tr><th>Item</th><th>Amount (৳)</th></tr></thead>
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
      <a href="/salary-calculator/pakistan"       class="related-card">🇵🇰 Pakistan</a>
      <a href="/salary-calculator/india"          class="related-card">🇮🇳 India</a>
      <a href="/salary-calculator/uae"            class="related-card">🇦🇪 UAE</a>
      <a href="/salary-calculator/saudi-arabia"   class="related-card">🇸🇦 Saudi Arabia</a>
      <a href="/salary-calculator/philippines"    class="related-card">🇵🇭 Philippines</a>
    </div>
  </div>
</section>

<script src="/assets/data/bangladesh.js"></script>
<script src="/assets/js/utils.js"></script>
<script src="/assets/js/charts.js"></script>
<script src="/assets/js/calculator.js"></script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
