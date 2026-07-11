<?php
$pageTitle = 'Testimonials';
$activeNav = 'testimonials';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $c = content();
    $items = [];
    foreach (($_POST['name'] ?? []) as $i => $name) {
        $name  = trim($name);
        $quote = trim($_POST['quote'][$i] ?? '');
        if ($name === '' && $quote === '') continue;
        $initials = trim($_POST['initials'][$i] ?? '');
        if ($initials === '' && $name !== '') {
            $parts = preg_split('/\s+/', $name);
            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
        }
        $items[] = ['initials' => $initials, 'name' => $name, 'role' => trim($_POST['role'][$i] ?? ''), 'quote' => $quote];
    }
    $c['testimonials'] = $items;
    save_content($c);
    flash('Testimonials updated — changes are live on the homepage.');
    redirect(BASE_URL . '/admin/testimonials.php');
}
$items = section('testimonials');
require_once __DIR__ . '/../includes/admin_header.php';

function tm_row(array $it = [], int $n = 1): void { ?>
  <div class="repeater-item">
    <button type="button" class="remove-btn">✕ Remove</button>
    <span class="item-num"><?= $n ?></span>
    <div class="stack" style="margin:0">
      <div class="form-row" style="grid-template-columns:100px 1fr 1fr">
        <div><label>Initials</label><input class="emoji-input" name="initials[]" value="<?= e($it['initials'] ?? '') ?>" placeholder="auto"></div>
        <div><label>Name</label><input name="name[]" value="<?= e($it['name'] ?? '') ?>"></div>
        <div><label>Role / School</label><input name="role[]" value="<?= e($it['role'] ?? '') ?>"></div>
      </div>
      <label>Quote</label>
      <textarea name="quote[]" rows="2"><?= e($it['quote'] ?? '') ?></textarea>
    </div>
  </div>
<?php }
?>
<div class="card">
  <div class="card-head"><h2>Testimonials (homepage)</h2>
    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/index.php" target="_blank">Preview ↗</a></div>
  <div class="card-body">
    <p class="hint">Leave “Initials” blank to auto-generate from the name.</p>
    <form method="post">
      <?= csrf_field() ?>
      <div class="repeater">
        <div class="repeater-items">
          <?php if ($items) { foreach ($items as $i => $it) tm_row($it, $i + 1); } else { tm_row([], 1); } ?>
        </div>
        <template><?php tm_row([], 0); ?></template>
        <button type="button" class="btn btn-light add-row">＋ Add testimonial</button>
      </div>
      <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">💾 Save Testimonials</button>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/dashboard.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
