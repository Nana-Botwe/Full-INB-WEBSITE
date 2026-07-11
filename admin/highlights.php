<?php
$pageTitle = 'Highlights';
$activeNav = 'highlights';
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
    $c['highlights'] = $items;
    save_content($c);
    flash('Highlights updated — changes are live in the “Why Choose Us” section.');
    redirect(BASE_URL . '/admin/highlights.php');
}
$items = section('highlights');
require_once __DIR__ . '/../includes/admin_header.php';

function hl_row(array $it = [], int $n = 1): void { ?>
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
  <div class="card-head"><h2>“Why Choose Us” Highlights (homepage)</h2>
    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/index.php" target="_blank">Preview ↗</a></div>
  <div class="card-body">
    <p class="hint">These cards appear in the “Why Schools Choose INB SCHOOL SYSTEM” section of the homepage.</p>
    <form method="post">
      <?= csrf_field() ?>
      <div class="repeater">
        <div class="repeater-items">
          <?php if ($items) { foreach ($items as $i => $it) hl_row($it, $i + 1); } else { hl_row([], 1); } ?>
        </div>
        <template><?php hl_row([], 0); ?></template>
        <button type="button" class="btn btn-light add-row">＋ Add highlight</button>
      </div>
      <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">💾 Save Highlights</button>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/dashboard.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
