<?php
require_once dirname(__DIR__) . '/includes/schema.php';

$pageTitle       = "Saudi Arabia Salary Calculator 2026 — KSA Take-Home Pay (No Income Tax)";
$metaDescription = "Calculate your Saudi Arabia take-home salary. No income tax for expats in KSA. Free salary calculator for Dubai, Riyadh, Jeddah and all of Saudi Arabia.";
$canonicalUrl    = "https://yourdomain.com/salary-calculator/saudi-arabia";

$schemaMarkup = buildWebAppSchema("Saudi Arabia Salary Calculator", $metaDescription, $canonicalUrl);

include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>🇸🇦 Saudi Arabia Salary Calculator 2026</h1>
    <p>No personal income tax for expats — your gross is your net. See your full earnings breakdown.</p>
    <span class="last-updated">Last updated: January 2026</span>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="calculator-card" style="text-align:center;">
      <div style="background:#fefce8;border:1px solid #fde047;border-radius:10px;padding:1rem;margin-bottom:1.5rem;font-size:0.9rem;color:#713f12;">
        <strong>Note for Saudi Nationals:</strong> GOSI contribution (9% employee) applies. For expats: no deductions.
      </div>
      <div class="input-group">
        <label for="grossSalary">Monthly Gross Salary (SAR)</label>
        <div class="input-row">
          <input type="number" id="grossSalary" placeholder="e.g. 10,000" min="0" step="500">
        </div>
      </div>
      <div class="input-group">
        <label>Salary Period</label>
        <div class="toggle-group">
          <button class="active" data-period="monthly">Monthly</button>
          <button data-period="annual">Annual</button>
        </div>
      </div>
      <button class="btn-calculate" id="btnCalculate">Show Take-Home Pay</button>
      <div class="results-section" id="resultsSection">
        <div class="net-pay-highlight">
          <div class="label">Monthly Take-Home</div>
          <div class="amount" id="netMonthly">—</div>
          <div class="label" style="margin-top:0.5rem;">Annual Take-Home</div>
          <div class="amount" id="netAnnual" style="font-size:1.3rem;color:#374151;">—</div>
        </div>
        <table class="breakdown-table">
          <thead><tr><th>Item</th><th>Amount (SAR)</th></tr></thead>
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
      <a href="/salary-calculator/uae"            class="related-card">🇦🇪 UAE</a>
      <a href="/salary-calculator/pakistan"       class="related-card">🇵🇰 Pakistan</a>
      <a href="/salary-calculator/india"          class="related-card">🇮🇳 India</a>
      <a href="/salary-calculator/philippines"    class="related-card">🇵🇭 Philippines</a>
      <a href="/salary-calculator/united-kingdom" class="related-card">🇬🇧 United Kingdom</a>
    </div>
  </div>
</section>

<script src="/assets/data/saudi-arabia.js"></script>
<script src="/assets/js/utils.js"></script>
<script src="/assets/js/charts.js"></script>
<script src="/assets/js/calculator.js"></script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
