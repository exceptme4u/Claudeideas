<?php
require_once __DIR__ . '/includes/schema.php';

$pageTitle      = "Free Salary Calculator — Global Take-Home Pay Calculator 2026";
$metaDescription = "Calculate your exact take-home pay after tax in Pakistan, UAE, Philippines, India, UK, USA and more. Free, accurate, no sign-up needed.";
$canonicalUrl   = "https://yourdomain.com/";

$schemaMarkup = buildWebAppSchema(
  "Global Salary Calculator",
  "Free salary calculator covering 10+ countries. Calculate net take-home pay after income tax and deductions.",
  $canonicalUrl
);

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Global Salary Calculator</h1>
    <p>Calculate your exact take-home pay after tax — free, fast, no sign-up.</p>
  </div>
</section>

<section class="calculator-section">
  <div class="container">
    <div class="calculator-card" style="max-width:580px;margin:0 auto;text-align:center;padding:2rem 1.5rem;">
      <p style="font-size:1.05rem;color:#374151;margin-bottom:1.5rem;">
        Select your country to get started:
      </p>
      <div class="related-grid" style="max-width:480px;margin:0 auto;">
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
  </div>
</section>

<section class="examples-section" style="background:#fff;padding:2.5rem 0;">
  <div class="container" style="max-width:780px;">
    <h2>Why Use Our Salary Calculator?</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1.25rem;margin-top:1.25rem;">
      <div style="padding:1.25rem;border:1px solid #e5e7eb;border-radius:10px;">
        <div style="font-size:1.5rem;margin-bottom:0.5rem;">✅</div>
        <strong>Accurate Tax Slabs</strong>
        <p style="font-size:0.85rem;color:#6b7280;margin-top:0.25rem;">Updated to the latest government-published tax rates for each country.</p>
      </div>
      <div style="padding:1.25rem;border:1px solid #e5e7eb;border-radius:10px;">
        <div style="font-size:1.5rem;margin-bottom:0.5rem;">📊</div>
        <strong>Visual Breakdown</strong>
        <p style="font-size:0.85rem;color:#6b7280;margin-top:0.25rem;">See exactly where your money goes with a clear donut chart.</p>
      </div>
      <div style="padding:1.25rem;border:1px solid #e5e7eb;border-radius:10px;">
        <div style="font-size:1.5rem;margin-bottom:0.5rem;">📱</div>
        <strong>Mobile-Friendly</strong>
        <p style="font-size:0.85rem;color:#6b7280;margin-top:0.25rem;">Works perfectly on your phone. No app download needed.</p>
      </div>
      <div style="padding:1.25rem;border:1px solid #e5e7eb;border-radius:10px;">
        <div style="font-size:1.5rem;margin-bottom:0.5rem;">⚡</div>
        <strong>Instant Results</strong>
        <p style="font-size:0.85rem;color:#6b7280;margin-top:0.25rem;">No waiting, no page reload. Results appear immediately.</p>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
