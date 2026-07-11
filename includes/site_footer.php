<?php
require_once __DIR__ . '/cms.php';
$fName = setting('site_name', APP_NAME);
$socials = [
    'social_whatsapp'  => ['🟢', 'WhatsApp'],
    'social_facebook'  => ['📘', 'Facebook'],
    'social_x'         => ['✖️', 'X (Twitter)'],
    'social_instagram' => ['📸', 'Instagram'],
    'social_linkedin'  => ['💼', 'LinkedIn'],
    'social_youtube'   => ['▶️', 'YouTube'],
];
?>

<!-- ============ NEWSLETTER ============ -->
<?php $subMsg = $_SESSION['subscribe_msg'] ?? ''; $subType = $_SESSION['subscribe_type'] ?? 'ok'; unset($_SESSION['subscribe_msg'], $_SESSION['subscribe_type']); ?>
<section class="newsletter" id="subscribe">
  <div class="container">
    <div class="newsletter-box">
      <div>
        <h2>Subscribe To <?= e($fName) ?> Newsletter</h2>
        <p>Get system updates, school growth tips and new blog posts. Add your phone number to receive <strong>SMS alerts</strong> whenever we publish.</p>
      </div>
      <div>
        <?php if ($subMsg): ?>
          <div class="subscribe-msg <?= $subType === 'ok' ? 'ok' : 'err' ?>"><?= e($subMsg) ?></div>
        <?php endif; ?>
        <form class="newsletter-form" method="post" action="<?= BASE_URL ?>/subscribe.php">
          <input type="email" name="email" placeholder="Email address">
          <input type="tel" name="phone" placeholder="Phone (for SMS alerts)">
          <button class="btn btn-red" type="submit">Subscribe</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="footer">
  <div class="container">
    <div class="grid">
      <div class="brand">
        <img src="<?= BASE_URL ?>/assets/img/<?= e(setting('logo', 'logo.svg')) ?>" alt="<?= e($fName) ?>">
        <p><?= e(setting('footer_about', $fName . ' is an advanced cloud-based school management system and smart school portal.')) ?></p>
        <div class="socials">
          <?php foreach ($socials as $key => $s):
              $url = social_url(str_replace('social_', '', $key), setting($key, ''));
              if ($url === '') continue; ?>
            <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" title="<?= e($s[1]) ?>" aria-label="<?= e($s[1]) ?>"><?= $s[0] ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div>
        <h4>Popular Solutions</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/features.php">Best School Management System</a></li>
          <li><a href="<?= BASE_URL ?>/features.php">School Fees Software</a></li>
          <li><a href="<?= BASE_URL ?>/features.php">Online Report Card System</a></li>
          <li><a href="<?= BASE_URL ?>/features.php">School SMS System</a></li>
          <li><a href="<?= BASE_URL ?>/features.php">School Attendance System</a></li>
        </ul>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/about.php">About</a></li>
          <li><a href="<?= BASE_URL ?>/features.php">Features</a></li>
          <li><a href="<?= BASE_URL ?>/pricing.php">Pricing</a></li>
          <li><a href="<?= BASE_URL ?>/faq.php">FAQ</a></li>
          <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact Info</h4>
        <ul>
          <li>📍 <?= e(setting('address', 'Greater Accra, Ghana')) ?></li>
          <li>📞 <?= e(setting('phone', '')) ?></li>
          <li>✉️ <?= e(setting('email', '')) ?></li>
        </ul>
        <a class="btn btn-primary" style="margin-top:12px" href="<?= BASE_URL ?>/demo.php"><?= e(setting('cta_button', 'Book A Free Demo')) ?></a>
      </div>
    </div>
    <div class="bottom">
      <span>© <?= date('Y') ?> <?= e($fName) ?> by <?= APP_COMPANY ?>. All rights reserved.</span>
      <span><a href="#" style="color:#8ea3c2">Terms &amp; Conditions</a> · <a href="#" style="color:#8ea3c2">Privacy Policy</a></span>
    </div>
  </div>
</footer>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
