<?php
require_once __DIR__ . '/includes/cms.php';

$id = $_GET['id'] ?? '';

// ---- Handle reaction / comment POST (before any HTML output) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && blog_post($id)) {
    $action = $_POST['action'] ?? '';
    if ($action === 'react') {
        add_reaction($id);
        header('Location: ' . BASE_URL . '/post.php?id=' . urlencode($id) . '#reactzone');
        exit;
    }
    if ($action === 'comment') {
        $name = trim($_POST['name'] ?? '');
        $body = trim($_POST['comment'] ?? '');
        if ($name !== '' && $body !== '') {
            add_comment($id, ['name' => $name, 'email' => trim($_POST['email'] ?? ''), 'body' => $body]);
            $_SESSION['comment_msg'] = 'Thank you! Your comment has been posted.';
        }
        header('Location: ' . BASE_URL . '/post.php?id=' . urlencode($id) . '#comments');
        exit;
    }
}

$page = 'blog';
require_once __DIR__ . '/includes/site_header.php';
$post = blog_post($id);
if (!$post) {
    http_response_code(404);
    echo '<section class="page-hero"><div class="container"><h1>Post not found</h1><p><a style="color:#fff;text-decoration:underline" href="' . BASE_URL . '/blog.php">← Back to blog</a></p></div></section>';
    require_once __DIR__ . '/includes/site_footer.php';
    exit;
}
$others   = array_values(array_filter(section('blog'), fn($p) => ($p['id'] ?? '') !== ($post['id'] ?? '')));
$postComments = comments($id);           // latest 15, newest first
$commentTotal = comments_count_for($id); // true total
$likes    = reaction_count($id);
$liked    = !empty($_SESSION['reacted'][$id]);
$commentMsg = $_SESSION['comment_msg'] ?? ''; unset($_SESSION['comment_msg']);
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / <a href="<?= BASE_URL ?>/blog.php">Blog</a> / Article</div>
    <h1><?= e($post['title'] ?? '') ?></h1>
    <p><?= e(date('M d, Y', strtotime($post['date'] ?? 'now'))) ?> &nbsp;·&nbsp; 👁 <?= (int)($post['views'] ?? 0) ?> views &nbsp;·&nbsp; 💬 <?= $commentTotal ?> comments</p>
  </div>
</section>

<section class="section">
  <div class="container post-layout">
    <article class="post-article">
      <div class="post-cover">
        <?php if (!empty($post['image'])): ?>
          <img src="<?= BASE_URL ?>/assets/img/<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>">
        <?php else: ?>
          <span class="post-cover-icon"><?= $post['icon'] ?? '📝' ?></span>
        <?php endif; ?>
      </div>
      <?php if (!empty($post['excerpt'])): ?><p class="post-lead"><?= e($post['excerpt']) ?></p><?php endif; ?>
      <div class="post-content">
        <?php foreach (preg_split('/\n\s*\n/', $post['body'] ?? '') as $para): if (trim($para) === '') continue; ?>
          <p><?= nl2br(e(trim($para))) ?></p>
        <?php endforeach; ?>
      </div>

      <!-- Reaction -->
      <div class="reactzone" id="reactzone">
        <form method="post" style="margin:0">
          <input type="hidden" name="action" value="react">
          <button class="like-btn <?= $liked ? 'liked' : '' ?>" type="submit" <?= $liked ? 'disabled' : '' ?>>
            👍 <?= $liked ? 'Liked' : 'Like this post' ?> <span class="like-count"><?= $likes ?></span>
          </button>
        </form>
        <span class="react-note"><?= $liked ? 'Thanks for your reaction!' : 'Found this helpful? Give it a like.' ?></span>
      </div>

      <!-- Comments -->
      <div class="comments" id="comments">
        <h3>💬 Comments (<?= $commentTotal ?>)</h3>
        <?php if ($commentTotal > count($postComments)): ?><p class="hint" style="color:var(--muted);font-size:13px;margin:-6px 0 14px">Showing the latest <?= count($postComments) ?> comments.</p><?php endif; ?>
        <?php if ($commentMsg): ?><div class="subscribe-msg ok"><?= e($commentMsg) ?></div><?php endif; ?>

        <?php if (!$postComments): ?>
          <p class="no-comments">Be the first to share your opinion on this post.</p>
        <?php else: foreach ($postComments as $cm): ?>
          <div class="comment">
            <div class="comment-av"><?= e(strtoupper(substr($cm['name'] ?? '?', 0, 1))) ?></div>
            <div>
              <div class="comment-head"><strong><?= e($cm['name'] ?? 'Anonymous') ?></strong>
                <small><?= e(date('M d, Y', strtotime($cm['date'] ?? 'now'))) ?></small></div>
              <p><?= nl2br(e($cm['body'] ?? '')) ?></p>
            </div>
          </div>
        <?php endforeach; endif; ?>

        <div class="comment-form">
          <h4>Leave your opinion</h4>
          <form method="post">
            <input type="hidden" name="action" value="comment">
            <div class="cf-row">
              <input type="text" name="name" placeholder="Your name *" required>
              <input type="email" name="email" placeholder="Your email (optional)">
            </div>
            <textarea name="comment" rows="4" placeholder="Share your opinion..." required></textarea>
            <button class="btn btn-primary" type="submit">Post Comment</button>
          </form>
        </div>
      </div>

      <a class="btn btn-outline" style="margin-top:26px" href="<?= BASE_URL ?>/blog.php">← Back to all posts</a>
    </article>

    <aside class="post-aside">
      <div class="aside-card">
        <h4>Recent Posts</h4>
        <?php foreach (array_slice($others, 0, 4) as $o): ?>
          <a class="aside-post" href="<?= BASE_URL ?>/post.php?id=<?= urlencode($o['id']) ?>">
            <span class="aside-ic"><?= !empty($o['image']) ? '🗞️' : ($o['icon'] ?? '📝') ?></span>
            <span>
              <strong><?= e(mb_strimwidth($o['title'] ?? '', 0, 52, '…')) ?></strong>
              <small><?= e(date('M d, Y', strtotime($o['date'] ?? 'now'))) ?></small>
            </span>
          </a>
        <?php endforeach; ?>
        <a class="btn btn-primary" style="width:100%;justify-content:center;margin-top:14px" href="<?= BASE_URL ?>/demo.php">Book A Free Demo</a>
      </div>
    </aside>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
