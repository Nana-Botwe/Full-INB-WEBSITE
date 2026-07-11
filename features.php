<?php
$page = 'features';
require_once __DIR__ . '/includes/site_header.php';
$allFeatures = section('features');
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / Features</div>
    <h1>Powerful Features For Modern Schools</h1>
    <p>Everything your school needs to run smart — all in one intelligent platform.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">All-in-one portal</span>
      <h2>Explore <?= e($siteName) ?> Features</h2>
      <p>Discover how <?= e($siteName) ?> helps schools manage fees, attendance, report cards, communication, school portals and digital administration.</p>
    </div>
    <div class="feature-mini">
      <?php foreach ($allFeatures as $f): ?>
        <div class="fm"><div class="ic"><?= $f['icon'] ?? '⭐' ?></div><h4><?= e($f['title'] ?? '') ?></h4><p><?= e($f['desc'] ?? '') ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="cta-band">
    <h2>See these features in action</h2>
    <p>Book a free, personalised demo for your school today.</p>
    <a class="btn btn-red" href="<?= BASE_URL ?>/demo.php">Book A Free Demo</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
