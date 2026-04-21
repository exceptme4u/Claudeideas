<?php
// Placeholder — structure mirrors pakistan.php
// Status: Ready for implementation (Skill 01 — UAE page)
// Data file: /assets/data/uae.js
// Key difference: No income tax for expats — show gross = net message clearly

require_once dirname(__DIR__) . '/includes/schema.php';

$country         = "UAE";
$flag            = "🇦🇪";
$taxYear         = "2026";
$pageTitle       = "UAE Salary Calculator 2026 — Take-Home Pay Dubai & Abu Dhabi";
$metaDescription = "Calculate your UAE take-home salary. No income tax in UAE — see your exact net pay after any deductions. Free calculator for Dubai, Abu Dhabi & all Emirates.";
$canonicalUrl    = "https://yourdomain.com/salary-calculator/uae";

$schemaMarkup = buildWebAppSchema("UAE Salary Calculator", $metaDescription, $canonicalUrl);

include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1><?= $flag ?> UAE Salary Calculator <?= $taxYear ?></h1>
    <p>No personal income tax in UAE — calculate your exact take-home pay.</p>
    <span class="last-updated">Last updated: January 2026</span>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="calculator-card" style="text-align:center;padding:2rem;">
      <div style="background:#f0fdf4;border-radius:10px;padding:1.5rem;margin-bottom:1.5rem;">
        <div style="font-size:2rem;margin-bottom:0.5rem;">🎉</div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#16a34a;">No Personal Income Tax in UAE!</h2>
        <p style="color:#374151;font-size:0.9rem;margin-top:0.5rem;">
          For expatriate employees, your gross salary = your take-home pay.<br>
          Enter your salary below to see your monthly and annual earnings clearly.
        </p>
      </div>

      <div class="input-group">
        <label for="grossSalary">Enter Your Monthly Gross Salary (AED)</label>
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
          <thead><tr><th>Item</th><th>Amount (AED)</th></tr></thead>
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
      <a href="/salary-calculator/saudi-arabia"   class="related-card">🇸🇦 Saudi Arabia</a>
      <a href="/salary-calculator/india"          class="related-card">🇮🇳 India</a>
      <a href="/salary-calculator/philippines"    class="related-card">🇵🇭 Philippines</a>
      <a href="/salary-calculator/united-kingdom" class="related-card">🇬🇧 United Kingdom</a>
    </div>
  </div>
</section>

<script src="/assets/data/uae.js"></script>
<script src="/assets/js/utils.js"></script>
<script src="/assets/js/charts.js"></script>
<script src="/assets/js/calculator.js"></script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
