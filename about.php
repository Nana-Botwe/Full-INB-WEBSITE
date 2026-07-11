<?php
$page = 'about';
$meta = 'Learn about INB School System — an advanced cloud-based school management system helping schools automate administration.';
require_once __DIR__ . '/includes/site_header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / About</div>
    <h1>About <?= e($siteName) ?></h1>
    <p>Powering smarter schools with an all-in-one cloud school management platform.</p>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow" style="color:var(--red);font-weight:700;letter-spacing:1.5px;text-transform:uppercase;font-size:13px">Who we are</span>
      <h2 style="font-size:32px;margin:10px 0 12px">Digitizing school administration</h2>
      <p style="color:var(--muted)"><?= e($siteName) ?>, built by <?= APP_COMPANY ?>, helps schools digitize administration, improve communication, track fees, manage attendance and deliver a better experience for staff, students and parents.</p>
      <p style="color:var(--muted)">Our comprehensive, all-in-one cloud school management system serves basic, senior high and tertiary institutions — replacing spreadsheets, paperwork and disconnected tools with a single intelligent interface.</p>
      <ul class="check-list">
        <li>Trusted by 500+ schools</li>
        <li>Localised billing, grading and reports</li>
        <li>Dedicated onboarding and 24/7 support</li>
      </ul>
    </div>
    <div class="visual">
      <h3 style="margin-top:0">Our impact</h3>
      <div class="stat"><span>Time saved on admin</span><b>70%</b></div>
      <div class="stat"><span>Faster fee collection</span><b>3×</b></div>
      <div class="stat"><span>Parent engagement</span><b>+85%</b></div>
      <div class="stat"><span>Paperwork reduced</span><b>90%</b></div>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Our values</span>
      <h2>What drives us</h2>
    </div>
    <div class="features">
      <div class="feature"><div class="ic">🎯</div><h3>Our Mission</h3><p>To make world-class school management technology accessible and affordable for every school.</p></div>
      <div class="feature"><div class="ic">🔭</div><h3>Our Vision</h3><p>A future where every school runs smarter, and every parent stays connected to their child's progress.</p></div>
      <div class="feature"><div class="ic">💡</div><h3>Our Promise</h3><p>Reliable, secure and continuously improving software backed by people who care.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="cta-band">
    <h2>Join hundreds of smarter schools</h2>
    <p>See how <?= e($siteName) ?> can transform your school operations.</p>
    <a class="btn btn-red" href="<?= BASE_URL ?>/demo.php">Book A Free Demo</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
