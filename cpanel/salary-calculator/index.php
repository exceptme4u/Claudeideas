<?php
require_once dirname(__DIR__) . '/includes/schema.php';

$pageTitle       = "Salary Calculator by Country 2026 — Free Tax & Take-Home Pay Tool";
$metaDescription = "Choose your country and calculate your exact take-home salary after tax. Covers Pakistan, UAE, Philippines, India, Nigeria, UK, USA and more.";
$canonicalUrl    = "https://yourdomain.com/salary-calculator";

$schemaMarkup = buildWebAppSchema(
  "Salary Calculator by Country",
  $metaDescription,
  $canonicalUrl
);

include dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Salary Calculator by Country</h1>
    <p>Select your country to calculate take-home pay after all taxes and deductions.</p>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="related-grid" style="max-width:700px;margin:0 auto;">
      <a href="/salary-calculator/pakistan"       class="related-card">🇵🇰 Pakistan</a>
      <a href="/salary-calculator/uae"            class="related-card">🇦🇪 UAE</a>
      <a href="/salary-calculator/philippines"    class="related-card">🇵🇭 Philippines</a>
      <a href="/salary-calculator/india"          class="related-card">🇮🇳 India</a>
      <a href="/salary-calculator/nigeria"        class="related-card">🇳🇬 Nigeria</a>
      <a href="/salary-calculator/saudi-arabia"   class="related-card">🇸🇦 Saudi Arabia</a>
      <a href="/salary-calculator/kenya"          class="related-card">🇰🇪 Kenya</a>
      <a href="/salary-calculator/bangladesh"     class="related-card">🇧🇩 Bangladesh</a>
      <a href="/salary-calculator/united-kingdom" class="related-card">🇬🇧 United Kingdom</a>
      <a href="/salary-calculator/united-states"  class="related-card">🇺🇸 United States</a>
    </div>
  </div>
</section>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
