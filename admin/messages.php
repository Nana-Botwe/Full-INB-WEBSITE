<?php
$pageTitle = 'Messages';
$activeNav = 'messages';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        delete_message($_POST['id'] ?? '');
        flash('Message deleted.', 'error');

    } elseif ($action === 'respond') {
        $id      = $_POST['id'] ?? '';
        $channel = $_POST['channel'] ?? 'email';
        $text    = trim($_POST['response'] ?? '');

        // find the target message
        $msg = null;
        foreach (messages() as $m) { if ($m['id'] === $id) { $msg = $m; break; } }

        if (!$msg || $text === '') {
            flash('Please type a response before sending.', 'error');
        } elseif ($channel === 'sms') {
            $phone = trim($msg['phone'] ?? '');
            if ($phone === '') {
                flash('This message has no phone number to send an SMS to.', 'error');
            } else {
                $status = send_sms($phone, $text);
                flash('SMS response sent to ' . $phone . ' — ' . $status);
            }
        } else { // email
            $email = trim($msg['email'] ?? '');
            if ($email === '') {
                flash('This message has no email address.', 'error');
            } else {
                $subject = 'Re: ' . ($msg['subject'] ?: (($msg['type'] ?? '') === 'Demo Request' ? 'Your demo request' : 'Your enquiry'));
                $ok = send_email($email, $subject, $text);
                flash($ok ? 'Email response sent to ' . $email
                          : 'Email could not be sent — the mail server is not configured on this host.',
                      $ok ? 'success' : 'error');
            }
        }
    }
    redirect(BASE_URL . '/admin/messages.php');
}

$all = messages();
mark_messages_read(); // opening the page marks everything read

// Pagination
$perPage = 10;
$total   = count($all);
$pages   = max(1, (int)ceil($total / $perPage));
$pg      = max(1, min($pages, (int)($_GET['pg'] ?? 1)));
$items   = array_slice($all, ($pg - 1) * $perPage, $perPage);

require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="card">
  <div class="card-head"><h2>Contact &amp; Demo Submissions (<?= $total ?>)</h2>
    <?php if ($pages > 1): ?><span class="hint" style="margin:0">Page <?= $pg ?> of <?= $pages ?></span><?php endif; ?></div>
  <div class="card-body">
    <?php if (!$all): ?>
      <p class="empty">No messages yet. When visitors submit the <a href="<?= BASE_URL ?>/contact.php" target="_blank">Contact</a> or <a href="<?= BASE_URL ?>/demo.php" target="_blank">Demo</a> form, they appear here.</p>
    <?php else: foreach ($items as $m): $hasEmail = !empty($m['email']); $hasPhone = !empty($m['phone']); ?>
      <div class="repeater-item">
        <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:start">
          <div>
            <span class="badge <?= ($m['type'] ?? '')==='Demo Request'?'green':'blue' ?>"><?= e($m['type'] ?? 'Message') ?></span>
            <strong style="font-size:15px;margin-left:6px"><?= e($m['name'] ?? '—') ?></strong>
            <div style="color:var(--muted);font-size:13px;margin-top:4px">
              ✉️ <?= e($m['email'] ?: '—') ?>
              <?php if ($hasPhone): ?> &nbsp;·&nbsp; 📞 <?= e($m['phone']) ?><?php endif; ?>
              <?php if (!empty($m['school'])): ?> &nbsp;·&nbsp; 🏫 <?= e($m['school']) ?><?php endif; ?>
              <?php if (!empty($m['school_type'])): ?> &nbsp;·&nbsp; <?= e($m['school_type']) ?><?php endif; ?>
            </div>
            <?php if (!empty($m['subject'])): ?><div style="margin-top:8px"><strong>Subject:</strong> <?= e($m['subject']) ?></div><?php endif; ?>
            <?php if (!empty($m['message'])): ?><p style="margin:8px 0 0;color:#31465f"><?= nl2br(e($m['message'])) ?></p><?php endif; ?>
          </div>
          <div style="text-align:right;flex:none">
            <small style="color:#9fb0c9"><?= e(date('d M Y, g:i a', strtotime($m['date'] ?? 'now'))) ?></small>
            <form method="post" data-confirm="Delete this message?" style="margin-top:8px">
              <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($m['id']) ?>">
              <button class="btn btn-danger-ghost btn-sm">Delete</button>
            </form>
          </div>
        </div>

        <!-- Respond: admin picks SMS or Email -->
        <?php if ($hasEmail || $hasPhone): ?>
        <form method="post" class="responder">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="respond">
          <input type="hidden" name="id" value="<?= e($m['id']) ?>">
          <div class="responder-row">
            <select name="channel" title="Send via">
              <?php if ($hasEmail): ?><option value="email">✉️ Email <?= e($m['email']) ?></option><?php endif; ?>
              <?php if ($hasPhone): ?><option value="sms">📱 SMS <?= e($m['phone']) ?></option><?php endif; ?>
            </select>
            <input type="text" name="response" placeholder="Type your response and send…" required>
            <button class="btn btn-primary btn-sm" type="submit">Send</button>
          </div>
        </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

      <?php if ($pages > 1): ?>
      <nav class="pagination">
        <?php if ($pg > 1): ?><a class="pg-btn" href="?pg=<?= $pg - 1 ?>">← Prev</a>
        <?php else: ?><span class="pg-btn disabled">← Prev</span><?php endif; ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <a class="pg-num <?= $i === $pg ? 'active' : '' ?>" href="?pg=<?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($pg < $pages): ?><a class="pg-btn" href="?pg=<?= $pg + 1 ?>">Next →</a>
        <?php else: ?><span class="pg-btn disabled">Next →</span><?php endif; ?>
      </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
