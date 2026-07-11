<?php
$pageTitle = 'Features';
$activeNav = 'features';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $c = content();
    $items = [];
    foreach (($_POST['title'] ?? []) as $i => $title) {
        $title = trim($title);
        $desc  = trim($_POST['desc'][$i] ?? '');
        if ($title === '' && $desc === '') continue;
        $items[] = ['icon' => trim($_POST['icon'][$i] ?? '') ?: '⭐', 'title' => $title, 'desc' => $desc];
    }
    $c['features'] = $items;
    save_content($c);
    flash('Features updated — changes are live on the Features page.');
    redirect(BASE_URL . '/admin/features.php');
}
$items = section('features');
require_once __DIR__ . '/../includes/admin_header.php';

function feature_row(array $it = [], int $n = 1): void { ?>
  <div class="repeater-item">
    <button type="button" class="remove-btn">✕ Remove</button>
    <span class="item-num"><?= $n ?></span>
    <div class="stack" style="margin:0">
      <div class="form-row" style="grid-template-columns:100px 1fr">
        <div><label>Icon</label><input class="emoji-input" name="icon[]" value="<?= e($it['icon'] ?? '⭐') ?>"></div>
        <div><label>Title</label><input name="title[]" value="<?= e($it['title'] ?? '') ?>"></div>
      </div>
      <label>Description</label>
      <textarea name="desc[]" rows="2"><?= e($it['desc'] ?? '') ?></textarea>
    </div>
  </div>
<?php }
?>
<div class="card">
  <div class="card-head"><h2>Features (shown on Features page &amp; homepage preview)</h2>
    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/features.php" target="_blank">Preview ↗</a></div>
  <div class="card-body">
    <p class="hint">The first 6 features also appear in the homepage “Explore Features” preview.</p>
    <form method="post">
      <?= csrf_field() ?>
      <div class="repeater">
        <div class="repeater-items">
          <?php if ($items) { foreach ($items as $i => $it) feature_row($it, $i + 1); } else { feature_row([], 1); } ?>
        </div>
        <template><?php feature_row([], 0); ?></template>
        <button type="button" class="btn btn-light add-row">＋ Add feature</button>
      </div>
      <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">💾 Save Features</button>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/dashboard.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
