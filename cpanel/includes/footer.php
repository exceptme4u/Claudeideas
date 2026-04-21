<?php
/**
 * Reusable page footer — included at bottom of every page.
 */
$currentYear = date('Y');
?>
</main><!-- /.site-main -->

<footer class="site-footer">
  <div class="container">
    <div class="footer-links">
      <a href="/salary-calculator">Salary Calculator</a>
      <a href="/salary-calculator/pakistan">Pakistan</a>
      <a href="/salary-calculator/uae">UAE</a>
      <a href="/salary-calculator/philippines">Philippines</a>
      <a href="/salary-calculator/india">India</a>
      <a href="/salary-calculator/united-kingdom">UK</a>
      <a href="/salary-calculator/united-states">USA</a>
    </div>
    <p class="footer-disclaimer">
      Calculations are estimates based on publicly available tax rates.
      Always consult an official tax authority or qualified accountant for precise figures.
    </p>
    <p class="footer-copy">
      &copy; <?= $currentYear ?> SalaryCalc. All rights reserved.
    </p>
  </div>
</footer>

<!-- AdSense footer / bottom sticky (optional) -->
<?php include __DIR__ . '/adsense.php'; ?>

</body>
</html>
