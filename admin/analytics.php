<?php
$pageTitle = 'Analytics';
$activeNav = 'analytics';
require_once __DIR__ . '/../includes/admin_header.php';

$c = content();
$daily = analytics_daily();

// last 14 days series (fill gaps with 0)
$series = [];
for ($i = 13; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $series[$d] = (int)($daily[$d] ?? 0);
}
$maxVal = max(1, max($series ?: [0]));

// last 6 months series
$months = [];
for ($i = 5; $i >= 0; $i--) {
    $m = date('Y-m', strtotime("first day of -$i month"));
    $start = $m . '-01'; $end = date('Y-m-t', strtotime($start));
    $months[$m] = visits_between($start, $end);
}
$maxMonth = max(1, max($months ?: [0]));

$demoUsers = array_values(array_filter(messages(), fn($m) => ($m['type'] ?? '') === 'Demo Request'));
$contactMsgs = array_values(array_filter(messages(), fn($m) => ($m['type'] ?? '') === 'Contact Message'));
?>
<!-- Visitor KPIs -->
<div class="stats">
  <div class="stat-card"><div class="ic b-blue">📅</div><div><div class="n"><?= visits_today() ?></div><div class="l">Visitors Today</div></div></div>
  <div class="stat-card"><div class="ic b-green">🗓️</div><div><div class="n"><?= visits_week() ?></div><div class="l">This Week (7 days)</div></div></div>
  <div class="stat-card"><div class="ic b-amber">📆</div><div><div class="n"><?= visits_month() ?></div><div class="l">This Month</div></div></div>
  <div class="stat-card"><div class="ic b-purple">🌍</div><div><div class="n"><?= visits_total() ?></div><div class="l">All-Time Visitors</div></div></div>
</div>

<!-- Content KPIs -->
<div class="stats">
  <div class="stat-card"><div class="ic b-blue">📝</div><div><div class="n"><?= count($c['blog']) ?></div><div class="l">Blog Posts</div></div></div>
  <div class="stat-card"><div class="ic b-red">👍</div><div><div class="n"><?= reactions_total() ?></div><div class="l">Reactions</div></div></div>
  <div class="stat-card"><div class="ic b-green">🗨️</div><div><div class="n"><?= comments_count() ?></div><div class="l">Comments</div></div></div>
  <div class="stat-card"><div class="ic b-amber">📧</div><div><div class="n"><?= count(subscribers()) ?></div><div class="l">Subscribers</div></div></div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2>Visitors — Last 14 Days</h2></div>
    <div class="card-body">
      <div class="chart">
        <?php foreach ($series as $d => $v): ?>
          <div class="bar-col">
            <div class="bar-val"><?= $v ?></div>
            <div class="bar" style="height:<?= max(4, round($v / $maxVal * 140)) ?>px" title="<?= e($d) ?>: <?= $v ?>"></div>
            <div class="bar-label"><?= e(date('d/m', strtotime($d))) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Visitors — Last 6 Months</h2></div>
    <div class="card-body">
      <div class="chart">
        <?php foreach ($months as $m => $v): ?>
          <div class="bar-col">
            <div class="bar-val"><?= $v ?></div>
            <div class="bar b-alt" style="height:<?= max(4, round($v / $maxMonth * 140)) ?>px"></div>
            <div class="bar-label"><?= e(date('M', strtotime($m . '-01'))) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2>Demo Requests (<?= count($demoUsers) ?>)</h2>
      <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/admin/messages.php">All messages</a></div>
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>Name</th><th>School</th><th>Phone</th><th>Email</th><th>Date</th></tr></thead>
        <tbody>
        <?php if (!$demoUsers): ?><tr><td colspan="5" class="empty">No demo requests yet.</td></tr>
        <?php else: foreach (array_slice($demoUsers, 0, 8) as $m): ?>
          <tr>
            <td><strong><?= e($m['name'] ?? '—') ?></strong></td>
            <td><?= e($m['school'] ?? '—') ?></td>
            <td><?= e($m['phone'] ?? '—') ?></td>
            <td><?= e($m['email'] ?? '—') ?></td>
            <td><?= e(date('d M Y', strtotime($m['date'] ?? 'now'))) ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Quick Summary</h2></div>
    <div class="card-body">
      <table class="data">
        <tbody>
          <tr><td>📝 Blog posts</td><td style="text-align:right"><strong><?= count($c['blog']) ?></strong></td></tr>
          <tr><td>👍 Total reactions</td><td style="text-align:right"><strong><?= reactions_total() ?></strong></td></tr>
          <tr><td>🗨️ Total comments</td><td style="text-align:right"><strong><?= comments_count() ?></strong></td></tr>
          <tr><td>📧 Subscribers</td><td style="text-align:right"><strong><?= count(subscribers()) ?></strong></td></tr>
          <tr><td>🎥 Demo requests</td><td style="text-align:right"><strong><?= count($demoUsers) ?></strong></td></tr>
          <tr><td>✉️ Contact messages</td><td style="text-align:right"><strong><?= count($contactMsgs) ?></strong></td></tr>
          <tr><td>📶 SMS alerts sent/logged</td><td style="text-align:right"><strong><?= count(sms_log()) ?></strong></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
