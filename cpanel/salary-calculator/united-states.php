<?php
require_once dirname(__DIR__) . '/includes/schema.php';

$pageTitle       = "US Salary Calculator 2026 — Federal Tax, FICA & State Tax Take-Home Pay";
$metaDescription = "Calculate your US take-home salary after federal income tax, Social Security, Medicare (FICA), and California state tax. Free salary calculator for 2026.";
$canonicalUrl    = "https://yourdomain.com/salary-calculator/united-states";

$schemaMarkup = buildWebAppSchema("US Salary Calculator", $metaDescription, $canonicalUrl);

include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>🇺🇸 US Salary Calculator 2026</h1>
    <p>Calculate your take-home pay after federal tax, FICA, and California state tax.</p>
    <span class="last-updated">Last updated: January 2026 (IRS 2026 brackets)</span>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="calculator-card">
      <div style="background:#eff6ff;border-radius:8px;padding:0.75rem 1rem;margin-bottom:1.25rem;font-size:0.85rem;color:#1e40af;">
        <strong>State:</strong> California (default). State selection coming soon.
      </div>
      <div class="input-group">
        <label for="grossSalary">Annual or Monthly Gross Salary ($)</label>
        <div class="input-row">
          <input type="number" id="grossSalary" placeholder="e.g. 75,000" min="0" step="1000">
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
          <thead><tr><th>Item</th><th>Amount ($)</th></tr></thead>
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
      <a href="/salary-calculator/united-kingdom" class="related-card">🇬🇧 United Kingdom</a>
      <a href="/salary-calculator/canada"         class="related-card">🇨🇦 Canada (Coming Soon)</a>
      <a href="/salary-calculator/india"          class="related-card">🇮🇳 India</a>
      <a href="/salary-calculator/uae"            class="related-card">🇦🇪 UAE</a>
      <a href="/salary-calculator/philippines"    class="related-card">🇵🇭 Philippines</a>
    </div>
  </div>
</section>

<script src="/assets/data/united-states.js"></script>
<script src="/assets/js/utils.js"></script>
<script src="/assets/js/charts.js"></script>
<script src="/assets/js/calculator.js"></script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
