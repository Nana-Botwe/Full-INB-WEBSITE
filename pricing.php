<?php
$page = 'pricing';
require_once __DIR__ . '/includes/site_header.php';
$plans = section('pricing');
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / Pricing</div>
    <h1>Simple, Transparent Pricing</h1>
    <p>Pricing that grows with your school. No hidden fees. Cancel anytime.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="pricing-cards">
      <?php foreach ($plans as $p):
        $price = (float)preg_replace('/[^\d.]/', '', (string)($p['price'] ?? '0'));
        $pop   = (int)($p['population'] ?? 0) ?: 100;
        $color = $p['color'] ?? 'blue';
      ?>
        <div class="pcard <?= e($color) ?>" data-price="<?= $price ?>" data-pop="<?= $pop ?>">
          <div class="pcard-top">
            <?php if (!empty($p['featured'])): ?><span class="pcard-pop">Popular</span><?php endif; ?>
            <h3><?= e($p['name'] ?? '') ?></h3>
            <p><?= e($p['description'] ?? '') ?></p>
          </div>
          <div class="pcard-price">
            <div class="amt">GHC<span class="amt-val"><?= number_format($price, 2) ?></span></div>
            <div class="amt-period">PER MONTH</div>
          </div>
          <div class="pcard-body">
            <div class="dur-label">Choose Duration &amp; Save More</div>
            <div class="dur-pills">
              <button type="button" class="dur active" data-months="1">1</button>
              <button type="button" class="dur" data-months="3">3</button>
              <button type="button" class="dur" data-months="6">6</button>
              <button type="button" class="dur" data-months="9">9</button>
              <button type="button" class="dur" data-months="12">Y</button>
            </div>
            <div class="pop-row">
              <span>School Population:</span>
              <input type="number" class="pop-input" value="<?= $pop ?>" min="1" step="1">
            </div>
            <a class="pcard-btn" href="<?= BASE_URL ?>/<?= e($p['cta_link'] ?? 'demo.php') ?>"><?= e($p['cta_text'] ?? 'Get Started with INB') ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;color:var(--muted);margin-top:30px">Pick a duration and set your school population — the total is calculated automatically. Longer terms save more. Need a custom plan? <a href="<?= BASE_URL ?>/contact.php">Talk to our team →</a></p>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-head"><span class="eyebrow">Compare</span><h2>Every plan includes</h2></div>
    <div class="features">
      <div class="feature"><div class="ic">☁️</div><h3>Cloud Hosting</h3><p>Secure cloud hosting with daily backups and 99.9% uptime.</p></div>
      <div class="feature"><div class="ic">🔒</div><h3>Data Security</h3><p>Bank-grade encryption keeps your school data safe.</p></div>
      <div class="feature"><div class="ic">🔄</div><h3>Free Updates</h3><p>Continuous feature updates at no extra cost.</p></div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
