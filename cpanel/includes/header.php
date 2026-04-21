<?php
/**
 * Reusable page header — included at top of every page.
 * Caller must define: $pageTitle, $metaDescription, $canonicalUrl
 * Optional: $ogImage (defaults to site default)
 */
$siteName    = "SalaryCalc";
$siteUrl     = "https://yourdomain.com";
$ogImageDefault = $siteUrl . "/img/og-default.png";
$ogImage     = $ogImage ?? $ogImageDefault;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= htmlspecialchars($pageTitle) ?> | <?= $siteName ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">

  <!-- Open Graph (social sharing) -->
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
  <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
  <meta property="og:type" content="website">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="/img/favicon.png">

  <!-- Stylesheet -->
  <link rel="stylesheet" href="/assets/css/style.css">

  <!-- Google AdSense head code — replace with your publisher ID -->
  <!-- <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXXXXXXX" crossorigin="anonymous"></script> -->

  <!-- JSON-LD Schema — injected per page -->
  <?php if (!empty($schemaMarkup)) echo $schemaMarkup; ?>
</head>
<body>

<header class="site-header">
  <div class="container">
    <a href="/" class="logo"><?= $siteName ?></a>
    <nav class="main-nav">
      <a href="/salary-calculator">Salary Calculator</a>
      <!-- Phase 2: <a href="/currency-converter">Currency</a> -->
      <!-- Phase 3: <a href="/time-zone-converter">Time Zones</a> -->
      <!-- Phase 4: <a href="/loan-calculator">Loan Calculator</a> -->
    </nav>
  </div>
</header>

<main class="site-main">
