<?php
$page = 'index';
require_once __DIR__ . '/includes/site_header.php';

$slides       = section('slides');
$highlights   = section('highlights');
$features     = section('features');
$testimonials = section('testimonials');
$stats        = setting('stats', []);
$sName        = $siteName;
?>

<!-- ============ HERO SLIDER ============ -->
<section class="hero-slider" id="heroSlider">
  <div class="slides">
    <?php foreach ($slides as $i => $s): $badges = $s['badges'] ?? []; ?>
      <div class="slide <?= $i === 0 ? 'active' : '' ?>">
        <div class="container slide-inner">
          <div class="slide-text">
            <span class="pill">🚀 <?= e(setting('hero_pill', 'Trusted by modern schools')) ?></span>
            <h1><?= $s['heading'] ?? '' ?></h1>
            <p class="lead"><?= e($s['text'] ?? '') ?></p>
            <div class="cta">
              <?php if (!empty($s['c1_text'])): ?><a class="btn btn-white" href="<?= BASE_URL ?>/<?= e($s['c1_link'] ?? 'demo.php') ?>"><?= e($s['c1_text']) ?></a><?php endif; ?>
              <?php if (!empty($s['c2_text'])): ?><a class="btn btn-ghost" href="<?= BASE_URL ?>/<?= e($s['c2_link'] ?? 'features.php') ?>"><?= e($s['c2_text']) ?></a><?php endif; ?>
            </div>
          </div>
          <div class="slide-art">
            <div class="art-glow"></div>
            <div class="art-ring"></div>
            <div class="art-ring ring2"></div>
            <div class="art-core"><?= $s['core'] ?? '🎓' ?></div>
            <?php foreach (array_slice($badges, 0, 5) as $bi => $badge): ?>
              <span class="art-badge b<?= $bi + 1 ?>"><?= $badge ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php if (count($slides) > 1): ?>
  <button class="slider-arrow prev" id="slidePrev" aria-label="Previous slide">‹</button>
  <button class="slider-arrow next" id="slideNext" aria-label="Next slide">›</button>
  <div class="slider-dots" id="slideDots">
    <?php foreach ($slides as $i => $s): ?>
      <button class="dot <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>" aria-label="Go to slide <?= $i + 1 ?>"></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<?php if ($stats): ?>
<!-- ============ STATS STRIP ============ -->
<section class="stats-strip">
  <div class="container">
    <?php foreach ($stats as $st): ?>
      <div class="stat-item"><b><?= e($st['num'] ?? '') ?></b><span><?= e($st['label'] ?? '') ?></span></div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ============ RUN YOUR SCHOOL ============ -->
<section class="section">
  <div class="container split">
    <div class="visual">
      <h3 style="margin-top:0">All-In-One School Portal</h3>
      <div class="stat"><span>Admissions &amp; enrolment</span><b>✓</b></div>
      <div class="stat"><span>Fees &amp; billing</span><b>✓</b></div>
      <div class="stat"><span>Attendance &amp; results</span><b>✓</b></div>
      <div class="stat"><span>Parent communication</span><b>✓</b></div>
    </div>
    <div>
      <span class="eyebrow" style="color:var(--red);font-weight:700;letter-spacing:1.5px;text-transform:uppercase;font-size:13px">Run your school</span>
      <h2 style="font-size:32px;margin:10px 0 12px">Run Your School With <?= e($sName) ?></h2>
      <p style="color:var(--muted)">Automate admissions, fee collection, attendance tracking, results, reports and parent communication with one school management system built for modern schools.</p>
      <ul class="check-list">
        <li>Give administrators, teachers, parents and students the tools they need</li>
        <li>Digitize administration and improve communication</li>
        <li>Track fees, manage attendance and deliver a better experience</li>
      </ul>
      <div class="cta" style="margin-top:20px">
        <a class="btn btn-primary" href="<?= BASE_URL ?>/demo.php">Book A Free Demo</a>
        <a class="btn btn-outline" href="<?= BASE_URL ?>/features.php">View Features</a>
      </div>
    </div>
  </div>
</section>

<!-- ============ WHY CHOOSE (highlights) ============ -->
<?php if ($highlights): ?>
<section class="section alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Why choose us</span>
      <h2>Why Schools Choose <?= e($sName) ?>?</h2>
      <p>Discover how <?= e($sName) ?> helps schools manage academics, finance, communication, attendance and performance insights from one powerful platform.</p>
    </div>
    <div class="features">
      <?php foreach ($highlights as $h): ?>
        <div class="feature"><div class="ic"><?= $h['icon'] ?? '⭐' ?></div><h3><?= e($h['title'] ?? '') ?></h3><p><?= e($h['desc'] ?? '') ?></p></div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:34px"><a class="btn btn-primary" href="<?= BASE_URL ?>/about.php">Read About Us</a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ SMART FEES PAYMENT ============ -->
<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow" style="color:var(--red);font-weight:700;letter-spacing:1.5px;text-transform:uppercase;font-size:13px">Smart Fees Payment</span>
      <h2 style="font-size:32px;margin:10px 0 12px">School Fees Payment With QR Scan</h2>
      <p style="color:var(--muted)"><?= e($sName) ?> helps schools collect fees faster — scan student IDs, view outstanding balances and continue payment using online or offline payment options.</p>
      <ul class="check-list">
        <li>Instant QR-code student ID scanning</li>
        <li>Real-time outstanding balance tracking</li>
        <li>Online &amp; offline payment options</li>
        <li>Automatic receipts &amp; payment history</li>
      </ul>
      <div class="cta" style="margin-top:20px"><a class="btn btn-primary" href="<?= BASE_URL ?>/features.php">Explore Features</a></div>
    </div>
    <div class="qr-card">
      <div class="qr-box">
        <div class="qr-grid">
          <?php for ($i = 0; $i < 64; $i++): ?><span style="<?= rand(0,1) ? 'background:var(--blue-d)' : '' ?>"></span><?php endfor; ?>
        </div>
      </div>
      <h4>Kwame Boateng · JHS 1</h4>
      <div class="qr-line"><span>Term 1 Fees</span><b>GH₵ 1,200.00</b></div>
      <div class="qr-line"><span>Paid</span><b style="color:#0a7d38">GH₵ 600.00</b></div>
      <div class="qr-line"><span>Balance</span><b style="color:var(--red)">GH₵ 600.00</b></div>
      <a class="btn btn-primary" style="width:100%;justify-content:center;margin-top:14px" href="<?= BASE_URL ?>/demo.php">Continue Payment</a>
    </div>
  </div>
</section>

<!-- ============ FEATURES PREVIEW ============ -->
<?php if ($features): ?>
<section class="section alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Explore <?= e($sName) ?></span>
      <h2>Smarter School Management Solutions</h2>
      <p>Discover how <?= e($sName) ?> helps schools manage fees, attendance, report cards, SMS communication, school portals and digital administration.</p>
    </div>
    <div class="features">
      <?php foreach (array_slice($features, 0, 6) as $f): ?>
        <div class="feature"><div class="ic"><?= $f['icon'] ?? '⭐' ?></div><h3><?= e($f['title'] ?? '') ?></h3><p><?= e($f['desc'] ?? '') ?></p></div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:34px"><a class="btn btn-outline" href="<?= BASE_URL ?>/features.php">View All Features →</a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ TESTIMONIALS ============ -->
<?php if ($testimonials): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Loved by schools</span>
      <h2>What School Leaders Say</h2>
    </div>
    <div class="quotes">
      <?php foreach ($testimonials as $t): ?>
        <div class="quote">
          <div class="stars">★★★★★</div>
          <p>“<?= e($t['quote'] ?? '') ?>”</p>
          <div class="who"><div class="av"><?= e($t['initials'] ?? '') ?></div><div><strong><?= e($t['name'] ?? '') ?></strong><br><small><?= e($t['role'] ?? '') ?></small></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php $blog = array_slice(section('blog'), 0, 3); if ($blog): ?>
<!-- ============ BLOG ============ -->
<section class="section alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">From our blog</span>
      <h2>News &amp; Insights</h2>
      <p>Tips, guides and updates on running smarter schools with <?= e($sName) ?>.</p>
    </div>
    <div class="blog-grid">
      <?php foreach ($blog as $p) blog_card($p); ?>
    </div>
    <div style="text-align:center;margin-top:34px"><a class="btn btn-outline" href="<?= BASE_URL ?>/blog.php">View All Posts →</a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ CTA BAND ============ -->
<section class="section">
  <div class="cta-band">
    <h2><?= e(setting('cta_heading', 'Ready to run your school smarter?')) ?></h2>
    <p><?= e(setting('cta_text', 'Join schools automating their academics and administration.')) ?></p>
    <a class="btn btn-red" href="<?= BASE_URL ?>/demo.php"><?= e(setting('cta_button', 'Book A Free Demo')) ?></a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
