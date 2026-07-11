<?php
$pageTitle = 'Subscribers';
$activeNav = 'subscribers';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $ok = add_subscriber(trim($_POST['email'] ?? ''), trim($_POST['phone'] ?? ''));
        flash($ok ? 'Subscriber added.' : 'That subscriber already exists.', $ok ? 'success' : 'error');
    } elseif ($action === 'delete') {
        delete_subscriber($_POST['id'] ?? '');
        flash('Subscriber removed.', 'error');
    } elseif ($action === 'broadcast') {
        $msg = trim($_POST['message'] ?? '');
        $sent = 0;
        if ($msg !== '') {
            foreach (subscribers() as $s) { if (!empty($s['phone'])) { send_sms($s['phone'], $msg); $sent++; } }
        }
        flash("Broadcast SMS sent/logged for $sent subscriber(s).");
    }
    redirect(BASE_URL . '/admin/subscribers.php');
}
$subs = subscribers();
$withPhone = count(array_filter($subs, fn($s) => !empty($s['phone'])));
require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="stats">
  <div class="stat-card"><div class="ic b-blue">📧</div><div><div class="n"><?= count($subs) ?></div><div class="l">Total Subscribers</div></div></div>
  <div class="stat-card"><div class="ic b-green">📱</div><div><div class="n"><?= $withPhone ?></div><div class="l">With phone (SMS-ready)</div></div></div>
  <div class="stat-card"><div class="ic b-amber">📶</div><div><div class="n"><?= count(sms_log()) ?></div><div class="l">SMS alerts logged</div></div></div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2>All Subscribers</h2></div>
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>Email</th><th>Phone</th><th>Joined</th><th></th></tr></thead>
        <tbody>
        <?php if (!$subs): ?><tr><td colspan="4" class="empty">No subscribers yet. They sign up via the newsletter box on the website.</td></tr>
        <?php else: foreach ($subs as $s): ?>
          <tr>
            <td><?= e($s['email'] ?: '—') ?></td>
            <td><?= e($s['phone'] ?: '—') ?></td>
            <td><?= e(date('d M Y', strtotime($s['date'] ?? 'now'))) ?></td>
            <td>
              <form method="post" data-confirm="Remove this subscriber?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($s['id']) ?>"><button class="btn btn-danger-ghost btn-sm">Delete</button></form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div>
    <div class="card">
      <div class="card-head"><h2>Add Subscriber</h2></div>
      <div class="card-body">
        <form class="stack" method="post">
          <?= csrf_field() ?><input type="hidden" name="action" value="add">
          <label>Email</label><input type="email" name="email">
          <label>Phone (for SMS)</label><input name="phone" placeholder="+233...">
          <div class="form-actions"><button class="btn btn-primary">Add</button></div>
        </form>
      </div>
    </div>
    <div class="card">
      <div class="card-head"><h2>Broadcast SMS</h2></div>
      <div class="card-body">
        <p class="hint">Send a one-off SMS to all subscribers with a phone number.</p>
        <form class="stack" method="post" data-confirm="Send this SMS to all subscribers?">
          <?= csrf_field() ?><input type="hidden" name="action" value="broadcast">
          <label>Message</label><textarea name="message" rows="3" required></textarea>
          <div class="form-actions"><button class="btn btn-red">📶 Send Broadcast</button></div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
