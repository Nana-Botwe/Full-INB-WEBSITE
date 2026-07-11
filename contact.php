<?php
$page = 'contact';
require_once __DIR__ . '/includes/site_header.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    add_message([
        'type'    => 'Contact Message',
        'name'    => trim($_POST['name'] ?? ''),
        'email'   => trim($_POST['email'] ?? ''),
        'phone'   => trim($_POST['phone'] ?? ''),
        'subject' => trim($_POST['subject'] ?? ''),
        'message' => trim($_POST['message'] ?? ''),
    ]);
    $sent = true;
}
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / Contact</div>
    <h1>Get In Touch</h1>
    <p>Have a question or ready to get started? We'd love to hear from you.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="contact-info">
      <h2 style="margin-top:0">Contact Information</h2>
      <p style="color:var(--muted)">Reach out to us through any of the channels below and our team will respond promptly.</p>
      <div class="info-row"><div class="ic">📍</div><div><strong>Address</strong><p style="margin:4px 0 0;color:var(--muted)"><?= e(setting('address', 'Greater Accra, Ghana')) ?></p></div></div>
      <div class="info-row"><div class="ic">📞</div><div><strong>Phone</strong><p style="margin:4px 0 0;color:var(--muted)"><?= e(setting('phone', '')) ?></p></div></div>
      <div class="info-row"><div class="ic">✉️</div><div><strong>Email</strong><p style="margin:4px 0 0;color:var(--muted)"><?= e(setting('email', '')) ?></p></div></div>
      <div class="info-row"><div class="ic">🕘</div><div><strong>Working Hours</strong><p style="margin:4px 0 0;color:var(--muted)"><?= e(setting('working_hours', 'Mon – Fri, 8:00am – 5:00pm')) ?></p></div></div>
    </div>
    <div class="contact-form">
      <?php if ($sent): ?>
        <div style="background:#e6f7ee;border:1px solid #b7e4cd;color:#0a7d38;padding:16px 18px;border-radius:12px;font-weight:600">✓ Thank you for reaching out! We'll get back to you shortly.</div>
      <?php else: ?>
        <h2 style="margin-top:0">Send us a message</h2>
        <form method="post">
          <div class="form-2">
            <div><label>Full name *</label><input name="name" required></div>
            <div><label>Email *</label><input type="email" name="email" required></div>
          </div>
          <div class="form-2">
            <div><label>Phone <span style="color:var(--muted);font-weight:400">(for SMS replies)</span></label><input type="tel" name="phone" placeholder="e.g. 024 000 0000"></div>
            <div><label>Subject</label><input name="subject"></div>
          </div>
          <label>Message *</label><textarea name="message" rows="5" required></textarea>
          <button class="btn btn-primary" style="margin-top:18px;width:100%;justify-content:center" type="submit">Send Message</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
