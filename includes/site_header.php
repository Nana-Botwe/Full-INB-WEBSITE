<?php
/**
 * Shared marketing-site header / navigation.
 * Set $page (string, current page key) and optionally $meta (description) before including.
 */
require_once __DIR__ . '/cms.php';
track_visit(); // record an approximate unique daily visit
$page = $page ?? '';
$siteName = setting('site_name', APP_NAME);
$siteTagline = setting('tagline', APP_TAGLINE);
$logoFile = setting('logo', 'logo.svg');
$navItems = [
    'index'    => ['Home', 'index.php'],
    'about'    => ['About', 'about.php'],
    'features' => ['Features', 'features.php'],
    'pricing'  => ['Pricing', 'pricing.php'],
    'demo'     => ['Demo', 'demo.php'],
    'faq'      => ['FAQ', 'faq.php'],
    'blog'     => ['Blog', 'blog.php'],
    'contact'  => ['Contact', 'contact.php'],
];
$pageTitles = [
    'index'    => $siteTagline,
    'about'    => 'About Us',
    'features' => 'Features',
    'pricing'  => 'Pricing',
    'demo'     => 'Book a Free Demo',
    'faq'      => 'Frequently Asked Questions',
    'blog'     => 'Blog',
    'contact'  => 'Contact Us',
];
$title = ($pageTitles[$page] ?? '') . ' — ' . $siteName;
$meta = $meta ?? ($siteName . ' is a comprehensive, all-in-one cloud school management system for basic, senior high and tertiary institutions.');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($meta) ?>">
<link rel="icon" href="<?= BASE_URL ?>/assets/img/logo-icon.svg">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="nav" id="nav">
  <div class="container">
    <a class="logo" href="<?= BASE_URL ?>/index.php"><img src="<?= BASE_URL ?>/assets/img/<?= e($logoFile) ?>" alt="<?= e($siteName) ?>"></a>
    <nav>
      <ul>
        <?php foreach ($navItems as $key => $it): ?>
          <li><a href="<?= BASE_URL ?>/<?= $it[1] ?>" <?= $page === $key ? 'style="color:var(--blue)"' : '' ?>><?= e($it[0]) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="actions">
      <a class="btn btn-outline" href="<?= BASE_URL ?>/login.php">Login</a>
      <a class="btn btn-primary" href="<?= BASE_URL ?>/demo.php">Book A Free Demo</a>
    </div>
    <button class="nav-toggle" onclick="document.getElementById('nav').classList.toggle('open')">☰</button>
  </div>
</header>
