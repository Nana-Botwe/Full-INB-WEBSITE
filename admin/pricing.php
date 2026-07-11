<?php
$pageTitle = 'Pricing Plans';
$activeNav = 'pricing';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $c = content();
    $items = [];
    $popular = array_map('intval', $_POST['popular'] ?? []); // checked row indexes
    foreach (($_POST['name'] ?? []) as $i => $name) {
        $name = trim($name);
        if ($name === '') continue;
        $isPop = in_array($i, $popular, true);
        $items[] = [
            'name'        => $name,
            'description' => trim($_POST['description'][$i] ?? ''),
            'price'       => trim($_POST['price'][$i] ?? ''),      // monthly base amount
            'population'  => (int)($_POST['population'][$i] ?? 0),
            'color'       => $_POST['color'][$i] ?? 'blue',
            'featured'    => $isPop,
            'badge'       => $isPop ? 'Popular' : '',
            'unit'        => 'PER MONTH',
            'features'    => [],
            'cta_text'    => trim($_POST['cta_text'][$i] ?? 'Get Started with INB'),
            'cta_link'    => trim($_POST['cta_link'][$i] ?? 'demo.php'),
        ];
    }
    $c['pricing'] = $items;
    save_content($c);
    flash('Pricing plans updated — changes are live on the Pricing page.');
    redirect(BASE_URL . '/admin/pricing.php');
}
$items = section('pricing');
require_once __DIR__ . '/../includes/admin_header.php';

function price_row(array $it = [], int $n = 1): void { $idx = $n - 1; $colors = ['orange','teal','purple','blue','red']; ?>
  <div class="repeater-item">
    <button type="button" class="remove-btn">✕ Remove</button>
    <span class="item-num"><?= $n ?></span>
    <div class="stack" style="margin:0">
      <div class="form-row" style="grid-template-columns:2fr 1fr 1fr">
        <div><label>Plan name</label><input name="name[]" value="<?= e($it['name'] ?? '') ?>" placeholder="Starter"></div>
        <div><label>Price / month (GHC)</label><input name="price[]" value="<?= e($it['price'] ?? '') ?>" placeholder="120"></div>
        <div><label>School population</label><input name="population[]" value="<?= e($it['population'] ?? '') ?>" placeholder="200"></div>
      </div>
      <label>Description</label>
      <textarea name="description[]" rows="2" placeholder="Essential tools to manage students, fees..."><?= e($it['description'] ?? '') ?></textarea>
      <div class="form-row" style="grid-template-columns:1fr 1fr 1fr">
        <div><label>Card colour</label>
          <select name="color[]">
            <?php foreach ($colors as $col): ?><option value="<?= $col ?>" <?= ($it['color'] ?? 'blue')===$col?'selected':'' ?>><?= ucfirst($col) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div><label>Button text</label><input name="cta_text[]" value="<?= e($it['cta_text'] ?? 'Get Started with INB') ?>"></div>
        <div><label>Button link</label><input name="cta_link[]" value="<?= e($it['cta_link'] ?? 'demo.php') ?>"></div>
      </div>
      <label style="display:flex;align-items:center;gap:8px;margin-top:12px">
        <input type="checkbox" name="popular[]" value="<?= $idx ?>" style="width:auto" <?= !empty($it['featured']) ? 'checked' : '' ?>>
        Show the “Popular” badge on this plan
      </label>
    </div>
  </div>
<?php }
?>
<div class="card">
  <div class="card-head"><h2>Pricing Plans</h2>
    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/pricing.php" target="_blank">Preview ↗</a></div>
  <div class="card-body">
    <p class="hint">Set the <strong>price per month</strong> and the <strong>school population</strong> it covers — the website divides them to get a per-student rate, then multiplies by the population and the duration the visitor picks (with “save more” discounts). Save after adding/removing rows so the “Popular” checkboxes stay aligned.</p>
    <form method="post">
      <?= csrf_field() ?>
      <div class="repeater">
        <div class="repeater-items">
          <?php if ($items) { foreach ($items as $i => $it) price_row($it, $i + 1); } else { price_row([], 1); } ?>
        </div>
        <template><?php price_row([], 0); ?></template>
        <button type="button" class="btn btn-light add-row">＋ Add plan</button>
      </div>
      <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">💾 Save Pricing</button>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/dashboard.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
