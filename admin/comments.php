<?php
$pageTitle = 'Comments';
$activeNav = 'comments';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'delete') {
        delete_comment($_POST['post_id'] ?? '', $_POST['id'] ?? '');
        flash('Comment deleted.', 'error');
    }
    redirect(BASE_URL . '/admin/comments.php');
}

$all = all_comments();      // [postId => [comments]]
$posts = section('blog');
$titleFor = [];
foreach ($posts as $p) { $titleFor[$p['id'] ?? ''] = $p['title'] ?? '(untitled)'; }
require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="card">
  <div class="card-head"><h2>Blog Comments (<?= comments_count() ?>)</h2></div>
  <div class="card-body">
    <?php if (comments_count() === 0): ?>
      <p class="empty">No comments yet. Visitors can comment under each blog post.</p>
    <?php else: foreach ($all as $postId => $list): if (!$list) continue; ?>
      <h3 style="margin:18px 0 10px;font-size:15px">
        📝 <?= e($titleFor[$postId] ?? 'Unknown post') ?>
        <a class="btn btn-light btn-sm" style="margin-left:8px" href="<?= BASE_URL ?>/post.php?id=<?= urlencode($postId) ?>#comments" target="_blank">View ↗</a>
      </h3>
      <?php foreach (array_reverse($list) as $cm): ?>
        <div class="repeater-item" style="padding:16px 18px">
          <div style="display:flex;justify-content:space-between;gap:12px;align-items:start">
            <div>
              <strong><?= e($cm['name'] ?? 'Anonymous') ?></strong>
              <?php if (!empty($cm['email'])): ?><small style="color:var(--muted)"> · <?= e($cm['email']) ?></small><?php endif; ?>
              <small style="color:#9fb0c9"> · <?= e(date('d M Y, g:i a', strtotime($cm['date'] ?? 'now'))) ?></small>
              <p style="margin:6px 0 0;color:#31465f"><?= nl2br(e($cm['body'] ?? '')) ?></p>
            </div>
            <form method="post" data-confirm="Delete this comment?" style="flex:none">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="post_id" value="<?= e($postId) ?>">
              <input type="hidden" name="id" value="<?= e($cm['id'] ?? '') ?>">
              <button class="btn btn-danger-ghost btn-sm">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endforeach; endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
