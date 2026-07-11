<?php
$pageTitle = 'FAQs';
$activeNav = 'faqs';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $c = content();
    $items = [];
    foreach (($_POST['q'] ?? []) as $i => $q) {
        $q = trim($q);
        $a = trim($_POST['a'][$i] ?? '');
        if ($q === '' && $a === '') continue;
        $items[] = ['q' => $q, 'a' => $a];
    }
    $c['faqs'] = $items;
    save_content($c);
    flash('FAQs updated — changes are live on the FAQ page.');
    redirect(BASE_URL . '/admin/faqs.php');
}
$items = section('faqs');
require_once __DIR__ . '/../includes/admin_header.php';

function faq_row(array $it = [], int $n = 1): void { ?>
  <div class="repeater-item">
    <button type="button" class="remove-btn">✕ Remove</button>
    <span class="item-num"><?= $n ?></span>
    <div class="stack" style="margin:0">
      <label>Question</label>
      <input name="q[]" value="<?= e($it['q'] ?? '') ?>">
      <label>Answer</label>
      <textarea name="a[]" rows="3"><?= e($it['a'] ?? '') ?></textarea>
    </div>
  </div>
<?php }
?>
<div class="card">
  <div class="card-head"><h2>Frequently Asked Questions</h2>
    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/faq.php" target="_blank">Preview ↗</a></div>
  <div class="card-body">
    <form method="post">
      <?= csrf_field() ?>
      <div class="repeater">
        <div class="repeater-items">
          <?php if ($items) { foreach ($items as $i => $it) faq_row($it, $i + 1); } else { faq_row([], 1); } ?>
        </div>
        <template><?php faq_row([], 0); ?></template>
        <button type="button" class="btn btn-light add-row">＋ Add FAQ</button>
      </div>
      <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">💾 Save FAQs</button>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/dashboard.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
