<?php
$page = 'faq';
require_once __DIR__ . '/includes/site_header.php';
$faqs = section('faqs');
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / FAQ</div>
    <h1>Frequently Asked Questions</h1>
    <p>Everything you need to know about <?= e($siteName) ?>.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:820px">
    <?php foreach ($faqs as $i => $f): ?>
      <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
        <div class="faq-q"><span><?= e($f['q'] ?? '') ?></span><span class="plus">+</span></div>
        <div class="faq-a"><p style="margin:0"><?= e($f['a'] ?? '') ?></p></div>
      </div>
    <?php endforeach; ?>
    <p style="text-align:center;color:var(--muted);margin-top:30px">Still have questions? <a href="<?= BASE_URL ?>/contact.php">Contact our team →</a></p>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
