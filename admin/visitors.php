<?php
$pageTitle = 'Visitors';
$activeNav = 'visitors';

// DataTables (search, Prev/Next pagination, Copy/Print/PDF) — only on this page.
$extraHead = <<<HTML
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
HTML;

require_once __DIR__ . '/../includes/admin_header.php';

$rows = visitors(300);
$today = array_filter($rows, fn($v) => substr($v['created_at'] ?? '', 0, 10) === date('Y-m-d'));

// top countries
$countries = [];
foreach ($rows as $v) { $c = $v['country'] ?: 'Unknown'; $countries[$c] = ($countries[$c] ?? 0) + 1; }
arsort($countries);
?>
<div class="stats">
  <div class="stat-card"><div class="ic b-blue">🌍</div><div><div class="n"><?= visitor_total() ?></div><div class="l">Total Visitors Logged</div></div></div>
  <div class="stat-card"><div class="ic b-green">📅</div><div><div class="n"><?= count($today) ?></div><div class="l">Today</div></div></div>
  <div class="stat-card"><div class="ic b-amber">🏳️</div><div><div class="n"><?= count($countries) ?></div><div class="l">Countries</div></div></div>
  <div class="stat-card"><div class="ic b-purple">📊</div><div><div class="n"><?= visits_total() ?></div><div class="l">Unique Visits</div></div></div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2>Recent Visitors</h2><span class="hint" style="margin:0">IP, location &amp; device of people browsing your site</span></div>
    <div class="table-wrap">
      <table class="data" id="visitorsTable" style="width:100%">
        <thead><tr><th>When</th><th>IP Address</th><th>Location</th><th>Region / State</th><th>Device</th><th>Page</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="6" class="empty">No visitors recorded yet. As people browse the public site they appear here with their location.</td></tr>
        <?php else: foreach ($rows as $v): ?>
          <tr>
            <td><?= e(date('d M, g:i a', strtotime($v['created_at'] ?? 'now'))) ?></td>
            <td><code style="font-size:12px"><?= e($v['ip'] ?: '—') ?></code></td>
            <td><strong><?= e($v['city'] ?: '—') ?></strong><?= $v['country'] ? ', ' . e($v['country']) : '' ?><?php if (!empty($v['isp'])): ?><br><small style="color:var(--muted)"><?= e($v['isp']) ?></small><?php endif; ?></td>
            <td><?= e($v['region'] ?: '—') ?></td>
            <td><span class="badge <?= ($v['device'] ?? '')==='Mobile'?'green':(($v['device'] ?? '')==='Tablet'?'amber':'blue') ?>"><?= e($v['device'] ?: 'Unknown') ?></span></td>
            <td><small><?= e($v['page'] ?: '/') ?></small></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Top Locations</h2></div>
    <div class="card-body">
      <?php if (!$countries): ?><p class="empty">No data yet.</p>
      <?php else: $maxC = max($countries); foreach (array_slice($countries, 0, 8, true) as $country => $n): ?>
        <div style="margin-bottom:12px">
          <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:4px"><span><?= e($country) ?></span><strong><?= $n ?></strong></div>
          <div style="height:8px;background:var(--blue-l);border-radius:6px;overflow:hidden"><div style="height:100%;width:<?= round($n / $maxC * 100) ?>%;background:var(--blue)"></div></div>
        </div>
      <?php endforeach; endif; ?>
      <p class="hint" style="margin-top:16px">Locations are resolved from each visitor's IP address (country, region/state &amp; city). Visitors on your local machine show as “Local”.</p>
    </div>
  </div>
</div>

<?php if ($rows): ?>
<!-- DataTable: search, Prev/Next pagination, Copy/Print/PDF -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!(window.jQuery && jQuery.fn && jQuery.fn.dataTable)) return; // offline fallback = plain table
  new DataTable('#visitorsTable', {
    order: [],
    pageLength: 10,
    pagingType: 'simple_numbers', // Prev · numbers · Next
    dom: '<"dt-top"Bf>rt<"dt-bottom"ip>',
    buttons: [
      { extend: 'copyHtml5', text: '📋 Copy',  title: 'INB School — Visitors' },
      { extend: 'print',     text: '🖨️ Print', title: 'INB School — Visitors' },
      { extend: 'pdfHtml5',  text: '📄 PDF',   title: 'INB School — Visitors', filename: 'inb-visitors' }
    ]
  });
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
