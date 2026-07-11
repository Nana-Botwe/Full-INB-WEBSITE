<?php
$page = 'blog';
require_once __DIR__ . '/includes/site_header.php';

$all      = section('blog');
$perPage  = 6;
$total    = count($all);
$pages    = max(1, (int)ceil($total / $perPage));
$pg       = max(1, min($pages, (int)($_GET['pg'] ?? 1)));
$posts    = array_slice($all, ($pg - 1) * $perPage, $perPage);
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / Blog</div>
    <h1>News &amp; Insights</h1>
    <p>Tips, guides and updates on running smarter schools with <?= e($siteName) ?>.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!$posts): ?>
      <p class="empty" style="text-align:center;color:var(--muted)">No blog posts yet. Check back soon!</p>
    <?php else: ?>
      <div class="blog-grid">
        <?php foreach ($posts as $p) blog_card($p); ?>
      </div>

      <?php if ($pages > 1): ?>
      <nav class="pagination" aria-label="Blog pages">
        <?php if ($pg > 1): ?>
          <a class="pg-btn" href="?pg=<?= $pg - 1 ?>">← Prev</a>
        <?php else: ?>
          <span class="pg-btn disabled">← Prev</span>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <a class="pg-num <?= $i === $pg ? 'active' : '' ?>" href="?pg=<?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($pg < $pages): ?>
          <a class="pg-btn" href="?pg=<?= $pg + 1 ?>">Next →</a>
        <?php else: ?>
          <span class="pg-btn disabled">Next →</span>
        <?php endif; ?>
      </nav>
      <p style="text-align:center;color:var(--muted);font-size:14px;margin-top:12px">Page <?= $pg ?> of <?= $pages ?> · <?= $total ?> posts</p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
