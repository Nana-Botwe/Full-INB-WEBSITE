<?php
$pageTitle = 'SMS Alerts';
$activeNav = 'sms';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'clear') {
        clear_sms_log();
        flash('SMS log cleared.', 'error');
    } elseif (($_POST['action'] ?? '') === 'test') {
        $to = trim($_POST['to'] ?? '');
        if ($to !== '') {
            $status = send_sms($to, 'Test alert from ' . setting('site_name', 'INB SCHOOL SYSTEM'));
            flash('Test SMS attempted — status: ' . $status);
        }
    }
    redirect(BASE_URL . '/admin/sms.php');
}

$log = sms_log();
$provider = setting('sms_provider', 'none');
require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="card">
  <div class="card-body" style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:center">
    <div>
      <strong>Gateway:</strong>
      <span class="badge <?= $provider === 'none' ? 'gray' : 'green' ?>"><?= $provider === 'none' ? 'None (log only)' : ucfirst($provider) ?></span>
      &nbsp; <span class="hint" style="display:inline">Configure this under <a href="<?= BASE_URL ?>/admin/settings.php">Site Settings → SMS Gateway</a>. New blog posts automatically SMS all subscribers.</span>
    </div>
    <form method="post" style="display:flex;gap:8px">
      <?= csrf_field() ?><input type="hidden" name="action" value="test">
      <input name="to" placeholder="+233... test number" style="padding:9px 12px;border:1px solid var(--line);border-radius:9px">
      <button class="btn btn-light btn-sm">Send test</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-head"><h2>SMS Log (<?= count($log) ?>)</h2>
    <?php if ($log): ?>
    <form method="post" data-confirm="Clear the entire SMS log?"><?= csrf_field() ?><input type="hidden" name="action" value="clear"><button class="btn btn-danger-ghost btn-sm">Clear log</button></form>
    <?php endif; ?>
  </div>
  <div class="table-wrap">
    <table class="data">
      <thead><tr><th>Date</th><th>To</th><th>Message</th><th>Status</th></tr></thead>
      <tbody>
      <?php if (!$log): ?>
        <tr><td colspan="4" class="empty">No SMS alerts yet. Publish a blog post to alert subscribers.</td></tr>
      <?php else: foreach ($log as $l): $st = $l['status'] ?? '';
          if (stripos($st, 'ACCEPTD') !== false || preg_match('/HTTP 20\d/', $st) || str_starts_with($st, 'sent')) $cls = 'green';
          elseif (stripos($st, 'DENIED') !== false || stripos($st, 'failed') !== false || preg_match('/HTTP [45]\d\d/', $st)) $cls = 'red';
          else $cls = 'amber'; ?>
        <tr>
          <td><?= e(date('d M, g:i a', strtotime($l['date'] ?? 'now'))) ?></td>
          <td><?= e($l['to'] ?? '') ?></td>
          <td style="white-space:normal;max-width:340px"><?= e($l['message'] ?? '') ?></td>
          <td style="white-space:normal;max-width:320px"><span class="badge <?= $cls ?>"><?= e($st) ?></span></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
