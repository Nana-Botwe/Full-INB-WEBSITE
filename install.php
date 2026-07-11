<?php
/**
 * INB SCHOOL SYSTEM — database status / setup.
 * The site auto-creates and seeds the `new_website_data` database on first
 * load; this page just confirms it and lets you re-run the schema.
 */
require_once __DIR__ . '/includes/cms.php';

$forced = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    install_database(true); // idempotent: creates any missing tables, seeds only if empty
    $forced = true;
}

// gather table row counts
$tables = ['settings','slides','highlights','features','pricing','testimonials','faqs','blog',
           'comments','reactions','subscribers','messages','sms_log','visits','admins'];
$counts = [];
foreach ($tables as $t) {
    try { $counts[$t] = (int)db()->query("SELECT COUNT(*) FROM `$t`")->fetchColumn(); }
    catch (Throwable $e) { $counts[$t] = '—'; }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Database — INB School System</title>
<style>
  body{font-family:'Segoe UI',Arial,sans-serif;background:#eef4fc;color:#243b53;display:flex;min-height:100vh;align-items:center;justify-content:center;padding:24px;margin:0}
  .card{background:#fff;max-width:620px;width:100%;border-radius:18px;box-shadow:0 20px 60px rgba(31,111,224,.15);padding:36px}
  h1{margin:0 0 4px;font-size:23px}h1 span{color:#1f6fe0}
  .sub{color:#627d98;margin:0 0 22px}
  table{width:100%;border-collapse:collapse;font-size:14px;margin:8px 0 20px}
  td{padding:8px 10px;border-bottom:1px solid #eef}
  td:last-child{text-align:right;font-weight:700;color:#1f6fe0}
  .ok{background:#e6f7ee;border:1px solid #b7e4cd;color:#0a7d38;padding:12px 14px;border-radius:10px;margin-bottom:16px;font-weight:600}
  .btn{display:inline-block;background:#1f6fe0;color:#fff;border:0;padding:12px 22px;border-radius:9px;font-weight:600;text-decoration:none;cursor:pointer}
  code{background:#eef;padding:2px 6px;border-radius:5px}
</style>
</head>
<body>
  <div class="card">
    <h1>INB <span>School System</span> — Database</h1>
    <p class="sub">All website data is stored in the <code>new_website_data</code> MySQL database.</p>
    <?php if ($forced): ?><div class="ok">✓ Schema verified — all tables are present.</div><?php endif; ?>
    <table>
      <?php foreach ($counts as $t => $c): ?>
        <tr><td><?= htmlspecialchars($t) ?></td><td><?= $c ?> rows</td></tr>
      <?php endforeach; ?>
    </table>
    <form method="post" style="display:flex;gap:12px;align-items:center">
      <button class="btn" type="submit">Verify / create tables</button>
      <a href="<?= BASE_URL ?>/index.php">View website →</a>
      <a href="<?= BASE_URL ?>/login.php">Admin login</a>
    </form>
  </div>
</body>
</html>
