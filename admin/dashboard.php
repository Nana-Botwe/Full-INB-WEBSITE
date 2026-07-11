<?php
$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
require_once __DIR__ . '/../includes/admin_header.php';

$c = content();
$recentMessages = array_slice(messages(), 0, 5);
?>
<div class="stats">
  <div class="stat-card"><div class="ic b-blue">📅</div><div><div class="n"><?= visits_today() ?></div><div class="l">Visitors Today</div></div></div>
  <div class="stat-card"><div class="ic b-green">🗓️</div><div><div class="n"><?= visits_week() ?></div><div class="l">This Week</div></div></div>
  <div class="stat-card"><div class="ic b-amber">📆</div><div><div class="n"><?= visits_month() ?></div><div class="l">This Month</div></div></div>
  <div class="stat-card"><div class="ic b-purple">📧</div><div><div class="n"><?= count(subscribers()) ?></div><div class="l">Subscribers</div></div></div>
</div>
<div class="stats">
  <div class="stat-card"><div class="ic b-blue">🖼️</div><div><div class="n"><?= count($c['slides']) ?></div><div class="l">Hero Slides</div></div></div>
  <div class="stat-card"><div class="ic b-green">🧩</div><div><div class="n"><?= count($c['features']) ?></div><div class="l">Features</div></div></div>
  <div class="stat-card"><div class="ic b-amber">💳</div><div><div class="n"><?= count($c['pricing']) ?></div><div class="l">Pricing Plans</div></div></div>
  <div class="stat-card"><div class="ic b-purple">💬</div><div><div class="n"><?= count($c['testimonials']) ?></div><div class="l">Testimonials</div></div></div>
</div>
<div class="stats">
  <div class="stat-card"><div class="ic b-blue">⭐</div><div><div class="n"><?= count($c['highlights']) ?></div><div class="l">Highlights</div></div></div>
  <div class="stat-card"><div class="ic b-green">❓</div><div><div class="n"><?= count($c['faqs']) ?></div><div class="l">FAQs</div></div></div>
  <div class="stat-card"><div class="ic b-amber">📨</div><div><div class="n"><?= count(messages()) ?></div><div class="l">Total Messages</div></div></div>
  <div class="stat-card"><div class="ic b-red">🔔</div><div><div class="n"><?= unread_count() ?></div><div class="l">Unread</div></div></div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2>Recent Messages</h2><a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/admin/messages.php">View all</a></div>
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>From</th><th>Type</th><th>Subject</th><th>Date</th></tr></thead>
        <tbody>
        <?php if (!$recentMessages): ?>
          <tr><td colspan="4" class="empty">No messages yet. Submissions from the Contact &amp; Demo forms appear here.</td></tr>
        <?php else: foreach ($recentMessages as $m): ?>
          <tr>
            <td><strong><?= e($m['name'] ?? '—') ?></strong><br><small style="color:var(--muted)"><?= e($m['email'] ?? '') ?></small></td>
            <td><span class="badge <?= ($m['type'] ?? '')==='Demo Request'?'green':'blue' ?>"><?= e($m['type'] ?? 'Message') ?></span></td>
            <td><?= e($m['subject'] ?? $m['school'] ?? '—') ?></td>
            <td><?= e(date('d M Y', strtotime($m['date'] ?? 'now'))) ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Quick Edit</h2></div>
    <div class="card-body">
      <p class="hint">Jump straight to any part of your website.</p>
      <div style="display:flex;flex-direction:column;gap:10px">
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/slides.php">🖼️ Edit hero slides</a>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/features.php">🧩 Edit features</a>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/pricing.php">💳 Edit pricing</a>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/blog.php">📝 Write a blog post</a>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/analytics.php">📈 View full analytics report</a>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/settings.php">⚙️ Site settings &amp; contact info</a>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/index.php" target="_blank">🌐 Preview website ↗</a>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
