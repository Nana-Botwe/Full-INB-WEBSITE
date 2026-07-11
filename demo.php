<?php
$page = 'demo';
require_once __DIR__ . '/includes/site_header.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    add_message([
        'type'        => 'Demo Request',
        'name'        => trim($_POST['name'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'phone'       => trim($_POST['phone'] ?? ''),
        'school'      => trim($_POST['school'] ?? ''),
        'school_type' => trim($_POST['type'] ?? ''),
        'message'     => trim($_POST['message'] ?? ''),
    ]);
    $sent = true;
}
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / Demo</div>
    <h1>Book A Free Demo</h1>
    <p>See <?= APP_NAME ?> in action. Fill in your details and our team will schedule a personalised walkthrough for your school.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="contact-info">
      <h2 style="margin-top:0">Why book a demo?</h2>
      <div class="info-row"><div class="ic">🎥</div><div><strong>Live walkthrough</strong><p style="margin:4px 0 0;color:var(--muted)">A guided tour of every module tailored to your school.</p></div></div>
      <div class="info-row"><div class="ic">💬</div><div><strong>Ask questions</strong><p style="margin:4px 0 0;color:var(--muted)">Get answers on pricing, setup and migration.</p></div></div>
      <div class="info-row"><div class="ic">⚡</div><div><strong>Fast onboarding</strong><p style="margin:4px 0 0;color:var(--muted)">Go live in days, not months, with our support team.</p></div></div>
      <div class="info-row"><div class="ic">🎁</div><div><strong>No obligation</strong><p style="margin:4px 0 0;color:var(--muted)">The demo is completely free with no commitment.</p></div></div>
    </div>
    <div class="contact-form">
      <?php if ($sent): ?>
        <div style="background:#e6f7ee;border:1px solid #b7e4cd;color:#0a7d38;padding:16px 18px;border-radius:12px;font-weight:600">✓ Thank you! Your demo request has been received. Our team will contact you shortly.</div>
      <?php else: ?>
        <h2 style="margin-top:0">Request your demo</h2>
        <form method="post">
          <div class="form-2">
            <div><label>Full name *</label><input name="name" required></div>
            <div><label>School name *</label><input name="school" required></div>
          </div>
          <div class="form-2">
            <div><label>Email *</label><input type="email" name="email" required></div>
            <div><label>Phone *</label><input name="phone" required></div>
          </div>
          <label>School type</label>
          <select name="type">
            <option>Basic School</option><option>Senior High School</option><option>Tertiary Institution</option><option>Other</option>
          </select>
          <label>Message</label>
          <textarea name="message" rows="4" placeholder="Tell us about your school..."></textarea>
          <button class="btn btn-primary" style="margin-top:18px;width:100%;justify-content:center" type="submit">Book A Free Demo</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
