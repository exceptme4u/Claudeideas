<?php
// Placeholder — structure mirrors pakistan.php
// Status: Ready for implementation (Skill 01 — Philippines page)
// Data file: /assets/data/philippines.js

require_once dirname(__DIR__) . '/includes/schema.php';

$pageTitle       = "Philippines Salary Calculator 2026 — SSS PhilHealth Pag-IBIG Take-Home Pay";
$metaDescription = "Calculate your Philippines take-home salary after income tax, SSS, PhilHealth, and Pag-IBIG deductions. TRAIN Law 2026. Free and accurate.";
$canonicalUrl    = "https://yourdomain.com/salary-calculator/philippines";

$schemaMarkup = buildWebAppSchema("Philippines Salary Calculator", $metaDescription, $canonicalUrl);

include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>🇵🇭 Philippines Salary Calculator 2026</h1>
    <p>Compute your exact take-home pay after BIR tax, SSS, PhilHealth, and Pag-IBIG.</p>
    <span class="last-updated">Last updated: January 2026 (TRAIN Law)</span>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="calculator-card">
      <div class="input-group">
        <label for="grossSalary">Monthly Gross Salary (PHP)</label>
        <div class="input-row">
          <input type="number" id="grossSalary" placeholder="e.g. 30,000" min="0" step="1000">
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
          <thead><tr><th>Item</th><th>Amount (PHP)</th></tr></thead>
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
      <a href="/salary-calculator/united-kingdom" class="related-card">🇬🇧 United Kingdom</a>
      <a href="/salary-calculator/nigeria"        class="related-card">🇳🇬 Nigeria</a>
    </div>
  </div>
</section>

<script src="/assets/data/philippines.js"></script>
<script src="/assets/js/utils.js"></script>
<script src="/assets/js/charts.js"></script>
<script src="/assets/js/calculator.js"></script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
